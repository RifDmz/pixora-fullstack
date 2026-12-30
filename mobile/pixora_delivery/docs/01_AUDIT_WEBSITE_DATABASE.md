# Audit Website dan Database Pixora Studio

## Ringkasan arsitektur saat ini

Website menggunakan PHP native, MySQL/MariaDB, dan autentikasi session. Database utama adalah `pixora_db` dengan tiga tabel bisnis:

| Tabel | Fungsi |
|---|---|
| `users` | Akun pelanggan dan admin |
| `paket` | Nama paket, deskripsi, harga, dan durasi |
| `orders` | Pesanan pelanggan, pembayaran, progres, harga, dan tautan hasil |

Database dan dashboard website tetap menjadi sumber data utama. REST API hanya menjadi lapisan akses untuk Flutter dan tidak mengganti nama paket, harga, status, atau alur pembayaran.

## Data bisnis yang dipertahankan

- Paket berasal dari tabel `paket`.
- Harga pesanan disalin dari harga paket saat pesanan dibuat.
- Metode pembayaran pada website: `Transfer Bank` dan `E-Wallet`.
- Status pembayaran awal: `Pending`.
- Status progres awal: `Menunggu Produk`.
- Admin mengonfirmasi pembayaran dan memperbarui progres melalui website.
- Invoice menampilkan rekening BCA dan konfirmasi pembayaran melalui WhatsApp.
- Tautan hasil berasal dari kolom `orders.link_hasil`.

## Temuan audit prioritas tinggi

### 1. SQL injection pada autentikasi dan beberapa proses

Input pengguna dimasukkan langsung ke query SQL pada `register.php` baris 21–36 dan `proses_login.php` baris 7–12. `mysqli_real_escape_string` pada beberapa file lain bukan pengganti prepared statement yang konsisten.

Dampak: manipulasi query, kebocoran akun, dan perubahan data.

Tindakan pada API baru: seluruh query yang menerima input menggunakan prepared statement.

### 2. Kredensial database ditulis langsung

`koneksi.php` baris 3 menyimpan host, user, dan nama database langsung di source code.

Dampak: konfigurasi produksi mudah bocor dan sulit dipisahkan dari konfigurasi lokal.

Tindakan pada API baru: mendukung environment variable, dengan konfigurasi lokal sebagai fallback.

### 3. Invoice dapat dibuka tanpa pemeriksaan pemilik

`invoice.php` baris 5–12 mengambil pesanan hanya berdasarkan ID, tanpa login dan tanpa memeriksa `user_id`.

Dampak: seseorang dapat mencoba ID pesanan lain dan melihat informasi invoice.

Tindakan pada API baru: endpoint detail dan invoice selalu memfilter `order.id` sekaligus `order.user_id` dari token.

### 4. Form pesanan dan proses penerima tidak cocok

`hubungi.php` mengirim field `deskripsi` pada baris 53–56. Namun `proses_pesan.php` membaca `deskripsi_produk`, `alamat_email`, dan `nomor_whatsapp` pada baris 14–18. Form tidak mengirim dua field kontak tersebut.

Dampak: deskripsi dan data kontak dapat kosong atau menghasilkan peringatan PHP.

Tindakan pada API baru: aplikasi mengirim `description`; email dan WhatsApp diambil dari akun pengguna yang sedang login.

### 5. File checkout lama tidak konsisten dengan sistem aktif

`proses_checkout.php` menggunakan session `user_id`, sedangkan login menyimpan session `id`. File tersebut juga membaca kolom `judul_paket`, padahal tabel memakai `nama_paket`, dan path koneksinya tidak sesuai jika file berada di root.

Dampak: alur tersebut tidak dapat diandalkan dan sebaiknya dianggap kode lama yang tidak aktif.

Tindakan: Flutter tidak memakai file ini.

### 6. Konfirmasi pembayaran memakai kolom yang tidak ada

`admin/konfir_bayar.php` baris 6 memperbarui `status_bayar`, sedangkan tabel `orders` memiliki `status_pembayaran`.

Dampak: query gagal jika file tersebut dipakai.

Catatan: `admin/pesanan.php` memiliki alur lain yang memperbarui `status_pembayaran = 'Success'`. Gunakan alur itu dan hapus atau perbaiki file lama setelah pengujian regresi.

### 7. Status pesanan terpecah dan tidak konsisten

Tabel menyimpan:

- `status`
- `status_pembayaran`
- `status_progres`

Source memakai nilai campuran seperti `pending`, `Pending`, `Progres`, `Completed`, `done`, dan `Success`.

Dampak: badge, filter, dan logika selesai dapat berbeda antarhalaman.

Tindakan pada aplikasi: tampilkan `status_pembayaran` dan `status_progres` sebagai status utama. Kolom `status` tetap dikembalikan untuk kompatibilitas, tetapi tidak dijadikan sumber utama tampilan.

### 8. Email tidak mempunyai constraint unik

Aplikasi melakukan pengecekan email sebelum insert, tetapi database tidak mempunyai `UNIQUE INDEX` pada `users.email`.

Dampak: duplikasi masih mungkin terjadi akibat request bersamaan atau insert manual.

Perubahan index tidak dimasukkan karena permintaan saat ini adalah tidak mengubah struktur bisnis. Namun untuk produksi, constraint unik tetap direkomendasikan setelah data duplikat diperiksa.

### 9. Tidak ada CSRF pada aksi admin website

Beberapa update admin menggunakan form atau parameter URL tanpa token CSRF.

Dampak: admin yang sedang login dapat dipancing menjalankan perubahan dari halaman lain.

REST API tidak memperbaiki halaman admin lama. Ini pekerjaan keamanan website terpisah.

### 10. Versi runtime pada dump sudah tua

Dump dibuat dari PHP 7.2.34. API baru ditulis kompatibel dengan PHP 7.2+, tetapi deployment produksi sebaiknya memakai runtime yang masih didukung.

## Temuan kualitas kode

- `register.php` membuat variabel query insert pada baris 21–22 tetapi tidak mengeksekusinya; insert lain dilakukan lagi pada baris 35–36.
- `my_orders.php` memiliki markup tabel tersisa di bawah grid kartu dan menggunakan variabel `$row` di luar loop.
- Query invoice melakukan join berdasarkan nama paket, bukan ID. Perubahan nama paket dapat membuat invoice lama gagal dijoin.
- Beberapa output database tidak memakai `htmlspecialchars`, sehingga meningkatkan risiko XSS dari data tersimpan.
- Nomor rekening dan WhatsApp ditulis langsung di halaman invoice.
- Tidak ada rate limiting login.
- Tidak ada logging terstruktur untuk error API atau aktivitas admin.

## Keputusan implementasi

1. Website dan database tidak diganti.
2. Folder `api` ditambahkan sebagai lapisan baru.
3. Flutter hanya berkomunikasi dengan REST API, bukan langsung dengan MySQL.
4. Versi pertama Flutter berfokus pada pelanggan.
5. Admin tetap mengelola paket, pembayaran, progres, harga, dan tautan hasil melalui website.
6. Perubahan admin langsung terbaca di Flutter karena memakai database yang sama.
