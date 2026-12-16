# Kebijakan Keamanan

## Melaporkan Celah

Jangan membuka issue publik untuk masalah keamanan. Laporkan secara privat ke pemilik repositori
dengan deskripsi, langkah reproduksi, dan dampaknya.

## Data Sensitif

- `.env` — kredensial database, `APP_KEY`, **Midtrans server key**, **Google client secret**.
- `storage/app/public` dan `public/storage` — foto unggahan penyewa (data pribadi).
- Jangan pakai kunci Midtrans/Google produksi saat pengembangan.

## Praktik Aman

- Gunakan kunci *sandbox* Midtrans untuk pengujian.
- Batasi akses panel admin dan rotasi kredensial secara berkala.
