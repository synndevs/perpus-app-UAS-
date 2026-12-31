<?php
$data = ['judul' => '', 'penulis' => '', 'kategori' => '', 'stok' => ''];
if ($route === 'buku/ubah') {
    $data = $db->one('SELECT * FROM buku WHERE id=?', [$id]) ?? redirect('buku', 'Data tidak ada');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $v = [trim($_POST['judul'] ?? ''), trim($_POST['penulis'] ?? ''), trim($_POST['kategori'] ?? ''), trim($_POST['stok'] ?? '')];
    if (in_array('', $v, true)) redirect($route . '/' . $id, 'Semua kolom wajib diisi');
    if (!ctype_digit($v[3])) redirect($route . '/' . $id, 'Stok harus angka 0 atau lebih');
    if ($route === 'buku/ubah') {
        $db->exec('UPDATE buku SET judul=?,penulis=?,kategori=?,stok=? WHERE id=?', [...$v, $id]);
    } else {
        $db->exec('INSERT INTO buku (judul,penulis,kategori,stok) VALUES (?,?,?,?)', $v);
    }
    redirect('buku', 'Data berhasil disimpan');
}
echo (new Form)->input('judul', 'Judul', 'text', $data['judul'])
    ->input('penulis', 'Penulis', 'text', $data['penulis'])
    ->input('kategori', 'Kategori', 'text', $data['kategori'])
    ->input('stok', 'Stok', 'number', $data['stok'])
    ->render($route === 'buku/ubah' ? 'Ubah Buku' : 'Tambah Buku', 'Simpan');
