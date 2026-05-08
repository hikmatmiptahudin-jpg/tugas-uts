# 🛠️ Sistem Inventaris Keluar Masuk Barang - Bengkel

Sistem manajemen inventaris berbasis web yang dirancang untuk mencatat transaksi barang masuk dan keluar di bengkel secara efisien. Proyek ini menggunakan **PHP** dan **MySQL (phpMyAdmin)** dengan arsitektur sederhana namun fungsional.

## 🚀 Fitur Utama
* **Pencatatan Transaksi**: Input data barang masuk (`in`) dan keluar (`out`) lengkap dengan harga dan jumlah.
* **Kalkulasi Stok Otomatis**: Menampilkan ringkasan sisa stok barang secara real-time berdasarkan riwayat transaksi.
* **Manajemen Data (CRUD)**: Mendukung tambah, edit, dan hapus data transaksi langsung dari antarmuka web.
* **Desain Responsif**: Antarmuka modern dengan skema warna bengkel (merah-hitam) yang menyesuaikan dengan ukuran layar.

## 🛠️ Detail Teknis
* **Bahasa**: PHP.
* **Database**: MySQL (MariaDB) melalui phpMyAdmin.
* **Koneksi**: PDO (PHP Data Objects) untuk keamanan query.
* **Styling**: Custom CSS (style.css).

## ⚙️ Instalasi & Persiapan

1.  **Impor Database**:
    Buka phpMyAdmin, buat database bernama `bengkel_db`, lalu jalankan SQL berikut:
    ```sql
    CREATE TABLE transaksi (
        id INT AUTO_INCREMENT PRIMARY KEY,
        jenis ENUM('in', 'out') NOT NULL,
        nama_barang VARCHAR(255) NOT NULL,
        harga INT NOT NULL,
        jumlah INT NOT NULL,
        tanggal DATE NOT NULL,
        catatan TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );
    ```

2.  **Konfigurasi Koneksi**:
    Pastikan file `controller.php` sudah diatur untuk MySQL:
    - Host: `localhost`
    - DB Name: `bengkel_db`
    - User: `root`
    - Pass: (kosongkan jika menggunakan XAMPP default).

3.  **Deploy**:
    Pindahkan file `index.php`, `controller.php`, `style.css`, dan `bengkel1.png` ke folder `htdocs` di server lokal Anda (XAMPP/Laragon).

4.  **Akses**:
    Buka browser dan arahkan ke `http://localhost/nama_folder_anda`.

## 📂 Struktur Proyek
* `index.php`: Antarmuka utama aplikasi.
* `controller.php`: Logika backend dan koneksi database.
* `style.css`: File styling desain aplikasi.
* `bengkel1.png`: Logo identitas visual bengkel.

---
*Dikembangkan untuk keperluan manajemen inventaris bengkel berbasis web.*
