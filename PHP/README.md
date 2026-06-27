# Yolo CRUD - Level Expert 🐛

Proyek PHP Native CRUD dengan **6 bug tersembunyi level Expert** yang dirancang untuk latihan debugging lanjutan.

Berbeda dengan versi sebelumnya (Level Hard), semua bug di sini **tidak menghasilkan error syntax** dan sebagian besar **tampak bekerja secara normal** di permukaan — namun menyebabkan perilaku yang salah secara logis atau data yang tersimpan tidak sesuai.

---

## Setup

1. Import `database.sql` ke phpMyAdmin
2. Pastikan konfigurasi di `conn.php` sesuai environment kamu
3. Akses via `http://localhost/Yolo/`

---

## Daftar Bug (Untuk Instruktur)

| No | File | Level | Jenis Bug | Dampak |
|----|------|-------|-----------|--------|
| 1 | `conn.php` | Expert | Typo nama database (`yupi2` bukan `yolo`) | Semua query gagal dengan pesan membingungkan |
| 2 | `index.php` | Expert | Operator logika terbalik (`!=` vs `==`) di filter | Filter kategori menampilkan hasil kebalikan |
| 3 | `create.php` | Expert | Cast sebelum validasi (`(float)` sebelum `is_numeric`) | Harga kosong lolos validasi, tersimpan sebagai 0 |
| 4 | `create.php` | Expert | `is_active` dimasukkan langsung ke query + tipe `'i'` bukan `'d'` untuk harga | Celah SQL injection & harga desimal hilang tanpa error |
| 5 | `edit.php` | Expert | Jumlah variabel `bind_param` tidak cocok dengan jumlah `?` | `execute()` selalu gagal, update tidak pernah berhasil |
| 6 | `delete.php` | Expert | Klausa `WHERE id = ? OR is_active = 1` | Semua produk aktif ikut ter-nonaktifkan sekaligus |

---

## Petunjuk untuk Peserta

- Setiap halaman memiliki **setidaknya satu bug** yang wajib ditemukan dan diperbaiki.
- Gunakan `var_dump()`, `print_r()`, `$stmt->error`, dan `$conn->error` untuk investigasi.
- Perhatikan **perilaku aneh** meskipun tidak ada error merah yang muncul.
- Cek jumlah *affected rows* setelah operasi DELETE/UPDATE.
- Jangan hanya cari error PHP — bug logika jauh lebih berbahaya!

---

## Cara Menjalankan

```
http://localhost/Yolo/index.php
```
