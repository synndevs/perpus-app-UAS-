<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db->exec('DELETE FROM buku WHERE id=?', [$id]);
    redirect('buku', 'Data berhasil dihapus');
}
redirect('buku');
