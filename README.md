# 🚀 Belajar CRUD PHP & MySQLi

Selamat datang di repository **Belajar CRUD**! 👋

Project ini adalah sebuah aplikasi web sederhana berbasis **PHP Native** dan **MySQLi** yang dibangun khusus untuk tujuan **belajar** dan **memahami konsep dasar pengolahan data** (CRUD). Tampilannya dipercantik menggunakan **Bootstrap 5** agar terlihat rapi dan modern.

## 🎯 Tujuan Project

Tujuan utama dari project ini adalah:
1. **Memahami Konsep Dasar**: Mengerti bagaimana proses **C**reate, **R**ead, **U**pdate, dan **D**elete bekerja di belakang layar.
2. **Koneksi Database**: Belajar cara menghubungkan kode PHP dengan database MySQL secara manual (menggunakan ekstensi `mysqli`).
3. **Integrasi UI Sederhana**: Mengimplementasikan framework CSS (Bootstrap 5) untuk menampilkan form input dan tabel data yang mudah dipahami.
4. **Pondasi Web Development**: Menjadi batu loncatan yang kuat bagi pemula sebelum mulai menggunakan framework PHP seperti Laravel atau CodeIgniter.

## ✨ Fitur Utama

- 📝 **Create**: Menambahkan data mahasiswa baru (NIM, Nama, Alamat, Fakultas).
- 📖 **Read**: Menampilkan list seluruh data mahasiswa secara berurutan dalam bentuk tabel.
- ✏️ **Update**: Memilih data spesifik dan mengubah/memperbarui informasinya.
- 🗑️ **Delete**: Menghapus data mahasiswa dari sistem.

## 🛠️ Teknologi yang Digunakan

- **Backend**: PHP (Native)
- **Database**: MySQL
- **Frontend**: HTML5, Bootstrap 5 (via CDN)

## 🚀 Cara Menjalankan (Local Setup)

1. **Clone Repository ini** ke dalam folder *local web server* Anda (misalnya `htdocs` untuk XAMPP atau `www` untuk Laragon):
   ```bash
   git clone https://github.com/ranggalabs/belajar-crud.git
   ```
2. **Buat Database MySQL**:
   - Buka `phpMyAdmin` atau *client* favorit Anda.
   - Buat database baru dengan nama `akademik`.
3. **Buat Tabel**:
   - Jalankan instruksi *query SQL* berikut di dalam database `akademik`:
     ```sql
     CREATE TABLE `mahasiswa` (
       `id` int(11) NOT NULL AUTO_INCREMENT,
       `nim` varchar(25) NOT NULL,
       `nama` varchar(100) NOT NULL,
       `alamat` varchar(255) NOT NULL,
       `fakultas` varchar(50) NOT NULL,
       PRIMARY KEY (`id`)
     );
     ```
4. **Jalankan Aplikasi**:
   - Buka browser dan akses: `http://localhost/belajarCRUD/` (atau sesuaikan dengan nama folder Anda).
   - Cobalah menambah, mengedit, dan menghapus data! 🎉

---
*Dibuat untuk semangat belajar coding!* 💻☕
