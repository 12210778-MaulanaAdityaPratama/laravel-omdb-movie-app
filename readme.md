<div align="center">
  <h1>🎬 Laravel Cine Vault App</h1>
  <p><i>Aplikasi web pencarian film terintegrasi OMDb API dengan fitur favorit, autentikasi, dan multi-bahasa.</i></p>

  <p>
    <img src="https://img.shields.io/badge/Laravel-5.8-FF2D20?style=for-the-badge&logo=laravel" alt="Laravel">
    <img src="https://img.shields.io/badge/PHP-7.4-777BB4?style=for-the-badge&logo=php" alt="PHP">
    <img src="https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
    <img src="https://img.shields.io/badge/Bootstrap-4-563D7C?style=for-the-badge&logo=bootstrap" alt="Bootstrap">
  </p>
</div>

---

## 🚀 Fitur Unggulan (Features)

Aplikasi ini dibangun menggunakan arsitektur MVC standar Laravel dengan server-side rendering (Blade). Berikut adalah fitur utama yang ditawarkan:

-   🔐 **Login & Logout** - Dilengkapi proteksi autentikasi bawaan Laravel.
-   🌍 **Multi-language (ID / EN)** - Mendukung pergantian bahasa secara dinamis.
-   🎥 **Search Movie** - Integrasi langsung dengan **OMDb API**.
-   ❤️ **Favorite System** - Tambahkan atau hapus film dari daftar favorit Anda.
-   🔔 **SweetAlert2 Notification** - Notifikasi interaktif untuk berbagai aksi.
-   🚫 **Middleware Protection** - Halaman aman dan tidak bisa diakses tanpa login.
-   📭 **Empty Layout** - Tampilan khusus (empty state) saat data kosong.

---

## 🛠 Teknologi & Library

<table>
  <tr>
    <td><b>Backend</b></td>
    <td>Laravel 5.8, PHP 7.4, MySQL, Laravel Auth</td>
  </tr>
  <tr>
    <td><b>Frontend</b></td>
    <td>Bootstrap 4, Blade Template Engine, SASS/SCSS, Vanilla JS, jQuery, Google Fonts</td>
  </tr>
  <tr>
    <td><b>Eksternal & Package</b></td>
    <td>OMDb API, SweetAlert2, Guzzle HTTP, Laravel Mix (Webpack)</td>
  </tr>
</table>

---

## 🏗 Arsitektur Sistem (MVC)

### 1. Model

Mengelola data dan interaksi database.

-   `User` - Data pengguna
-   `favoriteModel` - Data film favorit

### 2. View

Menggunakan **Blade Template Engine** yang berlokasi di `resources/views`.

-   Login page & Layout Utama
-   Home page (movie list) & Favorite page

### 3. Controller

Mengatur logika aplikasi seperti `LoginController` dan `FavoriteController`.

-   Menangani autentikasi, API fetch, database CRUD, dan flash message.

---

## 🔐 Middleware & Multi-Language

-   **Middleware**: Digunakan untuk mengecek session login, menampilkan peringatan SweetAlert jika ilegal, dan mengatur locale (`SetLocale`, `CheckLogin`).
-   **Multi-Language**: Tersedia bahasa **Indonesia (id)** dan **English (en)** yang dikelola dalam `resources/lang/` dan diatur melalui middleware.

---

## 🖼 Galeri Tampilan (Screenshots)

### 🔑 Autentikasi

<img src="screenshots/login.png" width="100%" alt="Login Page">

### 🏠 Halaman Utama (Home & Search)

<p align="center">
  <img src="screenshots/home.png" width="49%" alt="Home 1">
  <img src="screenshots/home2.png" width="49%" alt="Home 2">
</p>
<img src="screenshots/home4.png" width="100%" alt="Home 4">

### ❤️ Halaman Favorit

<img src="screenshots/favorite.png" width="100%" alt="Favorite Page">

### 🎬 Detail Film

<p align="center">
  <img src="screenshots/detail.png" width="49%" alt="Detail 1">
  <img src="screenshots/detail2.png" width="49%" alt="Detail 2">
</p>

### 📭 Empty States (Data Kosong)

<p align="center">
  <img src="screenshots/empty.png" width="49%" alt="Empty 1">
  <img src="screenshots/empty2.png" width="49%" alt="Empty 2">
</p>

---

## ⚙️ Panduan Instalasi (Installation Guide)

1. **Clone repository**

    ```bash
    git clone <repository-url>
    ```

2. **Install dependency**

    ```bash
    composer install
    ```

3. **Copy file environment & Generate key**

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4. **Setup Database**
   Sesuaikan konfigurasi database pada file `.env`, kemudian jalankan migration:

    ```bash
    php artisan migrate
    ```

5. **Jalankan server**
    ```bash
    php artisan serve
    ```

---

## 📌 Catatan Tambahan

-   Aplikasi menggunakan **server-side rendering**.
-   Difokuskan pada _clean MVC implementation_, _middleware protection_, dan dukungan _multi-language_.

---

<div align="center">
  <b>Dibuat sebagai project <a href="https://github.com/12210778-MaulanaAdityaPratama">servantin</a></b>
</div>
