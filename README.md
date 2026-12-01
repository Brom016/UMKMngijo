# Katalog UMKM Kelurahan Ngijo

Katalog digital UMKM Kelurahan Ngijo, Kota Semarang. Laravel 12 + Blade + Tailwind 4 + Alpine.js.

## Fitur

- Situs publik: beranda, katalog UMKM, detail UMKM, katalog produk, detail produk, tentang, kontak.
- Pencarian, filter kategori/UMKM, sorting, pagination.
- Tombol WhatsApp dinamis (nomor dinormalisasi ke format `wa.me`).
- Dashboard admin: CRUD UMKM, produk, kategori, akun pengelola, pengaturan situs, activity log.
- Soft delete + pulihkan + hapus permanen.
- Role: `admin` (semua) dan `pengelola` (konten, tanpa akun/pengaturan).
- SEO: metadata dinamis per halaman, canonical, Open Graph, Twitter Card, JSON-LD (WebSite, LocalBusiness, Product, BreadcrumbList), `sitemap.xml`, `robots.txt`, custom 404.
- Upload gambar tervalidasi (JPG/PNG/WebP, maks 2 MB), nama file acak.

## Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Konfigurasi DB di `.env` (default SQLite; ganti ke MySQL untuk produksi):

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=umkm_ngijo
DB_USERNAME=...
DB_PASSWORD=...
```

```bash
php artisan migrate --seed
php artisan storage:link
npm install && npm run build
```

Buat akun admin pertama (tanpa registrasi publik):

```bash
php artisan admin:create
# ikuti prompt nama, email, password (min 10 karakter)
```

Jalankan lokal:

```bash
php artisan serve
npm run dev
```

## Panduan Admin

1. Login di `/login`.
2. **UMKM** — tambah/edit usaha. Isi kategori, alamat, WhatsApp. Status `Draft` tidak tampil publik; pilih `Published` untuk publikasi.
3. **Produk** — tiap produk terikat ke satu UMKM. Foto utama + galeri opsional.
4. **Kategori** — buat/edit kategori. Slug diisi otomatis jika dikosongkan.
5. **Pengaturan** — nama situs, kelurahan, hero, kontak, footer, Google Search Console, GA4. Butuh role admin.
6. **Pengelola** — kelola akun staf. Butuh role admin. Tidak bisa menghapus akun sendiri.
7. **Activity Logs** — riwayat perubahan data.

Halaman yang soft-deleted tampil redup di daftar; gunakan tombol Pulihkan atau Hapus permanen.

## SEO

- Metadata tiap UMKM/produk bisa diisi manual (kolom SEO di form); jika kosong, dibuat otomatis dari data.
- Sitemap: `GET /sitemap.xml` (dinamis, hanya konten published).
- Robots: `public/robots.txt`. **Saat deploy, ganti `Sitemap:` jadi URL absolut** (`https://domain-anda/sitemap.xml`).
- Verifikasi Google Search Console: isi kode verifikasi di Pengaturan → dapat merender meta tag otomatis.
- Analytics: isi GA4 ID (`G-XXXXXXX`) di Pengaturan.

## Backup & Restore

```bash
# Backup database MySQL
mysqldump -u USER -p umkm_ngijo > backup-$(date +%F).sql

# Restore
mysql -u USER -p umkm_ngijo < backup-YYYY-MM-DD.sql

# Backup gambar upload
tar -czf storage-backup.tgz storage/app/public
```

SQLite: salin file `database/database.sqlite`.

## Deployment

1. `.env` produksi:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://domain-anda`
   - `SESSION_SECURE_COOKIE=true`
   - `CACHE_STORE=database` (atau redis)
2. `php artisan migrate --force`
3. `php artisan storage:link`
4. `php artisan config:cache && php artisan route:cache && php artisan view:cache`
5. `npm ci && npm run build`
6. Aktifkan HTTPS + redirect HTTP → HTTPS (Let's Encrypt).
7. Jalankan `php artisan admin:create` untuk membuat akun pertama (jangan simpan password di repo).

## Maintenance

- Update dependency: `composer update`, `npm update`, lalu `npm run build`.
- Audit keamanan: `composer audit`.
- Cek tiap ada konten baru: buka `/sitemap.xml`, submit di Google Search Console.
- Uji Lighthouse (PageSpeed Insights) setelah deploy.

## Testing

```bash
php artisan test
```

Mencakup: autentikasi + rate limit, role authorization (admin vs pengelola), CRUD UMKM + validasi upload, normalisasi nomor WhatsApp, visibility draft/published di situs publik, SEO (canonical, JSON-LD), sitemap.

## Struktur singkat

```
app/Http/Controllers/         Auth, Public (Home/Umkm/Product/Sitemap), Admin/*
app/Http/Requests/            UmkmRequest, ProductRequest, CategoryRequest
app/Models/                   Umkm, Product, ProductImage, Category, Setting, ActivityLog, WhatsAppLink
app/Support/                  ImageUploader, Slugger
resources/views/              layouts/, public/, admin/, components/, seo/, errors/
database/migrations/          kategori, umkm, product, product_images, settings, activity_logs, users.role
```

## Catatan keamanan

- Password di-hash via Laravel (bcrypt).
- CSRF aktif di semua form.
- Authorisasi ditegakkan via middleware `admin` + pemeriksaan di controller (bukan sekadar menyembunyikan tombol).
- Rate limit login: 5 percobaan / 60 detik per email+IP.
- Upload divalidasi tipe MIME & ukuran, disimpan dengan nama acak.
- Session di-regenerate saat login, di-invalidate saat logout.
- Tidak ada kredensial hardcoded di repo; gunakan `.env` + `admin:create`.
