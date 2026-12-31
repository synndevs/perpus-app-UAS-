<?php
$q = trim($_GET['q'] ?? '');
$kat = $_GET['kategori'] ?? '';
$where = 'WHERE (judul LIKE ? OR penulis LIKE ?)';
$p = ["%$q%", "%$q%"];
if ($kat !== '') { $where .= ' AND kategori=?'; $p[] = $kat; }

$limit = 5;
$total = $db->one("SELECT COUNT(*) n FROM buku $where", $p)['n'];
$pages = max(1, (int) ceil($total / $limit));
$page = min($pages, max(1, (int) ($_GET['page'] ?? 1)));
$offset = ($page - 1) * $limit;
$rows = $db->all("SELECT * FROM buku $where ORDER BY id DESC LIMIT $limit OFFSET $offset", $p);
$cats = $db->all('SELECT DISTINCT kategori FROM buku ORDER BY kategori');
?>
<form class="flex flex-col sm:flex-row gap-2 mb-3" action="<?= url('buku') ?>">
  <input class="<?= Form::CSS ?>" name="q" value="<?= e($q) ?>" placeholder="Cari judul / penulis">
  <select class="<?= Form::CSS ?> sm:w-52" name="kategori">
    <option value="">Semua kategori</option>
    <?php foreach ($cats as $c): ?>
      <option <?= $c['kategori'] === $kat ? 'selected' : '' ?>><?= e($c['kategori']) ?></option>
    <?php endforeach ?>
  </select>
  <button class="bg-indigo-600 text-white rounded-lg px-4 py-2">Cari</button>
</form>
<?php if (Auth::isAdmin()): ?>
  <a class="inline-block mb-3 bg-emerald-600 text-white rounded-lg px-4 py-2" href="<?= url('buku/tambah') ?>">+ Tambah Buku</a>
<?php endif ?>
<div class="grid gap-3 md:grid-cols-2">
<?php foreach ($rows as $r): ?>
  <article class="bg-white rounded-xl shadow p-4 break-words">
    <span class="text-xs text-indigo-600"><?= e($r['kategori']) ?></span>
    <h2 class="font-bold"><?= e($r['judul']) ?></h2>
    <p class="text-sm">Penulis: <?= e($r['penulis']) ?><br>Stok: <?= e($r['stok']) ?></p>
    <?php if (Auth::isAdmin()): ?>
      <div class="flex gap-3 mt-3">
        <a class="text-indigo-600" href="<?= url('buku/ubah/' . $r['id']) ?>">Ubah</a>
        <form method="post" action="<?= url('buku/hapus/' . $r['id']) ?>" onsubmit="return confirm('Hapus buku ini?')">
          <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
          <button class="text-red-600">Hapus</button>
        </form>
      </div>
    <?php endif ?>
  </article>
<?php endforeach ?>
</div>
<?php if (!$rows): ?><p>Data tidak ditemukan.</p><?php endif ?>
<div class="flex flex-wrap gap-2 mt-4">
<?php for ($i = 1; $i <= $pages; $i++): ?>
  <a class="px-3 py-1 rounded <?= $i === $page ? 'bg-indigo-600 text-white' : 'bg-white' ?>" href="<?= url('buku') . '?' . e(http_build_query(['q' => $q, 'kategori' => $kat, 'page' => $i])) ?>"><?= $i ?></a>
<?php endfor ?>
</div>
