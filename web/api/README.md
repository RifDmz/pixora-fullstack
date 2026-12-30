# Pixora Studio REST API

API ini ditambahkan ke website PHP lama tanpa mengubah tabel bisnis `users`, `paket`, dan `orders`.

## Persyaratan

- PHP 7.2+ dengan ekstensi `mysqli` dan `mysqlnd`
- Apache `mod_rewrite` untuk URL rapi
- Database `pixora_db` dari `pixora_db.sql`

## Konfigurasi produksi

Set environment variable berikut di server:

- `PIXORA_DB_HOST`
- `PIXORA_DB_PORT`
- `PIXORA_DB_USER`
- `PIXORA_DB_PASS`
- `PIXORA_DB_NAME`
- `PIXORA_APP_KEY` — wajib diganti dengan string acak panjang
- `PIXORA_BANK_NAME`
- `PIXORA_BANK_ACCOUNT`
- `PIXORA_BANK_HOLDER`
- `PIXORA_WHATSAPP`

Tanpa environment variable, API memakai konfigurasi lokal XAMPP yang sama dengan website lama.

## URL

Jika folder website bernama `pixora` di `htdocs`:

- Emulator Android: `http://10.0.2.2/pixora/api`
- Perangkat fisik: `http://IP-LAPTOP/pixora/api`
- Hosting: `https://domain.com/api`

Jika rewrite tidak aktif, gunakan fallback:

`http://localhost/pixora/api/index.php?route=packages`

## Endpoint utama

- `GET /health`
- `POST /auth/register`
- `POST /auth/login`
- `POST /auth/logout`
- `GET /auth/me`
- `GET /packages`
- `GET /packages/{id}`
- `GET /orders`
- `POST /orders`
- `GET /orders/{id}`
- `GET /orders/{id}/invoice`
- `GET /profile`
- `PUT /profile`

Endpoint terlindungi membutuhkan header:

`Authorization: Bearer TOKEN`

## Contoh login

```json
{
  "email": "user@email.com",
  "password": "password-user"
}
```

## Contoh membuat pesanan

```json
{
  "package_id": 1,
  "description": "Makaroni kemasan 250 gram",
  "payment_method": "Transfer Bank"
}
```
