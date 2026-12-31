<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    if (!$nama || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 8)
        redirect('auth/register', 'Lengkapi data, password minimal 8 karakter');
    if ($db->one('SELECT id FROM users WHERE email=?', [$email]))
        redirect('auth/register', 'Email sudah terdaftar');
    $db->exec('INSERT INTO users (nama,email,password_hash) VALUES (?,?,?)', [$nama, $email, password_hash($pass, PASSWORD_DEFAULT)]);
    redirect('auth/login', 'Registrasi berhasil, silakan login');
}
echo (new Form)->input('nama', 'Nama')->input('email', 'Email', 'email')->input('password', 'Password (min. 8)', 'password')->render('Registrasi', 'Daftar');
echo "<p class='text-center mt-3'><a class='underline' href='" . url('auth/login') . "'>Sudah punya akun? Login</a></p>";
