# Kontrak REST API Pixora

Base path: `/api`

Semua respons:

```json
{
  "success": true,
  "message": "Pesan",
  "data": {}
}
```

Respons error:

```json
{
  "success": false,
  "message": "Data belum valid",
  "errors": {
    "field": "Penjelasan"
  }
}
```

## Endpoint

| Method | Endpoint | Auth | Fungsi |
|---|---|---:|---|
| GET | `/health` | Tidak | Pemeriksaan API dan database |
| POST | `/auth/register` | Tidak | Membuat user role pelanggan |
| POST | `/auth/login` | Tidak | Login dan memperoleh bearer token |
| POST | `/auth/logout` | Ya | Respons logout; aplikasi menghapus token |
| GET | `/auth/me` | Ya | Pengguna aktif |
| GET | `/packages` | Tidak | Paket dari tabel `paket` |
| GET | `/packages/{id}` | Tidak | Detail paket |
| GET | `/orders` | Ya | Semua pesanan milik pengguna |
| POST | `/orders` | Ya | Membuat pesanan |
| GET | `/orders/{id}` | Ya | Detail pesanan milik pengguna |
| GET | `/orders/{id}/invoice` | Ya | Invoice dan data konfirmasi WhatsApp |
| GET | `/profile` | Ya | Profil |
| PUT | `/profile` | Ya | Update nama dan WhatsApp |

## Register

```json
{
  "fullname": "Nama Pelanggan",
  "phone": "08123456789",
  "email": "pelanggan@email.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

## Login

```json
{
  "email": "pelanggan@email.com",
  "password": "password123"
}
```

Gunakan token:

`Authorization: Bearer TOKEN`

## Membuat pesanan

```json
{
  "package_id": 1,
  "description": "Makaroni kemasan 250 gram",
  "payment_method": "Transfer Bank"
}
```

API mengambil nama paket dan harga dari tabel `paket`, bukan dari nilai yang dikirim Flutter. Email dan WhatsApp diambil dari akun aktif. Ini mencegah aplikasi memalsukan harga.

## Token

Token ditandatangani HMAC dan berlaku tujuh hari. Implementasi ini tidak membutuhkan tabel token baru, sehingga struktur database bisnis tetap sama. Logout dilakukan dengan menghapus token dari secure storage. Untuk kebutuhan pencabutan token server-side, tambahkan tabel token pada fase berikutnya.
