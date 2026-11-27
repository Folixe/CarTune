# Analisis dan Rencana Prediksi Harga Custom dengan Machine Learning

Tanggal analisis: 17 November 2026  
Project: CarTune SCA  
Fokus: area customer, terutama pemesanan modifikasi khusus melalui Custom Request.  
Status analisis per 17 November 2026. Bagian 1–13 merekam rencana awal.

## Estimasi total pesanan di Purwokerto, 26 November 2026

Pemilik menginginkan total yang dibayar pelanggan, termasuk perangkat. Belum ada transaksi tercatat. Penawaran bengkel masih lisan dan dapat berubah. Pemilik ingin melihat kesalahan pada pesanan awal sebelum menetapkan toleransi. Fokus awal yang diusulkan adalah pemasangan speaker, subwoofer dan head unit. Pekerjaan ini bisa diuraikan menjadi barang, material dan jasa.

### Data dan model yang sudah tersedia

Folder `outputs/estimasi-total-01` berisi 13 penawaran perangkat untuk 8 model dari 4 toko di Jakarta Utara dan Kabupaten Magelang. Setiap harga memiliki toko, lokasi, model, satuan, tanggal pemeriksaan dan sumber. Stok, biaya pemasangan dan keberlakuan harga setempat masih perlu dikonfirmasi. Dataset boks tetap khusus boks.

Dari akar proyek, jalankan `python outputs/estimasi-total-01/latih_acuan_perangkat.py` untuk membangun ulang `kandidat-acuan-perangkat.json`. Skrip menghitung median per kategori, merek, model dan satuan. Saat satu toko disisihkan, 9 dari 13 penawaran memiliki pembanding untuk barang yang sama. Selisih absolut rata-ratanya Rp316.333. Empat model lainnya hanya memiliki satu penjual. Kandidat ini tersedia untuk evaluasi internal. Kemampuan memprediksi total pesanan Purwokerto perlu diukur dari pesanan bengkel sendiri.

### Urutan pengerjaan

| Tahap | Tindakan | Hasil yang diperiksa |
| --- | --- | --- |
| 1. Catat penawaran lisan | Admin mengisi `penawaran-lisan-purwokerto.csv` untuk 3–5 contoh yang paling sering ditanyakan. Rekam tanggal, spesifikasi, harga bawah dan atas yang benar-benar disebut, satuan, apa yang sudah termasuk, serta alasan perubahan harga. | Teknisi mengenali pekerjaan yang dicontohkan. Jika hanya satu angka yang disebut, simpan kedua batas sama dan tandai sebagai satu contoh. Penawaran lisan menjadi acuan awal dengan tanggal. |
| 2. Pastikan isi pesanan | Perbaiki pembacaan penolakan, jumlah, lokasi dan kepemilikan per perangkat. Pelanggan memeriksa ringkasan sebelum menghitung. | “Subwoofer saya sendiri, pasang di bagasi, tanpa amplifier” hanya memunculkan jasa pasang serta material yang memang dibutuhkan. “Saya bawa subwoofer dan beli amplifier di toko” menagih satu amplifier. |
| 3. Hitung total awal | Jumlahkan perangkat dari toko, material, jasa dan fabrikasi. Kurangi diskon dan tambahkan pajak hanya jika dibebankan di luar harga. Catat harga acuan beserta tanggal. | Cek kasus campuran, perangkat aktif dengan amplifier bawaan, dan paket yang sudah termasuk kabel atau jasa. Jika biaya penting belum diketahui, tampilkan subtotal yang diketahui dan minta admin melengkapi penawaran. |
| 4. Catat pesanan pertama | Simpan estimasi sebelum pekerjaan mulai. Saat selesai, admin mencatat rincian nota, total final dan perubahan permintaan. Usulan 30 pekerjaan pertama untuk meninjau kelengkapan dan pola selisih. | Laporkan jumlah per jenis layanan. Kelompokkan kesalahan yang berasal dari salah membaca permintaan, perubahan harga perangkat, tambahan pekerjaan, dan tarif jasa. Jumlah 30 adalah sasaran pencatatan awal. |
| 5. Latih model total dan uji | Bandingkan hitungan tarif langsung dengan kandidat yang mempelajari selisih total aktual dan estimasi awal per jenis layanan. Mulai dengan median selisih. Pertimbangkan regresi saat data cukup beragam. | Gunakan sekitar 20% pesanan terbaru untuk pengujian. Semua revisi satu pesanan berada dalam kelompok yang sama. Hanya data yang tersedia sebelum pekerjaan boleh masuk sebagai masukan model. |
| 6. Tentukan toleransi dan rilis | Tunjukkan kepada pemilik galat rupiah, persentase, lebar kisaran, jumlah estimasi yang mencakup harga akhir dan kasus yang dirujuk ke teknisi. Ukur per layanan pada pesanan dengan lingkup tetap. | Pemilik memilih ambang setelah melihat selisih nyata. Jalankan kandidat untuk admin dahulu. Aktifkan per layanan setelah hasil pada pesanan baru mengungguli hitungan tarif dan memenuhi toleransi. Simpan versi sebelumnya untuk pemulihan. |

### Mengisi data yang akan dipakai untuk pelatihan

- Isi `pesanan-purwokerto.csv` satu baris per pekerjaan dan `rincian-pesanan.csv` satu baris per perangkat, material, jasa atau fabrikasi. Hubungkan dengan ID pesanan anonim. Nama, telepon dan pelat kendaraan tidak diperlukan.
- Tandai barang yang dibeli dan dibawa sendiri per item. Untuk barang pelanggan, nilai jual bengkel Rp0. Catat jasa pasang pada baris tersendiri. Simpan jumlah dan acuan per satuan pada waktu estimasi. Simpan harga dan jumlah akhir pada waktu penyelesaian. Nilai kosong berarti belum diketahui.
- Simpan diskon sekali per pesanan. Cocokkan jumlah subtotal akhir dikurangi diskon ditambah pajak tambahan dengan total nota. Beri status `terverifikasi` sesudah pengecekan. Gunakan hanya hasil pekerjaan selesai dan terverifikasi sebagai label harga total. Anggaran, tawaran lisan dan harga pasar memiliki fungsi terpisah.
- Jika pelanggan menambah barang atau mengubah lingkup, catat perubahannya dan laporkan terpisah saat mengukur kesalahan estimasi awal. Data penjualan mobil nasional dapat membantu memilih kendaraan untuk pengujian. Tarif lokal memerlukan pengamatan bengkel.

## Implementasi boks subwoofer, 26 November 2026

Pelanggan memilih **Boks Subwoofer** pada formulir Custom Request. Fitur mendukung satu boks, dengan harga perangkat dan pemasangan kendaraan terpisah. Pilihan dari teks deskripsi dikenali dengan aturan lokal dan dapat dikoreksi. Tombol estimasi menampilkan pratinjau sebelum pesanan dibuat. Pesanan menyimpan spesifikasi dan salinan hasil yang dilihat pelanggan. Nominal estimasi tidak dikirim ke pembayaran.

Model awal adalah regresi median per kelompok spesifikasi. Pelatihan memakai satu observasi per listing dalam setiap kelompok kendaraan, ukuran, desain, dan finishing yang sesuai. Titik tengah harga penawaran menjadi label listing. Rentang yang ditampilkan adalah batas harga yang teramati, bukan interval probabilistik. Tahun dan generasi tetap perlu diperiksa untuk memastikan boks muat. Data populasi dan penjualan mobil tidak menjadi fitur harga.

- **Harga pasar.** Sumber terdapat di `outputs/estimasi-boks-01/dataset/harga-penawaran-boks.csv`. Ukuran dan model alternatif dari listing yang sama tetap berada dalam satu kelompok toko saat evaluasi. Laporan mencatat cakupan, MAE, dan MAE median global pada baris uji yang sama.
- **Fabrikasi.** Untuk boks persegi panjang, isi ukuran luar dalam cm. Biaya papan memakai luas enam sisi dan tarif lembar MDF 122 × 244 cm. File `resources/models/tarif-boks.csv` menerima harga bahan, tarif fabrikasi per boks serta bahan dan jasa finishing per m². Isi batas minimum dan maksimum beserta sumber untuk mengaktifkan tarif. Fabrikasi mencakup lem, pemotongan, perakitan serta komponen internal; kalkulator tidak menambahkan biaya itu lagi. Jika rincian cukup, tarif mendapat prioritas. Jika masih kosong, aplikasi mencari transaksi sejenis atau menampilkan panduan umum untuk ukuran 10 dan 12 inci. Sel kosong tidak bernilai nol.
- **Transaksi.** Pada detail admin untuk pekerjaan boks custom yang sudah selesai, catat nominal satu boks yang disepakati, tanggal, desain, dan finishing akhir. Pastikan lingkup sesuai dengan spesifikasi awal. Untuk impor CSV, gunakan kolom template `outputs/estimasi-boks-01/dataset/template-transaksi-custom.csv`; satu ID anonim per pekerjaan, tanggal YYYY-MM-DD, satu subwoofer, pemasangan `0`, cakupan `boks_saja`, desain `sealed` atau `ported`, finishing `karpet`, `vinil` atau `polos`. Label rupiah harus berasal dari penawaran yang disetujui. Pelatihan tidak membaca kontak pelanggan.

```sh
php artisan migrate
php artisan cartune:train-box-estimator --from-orders
php artisan cartune:train-box-estimator --transactions="transaksi-terverifikasi.csv" --output="model-uji.json"
```

Perintah kedua membangun model aktif di `resources/models/box-prices.json`. Perintah ketiga membangun kandidat terpisah dari CSV. Untuk membandingkan kandidat tarif, tambahkan `--rates="tarif-bengkel.csv"`. Salinan model mencatat versi, jumlah contoh, dan evaluasi. Prediksi berbasis transaksi membutuhkan minimal tiga pekerjaan pada kelompok yang sama. Uji transaksi memakai tanggal persetujuan terakhir sebagai kelompok waktu uji (sekitar 20%, seluruh pekerjaan pada tanggal batas tetap bersama). Periksa jumlah prediksi yang dapat diuji dan galatnya sebelum menggunakan estimasi untuk keputusan harga. Harga resmi mengikuti kesepakatan bengkel.

## 1. Jawaban atas kelayakan fitur

**Bisa. Tempat integrasi yang paling sesuai adalah halaman `/custom-request`, sebelum customer mengirim permintaan.** Customer mengisi spesifikasi, menekan tombol **Hitung Estimasi Harga**, lalu melihat kisaran biaya sebagai bahan pertimbangan. Hasil estimasi juga disimpan dan ditampilkan pada detail pesanan untuk customer serta admin.

Struktur Laravel, form custom, relasi pesanan, dan halaman admin sudah mendukung pengembangan ini. Kendala utamanya adalah kesiapan data dan pencatatan harga final. Kode saat ini belum menyediakan alur lengkap penawaran harga custom oleh admin dan persetujuan customer di aplikasi.

Pada file lokal `database/database.sqlite` yang diperiksa secara read-only, terdapat **0 pesanan dan 0 detail custom**, sedangkan katalog memiliki **13 produk dan 7 layanan**. Artinya, file database tersebut belum menyediakan data transaksi untuk melatih model harga custom. Database deployment atau sumber transaksi bengkel lain belum diperiksa, sehingga kondisi ini tidak dapat digeneralisasikan ke seluruh data bengkel.

Rekomendasi pengembangan: **lengkapi pencatatan harga dan spesifikasi → kumpulkan transaksi nyata → uji model regresi → hubungkan ke form customer**. Selama data belum memadai, gunakan estimasi berbasis tarif yang disetujui bengkel atau arahkan ke konsultasi. Estimasi berbasis tarif harus diberi label sesuai metodenya.

## 2. Temuan dari kode project

Seluruh path berikut relatif terhadap root aplikasi, yaitu folder yang berisi `artisan` dan `composer.json`.

| Bagian | Kondisi yang ditemukan | Implikasi untuk fitur |
| --- | --- | --- |
| Teknologi | `composer.json` menyatakan PHP `^8.3`, Laravel `^13.17`; tampilan memakai Blade dan aset Vite/Tailwind. | Form dan API estimasi dapat ditambahkan di Laravel tanpa mengganti aplikasi. |
| Route customer | [routes/web.php](../routes/web.php) memiliki GET dan POST `/custom-request` dalam middleware `auth`. Dashboard dan profil memakai `auth` serta `role:pembeli`. | Tambahkan endpoint estimasi dengan otorisasi customer secara eksplisit. |
| Form custom | [resources/views/custom-requests/create.blade.php](../resources/views/custom-requests/create.blade.php) sudah memuat kendaraan, jenis custom, deskripsi, anggaran, dan foto. | Tambahkan input spesifikasi terstruktur serta panel estimasi di sini. |
| Penyimpanan custom | [CustomRequestController.php](../app/Http/Controllers/CustomRequestController.php), metode `store()`, membuat order `custom`, status `pending`, subtotal dan total `0`, tanpa membuat payment. | Prediksi disimpan terpisah; total pesanan tetap mengikuti penawaran resmi. |
| Data custom | [CustomOrderDetail.php](../app/Models/CustomOrderDetail.php) dan [migration custom](../database/migrations/2026_11_06_000000_add_order_type_and_create_custom_order_tables.php) menyimpan kendaraan, jenis custom, deskripsi, dan `budget_range`. | Belum ada spesifikasi komponen, hasil prediksi, versi model, atau harga final terverifikasi. |
| Status harga | [Order.php](../app/Models/Order.php), `isPriceDetermined()`, menganggap harga custom sudah ditentukan ketika `total > 0`. | Menulis estimasi AI ke `total` akan mengubah makna status biaya di UI. |
| Admin pesanan | [Admin/OrderController.php](../app/Http/Controllers/Admin/OrderController.php) menyediakan daftar, detail, dan perubahan status. [Detail admin](../resources/views/admin/orders/show.blade.php) mengarahkan diskusi biaya melalui WhatsApp. | Perlu form pencatatan penawaran, revisi, dan harga final untuk memperoleh label data latih. |
| Dashboard customer | [CustomerDashboardController.php](../app/Http/Controllers/CustomerDashboardController.php) dan [dashboard.blade.php](../resources/views/customer/dashboard.blade.php) menampilkan ringkasan serta pesanan terbaru. | Dashboard cukup memberi akses ke Custom Request; estimasi utama ditempatkan pada form dan detail pesanan. |
| Detail pesanan | [orders/show.blade.php](../resources/views/orders/show.blade.php) menampilkan spesifikasi custom dan pesan menunggu penawaran. | Tambahkan bagian estimasi tersendiri, terpisah dari total tagihan. |
| Harga layanan | [Service.php](../app/Models/Service.php) mengenal `pricing_type` fixed/custom. [CartController.php](../app/Http/Controllers/CartController.php) menolak layanan dengan `price === null`. | Alur estimasi custom tetap melalui Custom Request; pembelian layanan harga tetap mengikuti alur yang ada. |
| Pembayaran | [PaymentController.php](../app/Http/Controllers/PaymentController.php) dapat membuat payment dari `order.total` ketika endpoint pembayaran diakses. Belum ada pemeriksaan penawaran custom disetujui pada metode `show()`, `switchMethod()`, dan `uploadProof()`. | Tambahkan pemeriksaan di server sebelum payment dibuat atau diubah; menyembunyikan tombol pada UI belum cukup. |
| Persetujuan pembayaran | [Admin/PaymentController.php](../app/Http/Controllers/Admin/PaymentController.php) memeriksa status pembayaran dan bukti transfer, tetapi belum memeriksa persetujuan penawaran custom. | Gunakan aturan kelayakan pembayaran custom yang sama di sisi admin. |

Jumlah produk dan layanan katalog tidak sama dengan jumlah contoh pelatihan. Harga katalog bisa menjadi referensi tarif atau komponen, tetapi belum merupakan pasangan spesifikasi custom dan harga akhir transaksi.

### Batas pemeriksaan

Analisis dilakukan dengan membaca source, migration, seeder, dan agregat file SQLite lokal. Aplikasi tidak dijalankan di browser, dan database aktif deployment tidak diperiksa. Keberadaan tabel pada migration tidak otomatis membuktikan semua environment sudah menjalankan migration tersebut.

PHP CLI tersedia. Perintah Composer tidak ditemukan melalui PATH saat pemeriksaan. Driver SQLite dimuat hanya untuk proses PHP pembacaan agregat, tanpa mengubah konfigurasi PHP. Instalasi dependency dan bootstrap Laravel Boost tidak dijalankan karena pekerjaan ini hanya menghasilkan dokumen, tanpa perubahan aplikasi.

## 3. Bentuk fitur untuk customer

### Alur yang diusulkan

1. Customer membuka menu Custom Request yang sudah tersedia.
2. Customer mengisi kendaraan, jenis kebutuhan, dan spesifikasi terstruktur yang relevan.
3. Customer menekan **Hitung Estimasi Harga**. Endpoint ini tidak membuat pesanan maupun pembayaran.
4. Laravel memvalidasi input, kemudian memakai model yang aktif atau tarif fallback yang disetujui bengkel.
5. Halaman menampilkan kisaran biaya, metode estimasi, dan keterangan batas penggunaan.
6. Jika input berubah, hasil lama ditandai kedaluwarsa dan perlu dihitung ulang.
7. Customer tetap dapat mengirim request ketika layanan ML tidak tersedia.
8. Request tersimpan dengan snapshot spesifikasi dan estimasi yang sesuai; admin meninjau kebutuhan dan menyiapkan penawaran resmi.

Contoh isi panel berikut **hanya ilustrasi tampilan, bukan harga pasar atau hasil model**:

> Estimasi biaya: Rp4.500.000–Rp6.000.000  
> Perkiraan berdasarkan spesifikasi yang Anda isi. Harga akhir ditentukan setelah pemeriksaan dan persetujuan penawaran.

Jika data atau spesifikasi tidak didukung, tampilkan: **“Spesifikasi ini memerlukan konsultasi. Silakan kirim permintaan agar admin dapat meninjau kebutuhan Anda.”** Jangan menampilkan angka yang dibuat-buat.

### Cakupan versi pertama

- Mulai dari satu jenis custom dengan data nyata paling lengkap. `soundproofing` dapat menjadi kandidat jika luas area, bahan, lapisan, dan harga historis tersedia; pemilihan akhir mengikuti audit data.
- Input terstruktur menjadi sumber utama prediksi.
- Foto tetap membantu peninjauan admin. Analisis foto otomatis ditunda.
- Deskripsi bebas tetap disimpan, tetapi pemrosesan bahasa alami menjadi eksperimen tahap lanjut.
- `budget_range` dipakai untuk kebutuhan konsultasi atau rekomendasi paket, dan dikeluarkan dari model harga awal agar estimasi tidak sekadar mengikuti kemampuan bayar customer.
- Harga resmi tetap melalui penawaran dan persetujuan customer.

## 4. Data yang dibutuhkan

### Target prediksi

Target awal adalah **harga jual final untuk lingkup pekerjaan yang disepakati, dalam rupiah, setelah diskon dan tanpa ongkir**. Tentukan bersama bengkel apakah pajak masuk harga tersebut, lalu gunakan definisi yang sama pada semua data.

Gunakan kolom baru `final_custom_price` yang diverifikasi admin sebagai label, dengan catatan lingkup pekerjaan dan waktunya. `orders.total` tidak langsung dianggap label pelatihan karena pada request baru nilainya `0`, serta belum membedakan penawaran, revisi, dan pekerjaan tambahan.

Jika lingkup pekerjaan berubah setelah estimasi, simpan revisi spesifikasi. Harga final untuk pekerjaan yang bertambah tidak boleh dipasangkan dengan spesifikasi awal yang lebih kecil tanpa penyesuaian. Untuk model tahap pertama, keluarkan transaksi dengan perubahan lingkup yang tidak dapat direkonstruksi.

### Fitur masukan

| Fitur | Ketersediaan sekarang | Rencana |
| --- | --- | --- |
| Merek, model, tahun, jenis kendaraan | Ada | Normalisasi penulisan dan tangani tahun kosong. |
| Jenis custom | Ada | Gunakan kode kategori yang konsisten. |
| Deskripsi kebutuhan | Ada, teks bebas | Konteks admin; eksperimen NLP setelah baseline stabil. |
| Rentang anggaran | Ada | Tidak dimasukkan dalam model harga awal. |
| Komponen sudah dimiliki customer | Baru disebut di placeholder deskripsi | Jadikan pilihan terstruktur agar biaya pemasangan dapat dibedakan dari pengadaan perangkat. |
| Jumlah speaker/subwoofer, penggunaan amplifier/DSP/head unit | Belum terstruktur | Tambahkan khusus kategori audio. |
| Kelas atau merek perangkat/material | Belum terstruktur | Gunakan pilihan yang dipahami customer dan tarif/snapshot saat transaksi. |
| Area dan jumlah lapisan peredam | Belum terstruktur | Tambahkan khusus soundproofing. |
| Kebutuhan box/panel/fabrikasi | Belum terstruktur | Tambahkan pilihan yang dapat dijawab saat request. |
| Tanggal request dan versi tarif | Tanggal ada; versi tarif belum ada | Simpan untuk menelusuri perubahan harga dari waktu ke waktu. |

Jam kerja aktual, material aktual setelah pembongkaran, status pembayaran, dan harga final adalah informasi setelah pekerjaan. Jangan menjadikannya input model estimasi awal. Jika tingkat kesulitan baru dapat dinilai teknisi, gunakan untuk model setelah survei yang terpisah.

Identitas customer, nomor WhatsApp, email, alamat, nomor polisi, dan foto tidak diperlukan untuk model tabular tahap pertama. Data yang dikirim ke layanan ML cukup berupa fitur estimasi.

### Sumber dan kesiapan dataset

1. Audit transaksi custom dari nota atau pembukuan bengkel yang penggunaannya diizinkan.
2. Cocokkan setiap harga dengan spesifikasi dan lingkup pekerjaan yang benar.
3. Catat sumber, tanggal, satuan, kelengkapan fitur, dan verifikasi admin.
4. Pisahkan data riil, data hasil rekonstruksi, dan data sintetis. Data sintetis boleh menguji alur teknis, tetapi tidak menjadi bukti akurasi transaksi nyata.
5. Bersihkan duplikasi, transaksi batal, harga placeholder nol, serta kesalahan satuan. Harga tinggi yang sah tidak dibuang hanya karena tampak ekstrem.
6. Mulai eksperimen terbatas setelah tersedia variasi transaksi yang cukup pada kategori pilihan. Sebagai anggaran pengumpulan awal, 100–300 transaksi bersih dapat menjadi titik mulai evaluasi, **bukan ambang yang menjamin model layak**. Kecukupan diputuskan dari cakupan kategori, kurva pembelajaran, dan hasil uji.

Data transaksi layanan harga tetap dapat menjadi referensi baseline, tetapi jangan dicampurkan sebagai label custom tanpa kesesuaian fitur dan definisi harga.

## 5. Pendekatan machine learning

### Perbandingan yang perlu dilakukan

| Pendekatan | Fungsi dalam rencana | Pertimbangan |
| --- | --- | --- |
| Tarif/rincian biaya yang disetujui bengkel | Estimator awal ketika histori belum tersedia | Harus memiliki sumber tarif; bukan model ML. |
| Median harga transaksi per kategori | Baseline statistik | Hitung dari data training saja dan tangani kategori dengan contoh sedikit. |
| Regresi linear dengan regularisasi | Model pembanding | Berguna untuk menilai apakah model lebih kompleks diperlukan. |
| Random Forest Regressor | Kandidat model tabular awal | Kemampuan prediksinya harus dibuktikan melalui evaluasi data bengkel. |
| Model boosting | Eksperimen lanjutan | Dipertimbangkan jika memberi perbaikan yang terukur. |
| LLM untuk ekstraksi spesifikasi | Pengembangan lanjutan | Hasil ekstraksi harus dikonfirmasi customer; angka harga tetap berasal dari estimator tervalidasi. |

Random Forest merupakan kandidat regresi yang tersedia di [dokumentasi resmi scikit-learn](https://scikit-learn.org/stable/modules/generated/sklearn.ensemble.RandomForestRegressor.html). Pemilihannya untuk project ini merupakan usulan yang perlu diuji, bukan kesimpulan bahwa model tersebut pasti paling akurat.

### Pelatihan dan evaluasi

1. Pisahkan data menurut waktu transaksi: periode lama untuk training, periode berikutnya untuk validasi/kalibrasi, dan periode terbaru untuk pengujian akhir. Jika dataset kecil, sesuaikan pembagian dengan tetap menyisakan evaluasi yang bermakna.
2. Pastikan revisi dari pesanan yang sama tidak tersebar di beberapa pembagian data.
3. Fit normalisasi, imputasi, encoding kategori, dan pemilihan fitur hanya pada training. Simpan preprocessing bersama model melalui pipeline; prinsip ini mengikuti [panduan pencegahan data leakage scikit-learn](https://scikit-learn.org/stable/common_pitfalls.html).
4. Bandingkan kandidat pada dataset yang sama. Gunakan MAE dalam rupiah sebagai ukuran utama, ditambah median absolute error, WAPE pada agregat bernilai positif, serta metrik per jenis custom dan kelompok harga.
5. Laporkan ukuran sampel dan kegagalan per kelompok. Jangan mengklaim “akurasi 90%” tanpa definisi ukuran yang jelas.
6. Bentuk interval estimasi menggunakan residual data kalibrasi atau metode interval yang sesuai. Ukur coverage dan lebar interval pada test set. Jangan menyebut rentang persentase buatan sebagai confidence model.
7. Sebelum rilis, bengkel menetapkan toleransi kesalahan rupiah yang dapat diterima per kategori. Model dipakai jika mengungguli baseline secara berarti dan memenuhi toleransi tersebut pada data uji terpisah.

Kategori langka, kombinasi kendaraan yang jauh dari data training, atau interval yang terlalu lebar diarahkan ke konsultasi. Untuk versi awal, lebih baik membatasi cakupan kategori daripada mengeluarkan angka untuk semua permintaan.

## 6. Arsitektur integrasi yang diusulkan

```mermaid
flowchart LR
    A[Form Custom Request] --> B[Laravel: validasi dan otorisasi]
    B --> C[PricePredictionService]
    C --> D[API internal Python: model dan preprocessing]
    D --> C
    C --> E[Hasil estimasi dan snapshot di database]
    E --> A
    E --> F[Detail pesanan customer dan admin]
    G[Harga final terverifikasi] --> H[Ekspor dataset dan training offline]
    H --> D
```

**Usulan:** Laravel tetap menangani akun, pesanan, otorisasi, dan penyimpanan. Python menangani training serta inference, misalnya melalui FastAPI. FastAPI mendukung model request body dan validasinya; lihat [dokumentasi request body](https://fastapi.tiangolo.com/tutorial/body/). Pemisahan layanan ini adalah keputusan arsitektur untuk project, bukan kewajiban penggunaan ML.

Browser hanya menghubungi Laravel. Layanan Python memakai alamat tetap dari konfigurasi server dan autentikasi internal; secret tidak dikirim ke browser. Pilih versi Python dan dependency yang kompatibel saat implementasi lalu kunci versinya.

Model dimuat saat layanan mulai, bukan dilatih ulang untuk setiap permintaan. Training dijalankan offline melalui dataset yang telah diverifikasi. Jalankan layanan Python sebagai proses terkelola yang terpisah dari proses request PHP; jika hosting hanya mendukung PHP, diperlukan server inference tambahan atau keputusan ulang mekanisme deployment.

Gunakan timeout singkat, misalnya 3 detik sebagai titik awal pengujian. Bila layanan gagal, lanjutkan pengiriman request dan tampilkan estimasi belum tersedia. Tarif fallback hanya boleh digunakan jika benar-benar tersedia dan disetujui bengkel. Sediakan konfigurasi untuk menonaktifkan ML dan kembali ke versi model sebelumnya.

## 7. Rencana perubahan database

Nama tabel dan kolom di bawah adalah **usulan baru**.

### A. Spesifikasi di `custom_order_details`

Tambahkan `specifications` JSON dan `specification_schema_version`. Validasi kunci dan tipe per kategori; JSON bukan tempat menerima input bebas tanpa batas. Pertahankan field kendaraan yang sudah tersedia. Jika nantinya perlu pelaporan komponen rinci, pindahkan rincian tersebut ke tabel relasional.

### B. Tabel `custom_price_predictions`

| Kolom/kelompok | Kegunaan |
| --- | --- |
| `id`, `user_id`, `order_id` nullable | Estimasi dapat dibuat sebelum order, lalu ditautkan ketika submit. |
| `input_snapshot`, `input_hash`, `feature_schema_version` | Menjaga kesesuaian hasil dengan spesifikasi yang dihitung. |
| `predicted_price`, `lower_price`, `upper_price` nullable | Nilai estimasi; null ketika unavailable, bukan placeholder Rp0. |
| `currency`, `method` | Rupiah dan sumber hasil: `ml`, `rule_based`, atau `unavailable`. |
| `model_version`, `tariff_version` nullable | Menelusuri versi estimator sesuai metode. |
| `outcome_reason`, `created_at`, `expires_at` | Menjelaskan cakupan, kegagalan terkontrol, dan masa berlaku. |

Simpan uang sebagai decimal yang konsisten dengan skema aplikasi atau integer rupiah sesuai keputusan implementasi. Pastikan nilai terbatas, tidak negatif, serta `lower_price <= predicted_price <= upper_price` jika ketiganya tersedia.

### C. Tabel `custom_order_quotes`

Simpan `order_id`, `revision`, snapshot lingkup pekerjaan, rincian biaya, diskon/pajak yang berlaku, total, status penawaran (`draft`, `sent`, `accepted`, `rejected`, `superseded`), `created_by`, serta waktu kirim dan persetujuan. Status penawaran dipisahkan dari `orders.status` yang mengatur progres pesanan.

Customer harus menyetujui revisi yang masih aktif. Setelah persetujuan, Laravel menulis total resmi ke order dan menyinkronkan nominal payment bila payment sudah ada dan belum dibayar. Jalankan dengan transaksi database serta penguncian record untuk mencegah persetujuan revisi lama atau perubahan nominal saat pembayaran berlangsung. Revisi tagihan yang sudah dibayar memerlukan alur penyesuaian tersendiri.

### D. Label harga final

Tambahkan `final_custom_price`, `price_finalized_at`, `price_finalized_by`, dan referensi revisi lingkup yang sesuai pada detail custom. Admin memfinalisasi label setelah pekerjaan selesai dan rekonsiliasi biaya. Harga penawaran awal dan hasil prediksi tidak otomatis dijadikan label.

Ekspor training hanya memasukkan custom yang selesai, harga final positif terverifikasi, spesifikasi lengkap sesuai lingkup, dan sumber data yang diketahui. ID internal dapat dipakai untuk deduplikasi saat ekspor, tetapi tidak menjadi fitur model.

## 8. Endpoint dan kontrak estimasi

### Endpoint Laravel yang diusulkan

| Method dan URL | Fungsi | Akses |
| --- | --- | --- |
| `POST /custom-request/predict-price` | Menghitung estimasi tanpa membuat order | `auth`, `role:pembeli`, CSRF, rate limit |
| `POST /admin/orders/{order}/quotes` | Membuat revisi penawaran custom | Admin |
| `POST /orders/{order}/quotes/{quote}/accept` | Menyetujui penawaran aktif | Pemilik order |
| `PATCH /admin/orders/{order}/final-price` | Memverifikasi harga akhir untuk dataset | Admin |

Gunakan route key order yang berlaku saat ini, yaitu `order_number`. Batasi quote ke order pada URL dan cek kepemilikan di server. URL di atas belum tersedia di project.

Contoh request estimasi untuk kategori audio; dukungan kategori mengikuti cakupan model aktif:

```json
{
  "vehicle_brand": "Toyota",
  "vehicle_model": "Avanza",
  "vehicle_year": 2020,
  "vehicle_type": "mobil_pribadi",
  "custom_type": "upgrade_audio",
  "specifications": {
    "speaker_count": 4,
    "subwoofer_count": 1,
    "uses_amplifier": true,
    "uses_dsp": false,
    "component_tier": "mid",
    "customer_supplies_components": false,
    "requires_custom_box": true
  }
}
```

Contoh response **ilustratif**, bukan keluaran model terlatih:

```json
{
  "status": "ok",
  "method": "ml",
  "prediction_id": "opaque-server-id",
  "currency": "IDR",
  "predicted_price": 5200000,
  "lower_price": 4500000,
  "upper_price": 6000000,
  "model_version": "custom-price-v1",
  "requires_admin_review": true
}
```

Ketika ML dan fallback tidak dapat menghitung, kembalikan `status: unavailable`, nilai harga null, dan pesan konsultasi. Input tidak valid tetap menghasilkan validasi HTTP 422. Batas permintaan menggunakan respons 429. Frontend perlu menangani login kedaluwarsa, timeout, dan error server.

Saat submit order, browser cukup mengirim `prediction_id`; Laravel mengambil hasil tersimpan, memeriksa pemilik, masa berlaku, dan kesamaan hash spesifikasi. Jangan mempercayai angka estimasi dari hidden input. Jika hasil sudah kedaluwarsa atau input berubah, request tetap dapat disimpan tanpa estimasi yang ditautkan, disertai penjelasan ke customer.

## 9. Peta file implementasi

| File/folder | Perubahan yang direncanakan |
| --- | --- |
| `routes/web.php` | Route estimasi, penawaran, persetujuan, dan finalisasi harga dengan middleware sesuai. |
| `resources/views/custom-requests/create.blade.php` | Input spesifikasi per kategori, tombol estimasi, panel hasil, loading, error, dan penanda hasil kedaluwarsa. |
| `app/Http/Controllers/CustomRequestController.php` | Simpan spesifikasi dan tautkan estimasi yang diverifikasi server ketika order dibuat. |
| `app/Http/Controllers/CustomPricePredictionController.php` (baru) | Menerima request estimasi dan mengembalikan JSON. |
| `app/Http/Requests/PredictCustomPriceRequest.php` (baru) | Validasi field dan batas spesifikasi. Gunakan aturan bersama dengan submit order. |
| `app/Services/PricePredictionService.php` (baru) | Normalisasi input, panggilan inference, validasi response, timeout, fallback, dan versi estimator. |
| Model dan migration baru | Penyimpanan prediksi, penawaran, spesifikasi, serta finalisasi harga. |
| Controller penawaran admin/customer (baru) | Revisi, otorisasi, persetujuan, dan sinkronisasi nominal transaksi. |
| `app/Models/Order.php` | Aturan penawaran aktif dan kelayakan pembayaran custom; estimasi tidak dianggap harga final. |
| `app/Http/Controllers/PaymentController.php` dan `Admin/PaymentController.php` | Tolak pembuatan/perubahan/persetujuan payment custom tanpa penawaran aktif yang disetujui dan nominal resmi valid. |
| `app/Http/Controllers/Admin/OrderController.php` | Batasi perpindahan status custom; status `paid` mengikuti payment terverifikasi. |
| `resources/views/orders/show.blade.php` dan `admin/orders/show.blade.php` | Estimasi, penawaran resmi, revisi aktif, serta aksi sesuai hak akses. |
| Dashboard customer dan daftar pesanan | Tampilkan ringkasan custom secara konsisten. Hitungan belum dibayar perlu membedakan request yang masih menunggu penawaran. |
| `config/services.php` dan `.env.example` | URL layanan ML, token placeholder, timeout, dan feature flag tanpa secret nyata. |
| `app/Console/Commands/ExportCustomPriceDataset.php` (baru) | Ekspor data terverifikasi secara terkontrol tanpa identitas customer. |
| `ml/` (baru) | Schema fitur, persiapan data, training, evaluasi, inference API, dependency terkunci, dan petunjuk menjalankan. |
| `tests/Feature/CustomPricePredictionTest.php` dan tes penawaran/pembayaran | Uji perilaku integrasi dan aturan nominal/otorisasi. |

Jangan memasukkan dataset transaksi beridentitas, token, maupun artefak model besar ke Git. Simpan artefak model pada penyimpanan terkontrol dengan versi, checksum, dan metadata evaluasi. Muat hanya artefak dari pipeline yang dipercaya.

## 10. Tahapan pengerjaan

Urutan berikut merupakan perkiraan kerja pengembangan satu orang dengan pemahaman Laravel/Python. Waktu pengumpulan transaksi nyata terpisah dan dapat menjadi bagian terlama.

| Tahap | Pekerjaan | Hasil dan syarat lanjut | Perkiraan |
| --- | --- | --- | --- |
| 1. Audit dan definisi | Tentukan kategori awal, arti harga, fitur saat request, sumber transaksi, hosting, dan toleransi error bersama bengkel. | Kamus data, scope, dan kriteria penerimaan disepakati. | 1–2 hari |
| 2. Pencatatan transaksi | Implementasikan spesifikasi, penawaran, persetujuan, harga final, dan pemeriksaan pembayaran. | Transaksi custom dapat menghasilkan label harga yang dapat ditelusuri. | 3–5 hari |
| 3. Dataset dan baseline | Impor histori yang valid, bersihkan data, pisahkan waktu, susun baseline tarif/median. | Laporan kualitas dan cakupan data; jika data belum cukup, tetap di tahap pengumpulan. | 2–4 hari setelah data tersedia |
| 4. Eksperimen ML | Latih model pembanding, ukur error, kalibrasi interval, tentukan kategori yang didukung. | Model memenuhi kriteria pada data uji yang belum dipakai memilih model. | 2–4 hari |
| 5. Integrasi customer | Layanan inference, endpoint Laravel, panel estimasi, snapshot, timeout, dan fallback. | Customer dapat meminta estimasi dan mengirim request walaupun ML gagal. | 2–3 hari |
| 6. Validasi dan rilis terbatas | Tes integrasi, cek tampilan, jalankan estimasi untuk admin dahulu, tinjau kesalahan, lalu aktifkan untuk kategori yang lolos. | Rilis terbatas dengan pemantauan dan rollback tersedia. | 2–3 hari |

Perkiraan total pengembangan: **12–21 hari kerja setelah prasyarat data dan lingkungan terpenuhi**. Ini bukan janji jadwal. Jika belum ada histori, tahap pencatatan dan fallback dapat dirilis lebih dahulu; model ML menunggu bukti kualitas data.

## 11. Pengujian dan kriteria selesai

### Perilaku aplikasi

- Pengguna tanpa login tidak dapat meminta estimasi; akses prediksi/quote customer lain ditolak.
- Field kendaraan serta spesifikasi divalidasi konsisten antara estimasi dan submit.
- Manipulasi harga, `prediction_id`, revisi penawaran, serta hash input tidak dapat mengubah total resmi.
- Input berubah atau hasil kedaluwarsa tidak menampilkan hasil lama sebagai estimasi terkini.
- Endpoint prediksi tidak membuat order atau payment.
- Layanan ML mati, lambat, atau mengembalikan harga tidak valid tidak menggagalkan pengiriman Custom Request.
- Akses langsung ke endpoint pembayaran custom sebelum penawaran disetujui ditolak sebelum record payment dibuat, termasuk pemilihan metode dan upload bukti.
- Persetujuan admin terhadap pembayaran tetap memeriksa kelayakan order dan kesesuaian nominal.
- Persetujuan quote ganda atau revisi lama tidak menimpa penawaran aktif; perubahan quote tidak diam-diam mengubah pembayaran yang sudah berjalan/lunas.
- Alur layanan harga tetap, checkout, nota, dan pembayaran existing tetap berjalan sesuai hasil pengujian regresi.
- Tampilan mobile memisahkan kisaran estimasi, anggaran customer, dan tagihan final dengan jelas.

Gunakan mock HTTP untuk pengujian Laravel agar tidak bergantung pada layanan ML hidup. Lakukan satu pemeriksaan integrasi nyata saat layanan tersedia. Tes ML menguji schema, transformasi, batas keluaran, serta evaluasi dataset terpisah.

### Kualitas model dan operasi

- Laporan memuat sumber/jumlah data, periode pembagian, kategori yang dicakup, hasil baseline, MAE rupiah, error per kelompok, serta coverage/lebar interval.
- Model memenuhi toleransi yang disepakati bengkel; kategori yang gagal tetap diarahkan ke konsultasi.
- Versi model dan schema tersimpan pada setiap estimasi.
- Pantau waktu respons, error layanan, proporsi fallback, dan selisih estimasi terhadap harga final pada **lingkup yang sama**.
- Tinjau ulang model setelah tersedia data baru atau tarif berubah. Jangan mengganti model aktif secara otomatis sebelum evaluasi.
- Model sebelumnya dapat dipulihkan, dan ML dapat dinonaktifkan tanpa menghentikan Custom Request.

## 12. Keputusan yang perlu ditetapkan sebelum implementasi

1. Apakah histori transaksi custom ada di nota, Excel, atau database selain file SQLite lokal?
2. Jenis custom mana yang memiliki data paling lengkap dan paling sering dipesan?
3. Apakah estimasi mencakup perangkat, bahan, jasa, diskon, dan pajak sesuai definisi harga yang disepakati?
4. Spesifikasi apa yang benar-benar bisa dijawab customer sebelum survei teknisi?
5. Berapa toleransi kesalahan harga dan lebar kisaran yang masih berguna bagi customer?
6. Apakah hosting mendukung layanan Python yang selalu aktif?

Keputusan tersebut diperlukan ketika mengerjakan fitur, tetapi tidak menghalangi penyusunan rencana ini.

## 13. Rekomendasi untuk kondisi project sekarang

**Prioritas pertama adalah pencatatan penawaran dan harga final custom beserta spesifikasi terstruktur.** Langkah ini menutup celah alur yang ditemukan dan membangun dataset untuk ML. Setelah tersedia histori yang layak, uji baseline serta model regresi, lalu hubungkan model yang lolos ke halaman Custom Request.

Fitur yang ditawarkan ke customer adalah estimasi biaya awal. Estimasi harus dapat ditelusuri ke input dan versi estimator, sedangkan tagihan resmi tetap berasal dari penawaran yang disetujui.
