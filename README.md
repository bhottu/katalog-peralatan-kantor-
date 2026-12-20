# Katalog Peralatan Kantor (Tes Programmer Laravel)

Laravel 11 + MySQL/MariaDB. Login 2 peran (admin / viewer), CRUD peralatan, manajemen kategori, REST API JSON (session auth), tema Dark/Light Mode, dan tampilan responsif.

## Video Demo

[![Tonton Video Demo Katalog Peralatan](docs/demo-thumbnail.png)](docs/katalog-peralatan-demo.mp4)

- **File video:** [docs/katalog-peralatan-demo.mp4](docs/katalog-peralatan-demo.mp4) (`1920×1080`, `30 FPS`, durasi `02:56`, narasi & subtitle Bahasa Indonesia)
- **Alur yang didemonstrasikan:**
  - `00:00` — Pembukaan & pratinjau langsung dashboard
  - `00:12` — Autentikasi & login peran Admin
  - `00:26` — Dashboard, navigasi sidebar, dan menu akun
  - `00:46` — CRUD peralatan, `GET /api/equipment`, validasi kode duplikat, edit, dan konfirmasi hapus
  - `01:22` — Manajemen kategori & validasi input kosong/duplikat
  - `01:37` — Profil Saya, Pengaturan, dan perpindahan Mode Terang/Gelap
  - `01:55` — Logout, login Viewer (read-only), dan bukti penolakan backend `403 Forbidden`
  - `02:35` — Ringkasan arsitektur & hasil pengujian otomatis

## Instalasi
Prasyarat: PHP >= 8.2 (ext: pdo_mysql, mbstring, openssl, fileinfo), Composer, MySQL/MariaDB. Bootstrap dimuat via CDN (perlu internet).

```bash
composer install
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate
```

## Menyiapkan database
1. Buat database: `CREATE DATABASE katalog_peralatan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`
2. Sesuaikan `DB_USERNAME` / `DB_PASSWORD` di `.env` (default: root, tanpa password).
3. Jalankan migration + seeder (kategori, akun uji, contoh data):
```bash
php artisan migrate --seed
```

## Menjalankan
```bash
php artisan serve
```
Buka http://127.0.0.1:8000

## Akun uji
| Peran  | Email              | Password |
|--------|--------------------|----------|
| Admin  | admin@example.com  | password |
| Viewer | viewer@example.com | password |

Admin: tambah/lihat/ubah/hapus. Viewer: hanya lihat (route tulis dibatasi middleware `admin` di backend -> 403).

## Mencoba API
`GET /api/equipment` mengembalikan JSON daftar peralatan; hanya untuk pengguna terautentikasi (session). Tanpa login -> `401 {"message":"Unauthenticated."}`.

```bash
# tanpa login -> 401
curl -i -H "Accept: application/json" http://127.0.0.1:8000/api/equipment

# dengan login (cookie session + CSRF)
curl -c c.txt http://127.0.0.1:8000/login -o login.html
# ambil nilai _token dari login.html, lalu:
curl -b c.txt -c c.txt -d "_token=TOKEN&email=viewer@example.com&password=password" http://127.0.0.1:8000/login
curl -b c.txt -H "Accept: application/json" http://127.0.0.1:8000/api/equipment
```
Atau cukup login di browser lalu buka http://127.0.0.1:8000/api/equipment. Halaman daftar memuat datanya lewat `fetch()` ke endpoint ini.

## Tes otomatis
Tes memakai database MySQL/MariaDB terpisah (`katalog_peralatan_test`) agar data utama aman, karena `RefreshDatabase` mengosongkan database tes.
```sql
CREATE DATABASE katalog_peralatan_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```
```bash
php artisan test
```
Tes: viewer tidak bisa ubah data (403), kode duplikat ditolak, ubah data tanpa ganti kode berhasil, API butuh autentikasi, serta manajemen kategori (admin tambah, viewer ditolak 403, nama kosong/duplikat ditolak).

## Catatan desain
- Validasi unik kode: `Rule::unique(...)->ignore($equipment->id)` agar update tanpa ganti kode lolos.
- Kategori disiapkan `CategorySeeder`; kolom `role` pada tabel `users`.
