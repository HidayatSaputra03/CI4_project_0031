# CI4_Project_0031

Tugas mata kuliah **Pemrograman Web**: integrasi template dashboard **AdminLTE** ke **CodeIgniter 4**
menggunakan *View Layouts* (`extend`, `section`, `renderSection`), dengan dua halaman dinamis.

- NIM: `0031`
- Identitas lain (nama, prodi, fakultas, perguruan tinggi) masih placeholder; ubah di `app/Controllers/Pages.php`.

## Teknologi

| Teknologi | Versi |
|---|---|
| PHP | 8.2 atau lebih baru (diuji di 8.3.6) |
| CodeIgniter 4 | 4.7.7 |
| AdminLTE | 4.10.4 (sumber resmi: paket npm `admin-lte`) |
| Bootstrap | 5.3.8 (CSS sudah termasuk di AdminLTE, JS bundle dimuat lokal) |
| Bootstrap Icons, OverlayScrollbars, Source Sans 3 | dimuat lokal, tanpa CDN |

## Halaman

| URL | Controller::method | Keterangan |
|---|---|---|
| `/` | `Pages::dashboard` | Dashboard |
| `/dashboard` | `Pages::dashboard` | Dashboard |
| `/profil-mahasiswa` | `Pages::profil` | Profil Mahasiswa |

## Struktur utama

```text
app/
├── Config/Routes.php          # route GET
├── Controllers/Pages.php      # dashboard() dan profil()
└── Views/
    ├── layout/
    │   ├── header.php         # <head>, CSS, pembuka <body>
    │   ├── topbar.php         # navbar atas + tombol sidebar
    │   ├── sidebar.php        # menu + indikator menu aktif
    │   ├── footer.php         # footer + JavaScript
    │   └── main.php           # layout utama (renderSection)
    └── pages/
        ├── dashboard.php      # extend('layout/main')
        └── profil.php         # extend('layout/main')
public/assets/adminlte/        # aset AdminLTE lokal (css, js, img, plugins)
screenshots/                   # bukti tampilan desktop dan HP
```

## Cara menjalankan

1. Pasang PHP 8.2+ (ekstensi `intl`, `mbstring`) dan Composer.
2. Pasang dependensi:
   ```bash
   composer install
   ```
3. Buat file `.env` dari template:
   ```bash
   cp env .env
   ```
   Lalu di `.env` hapus tanda `#` dan atur:
   ```ini
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost:8080/'
   ```
4. Jalankan server pengembangan:
   ```bash
   php spark serve
   ```
5. Buka `http://localhost:8080/`.

Jika memakai Apache (XAMPP/Laragon), arahkan *document root* ke folder `public/` dan aktifkan `mod_rewrite`
agar URL bekerja tanpa `index.php` (`app/Config/App.php` sudah memakai `$indexPage = ''`).
