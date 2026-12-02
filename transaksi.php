<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();
$userName = $_SESSION['user_name'] ?? 'Pengguna';
$initial = strtoupper(substr($userName, 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Kelola pemasukan dan pengeluaran di DuitKu.">
<title>Transaksi | DuitKu</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css"><script src="js/transaksi.js" defer></script>
</head>
<body><div class="app-shell">
<aside class="sidebar" id="sidebar">
<a class="brand" href="dashboard.php"><span class="brand-mark"><span class="icon-wallet">₮</span></span><span><strong>DuitKu</strong><small>Keuangan pribadi</small></span></a>
<div class="menu-label">MENU UTAMA</div>
<nav class="nav-menu" aria-label="Navigasi utama">
<a class="nav-link" href="dashboard.php"><span class="nav-icon">▦</span>Dashboard</a>
<a class="nav-link active" href="transaksi.php"><span class="nav-icon">⇄</span>Transaksi</a>
<a class="nav-link" href="kategori.php"><span class="nav-icon">▤</span>Kategori</a>
<a class="nav-link" href="laporan.php"><span class="nav-icon">▥</span>Laporan</a>
<a class="nav-link" href="dashboard.php#profil-tim"><span class="nav-icon">♙</span>Profil Tim</a>
</nav>
<div class="sidebar-bottom"><div class="help-card"><div class="help-icon">✦</div><strong>Kelola uang lebih baik</strong><p>Catat setiap pemasukan dan pengeluaranmu.</p></div>
<div class="profile"><div class="avatar"><?= htmlspecialchars($initial, ENT_QUOTES, 'UTF-8') ?></div><div class="profile-info"><strong><?= htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') ?></strong><small>Akun pribadi</small></div><a href="auth/logout.php" class="logout-button" title="Keluar dari akun" aria-label="Keluar dari akun"><span aria-hidden="true">↪</span>Keluar</a></div></div>
</aside>
<main class="main-content">
<header class="topbar"><button class="mobile-menu" id="menuToggle" aria-label="Buka menu">☰</button><div><p class="eyebrow">KEUANGAN PRIBADI</p><h1>Transaksi</h1><p class="page-subtitle">Catat dan kelola semua pemasukan serta pengeluaranmu.</p></div><div class="topbar-actions"><button class="icon-button" aria-label="Notifikasi">♧</button><div class="top-avatar"><?= htmlspecialchars($initial, ENT_QUOTES, 'UTF-8') ?></div></div></header>
<section class="transaction-summary">
<article class="summary-card"><div class="card-top"><span class="summary-label">Total pemasukan</span><span class="card-icon income-icon">↙</span></div><h3 id="totalIncome">Rp 0</h3><p class="card-note">Bulan ini</p></article>
<article class="summary-card"><div class="card-top"><span class="summary-label">Total pengeluaran</span><span class="card-icon expense-icon">↗</span></div><h3 id="totalExpense">Rp 0</h3><p class="card-note">Bulan ini</p></article>
<article class="summary-card"><div class="card-top"><span class="summary-label">Jumlah transaksi</span><span class="card-icon balance-icon">⇄</span></div><h3 id="totalCount">0 transaksi</h3><p class="card-note">Tercatat bulan ini</p></article>
</section>
<section class="panel transaction-page-panel">
<div class="transaction-toolbar"><div><h2>Semua transaksi</h2><p>Riwayat pemasukan dan pengeluaran</p></div><button class="add-transaction-btn" id="openTransaction">＋ Tambah transaksi</button></div>
<div class="transaction-filters">
<label class="search-field">⌕ <input id="searchTransaction" type="search" placeholder="Cari transaksi..."></label>
<select id="filterType" aria-label="Filter jenis"><option value="">Semua jenis</option><option value="Pemasukan">Pemasukan</option><option value="Pengeluaran">Pengeluaran</option></select>
<select id="filterCategory" aria-label="Filter kategori"><option value="">Semua kategori</option></select>
</div>
<div class="transaction-actions"><span id="selectedInfo">Belum ada transaksi dipilih</span><div><button type="button" id="editSelectedTransaction" disabled>✎ Edit</button><button type="button" id="deleteSelectedTransaction" disabled>Hapus</button></div></div>
<div class="table-scroll"><table><thead><tr><th>TRANSAKSI</th><th>KATEGORI</th><th>TANGGAL</th><th>JENIS</th><th class="align-right">NOMINAL</th><th>AKSI</th></tr></thead><tbody id="transactionRows"></tbody></table></div>
<div class="empty-state" id="emptyState">Belum ada transaksi. Silakan tambahkan transaksi pertamamu.</div>
</section>
<footer class="footer">© 2026 DuitKu · Pencatatan Keuangan Pribadi <span>Dirancang untuk mengelola keuangan lebih bijak.</span></footer>
</main></div>
<div class="modal-backdrop" id="transactionModal" hidden><section class="transaction-modal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
<div class="modal-heading"><div><span class="modal-kicker">KEUANGAN PRIBADI</span><h2 id="modalTitle">Tambah transaksi</h2></div><button class="modal-close" id="closeModal" aria-label="Tutup">×</button></div>
<form id="transactionForm">
<label>Jenis transaksi<select id="transactionType"><option value="Pemasukan">Pemasukan</option><option value="Pengeluaran">Pengeluaran</option></select></label>
<label>Nama transaksi<input id="transactionName" type="text" placeholder="Contoh: Gaji bulanan" required maxlength="60"></label>
<div class="form-two"><label>Kategori<select id="transactionCategory"><option value="">Tanpa kategori</option></select></label><label>Nominal (Rp)<input id="transactionAmount" type="number" min="1" step="1" placeholder="100000" required></label></div>
<label>Tanggal<input id="transactionDate" type="date" required></label>
<button class="modal-submit" type="submit">Simpan transaksi</button>
</form></section></div>
<div class="dk-popup-backdrop" id="dkToast" hidden><div class="dk-popup"><div class="dk-popup-icon" id="dkToastIcon">✓</div><h3 id="dkToastTitle">Berhasil!</h3><p id="dkToastMessage"></p><button type="button" id="dkToastClose">Oke, mengerti</button></div></div>
<div class="dk-popup-backdrop" id="dkConfirm" hidden><div class="dk-popup"><div class="dk-popup-icon danger">!</div><h3>Hapus transaksi?</h3><p id="dkConfirmMessage">Transaksi ini akan dihapus permanen.</p><div class="dk-popup-actions"><button type="button" class="cancel" id="dkConfirmCancel">Batal</button><button type="button" class="danger-button" id="dkConfirmDelete">Ya, hapus</button></div></div></div>
</body></html>
