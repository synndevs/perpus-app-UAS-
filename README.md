# Perpustakaan Digital - UAS Pemrograman Web
Aplikasi CRUD data buku dengan PHP OOP, modular, routing `.htaccess`, MySQL, dan Tailwind CSS (mobile first).

**Nama / NIM / Kelas:** (isi)

## Fitur
- Login, registrasi, logout; role **admin** (CRUD) dan **user** (baca)
- Pencarian, filter kategori, pagination (5 data per halaman)
- Password di-hash, prepared statement, token CSRF, escape output

## Struktur
    index.php        front controller + routing
    .htaccess        URL rewrite + proteksi folder
    config.php       koneksi database
    database.sql     tabel + data contoh
    class/           Database, Auth, Form
    module/auth/     login, register, logout
    module/buku/  index, tambah, ubah, hapus
    template/        header, footer
    screenshots/

## Penjelasan
Request diarahkan `.htaccess` ke `index.php`, dicocokkan dengan daftar route `/modul/aksi/id`,
dicek hak aksesnya, lalu modul dimuat di antara header dan footer.

## Instalasi (XAMPP)
1. Salin folder ke `htdocs/perpus-app`
2. Start Apache dan MySQL
3. Buat database `db_perpus`, import `database.sql`
4. Buka http://localhost/perpus-app/

## Akun Demo
| Role | Email | Password |
|---|---|---|
| admin | admin@demo.com | admin123 |
| user | user@demo.com | user1234 |

## Screenshot
![Login](screenshots/01-login.png)
![Register](screenshots/02-register.png)
![Daftar admin](screenshots/03-admin.png)
![Tambah](screenshots/04-tambah.png)
![Ubah](screenshots/05-ubah.png)
![Hapus](screenshots/06-hapus.png)
![Cari dan filter](screenshots/07-cari.png)
![Pagination](screenshots/08-pagination.png)
![Role user](screenshots/09-user.png)
![Mobile](screenshots/10-mobile.png)

## Video
(link YouTube)
