# Perpustakaan Digital - UAS Pemrograman Web
Aplikasi CRUD data buku dengan PHP OOP, modular, routing `.htaccess`, MySQL, dan Tailwind CSS (mobile first).

**Fachmi Amrullah / 312510246 / Kelas:** (I251B)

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
![Login](pictures/01-login.png)
![Register](pictures/02-register.png)
![Daftar admin](pictures/03-admin.png)
![Tambah](pictures/04-tambah.png)
![Ubah](pictures/05-ubah.png)
![Hapus](pictures/06-hapus.png)
![Cari dan filter](pictures/07-cari.png)
![Pagination](pictures/08-pagination.png)
![Role user](pictures/09-user.png)
![Mobile](pictures/10-mobile.png)

## Video
https://youtu.be/H4lI9-v603M?si=CcrtLXlMOjEGhS_V

