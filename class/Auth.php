<?php
class Auth {
    public static function user() { return $_SESSION['user'] ?? null; }
    public static function isAdmin() { return (self::user()['role'] ?? '') === 'admin'; }
    public static function requireLogin() { if (!self::user()) redirect('auth/login'); }
    public static function requireAdmin() {
        if (!self::isAdmin()) { http_response_code(403); exit('403 - Khusus admin'); }
    }
    public static function login(array $u) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $u['id'], 'nama' => $u['nama'], 'role' => $u['role']];
    }
}
