# Pixora Studio — Web + REST API + Flutter

Paket ini berisi:

- `backend_web/`: source website asli beserta REST API baru pada folder `api/`.
- `mobile_app/`: source aplikasi Flutter pelanggan dengan tema visual dari desain mobile.
- `docs/`: audit, pemetaan halaman, kontrak API, dan panduan pengujian.

## Prinsip implementasi

- Website dan database tetap menjadi sumber utama.
- REST API tidak mengubah nama paket, harga, atau status bisnis.
- Flutter tidak pernah mengakses MySQL secara langsung.
- Admin tetap memakai dashboard website.
- Pelanggan memakai Flutter untuk login, memesan, melihat invoice, memantau progres, dan membuka hasil.

Mulai dari `docs/04_SETUP_RUNBOOK.md`.
