# Sistem Peringatan Dini Prediktif Lonjakan Harga Pangan

Sistem ini dikembangkan untuk memprediksi potensi lonjakan harga pada komoditas pangan strategis nasional melalui pendekatan kecerdasan buatan. Dengan memanfaatkan algoritma Random Forest, sistem mampu mengolah data deret waktu (time series) historis dalam jumlah besar secara otomatis untuk menghasilkan informasi prediktif yang akurat dan mendukung proses pengambilan keputusan yang lebih cepat dibandingkan metode analisis konvensional.

Arsitektur sistem mengintegrasikan kemampuan analisis data menggunakan Python dengan antarmuka web interaktif yang dibangun menggunakan framework Laravel serta didukung oleh database MySQL. Integrasi ini memungkinkan pengguna memantau hasil prediksi dan informasi peringatan dini melalui satu platform yang mudah digunakan.

## Kebutuhan Sistem

Untuk menjalankan aplikasi, diperlukan beberapa komponen berikut:

* PHP versi 8.0 atau lebih baru
* Composer
* MySQL Server
* Python versi 3.9 atau lebih baru
* Library Python yang tercantum pada berkas `requirements.txt`, termasuk `scikit-learn`, `pandas`, dan dependensi pendukung lainnya

## Panduan Instalasi

### 1. Instalasi Aplikasi Web

Lakukan kloning repositori ke komputer lokal, kemudian masuk ke direktori proyek. Salin berkas `.env.example` menjadi `.env`, lalu sesuaikan konfigurasi koneksi database MySQL sesuai lingkungan yang digunakan.

Selanjutnya jalankan perintah berikut untuk menginstal seluruh dependensi Laravel:

```bash
composer install
```

Setelah proses instalasi selesai, buat kunci aplikasi dan jalankan migrasi database:

```bash
php artisan key:generate
php artisan migrate
```

### 2. Instalasi Lingkungan Python

Masuk ke direktori yang berisi modul pemodelan Python. Disarankan untuk membuat dan mengaktifkan virtual environment terlebih dahulu sebelum menginstal dependensi.

```bash
pip install -r requirements.txt
```

Perintah tersebut akan menginstal seluruh library yang diperlukan untuk proses pelatihan model dan prediksi harga pangan.

### 3. Menjalankan Sistem

Setelah seluruh konfigurasi selesai, jalankan aplikasi Laravel menggunakan perintah:

```bash
php artisan serve
```

Sementara itu, modul prediksi berbasis Python dapat dijalankan sesuai kebutuhan untuk melakukan proses analisis dan menghasilkan prediksi harga pangan. Hasil prediksi kemudian akan terintegrasi dengan aplikasi web sehingga dapat ditampilkan kepada pengguna secara real-time.
