<?php

namespace Tests\Feature;

use App\Models\GalleryCategory;
use App\Models\GalleryItem;
use App\Models\User;
use Database\Seeders\GalleryCategorySeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
        $this->seed(GalleryCategorySeeder::class);

        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');

        $this->customer = User::factory()->create();
        $this->customer->assignRole('pembeli');

        Storage::fake('public');
    }

    private function fakeImage(string $name = 'test.jpg'): UploadedFile
    {
        $jpeg = base64_decode('/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////wgALCAABAAEBAREA/8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPxA=');
        return UploadedFile::fake()->createWithContent($name, $jpeg);
    }

    public function test_guest_cannot_access_admin_gallery_and_is_redirected(): void
    {
        $response = $this->get('/admin/gallery');
        $response->assertRedirect('/login');

        $createResponse = $this->get('/admin/gallery/create');
        $createResponse->assertRedirect('/login');
    }

    public function test_buyer_cannot_access_admin_gallery_and_gets_forbidden(): void
    {
        $response = $this->actingAs($this->customer)->get('/admin/gallery');
        $response->assertForbidden();

        $postResponse = $this->actingAs($this->customer)->post('/admin/gallery', [
            'title' => 'Unauthorized item',
            'image' => $this->fakeImage(),
            'sort_order' => 1,
        ]);
        $postResponse->assertForbidden();

        $cat = GalleryCategory::first();
        $item = GalleryItem::create([
            'gallery_category_id' => $cat->id,
            'title' => 'Test Item',
            'slug' => 'test-item',
            'image_path' => 'gallery/test.jpg',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $deleteResponse = $this->actingAs($this->customer)->delete("/admin/gallery/{$item->id}");
        $deleteResponse->assertForbidden();
    }

    public function test_admin_can_view_gallery_index_and_create_page(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/gallery');
        $response->assertOk();
        $response->assertSee('Galeri Kegiatan Bengkel');
        $response->assertSee('+ Tambah Foto Galeri');

        $createResponse = $this->actingAs($this->admin)->get('/admin/gallery/create');
        $createResponse->assertOk();
        $createResponse->assertSee('Foto Kegiatan');
        $createResponse->assertSee('Kategori Kegiatan');
    }

    public function test_admin_can_create_gallery_item_with_image_upload(): void
    {
        $category = GalleryCategory::where('slug', 'instalasi-audio')->first();
        $image = $this->fakeImage('instalasi_audio.jpg');

        $response = $this->actingAs($this->admin)->post('/admin/gallery', [
            'title' => 'Instalasi 3-Way Honda Civic',
            'slug' => 'instalasi-3-way-honda-civic',
            'gallery_category_id' => $category->id,
            'description' => 'Pemasangan speaker 3-way di pilar A menggunakan custom fiberglass.',
            'image' => $image,
            'is_active' => '1',
            'is_featured' => '1',
            'sort_order' => 1,
            'published_at' => now()->format('Y-m-d H:i:s'),
        ]);

        $response->assertRedirect('/admin/gallery');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('gallery_items', [
            'title' => 'Instalasi 3-Way Honda Civic',
            'slug' => 'instalasi-3-way-honda-civic',
            'gallery_category_id' => $category->id,
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 1,
        ]);

        $item = GalleryItem::where('slug', 'instalasi-3-way-honda-civic')->first();
        $this->assertNotNull($item->image_path);
        Storage::disk('public')->assertExists($item->image_path);
    }

    public function test_admin_can_update_gallery_item_and_replace_image(): void
    {
        $oldImage = $this->fakeImage('old.jpg');
        $oldPath = $oldImage->store('gallery', 'public');

        $item = GalleryItem::create([
            'title' => 'Initial Title',
            'slug' => 'initial-title',
            'image_path' => $oldPath,
            'sort_order' => 0,
            'is_active' => true,
        ]);

        Storage::disk('public')->assertExists($oldPath);

        $newImage = $this->fakeImage('new.jpg');

        $response = $this->actingAs($this->admin)->put("/admin/gallery/{$item->id}", [
            'title' => 'Updated Title',
            'slug' => 'updated-title',
            'image' => $newImage,
            'is_active' => '1',
            'sort_order' => 2,
        ]);

        $response->assertRedirect('/admin/gallery');

        // Old file deleted, new file stored
        Storage::disk('public')->assertMissing($oldPath);

        $item->refresh();
        $this->assertEquals('Updated Title', $item->title);
        $this->assertEquals('updated-title', $item->slug);
        Storage::disk('public')->assertExists($item->image_path);
    }

    public function test_admin_can_toggle_gallery_active_status(): void
    {
        $item = GalleryItem::create([
            'title' => 'Toggle Test',
            'slug' => 'toggle-test',
            'image_path' => 'gallery/toggle.jpg',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->patch("/admin/gallery/{$item->id}/toggle");
        $response->assertRedirect('/admin/gallery');

        $this->assertFalse($item->fresh()->is_active);

        $this->actingAs($this->admin)->patch("/admin/gallery/{$item->id}/toggle");
        $this->assertTrue($item->fresh()->is_active);
    }

    public function test_admin_can_delete_gallery_item_and_image_is_deleted_from_storage(): void
    {
        $file = $this->fakeImage('to_delete.jpg');
        $path = $file->store('gallery', 'public');

        $item = GalleryItem::create([
            'title' => 'To Delete',
            'slug' => 'to-delete',
            'image_path' => $path,
            'sort_order' => 0,
            'is_active' => true,
        ]);

        Storage::disk('public')->assertExists($path);

        $response = $this->actingAs($this->admin)->delete("/admin/gallery/{$item->id}");
        $response->assertRedirect('/admin/gallery');

        Storage::disk('public')->assertMissing($path);
        $this->assertSoftDeleted('gallery_items', ['id' => $item->id]);
    }

    public function test_public_and_buyer_can_view_published_gallery_items(): void
    {
        $category = GalleryCategory::where('slug', 'instalasi-audio')->first();

        // 1. Published item
        GalleryItem::create([
            'gallery_category_id' => $category->id,
            'title' => 'Active Audio Project',
            'slug' => 'active-audio-project',
            'image_path' => 'gallery/active.jpg',
            'is_active' => true,
            'published_at' => now()->subHour(),
        ]);

        // 2. Inactive item
        GalleryItem::create([
            'gallery_category_id' => $category->id,
            'title' => 'Inactive Audio Project',
            'slug' => 'inactive-audio-project',
            'image_path' => 'gallery/inactive.jpg',
            'is_active' => false,
            'published_at' => now()->subHour(),
        ]);

        // 3. Future scheduled item
        GalleryItem::create([
            'gallery_category_id' => $category->id,
            'title' => 'Future Audio Project',
            'slug' => 'future-audio-project',
            'image_path' => 'gallery/future.jpg',
            'is_active' => true,
            'published_at' => now()->addWeek(),
        ]);

        // Public Guest Access
        $guestResponse = $this->get('/gallery');
        $guestResponse->assertOk();
        $guestResponse->assertSee('Active Audio Project');
        $guestResponse->assertDontSee('Inactive Audio Project');
        $guestResponse->assertDontSee('Future Audio Project');

        // Buyer Access
        $buyerResponse = $this->actingAs($this->customer)->get('/gallery');
        $buyerResponse->assertOk();
        $buyerResponse->assertSee('Active Audio Project');
        $buyerResponse->assertDontSee('Inactive Audio Project');
        $buyerResponse->assertDontSee('Future Audio Project');
    }

    public function test_inactive_or_unpublished_item_returns_404_to_guest_and_buyer(): void
    {
        $inactive = GalleryItem::create([
            'title' => 'Secret Item',
            'slug' => 'secret-item',
            'image_path' => 'gallery/secret.jpg',
            'is_active' => false,
        ]);

        $future = GalleryItem::create([
            'title' => 'Scheduled Item',
            'slug' => 'scheduled-item',
            'image_path' => 'gallery/future.jpg',
            'is_active' => true,
            'published_at' => now()->addDays(5),
        ]);

        // Guest gets 404
        $this->get('/gallery/secret-item')->assertNotFound();
        $this->get('/gallery/scheduled-item')->assertNotFound();

        // Customer gets 404
        $this->actingAs($this->customer)->get('/gallery/secret-item')->assertNotFound();
        $this->actingAs($this->customer)->get('/gallery/scheduled-item')->assertNotFound();

        // Admin can preview
        $this->actingAs($this->admin)->get('/gallery/secret-item')->assertOk();
        $this->actingAs($this->admin)->get('/gallery/scheduled-item')->assertOk();
    }

    public function test_category_filter_in_public_gallery(): void
    {
        $catAudio = GalleryCategory::where('slug', 'instalasi-audio')->first();
        $catTv = GalleryCategory::where('slug', 'instalasi-tv')->first();

        GalleryItem::create([
            'gallery_category_id' => $catAudio->id,
            'title' => 'Audio Focus Car',
            'slug' => 'audio-focus-car',
            'image_path' => 'gallery/audio.jpg',
            'is_active' => true,
        ]);

        GalleryItem::create([
            'gallery_category_id' => $catTv->id,
            'title' => 'TV Focus Car',
            'slug' => 'tv-focus-car',
            'image_path' => 'gallery/tv.jpg',
            'is_active' => true,
        ]);

        $responseAudio = $this->get('/gallery?category=instalasi-audio');
        $responseAudio->assertOk();
        $responseAudio->assertSee('Audio Focus Car');
        $responseAudio->assertDontSee('TV Focus Car');

        $responseTv = $this->get('/gallery?category=instalasi-tv');
        $responseTv->assertOk();
        $responseTv->assertSee('TV Focus Car');
        $responseTv->assertDontSee('Audio Focus Car');
    }

    public function test_landing_page_displays_featured_gallery_section(): void
    {
        $cat = GalleryCategory::first();

        GalleryItem::create([
            'gallery_category_id' => $cat->id,
            'title' => 'Featured Hero Project',
            'slug' => 'featured-hero-project',
            'image_path' => 'gallery/featured.jpg',
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 1,
            'published_at' => now()->subDay(),
        ]);

        $response = $this->get('/');
        $response->assertOk();
        $response->assertSee('Galeri Kegiatan SCA Audio');
        $response->assertSee('Featured Hero Project');
        $response->assertSee('Lihat Semua Galeri');
    }

    public function test_buyer_sidebar_contains_gallery_link(): void
    {
        $response = $this->actingAs($this->customer)->get('/dashboard');
        $response->assertOk();
        $response->assertSee('Galeri');
        $response->assertSee(route('gallery.index'));
    }

    public function test_non_image_or_oversized_upload_is_rejected(): void
    {
        $fakeTxt = UploadedFile::fake()->create('malicious.php', 50, 'text/plain');

        $response = $this->actingAs($this->admin)->post('/admin/gallery', [
            'title' => 'Malicious File',
            'image' => $fakeTxt,
            'sort_order' => 1,
        ]);

        $response->assertSessionHasErrors('image');
        $this->assertDatabaseMissing('gallery_items', ['title' => 'Malicious File']);
    }

    public function test_admin_can_manage_gallery_categories(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/gallery-categories');
        $response->assertOk();
        $response->assertSee('Kategori Galeri');

        $storeResponse = $this->actingAs($this->admin)->post('/admin/gallery-categories', [
            'name' => 'Custom Panel Bagasi',
            'sort_order' => 10,
            'is_active' => '1',
        ]);
        $storeResponse->assertRedirect('/admin/gallery-categories');

        $this->assertDatabaseHas('gallery_categories', [
            'name' => 'Custom Panel Bagasi',
            'slug' => 'custom-panel-bagasi',
        ]);
    }

    public function test_xss_protection_on_caption(): void
    {
        $cat = GalleryCategory::first();
        $item = GalleryItem::create([
            'gallery_category_id' => $cat->id,
            'title' => 'XSS Test Item',
            'slug' => 'xss-test-item',
            'description' => '<script>alert("hacked")</script><b>Bold description</b>',
            'image_path' => 'gallery/xss.jpg',
            'is_active' => true,
            'published_at' => now()->subDay(),
        ]);

        $response = $this->get('/gallery/xss-test-item');
        $response->assertOk();
        $response->assertDontSee('<script>alert("hacked")</script>', false);
        $response->assertSee('&lt;script&gt;alert(&quot;hacked&quot;)&lt;/script&gt;', false);
    }

    public function test_guest_sees_public_navbar_on_gallery_index(): void
    {
        $response = $this->get('/gallery');
        $response->assertOk();

        // Guest sees public layout navbar and does NOT see customer sidebar
        $response->assertDontSee('id="customer-sidebar"', false);
        $response->assertDontSee('id="customer-sidebar-toggle"', false);
        $response->assertSee('id="public-mobile-nav"', false);
    }

    public function test_authenticated_buyer_sees_shared_buyer_sidebar_on_gallery_index(): void
    {
        $response = $this->actingAs($this->customer)->get('/gallery');
        $response->assertOk();

        // Buyer sees shared customer sidebar
        $response->assertSee('id="customer-sidebar"', false);
        $response->assertSee('id="customer-main-content"', false);
        $response->assertSee('id="customer-sidebar-toggle"', false);
        $response->assertSee('id="customer-sidebar-overlay"', false);
        $response->assertSee("localStorage.getItem('cartune_customer_sidebar')", false);

        // Does NOT see public mobile nav
        $response->assertDontSee('id="public-mobile-nav"', false);

        // Galeri menu is active
        $response->assertSee('bg-amber-500/15 text-amber-400 font-semibold', false);
        $response->assertSee('Galeri');

        // Header and description are concise
        $response->assertSee('Galeri Kegiatan SCA Audio');
        $response->assertSee('Lihat dokumentasi kegiatan dan hasil pengerjaan SCA Audio.');

        // Search form is removed
        $response->assertDontSee('Cari foto kegiatan...');
        $response->assertDontSee('placeholder="Cari foto kegiatan..."', false);
    }

    public function test_authenticated_buyer_sees_shared_buyer_sidebar_on_gallery_show(): void
    {
        $cat = GalleryCategory::first();
        $item = GalleryItem::create([
            'gallery_category_id' => $cat->id,
            'title' => 'Custom Subwoofer Detail',
            'slug' => 'custom-subwoofer-detail',
            'image_path' => 'gallery/sub.jpg',
            'is_active' => true,
            'published_at' => now()->subDay(),
        ]);

        $response = $this->actingAs($this->customer)->get('/gallery/custom-subwoofer-detail');
        $response->assertOk();

        // Buyer sees shared customer sidebar
        $response->assertSee('id="customer-sidebar"', false);
        $response->assertSee('id="customer-main-content"', false);
        $response->assertSee('id="customer-sidebar-toggle"', false);

        // Does NOT see public mobile nav
        $response->assertDontSee('id="public-mobile-nav"', false);

        // Galeri menu is active
        $response->assertSee('bg-amber-500/15 text-amber-400 font-semibold', false);
        $response->assertSee('Galeri');
    }
}

