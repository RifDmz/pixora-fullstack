# Pixora Mobile

Aplikasi Flutter pelanggan yang menggunakan database website Pixora melalui REST API PHP di folder `backend_web/api`.

## Fitur yang sudah disiapkan

- Login dan registrasi
- Token login disimpan di secure storage
- Beranda bergaya desain mobile Pixora
- Daftar paket langsung dari tabel `paket`
- Form pemesanan ke tabel `orders`
- Invoice pembayaran
- Konfirmasi pembayaran melalui WhatsApp seperti website
- Riwayat dan detail pesanan
- Status pembayaran, progres, serta tautan hasil
- Profil pelanggan dan edit nama/nomor WhatsApp
- Portofolio dan blog statis mengikuti konten website

## Menyiapkan project platform Flutter

Folder ini berisi source Flutter. Jalankan dari folder `mobile_app`:

```bash
flutter create .
flutter pub get
```

Perintah `flutter create .` menambahkan folder platform seperti `android`, `ios`, dan `web` tanpa menimpa folder `lib` serta `assets` yang sudah ada.

## Menjalankan dengan XAMPP dan emulator Android

1. Salin folder `backend_web` ke `htdocs/pixora`.
2. Import `pixora_db.sql` ke MySQL.
3. Pastikan URL ini mengembalikan JSON:
   `http://localhost/pixora/api/health`
4. Jalankan aplikasi:

```bash
flutter run --dart-define=API_BASE_URL=http://10.0.2.2/pixora/api
```

## Menjalankan pada HP fisik

HP dan laptop harus berada pada jaringan Wi-Fi yang sama. Ganti `192.168.1.10` dengan IP laptop:

```bash
flutter run --dart-define=API_BASE_URL=http://192.168.1.10/pixora/api
```

Pastikan firewall mengizinkan Apache dan Android mengizinkan HTTP lokal. Untuk produksi wajib gunakan HTTPS.

## Catatan ruang lingkup

Versi ini adalah aplikasi pelanggan. Dashboard admin tetap menggunakan website karena data paket, konfirmasi pembayaran, dan perubahan progres sudah dikelola di sana. Perubahan admin di website akan terbaca oleh aplikasi karena database-nya sama.
