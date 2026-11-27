<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    private function img(string $name): UploadedFile
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');

        return UploadedFile::fake()->createWithContent($name, $png);
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_public_catalog_pages_work_without_login(): void
    {
        $this->seed(CatalogSeeder::class);
        $product = Product::first();
        $service = Service::first();

        $this->get('/products')->assertOk()->assertSee($product->name);
        $this->get('/products?search=Subwoofer&category=subwoofer&sort=price_desc')->assertOk()->assertSee('Subwoofer');
        $this->get('/products?search=zzzznotfound')->assertOk()->assertSee('Produk tidak ditemukan');
        $this->get("/products/{$product->slug}")->assertOk()->assertSee($product->name);
        $this->get('/services')->assertOk()->assertSee($service->name);
        $this->get("/services/{$service->slug}")->assertOk()->assertSee($service->name);
    }

    public function test_service_pages_prefer_uploaded_photos_over_the_default_service_image(): void
    {
        $this->seed(CatalogSeeder::class);
        $service = Service::where('slug', 'instalasi-speaker-pintu')->firstOrFail();
        $pages = ['/', '/services', "/services/{$service->slug}"];
        $defaultPhoto = '/images/services/instalasi-speaker-pintu.webp';

        foreach ($pages as $page) {
            $this->get($page)->assertOk()->assertSee($defaultPhoto);
        }

        $service->update(['image_path' => 'services/workshop-speaker.jpg']);

        foreach ($pages as $page) {
            $this->get($page)->assertOk()
                ->assertSee('/storage/services/workshop-speaker.jpg')
                ->assertDontSee($defaultPhoto);
        }
    }

    public function test_sorting_and_pagination(): void
    {
        $cat = Category::create(['name' => 'Speaker', 'slug' => 'speaker']);
        foreach (range(1, 15) as $i) {
            Product::create(['category_id' => $cat->id, 'name' => "P{$i}", 'slug' => "p-{$i}", 'price' => $i * 1000, 'stock' => 1]);
        }
        $res = $this->get('/products?sort=price_asc');
        $res->assertOk();
        $this->assertSame(1000.0, (float) $res->viewData('products')->first()->price);
        $this->assertSame(15, $res->viewData('products')->total());
        $this->get('/products?page=2')->assertOk()->assertSee('P');
    }

    public function test_inactive_product_is_hidden(): void
    {
        $p = Product::create(['name' => 'Hidden', 'slug' => 'hidden', 'price' => 1, 'stock' => 1, 'is_active' => false]);
        $this->get('/products')->assertDontSee('Hidden');
        $this->get('/products/hidden')->assertNotFound();
    }

    public function test_admin_area_requires_admin(): void
    {
        $this->get('/admin/products')->assertRedirect('/login');
        $this->actingAs(User::factory()->create(['role' => 'customer']))->get('/admin/products')->assertForbidden();
    }

    public function test_admin_pages_render(): void
    {
        $this->seed(CatalogSeeder::class);
        $admin = $this->admin();
        $p = Product::first();
        $c = Category::first();
        $s = Service::first();
        foreach (['/admin', '/admin/categories', '/admin/categories/create', "/admin/categories/{$c->slug}/edit",
            '/admin/products', '/admin/products/create', "/admin/products/{$p->slug}", "/admin/products/{$p->slug}/edit",
            '/admin/services', '/admin/services/create', "/admin/services/{$s->slug}/edit"] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_admin_category_crud(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post('/admin/categories', ['name' => 'Amplifier', 'is_active' => '1'])
            ->assertRedirect('/admin/categories');
        $cat = Category::where('slug', 'amplifier')->firstOrFail();
        $this->actingAs($admin)->put("/admin/categories/{$cat->slug}", ['name' => 'Amplifier Mobil', 'is_active' => '0'])
            ->assertRedirect();
        $this->assertFalse($cat->fresh()->is_active);
        $this->actingAs($admin)->patch('/admin/categories/amplifier-mobil/toggle')->assertRedirect();
        $this->assertTrue($cat->fresh()->is_active);
        $this->actingAs($admin)->delete('/admin/categories/amplifier-mobil')->assertRedirect();
        $this->assertDatabaseMissing('categories', ['id' => $cat->id]);
    }

    public function test_admin_product_crud_with_images(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        $cat = Category::create(['name' => 'Speaker', 'slug' => 'speaker']);

        $this->actingAs($admin)->post('/admin/products', [
            'name' => 'Speaker Test', 'category_id' => $cat->id, 'price' => 500000, 'stock' => 3,
            'description' => 'Desc', 'is_active' => '1',
            'images' => [$this->img('a.png'), $this->img('b.png')],
        ])->assertRedirect('/admin/products')->assertSessionHasNoErrors();

        $product = Product::where('slug', 'speaker-test')->firstOrFail();
        $this->assertCount(2, $product->images);
        Storage::disk('public')->assertExists($product->images->first()->image_path);

        $this->get('/products/speaker-test')->assertOk()->assertSee('/storage/'.$product->images->first()->image_path, false);

        // invalid file rejected
        $this->actingAs($admin)->put('/admin/products/speaker-test', [
            'name' => 'Speaker Test', 'price' => 1, 'stock' => 1,
            'images' => [UploadedFile::fake()->create('evil.php', 10, 'application/x-php')],
        ])->assertSessionHasErrors('images.0');

        $this->actingAs($admin)->put('/admin/products/speaker-test', [
            'name' => 'Speaker Test 2', 'category_id' => '', 'price' => 600000, 'stock' => 0, 'is_active' => '1',
            'images' => [$this->img('c.png')],
        ])->assertRedirect()->assertSessionHasNoErrors();
        $product->refresh();
        $this->assertSame('speaker-test-2', $product->slug);
        $this->assertNull($product->category_id);
        $this->assertCount(3, $product->images);

        $img = $product->images->first();
        $this->actingAs($admin)->delete("/admin/product-images/{$img->id}")->assertRedirect();
        Storage::disk('public')->assertMissing($img->image_path);

        $this->actingAs($admin)->delete('/admin/products/speaker-test-2')->assertRedirect();
        $this->assertSame(0, ProductImage::count());
    }

    public function test_admin_service_crud(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post('/admin/services', ['name' => 'Tuning', 'pricing_type' => 'fixed', 'price' => '', 'is_active' => '1'])
            ->assertSessionHasErrors('price');
        $this->actingAs($admin)->post('/admin/services', ['name' => 'Tuning', 'pricing_type' => 'fixed', 'price' => 500000, 'duration_minutes' => 60, 'is_active' => '1'])
            ->assertRedirect('/admin/services');
        $this->actingAs($admin)->put('/admin/services/tuning', ['name' => 'Tuning Custom', 'pricing_type' => 'custom', 'price' => 100, 'is_active' => '1'])
            ->assertRedirect();
        $s = Service::firstOrFail();
        $this->assertNull($s->price);
        $this->actingAs($admin)->patch('/admin/services/tuning-custom/toggle')->assertRedirect();
        $this->assertFalse($s->fresh()->is_active);
        $this->actingAs($admin)->delete('/admin/services/tuning-custom')->assertRedirect();
        $this->assertSame(0, Service::count());
    }

    public function test_catalog_route_redirects_to_services(): void
    {
        $this->seed(CatalogSeeder::class);
        $service = Service::first();

        // /catalog redirects to /services
        $this->get('/catalog')->assertRedirect('/services');

        // Guest accesses /services
        $guestRes = $this->get('/services');
        $guestRes->assertOk();
        $guestRes->assertSee($service->name);
        $guestRes->assertSee('Layanan Kami');

        // Customer accesses /services
        $customer = User::factory()->create(['role' => 'customer']);
        $custRes = $this->actingAs($customer)->get('/services');
        $custRes->assertOk();
        $custRes->assertSee($service->name);
        $custRes->assertSee('+ Keranjang');
    }

    public function test_customer_can_add_product_to_cart_from_catalog(): void
    {
        $cat = Category::create(['name' => 'Audio', 'slug' => 'audio']);
        $product = Product::create([
            'category_id' => $cat->id,
            'name' => 'CarTune Speaker Elite',
            'slug' => 'cartune-speaker-elite',
            'price' => 1250000,
            'stock' => 5,
            'is_active' => true,
        ]);

        $customer = User::factory()->create(['role' => 'customer']);

        $res = $this->actingAs($customer)->post(route('cart.add-product'), [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $res->assertRedirect(route('cart.index'));
        $this->assertDatabaseHas('cart_items', [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);
    }
}
