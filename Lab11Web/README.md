# Lab10Web - Praktikum 10 dan 11

Satu project PHP modular yang dikembangkan bertahap:
- **Praktikum 10:** PHP OOP, class `Database` dan `Form`, front controller, routing whitelist, template, CRUD artikel
- **Praktikum 11:** registrasi, login, logout, session, hak akses (role)

## Struktur
```
Lab10Web/
├── .htaccess
├── config.php
├── index.php                 (front controller + router)
├── class/    Database.php, Form.php, Auth.php
├── module/
│   ├── artikel/   index, tambah, ubah, hapus
│   ├── auth/      register, login, logout
│   ├── dashboard/ index
│   ├── profil/    index
│   └── admin/     kelola
├── template/ header.php, sidebar.php, footer.php
└── sql/      database.sql, migrasi_users.sql
```

## Cara Menjalankan
1. Taruh folder `Lab10Web` di `htdocs` (XAMPP). Nyalakan Apache dan MySQL.
2. Import `sql/database.sql` lewat phpMyAdmin.
3. Cek `config.php` (user/password MySQL).
4. Buka `http://localhost/Lab10Web/`.

## Skema Tabel
**artikel:** id (PK), judul, isi.
**users:** id (PK), nama, email (UNIQUE), password_hash (VARCHAR 255), role (VARCHAR 20, default `user`).

## Daftar Route
| Route | Akses |
|---|---|
| /artikel/index | publik |
| /artikel/tambah, /ubah, /hapus | wajib login |
| /auth/register, /auth/login, /auth/logout | publik |
| /dashboard/index, /profil/index | wajib login |
| /admin/kelola | login + role admin (403 jika bukan) |

## Akun Admin Uji
Daftar lewat `/auth/register`, lalu di phpMyAdmin:
`UPDATE users SET role = 'admin' WHERE email = 'email-lu@example.com';`

## Screenshot
(Tempel: struktur direktori, registrasi, hash di database, login, dashboard, logout, akses tanpa login, uji role)

## Kendala dan Solusi
(Isi dengan kendala yang benar-benar lu alami, minimal dua.)

---
## Jawaban Pertanyaan Praktikum 11
1. **Autentikasi vs otorisasi:** autentikasi memastikan siapa pengguna; otorisasi menentukan apa yang boleh diakses.
2. **Password tidak disimpan teks biasa:** jika database bocor, semua password langsung terbaca. Hash satu arah lebih aman.
3. **password_hash() vs password_verify():** yang pertama membuat hash (dengan salt) untuk disimpan; yang kedua mencocokkan password input dengan hash tersimpan.
4. **session_start():** memulai/melanjutkan session dan mengirim cookie session ID lewat header, jadi harus sebelum output, kalau tidak muncul *headers already sent*.
5. **session_regenerate_id(true):** mengganti session ID setelah login untuk mencegah session fixation; `true` menghapus session lama.
6. **Data di session:** id, nama, email, role. Jangan simpan password atau password_hash.
7. **Dashboard dicek di server:** kode sisi klien bisa dimanipulasi, hanya pemeriksaan server yang bisa dipercaya.
8. **Sembunyikan menu vs batasi route:** menyembunyikan menu hanya tampilan, URL tetap bisa diketik; pembatasan route menolak akses di server.
9. **Role tidak bebas dipilih saat registrasi:** siapa pun bisa jadi admin dan mengambil alih hak tertinggi.
10. **Alur login sampai dashboard:** POST email+password, `findUserByEmail()`, `password_verify()`, `session_regenerate_id(true)`, simpan ke `$_SESSION["user"]`, redirect ke dashboard, router `Auth::requireLogin()`, dashboard menampilkan data session.
