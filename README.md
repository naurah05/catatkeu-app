# 💰 CatatKeu - Aplikasi Pencatatan Keuangan Pribadi

![PHP](https://img.shields.io/badge/PHP-8.1-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![Chart.js](https://img.shields.io/badge/Chart.js-FF6384?style=for-the-badge&logo=chartdotjs&logoColor=white)

**CatatKeu** adalah aplikasi web berbasis PHP dan MySQL untuk membantu pengguna mengelola keuangan pribadi secara efisien. Proyek ini dikembangkan sebagai portofolio untuk mendemonstrasikan kemampuan *full-stack web development*, implementasi *Web Semantic*, serta standar keamanan aplikasi modern.

---

## ✨ Fitur Utama

### 🛠️ Fungsionalitas
- **Autentikasi Aman:** Sistem Login & Register dengan *password hashing* (Bcrypt) untuk keamanan data pengguna.
- **CRUD Transaksi:** Menambah, melihat, mengedit, dan menghapus catatan pemasukan/pengeluaran.
- **Pencarian Real-time:** Fitur *search* untuk memfilter riwayat transaksi berdasarkan kategori atau deskripsi.
- **Visualisasi Data:** Integrasi **Chart.js** untuk menampilkan analisis pengeluaran dalam bentuk *Doughnut Chart* yang interaktif.
- **Kategori Pintar:** Sistem otomatis mendeteksi ikon kategori berdasarkan input teks (misal: "Makan" otomatis mendapat ikon makanan).

### 🌐 Web Semantic & Aksesibilitas (Nilai Plus)
- **Struktur Semantik:** Menggunakan tag HTML5 semantik (`<header>`, `<main>`, `<section>`, `<article>`, `<footer>`) untuk SEO dan aksesibilitas yang lebih baik.
- **JSON-LD (Schema.org):** Implementasi *Structured Data* bertipe `WebApplication` agar mudah dibaca oleh mesin pencari (Google).
- **ARIA Labels:** Penambahan atribut `aria-label` pada elemen interaktif untuk mendukung teknologi bantu (*screen readers*).

---

## 🚀 Teknologi yang Digunakan

- **Backend:** PHP Native (PDO untuk mencegah SQL Injection)
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3 (Custom Gradients & Animations), Bootstrap 5
- **JavaScript:** Chart.js (Visualisasi Data)
- **Icons:** Bootstrap Icons

---

## 📸 Tangkapan Layar (Screenshots)

*(Nanti kamu bisa hapus teks ini dan masukkan gambar screenshot aplikasi kamu di sini)*

| Halaman Login | Dashboard & Grafik | Riwayat & Pencarian |
| :---: | :---: | :---: |
| ![Login](images/login.png) | ![Dashboard](images/dashboard.png) | ![Riwayat](images/riwayat.png) |

---

## 💻 Cara Menjalankan Proyek (Instalasi)

Proyek ini dijalankan menggunakan server lokal **XAMPP**.

1. **Clone repository ini** atau download source code-nya.
2. Pindahkan folder proyek ke dalam direktori `htdocs` di XAMPP (contoh: `C:\xampp\htdocs\catatkeu`).
3. Buka **XAMPP Control Panel** dan aktifkan **Apache** dan **MySQL**.
4. Buka browser, akses `localhost/phpmyadmin`.
5. Buat database baru dengan nama `catatkeu_db`.
6. Import file database (jika ada file `.sql`), atau buat tabel secara manual menggunakan query berikut di menu SQL phpMyAdmin:

```sql
CREATE DATABASE catatkeu_db;
USE catatkeu_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type ENUM('income', 'expense') NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description VARCHAR(255) DEFAULT NULL,
    date DATE NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);