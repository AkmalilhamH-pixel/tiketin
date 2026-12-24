# Tiketin

Tiketin adalah platform penyedia tiket event yang memudahkan pengguna mencari informasi dan membeli tiket berbagai acara, seperti konser, seminar, dan festival. Tiketin dirancang dengan tampilan modern bernuansa ungu dan alur pemesanan yang sederhana agar pengguna lebih mudah mendapatkan tiket event.

## Fitur Utama

- **Beranda Event** — menampilkan daftar event yang tersedia.
- **Kategori Event** — membantu pengguna menemukan event berdasarkan jenis acara, seperti konser, seminar, dan festival.
- **Detail Event** — menampilkan informasi event, termasuk tanggal, lokasi, harga tiket, poster, dan deskripsi acara.
- **Pemesanan Tiket** — menyediakan alur pemesanan tiket melalui aplikasi.
- **Poster Event** — membantu pengguna mengenali acara melalui tampilan poster.
- **Pilihan Area atau Tempat** — menampilkan gambaran area/posisi untuk event tertentu yang menyediakan pengaturan tempat, seperti konser.
- **Patungan Tiket** — memungkinkan pengguna membagikan tautan kepada teman untuk ikut membayar tiket. Tiket diterbitkan setelah pembayaran terkumpul sepenuhnya.
- **Pencegahan Calo** — menerapkan alur pembelian yang lebih terarah agar proses mendapatkan tiket dilakukan melalui platform.

## Teknologi

- **Flutter** — framework untuk membangun antarmuka aplikasi.
- **Dart** — bahasa pemrograman yang digunakan dalam pengembangan.
- **Flutter Web** — target aplikasi agar dapat dijalankan melalui browser.

## Menjalankan Project

Pastikan Flutter sudah terpasang dan dapat digunakan melalui terminal.

1. Clone repository ini atau buka folder project Tiketin.
2. Masuk ke direktori project:

   ```bash
   cd nama-folder-project
   ```

3. Unduh dependensi:

   ```bash
   flutter pub get
   ```

4. Jalankan aplikasi melalui web server:

   ```bash
   flutter run -d web-server
   ```

5. Buka alamat lokal yang ditampilkan pada terminal di browser.

## Struktur Informasi Event

Data event menggunakan informasi utama berikut:

| Field | Keterangan |
| --- | --- |
| `name` | Nama event |
| `category` | Kategori event |
| `date` | Tanggal pelaksanaan |
| `location` | Lokasi event |
| `price` | Harga tiket |
| `image` | Gambar atau poster event |
| `description` | Deskripsi event |

## Tujuan Pengembangan

Tiketin dikembangkan sebagai platform pemesanan tiket event yang praktis dan mudah digunakan. Selain menyediakan informasi acara dan pemesanan tiket, Tiketin juga menghadirkan fitur Patungan Tiket sebagai fitur pembeda agar pengguna dapat membeli tiket bersama teman dengan lebih mudah.

## Catatan

Project ini merupakan project pengembangan aplikasi Tiketin. Informasi dan fitur yang tersedia dapat disesuaikan kembali dengan proses pengembangan aplikasi.
