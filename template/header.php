<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Perpustakaan Digital</title>
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
</head>
<body class="bg-slate-100 text-slate-800">
<nav class="bg-indigo-700 text-white p-4 flex flex-col sm:flex-row sm:justify-between gap-2">
  <a href="<?= url() ?>" class="font-bold">Perpustakaan Digital</a>
  <?php if ($u = Auth::user()): ?>
    <span><?= e($u['nama']) ?> (<?= e($u['role']) ?>) · <a class="underline" href="<?= url('auth/logout') ?>">Logout</a></span>
  <?php endif ?>
</nav>
<main class="max-w-5xl mx-auto p-4">
<?php if (!empty($_SESSION['flash'])): ?>
  <p class="mb-3 p-3 rounded-lg bg-amber-100"><?= e($_SESSION['flash']) ?></p>
<?php unset($_SESSION['flash']); endif ?>
