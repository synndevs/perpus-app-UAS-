<?php
session_start();
require 'config.php';
require 'class/Database.php';
require 'class/Auth.php';
require 'class/Form.php';

define('BASE', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));
function url($p = '') { return BASE . '/' . $p; }
function e($s) { return htmlspecialchars((string) $s, ENT_QUOTES); }
function redirect($p, $msg = null) {
    if ($msg) $_SESSION['flash'] = $msg;
    header('Location: ' . url($p));
    exit;
}

$_SESSION['csrf'] ??= bin2hex(random_bytes(16));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
    exit('Token tidak valid, muat ulang halaman.');
}

// Routing: /modul/aksi/id
$routes = ['auth/login', 'auth/register', 'auth/logout', 'buku/index', 'buku/tambah', 'buku/ubah', 'buku/hapus'];
$seg = explode('/', trim($_GET['url'] ?? '', '/'));
$route = ($seg[0] ?: 'buku') . '/' . ($seg[1] ?? 'index');
$id = (int) ($seg[2] ?? 0);
$db = new Database($config);

if (!in_array($route, $routes)) {
    http_response_code(404);
    exit('404 - Halaman tidak ditemukan');
}
if (!in_array($route, ['auth/login', 'auth/register'])) Auth::requireLogin();
if (in_array($route, ['buku/tambah', 'buku/ubah', 'buku/hapus'])) Auth::requireAdmin();

ob_start();
require "module/$route.php";
$content = ob_get_clean();
require 'template/header.php';
echo $content;
require 'template/footer.php';
