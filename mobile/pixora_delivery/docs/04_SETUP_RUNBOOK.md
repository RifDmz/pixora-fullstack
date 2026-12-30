# Panduan Menjalankan Pixora Web + API + Flutter

## 1. Backend

1. Salin folder `backend_web` ke `htdocs/pixora`.
2. Jalankan Apache dan MySQL.
3. Import `backend_web/pixora_db.sql` melalui phpMyAdmin.
4. Buka `http://localhost/pixora/api/health`.
5. Pastikan keluar JSON dengan `success: true`.

## 2. Konfigurasi keamanan

Sebelum hosting, ubah `PIXORA_APP_KEY` menjadi string acak panjang melalui environment variable. Jangan memakai nilai default produksi.

Konfigurasi rekening dan WhatsApp juga dapat dipindahkan ke environment variable yang dijelaskan di `backend_web/api/README.md`.

## 3. Flutter

Di folder `mobile_app`:

```bash
flutter create .
flutter pub get
```

Emulator Android dengan XAMPP lokal:

```bash
flutter run --dart-define=API_BASE_URL=http://10.0.2.2/pixora/api
```

HP fisik pada Wi-Fi yang sama:

```bash
flutter run --dart-define=API_BASE_URL=http://IP_LAPTOP/pixora/api
```

## 4. Skenario pengujian wajib

1. Login memakai akun pelanggan yang sudah ada.
2. Registrasi akun baru dan pastikan data muncul di tabel `users`.
3. Buka daftar paket dan bandingkan dengan dashboard admin.
4. Buat pesanan dari Flutter.
5. Pastikan pesanan muncul di dashboard admin website.
6. Konfirmasi pembayaran di website.
7. Tarik untuk refresh riwayat/detail pada Flutter.
8. Ubah progres menjadi `Progres` lalu `Completed`.
9. Tambahkan tautan hasil dan pastikan tombol hasil muncul di Flutter.
10. Ubah nama/WhatsApp di Flutter dan pastikan profil website membaca data yang sama.

## 5. Batasan versi ini

- Belum ada upload bukti transfer karena website aktif memakai WhatsApp.
- Belum ada jadwal sesi karena struktur database tidak menyimpan jadwal.
- Belum ada push notification.
- Belum ada admin mobile.
- Source platform Android/iOS dibuat dengan `flutter create .` pada komputer yang memiliki Flutter SDK.
