<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $db->one('SELECT * FROM users WHERE email=?', [$_POST['email'] ?? '']);
    if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
        Auth::login($u);
        redirect('buku', 'Selamat datang, ' . $u['nama']);
    }
    redirect('auth/login', 'Email atau password salah');
}
echo (new Form)->input('email', 'Email', 'email')->input('password', 'Password', 'password')->render('Login', 'Masuk');
echo "<p class='text-center mt-3'><a class='underline' href='" . url('auth/register') . "'>Daftar akun baru</a></p>";
