# Praktikum Pemrograman Berorientasi Objek (PBO) - PHP

* **Nama:** Valentina Febyola Kurniawaty
* **NIM:** 24.24.033026
* **Program Studi:** Pendidikan Teknologi Informasi
* **Fakultas:** Fakultas Bahasa Ilmu Pengetahuan dan Teknologi
* **Institusi:** Universitas Muhammadiyah Palangkaraya

---

## Pertemuan 1: Paradigma Pemrograman Berorientasi Objek

### 3 Perbedaan Gaya Prosedural dan OOP yang Dirasakan:

1. **Struktur dan Organisasi Data:**
   * **Prosedural:** Data buku disimpan secara terpisah dalam bentuk array asosiatif biasa (`$buku = [...]`), sehingga tidak memiliki aturan baku mengenai tipe data atau struktur atributnya.
   * **OOP:** Data dibungkus ke dalam sebuah cetakan atau blueprint (`class Buku`) yang memiliki properti dengan tipe data yang jelas (`string $judul`, `string $penulis`, `int $tahun`).

2. **Keterikatan antara Data dan Fungsi (Encapsulation):**
   * **Prosedural:** Data (array) dan logika untuk menampilkannya (`foreach` dan `echo`) berdiri secara terpisah.
   * **OOP:** Data (properti) dan perilaku/fungsi untuk mengolahnya (`method info()`) menyatu di dalam satu kesatuan objek, sehingga setiap objek tahu cara menampilkan informasinya sendiri.

3. **Kemudahan Penggunaan Ulang dan Pengembangan (Reusability & Scalability):**
   * **Prosedural:** Jika struktur data atau format tampilan berubah di banyak tempat, kita harus mengubah kode perulangan dan indeks array satu per satu.
   * **OOP:** Cukup membuat objek baru dengan kata kunci `new Buku(...)` dan memanggil `$objek->info()`. Jika format tampilan ingin diubah, cukup mengedit satu kali di dalam method `info()` pada `class Buku`.

---

### Bukti Instalasi (`php -v`)
*(Tambahkan tangkapan layar/screenshot hasil perintah `php -v` di terminal di bagian ini)*
