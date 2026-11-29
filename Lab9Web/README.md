# Lab9Web - Praktikum 9: PHP Modular

## Tujuan Project
Menerapkan modularisasi PHP: template bersama (header/footer), function helper,
struktur direktori modular, routing berbasis parameter `page` dengan whitelist,
dan integrasi ke aplikasi CRUD database (PDO).

## Kebutuhan Perangkat
- XAMPP / Laragon (Apache + PHP 7.4+ + MySQL/MariaDB)
- Browser, Visual Studio Code, Git

## Cara Menjalankan
1. Salin folder `Lab9Web` ke docroot: `C:\xampp\htdocs\Lab9Web` (XAMPP) atau `C:\laragon\www\Lab9Web` (Laragon).
2. Start **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin` -> tab **Import** -> pilih `project/database.sql` -> **Go**.
4. Sesuaikan user/password DB di `project/config/database.php` bila perlu.
5. Akses:
   - Latihan template & function : `http://localhost/Lab9Web/lab9_php_modular/home.php`
   - Test include/require         : `http://localhost/Lab9Web/lab9_php_modular/uji-include.php`
   - Aplikasi CRUD modular        : `http://localhost/Lab9Web/project/index.php`

## Struktur Direktori
```
Lab9Web/
├── README.md
├── lab9_php_modular/        # Bagian C, D, E (include, template, function)
│   ├── header.php, footer.php, style.css
│   ├── home.php, about.php, profil.php, kontak.php
│   ├── pesan.php, uji-include.php, uji-require.php
│   └── helpers.php, contoh-panggil.php, latihan-function.php
└── project/                 # Bagian F, G, H, I (CRUD modular + router)
    ├── index.php            # titik masuk + router
    ├── .htaccess            # opsional: URL rewrite
    ├── database.sql
    ├── config/  (app.php, database.php)
    ├── views/   (header.php, footer.php, dashboard.php, 404.php)
    ├── helpers/ (functions.php)
    ├── modules/user/ (list.php, add.php, edit.php, delete.php)
    └── assets/  (css/style.css, js/app.js)
```

## Daftar Rute
| URL | File |
|-----|------|
| `index.php` atau `?page=dashboard` | views/dashboard.php |
| `?page=user/list`   | modules/user/list.php |
| `?page=user/add`    | modules/user/add.php |
| `?page=user/edit&id=1` | modules/user/edit.php |
| `?page=user/delete` (POST saja) | modules/user/delete.php |
| selain di atas | views/404.php (HTTP 404) |

## Langkah Praktikum
(isi ringkasan langkah Anda + screenshot di sini)

## Kendala dan Solusi
(isi kendala yang ditemukan dan cara mengatasinya)
