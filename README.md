# Portal Akademik Yonsei - Final Tugas Web

Project ini dibuat ulang agar sesuai dengan ketentuan tugas:
- Bootstrap untuk tampilan, form, tabel, dan button
- Login dan logout
- SweetAlert2 untuk notifikasi
- DataTables.net untuk tampilan data KRS
- Validasi form sebelum submit
- Database MySQL

## Akun demo
- Email: `gaida@example.com`
- Password: `password123`

## Cara menjalankan
1. Simpan folder ini ke `htdocs`, misalnya `htdocs/portal_akademik_yonsei_final`
2. Jalankan Apache dan MySQL dari XAMPP
3. Import file `database.sql` ke phpMyAdmin
4. Buka `http://localhost/portal_akademik_yonsei_final/index.php`

## Halaman utama
- `index.php` : login
- `register.php` : registrasi
- `dashboard.php` : dashboard mahasiswa
- `profil.php` : edit profil dan upload foto
- `krs.php` : pengambilan KRS + DataTables + export
- `kalender.php` : kalender akademik
