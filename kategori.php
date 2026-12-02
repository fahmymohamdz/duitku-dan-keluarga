<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();

$userName = $_SESSION['user_name'] ?? 'Pengguna';
$initial = strtoupper(substr($userName, 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kategori | DuitKu</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="css/style.css">
<script src="js/kategori.js" defer></script>

<style>
.profile {
    display: flex;
    align-items: center;
    gap: 12px;
    width: 100%;
}

.profile-info {
    flex: 1;
    min-width: 0;
}

.profile-info strong {
    display: block;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
</style>
</head>

<body>
<div class="app-shell">

<aside class="sidebar" id="sidebar">

<a class="brand" href="dashboard.php">
    <span class="brand-mark"><span class="icon-wallet">₮</span></span>
    <span>
        <strong>DuitKu</strong>
        <small>Keuangan pribadi</small>
    </span>
</a>

<div class="menu-label">MENU UTAMA</div>

<nav class="nav-menu" aria-label="Navigasi utama">

<a class="nav-link" href="dashboard.php">
    <span class="nav-icon">▦</span>Dashboard
</a>

<a class="nav-link" href="transaksi.php">
    <span class="nav-icon">⇄</span>Transaksi
</a>

<a class="nav-link active" href="kategori.php">
    <span class="nav-icon">▤</span>Kategori
</a>

<a class="nav-link" href="laporan.php">
    <span class="nav-icon">▥</span>Laporan
</a>

<a class="nav-link" href="dashboard.php#profil-tim">
    <span class="nav-icon">♙</span>Profil Tim
</a>

</nav>

<div class="sidebar-bottom">

    <div class="help-card">
        <div class="help-icon">✦</div>
        <strong>Kelola uang lebih baik</strong>
        <p>Atur kategori agar transaksi lebih rapi.</p>
    </div>

    <div class="profile">

        <div class="avatar">
            <?= htmlspecialchars($initial, ENT_QUOTES, 'UTF-8') ?>
        </div>

        <div class="profile-info">
            <strong>
                <?= htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') ?>
            </strong>
            <small>Akun pribadi</small>
        </div>

        <a href="auth/logout.php"
           class="logout-button"
           title="Keluar dari akun"
           aria-label="Keluar dari akun">
            <span aria-hidden="true">↪</span>
            Keluar
        </a>

    </div>

</div>
</aside>

<main class="main-content">

<header class="topbar">

    <button class="mobile-menu" id="menuToggle" aria-label="Buka menu">☰</button>

    <div>
        <p class="eyebrow">KEUANGAN PRIBADI</p>
        <h1>Kategori</h1>
        <p class="page-subtitle">
            Kelompokkan transaksi agar keuangan lebih mudah dipantau.
        </p>
    </div>

    <div class="topbar-actions">
        <button class="icon-button" aria-label="Notifikasi">♧</button>
        <div class="top-avatar">
            <?= htmlspecialchars($initial, ENT_QUOTES, 'UTF-8') ?>
        </div>
    </div>

</header>

<section class="category-overview">

    <article class="summary-card">
        <div class="card-top">
            <span class="summary-label">Total kategori</span>
            <span class="card-icon balance-icon">▤</span>
        </div>
        <h3 id="totalCategories">10 kategori</h3>
        <p class="card-note">Kategori yang tersedia</p>
    </article>

    <article class="summary-card">
        <div class="card-top">
            <span class="summary-label">Kategori pemasukan</span>
            <span class="card-icon income-icon">↙</span>
        </div>
        <h3 id="incomeCategories">4 kategori</h3>
        <p class="card-note">Untuk uang yang masuk</p>
    </article>

    <article class="summary-card">
        <div class="card-top">
            <span class="summary-label">Kategori pengeluaran</span>
            <span class="card-icon expense-icon">↗</span>
        </div>
        <h3 id="expenseCategories">6 kategori</h3>
        <p class="card-note">Untuk uang yang keluar</p>
    </article>

</section>

<section class="panel category-panel">

    <div class="category-toolbar">
        <div>
            <h2>Daftar kategori</h2>
            <p>Kelola kategori pemasukan dan pengeluaranmu</p>
        </div>

        <button class="add-transaction-btn" id="addCategory">
            ＋ Tambah kategori
        </button>
    </div>

    <div class="category-tabs">

        <button class="category-tab active" data-tab="Semua">
            Semua kategori <span id="allCount">10</span>
        </button>

        <button class="category-tab" data-tab="Pemasukan">
            Pemasukan <span id="inCount">4</span>
        </button>

        <button class="category-tab" data-tab="Pengeluaran">
            Pengeluaran <span id="outCount">6</span>
        </button>

    </div>

    <div class="category-grid" id="categoryGrid"></div>

    <div class="empty-state" id="categoryEmpty" hidden>
        Belum ada kategori pada pilihan ini.
    </div>

</section>

<p class="demo-notice-page">
    Mode demonstrasi: perubahan kategori masih menggunakan penyimpanan sementara browser.
</p>

<footer class="footer">
    © 2026 DuitKu · Pencatatan Keuangan Pribadi
    <span>Dirancang untuk mengelola keuangan lebih bijak.</span>
</footer>

</main>
</div>

<div class="modal-backdrop" id="categoryModal" hidden>

<section class="transaction-modal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="categoryModalTitle">

    <div class="modal-heading">
        <div>
            <span class="modal-kicker">PENGELOLAAN KATEGORI</span>
            <h2 id="categoryModalTitle">Tambah kategori</h2>
        </div>

        <button class="modal-close" id="closeCategoryModal" aria-label="Tutup">×</button>
    </div>

    <form id="categoryForm">

        <label>
            Nama kategori
            <input id="categoryName" type="text" placeholder="Contoh: Pendidikan" maxlength="35" required>
        </label>

        <label>
            Jenis kategori
            <select id="categoryType">
                <option value="Pengeluaran">Pengeluaran</option>
                <option value="Pemasukan">Pemasukan</option>
            </select>
        </label>

        <div class="form-two">

            <label>
                Ikon
                <select id="categoryIcon">
                    <option value="◈">◈ Umum</option>
                    <option value="⌂">⌂ Rumah</option>
                    <option value="♧">♧ Makanan</option>
                    <option value="↗">↗ Transportasi</option>
                    <option value="▣">▣ Belanja</option>
                    <option value="✦">✦ Gaji / Bonus</option>
                    <option value="♡">♡ Kesehatan</option>
                </select>
            </label>

            <label>
                Warna
                <select id="categoryColor">
                    <option value="sage">Sage</option>
                    <option value="blue">Biru</option>
                    <option value="amber">Kuning</option>
                    <option value="rose">Merah muda</option>
                    <option value="violet">Ungu</option>
                </select>
            </label>

        </div>

        <button class="modal-submit" type="submit">
            Simpan kategori
        </button>

    </form>
</section>
</div>

</body>
</html>
