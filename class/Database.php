<?php
class Database {
    private mysqli $conn;
    public function __construct(array $c) {
        $this->conn = new mysqli($c['host'], $c['username'], $c['password'], $c['db_name']);
        $this->conn->set_charset('utf8mb4');
    }
    // Semua query memakai prepared statement
    private function run(string $sql, array $p = []): mysqli_stmt {
        $st = $this->conn->prepare($sql);
        if ($p) $st->bind_param(str_repeat('s', count($p)), ...$p);
        $st->execute();
        return $st;
    }
    public function all($sql, $p = []) { return $this->run($sql, $p)->get_result()->fetch_all(MYSQLI_ASSOC); }
    public function one($sql, $p = []) { return $this->all($sql, $p)[0] ?? null; }
    public function exec($sql, $p = []) { $this->run($sql, $p); }
}
