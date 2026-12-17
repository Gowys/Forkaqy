# Forkaqy

Forkaqy adalah katalog sepatu kulit, produk perawatan kulit, dan aksesori. Pengunjung dapat membandingkan harga dan membuka tautan pembelian di Shopee, Tokopedia, atau TikTok Shop. Admin mengatur isi katalog, tampilan beranda, FAQ, dan informasi kontak dari satu panel.

[Alur pengunjung](#alur-pengunjung) · [Tampilan ponsel](#tampilan-ponsel) · [Alur admin](#alur-admin) · [Struktur folder](#struktur-folder) · [Catatan teknis](#catatan-teknis)

> Tangkapan layar diambil dari aplikasi yang berjalan di lingkungan lokal dengan foto dan banner bawaan repositori. Nama produk, harga, akun, kontak, dan statistik merupakan contoh. Database demo dilengkapi secara terpisah agar halaman bisa ditampilkan. Lihat [catatan teknis](#catatan-teknis) untuk batasan instalasi dan fitur.

## Alur pengunjung

**Beranda → Kategori → Detail produk → Marketplace**

Pengunjung dapat menjelajah tanpa akun. Seluruh bagian utama berada di `/landing`. [Lihat satu tangkapan layar halaman lengkap](docs/screenshots/user/halaman-penuh.jpg).

### 1. Masuk ke situs

Alamat `/` mengarahkan pengunjung ke `/splash`. Tunggu sekitar tiga detik, klik halaman, atau tekan **Enter** maupun **Spasi** untuk masuk ke beranda.

![Layar pembuka Forkaqy dengan logo dan indikator pemuatan](docs/screenshots/user/01-splash.jpg)

### 2. Jelajahi beranda

Gunakan panah di sisi banner untuk berpindah slide. Pada contoh ini, tombol **Explore Products** membuka bagian katalog. Admin dapat mengubah teks dan tujuan tombol dari menu **Landing Page**.

![Beranda dengan banner Classic Leather Shoes dan tombol Explore Products](docs/screenshots/user/02-beranda.jpg)

### 3. Kenali Forkaqy

Pilih **About** pada bilah navigasi untuk melihat profil merek. Logo, judul, dan paragraf di bagian ini berasal dari menu **About** di panel admin.

![Profil Forkaqy dan logo pada bagian About](docs/screenshots/user/03-tentang.jpg)

### 4. Temukan produk

Pilih **Products** untuk menuju `#explore-products`. Tampilan **All Categories** memuat foto, nama, dan harga. Jika jumlah produk lebih dari 18, gunakan **SHOW MORE** untuk menampilkan sisanya.

![Katalog semua kategori dengan daftar kategori di kiri dan kartu produk di kanan](docs/screenshots/user/04-katalog.jpg)

Pilih kategori, lalu ubah **Sort by Price**. Contoh berikut memperlihatkan **Leather Care** dengan urutan **Lowest Price**. Pilih **All Categories** untuk kembali ke daftar lengkap.

![Leather Wax dan Wonder Balsam diurutkan dari harga terendah](docs/screenshots/user/05-filter.jpg)

### 5. Buka detail dan pilih marketplace

Klik foto produk untuk membaca deskripsi, kategori, dan harga. Tombol marketplace muncul sesuai tautan yang diisi admin untuk produk tersebut. Pembelian dilanjutkan di marketplace. Tutup detail dengan **×** atau **Esc** untuk kembali ke katalog.

![Detail Classic Derby dengan pilihan Shopee, Tokopedia, dan TikTok](docs/screenshots/user/06-detail.jpg)

### 6. Lihat produk unggulan dan layanan

Bagian **Must Have Item** memuat hingga enam produk pilihan admin. Gunakan panah di bawah kartu untuk menggeser daftar, lalu pilih produk untuk melihat detailnya.

![Deretan produk unggulan dan tombol geser](docs/screenshots/user/07-unggulan.jpg)

Di bawahnya, pengunjung dapat membaca ringkasan metode pembayaran, kebijakan pengembalian, dan dukungan pelanggan.

![Ringkasan pembayaran, pengembalian, dan dukungan pelanggan](docs/screenshots/user/08-keunggulan.jpg)

### 7. Baca FAQ dan ajukan pertanyaan

Pilih **FAQ**, lalu klik pertanyaan untuk membuka atau menutup jawaban.

![FAQ terbuka dengan jawaban tentang lokasi pembelian](docs/screenshots/user/09-faq.jpg)

Pada **Ask a Question**, isi pertanyaan dan alamat email. Saat ini **Submit Question** mengarahkan pengunjung yang belum masuk ke halaman login karena rutenya masih berada dalam grup admin. Gambar berikut menunjukkan formulir sebelum dikirim.

![Formulir pertanyaan tentang ukuran sepatu dengan alamat email contoh](docs/screenshots/user/10-pertanyaan.jpg)

### 8. Hubungi Forkaqy

Buka **Contact** untuk melihat email, telepon, dan jam layanan. Jika tautannya tersedia, pengunjung dapat bergabung ke grup WhatsApp atau membuka toko resmi. Gunakan **Quick Links** di bagian bawah untuk kembali ke bagian lain.

![Kontak, tombol grup WhatsApp, tautan toko, dan navigasi footer](docs/screenshots/user/11-kontak.jpg)

## Tampilan ponsel

Pada lebar 390 piksel, ketuk ikon menu di kanan atas, pilih **Products**, lalu ketuk foto untuk melihat detail.

| Beranda | Menu | Katalog | Detail produk |
| --- | --- | --- | --- |
| ![Banner di ponsel](docs/screenshots/mobile/01-beranda.jpg) | ![Menu navigasi terbuka](docs/screenshots/mobile/02-menu.jpg) | ![Katalog satu kolom](docs/screenshots/mobile/03-katalog.jpg) | ![Detail dan tombol marketplace](docs/screenshots/mobile/04-detail.jpg) |

[Kembali ke atas](#forkaqy)

## Alur admin

**Login → Dashboard → Konten → Katalog → FAQ → Kontak → Akun**

| Ingin mengubah | Menu admin | Hasil di halaman publik |
| --- | --- | --- |
| Logo navigasi | [Logo Setting](#logo-dan-banner) | Logo di kiri atas |
| Banner dan tombol | [Landing Page](#logo-dan-banner) | Slide pada beranda |
| Profil merek | [About](#profil-merek) | Teks dan logo di bagian About |
| Kategori, foto, harga, dan tautan pembelian | [Category](#kategori-dan-produk) | Katalog dan detail produk |
| Produk pilihan | [Must Have Item](#produk-unggulan) | Deretan kartu unggulan |
| Pertanyaan dan jawaban | [FAQ](#pengelolaan-faq) | Daftar pertanyaan yang dipublikasikan |
| Email, telepon, dan tautan toko | [Contact Us](#informasi-kontak) | Bagian Contact Us |

### Masuk ke panel

Buka `/admin/login`, masukkan email dan kata sandi akun admin, lalu pilih **Login**. Alamat pada gambar adalah contoh.

![Formulir login admin dengan kolom kata sandi kosong](docs/screenshots/admin/01-login.jpg)

### Dashboard dan riwayat

Setelah masuk, `/admin` menampilkan statistik 30 hari terakhir, tautan dan produk teratas, serta riwayat laporan. Kartu **Page View** saat ini menghitung klik navigasi. Angka pada gambar berasal dari data simulasi.

![Dashboard Forkaqy dengan kartu statistik, tabel peringkat, dan riwayat laporan](docs/screenshots/admin/02-dashboard.jpg)

Untuk menyimpan laporan, tentukan **Date Range** di **Analytics Actions**, lalu klik **Save Snapshot**. Periksa entri baru di **Historical Snapshots**. **Delete** pada baris riwayat menghapus laporan tersebut. **Reset Data** menghapus catatan kunjungan, klik tautan, dan klik WhatsApp pada periode yang dipilih.

![Dua laporan tersimpan di Historical Snapshots setelah Save Snapshot](docs/screenshots/admin/02b-riwayat.jpg)

### Logo dan banner

Di **Logo Setting** (`/admin/navigation`), periksa **Current Logo**, pilih berkas PNG atau JPEG hingga 2 MB, lalu klik **Save Changes**.

![Logo navigasi yang digunakan dan kolom unggah logo baru](docs/screenshots/admin/03-logo.jpg)

Di **Landing Page** (`/admin/landing-page`), cari slide berdasarkan pratinjau atau judul. Klik ikon pensil pada baris yang ingin diubah.

![Tiga banner pada daftar Carousel Slides](docs/screenshots/admin/04-carousel.jpg)

Pada **Edit Carousel Slide**, ubah gambar, judul, deskripsi, atau tombol. Isi **Button Link** dengan `#explore-products` bila tombol perlu menuju katalog. Klik **Save Changes** dan buka beranda untuk memeriksa hasilnya.

![Formulir edit slide dengan judul Classic Leather Shoes dan tujuan tombol](docs/screenshots/admin/05-edit-slide.jpg)

### Profil merek

Buka **About** (`/admin/about`). Isi judul, paragraf pembuka, dan dua paragraf tambahan. Gambar di bagian ini dapat diubah terpisah dari logo navigasi. Pilih **Save Changes**.

![Formulir About Content dengan gambar, judul, dan tiga paragraf](docs/screenshots/admin/06-tentang.jpg)

### Kategori dan produk

Menu **Category** (`/admin/category`) menempatkan kategori di bagian atas dan produk di bawahnya. Buat kategori terlebih dahulu agar tersedia saat mengisi formulir produk.

![Halaman Category dan Product Management dengan kedua tabel](docs/screenshots/admin/07-katalog.jpg)

> **Periksa daftar setelah menyimpan.** Controller kategori dan produk mengarahkan pengguna ke nama rute `admin.products` yang belum terdaftar. Perubahan bisa tersimpan meskipun responsnya 500. Buka kembali `/admin/category` sebelum mencoba lagi agar data tidak terduplikasi.

**Tambah kategori.** Pilih **Add Category**, isi nama, tambahkan gambar jika perlu, lalu pilih **Save Category**.

![Formulir pembuatan kategori Shoe Care Kits](docs/screenshots/admin/08-tambah-kategori.jpg)

**Ubah kategori.** Klik ikon pensil pada baris kategori. Sesuaikan nama atau gambar dan pilih **Update Category**.

![Formulir edit kategori Footwear](docs/screenshots/admin/09-edit-kategori.jpg)

**Tambah produk.** Pilih **Add Product**. Foto, nama, kategori, dan harga wajib diisi. Gunakan angka tanpa pemisah ribuan untuk harga, misalnya `35000`. Tambahkan deskripsi dan URL marketplace yang tersedia, lalu pilih **Save Product**.

![Formulir produk Classic Laces dengan kategori Accessories, harga, dan tautan toko](docs/screenshots/admin/10-tambah-produk.jpg)

**Ubah produk.** Klik ikon pensil, perbarui data yang diperlukan, lalu pilih **Update Product**. Foto lama tetap digunakan bila tidak memilih berkas baru.

![Formulir edit produk dengan data dan tautan marketplace yang sudah tersimpan](docs/screenshots/admin/11-edit-produk.jpg)

**Hapus produk.** Klik ikon tempat sampah pada baris yang sesuai. Periksa kembali pilihan sebelum menekan **Delete**. Pilih **Cancel** untuk membatalkan.

![Dialog konfirmasi penghapusan dengan tombol Cancel dan Delete](docs/screenshots/admin/12-hapus-produk.jpg)

### Produk unggulan

Buka **Must Have Item** (`/admin/musthaveitem`). Pilih **Add** di tabel **All Products** untuk menandai produk sebagai **Featured**. **Remove** melepas penanda unggulan dan mempertahankan produk di katalog. Halaman publik mengambil maksimal enam produk.

![Tabel semua produk dan daftar Must Have Items dengan aksi Add dan Remove](docs/screenshots/admin/13-unggulan.jpg)

### Pengelolaan FAQ

Buka menu **FAQ**. Alamat yang terdaftar saat ini adalah `/admin/admin/faq`. Tab **Admin FAQs** menampilkan pertanyaan, jawaban, dan status publikasi.

![Daftar FAQ yang sudah diterbitkan oleh admin](docs/screenshots/admin/14-faq.jpg)

Pilih **Add FAQ**, isi pertanyaan dan jawaban, lalu pilih **Published** untuk menampilkannya atau **Draft** untuk menyimpannya sebagai draf. Klik **Save FAQ**.

![Formulir FAQ baru tentang lokasi aksesori perawatan sepatu](docs/screenshots/admin/15-tambah-faq.jpg)

Setelah tersimpan, periksa pesan berhasil dan baris baru. Pada contoh ini pertanyaan *Where can I find care accessories?* muncul di akhir daftar.

![Pesan berhasil dan pertanyaan baru berstatus Published](docs/screenshots/admin/17-publikasi.jpg)

Buka `/landing#faq` dan klik pertanyaan yang baru dibuat untuk memeriksa jawaban dari sisi pengunjung.

![Jawaban FAQ baru ditampilkan kepada pengunjung](docs/screenshots/admin/17b-faq-publik.jpg)

Tab **Guest Questions** memperlihatkan pertanyaan tamu dan email pengirim. Pertanyaan pada gambar dimasukkan sebagai data demo. Tombol jawab saat ini dinonaktifkan di template sehingga aksi yang tersedia hanya **Delete**.

![Tab Guest Questions dengan pertanyaan contoh tentang ukuran Classic Derby](docs/screenshots/admin/16-pertanyaan.jpg)

### Informasi kontak

Buka **Contact Us** (`/admin/contact-us`) untuk meninjau informasi layanan dan status tautan toko.

![Ringkasan alamat email, jam layanan, grup WhatsApp, dan marketplace](docs/screenshots/admin/18-kontak.jpg)

Klik **Edit Info**, lalu ubah email kontak, email pesanan, nomor telepon, jam layanan, alamat, atau URL. Pilih **Save Changes**. Tautan toko di sini berlaku untuk bagian kontak. Tautan pembelian setiap produk diatur melalui **Category**.

![Formulir penyuntingan kontak dan URL toko](docs/screenshots/admin/19-edit-kontak.jpg)

### Akun dan keluar

Klik nama admin di kanan atas untuk membuka pilihan **Change Password** dan **Logout**.

![Menu akun admin terbuka di sudut kanan atas](docs/screenshots/admin/21-akun.jpg)

Pilih **Change Password**, masukkan kata sandi saat ini dan kata sandi baru minimal delapan karakter, ulangi kata sandi baru, lalu klik **Update Password**.

![Formulir perubahan kata sandi dengan tiga kolom kosong](docs/screenshots/admin/20-kata-sandi.jpg)

Untuk mengakhiri sesi, pilih **Logout** dari menu akun, lalu konfirmasi **Logout**. Aplikasi mengarahkan admin kembali ke halaman login.

![Dialog konfirmasi keluar dari panel admin](docs/screenshots/admin/22-keluar.jpg)

![Halaman login kembali ditampilkan setelah sesi admin berakhir](docs/screenshots/admin/23-selesai.jpg)

[Kembali ke atas](#forkaqy)

## Struktur folder

Peta berikut menyoroti folder dan berkas yang paling sering dipakai saat mengubah tampilan, data, dan alur aplikasi.

```text
Forkaqy/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── HomeController.php       Data halaman publik
│   │   │   └── Admin/                   Login, konten, katalog, FAQ, statistik
│   │   └── Middleware/                  Pelacakan kunjungan dan pengalihan
│   ├── Models/                          Model Eloquent dan relasi data
│   └── Providers/                       Inisialisasi layanan dan logo bersama
├── bootstrap/
│   ├── app.php                          Routing dan middleware aplikasi
│   └── providers.php                    Daftar penyedia layanan
├── config/                              Autentikasi, database, sesi, penyimpanan
├── database/
│   ├── factories/                       Pembuatan data untuk pengujian
│   ├── migrations/                      Struktur dan perubahan tabel
│   └── seeders/                         Data awal admin dan kontak
├── docs/screenshots/
│   ├── user/                            Alur publik dan halaman lengkap
│   ├── mobile/                          Tampilan pengunjung di ponsel
│   └── admin/                           Alur panel dan hasil publikasi
├── public/
│   ├── images/                          Logo, banner, dan foto bawaan
│   └── index.php                        Titik masuk HTTP
├── resources/
│   ├── css/                             CSS sumber untuk Vite
│   ├── js/                              JavaScript sumber untuk Vite
│   └── views/
│       ├── splash.blade.php             Layar pembuka
│       ├── landing.blade.php            Halaman katalog dan interaksi pengunjung
│       ├── layouts/auth.blade.php       Tata letak autentikasi
│       └── admin/
│           ├── auth/                    Login dan pemulihan akun
│           ├── layouts/app.blade.php    Navigasi dan menu akun admin
│           └── dashboard-*.blade.php    Tampilan tiap modul admin
├── routes/
│   ├── web.php                          Rute publik, pelacakan, dan admin
│   └── console.php                      Perintah konsol
├── storage/
│   ├── app/public/                      Gambar yang diunggah dari panel
│   ├── framework/                       Cache, sesi, dan hasil kompilasi Blade
│   └── logs/                            Log aplikasi
├── tests/
│   ├── Feature/                         Pengujian respons aplikasi
│   └── Unit/                            Pengujian unit
├── .env.example                         Contoh konfigurasi lokal
├── artisan                              Antarmuka perintah Laravel
├── composer.json                        Dependensi PHP dan skrip Composer
├── composer.lock                        Versi dependensi PHP yang dikunci
├── package.json                         Dependensi frontend dan skrip npm
├── phpunit.xml                          Konfigurasi pengujian
├── vite.config.js                       Konfigurasi kompilasi aset
└── README.md                            Panduan ini
```

## Catatan teknis

Proyek menggunakan PHP 8.2+, Laravel 12, Blade, dan Eloquent. Template memuat Bootstrap 5, jQuery, dan beberapa pustaka antarmuka dari CDN. [Konfigurasi Vite](vite.config.js) juga menyiapkan Tailwind CSS 4. Sebagian besar gaya dan interaksi katalog berada langsung di [landing.blade.php](resources/views/landing.blade.php).

| Bagian | Lokasi kode |
| --- | --- |
| URL dan akses admin | [routes/web.php](routes/web.php) dan [config/auth.php](config/auth.php) |
| Data halaman publik | [HomeController](app/Http/Controllers/HomeController.php) dan [model Eloquent](app/Models) |
| Pengelolaan konten | [Controller admin](app/Http/Controllers/Admin) dan [template admin](resources/views/admin) |
| Statistik dan laporan | [AnalyticsController](app/Http/Controllers/Admin/AnalyticsController.php) |
| Struktur database | [Migrasi](database/migrations) dan [seeder](database/seeders) |

### Menjalankan salinan lokal

Pada instalasi yang sudah memiliki dependensi Composer, `.env` dengan `APP_KEY`, serta database yang sesuai dengan model, jalankan `php artisan serve` dari direktori proyek. Buka `/landing` atau `/admin/login` pada alamat server yang ditampilkan. Jika tautan `public/storage` belum ada, jalankan `php artisan storage:link` agar gambar unggahan dapat diakses.

**Instalasi dari database kosong masih terhambat.** Saat mengambil gambar, aplikasi dijalankan dengan SQLite terpisah dan data demo. Berikut perbedaan yang perlu diperhatikan bila menyiapkan lingkungan baru.

- [AppServiceProvider](app/Providers/AppServiceProvider.php) membaca `logo_settings` ketika aplikasi dimulai. Pada database kosong, tabel itu belum tersedia saat perintah Artisan dijalankan.
- [Migrasi FAQ](database/migrations/2025_05_17_192054_create_faqs_table.php) sudah membuat `order`. [Migrasi berikutnya](database/migrations/2025_05_17_200813_add_order_to_faqs_table.php) menambahkannya lagi.
- [Migrasi produk](database/migrations/2025_05_23_154900_create_products_table.php) hanya membuat ID dan penanda waktu. Atribut kategori, nama, harga, gambar, deskripsi, dan tautan marketplace yang dipakai [Product](app/Models/Product.php) perlu tersedia di database.
- [DatabaseSeeder](database/seeders/DatabaseSeeder.php) merujuk ke beberapa kelas model yang tidak tersedia. Halaman publik dan panel kontak juga memerlukan data di `contact_information`.

### Batasan statistik dan akun

- Permintaan publik ke `/track/page-view` dan `/track/product-view` belum memiliki rute yang sesuai. Pencatatan klik tautan mengirim `url`, sedangkan [LinkClick](app/Models/LinkClick.php) memakai `link_url`. Perhitungan CTR dashboard dan laporan tersimpan juga menggunakan jenis klik yang berbeda.
- Formulir **Change Password** memerlukan sesi admin. Alur **Forgot Password** belum siap digunakan karena konfigurasi pemulihan untuk `admins` belum tersedia dan template pemulihan masih memakai ekstensi `.php` untuk sintaks Blade.

[Kembali ke atas](#forkaqy)
