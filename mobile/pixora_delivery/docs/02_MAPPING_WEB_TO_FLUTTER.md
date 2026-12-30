# Pemetaan Website ke Flutter

Desain mobile digunakan untuk warna, komponen, kartu, tata letak, dan bottom navigation. Isi bisnis mengikuti website dan database.

| Website / sumber | Layar Flutter | Sumber data | Status |
|---|---|---|---|
| `login.html` + `proses_login.php` | Login | `POST /auth/login` | Dibuat |
| `register.html` + `register.php` | Registrasi | `POST /auth/register` | Dibuat |
| `index.php` | Beranda | Paket dari API, teks dan aset website | Dibuat |
| `about.php` | Tentang Kami | Konten statis website | Dibuat |
| `project.php` | Proyek/Portofolio | Aset gambar website | Dibuat |
| `blog.php` | Blog | Ringkasan konten statis website | Dibuat |
| `hubungi.php` + `proses_pesan.php` | Hubungi/Pesan | `GET /packages`, `POST /orders` | Dibuat |
| `invoice.php` | Invoice | `GET /orders/{id}/invoice` | Dibuat |
| `my_orders.php` | Riwayat Pesanan | `GET /orders` | Dibuat |
| `detail_pesanan.php` | Detail/Progres Pesanan | `GET /orders/{id}` | Dibuat |
| `profile.php` + `update_profile.php` | Profil | `GET /profile`, `PUT /profile` | Dibuat |
| `logout.php` | Logout | Token perangkat dihapus | Dibuat |
| `admin/*` | Dashboard Admin Mobile | Website admin tetap digunakan | Tidak masuk versi 1 |

## Navigasi Flutter

Bottom navigation mengikuti desain:

1. Beranda
2. Proyek
3. Blog
4. Hubungi
5. Profil

Riwayat pesanan dibuka melalui Profil. Invoice dibuka setelah pemesanan atau dari detail pesanan.

## Fitur desain yang sengaja tidak diterapkan

- OTP WhatsApp: tidak ada pada website/database aktif.
- Jadwal pemotretan: tabel `orders` tidak memiliki tanggal dan jam sesi.
- Upload bukti pembayaran: website mengarahkan konfirmasi ke WhatsApp.
- Pembayaran multi-bank spesifik: website aktif menampilkan BCA dan pilihan kategori metode, bukan payment gateway.
- Notifikasi push: tidak ada token perangkat atau tabel notifikasi.
- Dashboard admin mobile: menambah duplikasi terhadap dashboard web tanpa kebutuhan data baru.

## Aturan sinkronisasi

- Paket diubah admin melalui website → Flutter memuat ulang `GET /packages`.
- Pesanan dibuat Flutter → langsung muncul di tabel `orders` dan dashboard admin.
- Pembayaran dikonfirmasi admin → Flutter membaca `status_pembayaran` terbaru.
- Progres atau tautan hasil diubah admin → Flutter membaca `status_progres` dan `link_hasil` terbaru.
