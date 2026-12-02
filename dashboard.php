<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();

date_default_timezone_set('Asia/Jakarta');

$userId = current_user_id();
$userName = $_SESSION['user_name'] ?? 'Pengguna';
$userInitial = strtoupper(substr($userName, 0, 1));

$monthStart = new DateTimeImmutable('first day of this month');
$nextMonth = $monthStart->modify('+1 month');
$sixMonthStart = $monthStart->modify('-5 months');

$summaryStmt = $pdo->prepare("
    SELECT
        COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) AS income,
        COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) AS expense,
        COUNT(*) AS total_count
    FROM transactions
    WHERE user_id = ? AND transaction_date >= ? AND transaction_date < ?
");
$summaryStmt->execute([$userId, $monthStart->format('Y-m-d'), $nextMonth->format('Y-m-d')]);
$summary = $summaryStmt->fetch() ?: ['income' => 0, 'expense' => 0, 'total_count' => 0];
$totalIncome = (float)$summary['income'];
$totalExpense = (float)$summary['expense'];
$totalBalance = $totalIncome - $totalExpense;

$chartStmt = $pdo->prepare("
    SELECT DATE_FORMAT(transaction_date, '%Y-%m') AS month_key,
           SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END) AS income,
           SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) AS expense
    FROM transactions
    WHERE user_id = ? AND transaction_date >= ? AND transaction_date < ?
    GROUP BY DATE_FORMAT(transaction_date, '%Y-%m')
    ORDER BY month_key
");
$chartStmt->execute([$userId, $sixMonthStart->format('Y-m-d'), $nextMonth->format('Y-m-d')]);
$chartRows = [];
foreach ($chartStmt->fetchAll() as $row) $chartRows[$row['month_key']] = $row;

$chartLabels = [];
$chartIncome = [];
$chartExpense = [];
for ($i = 0; $i < 6; $i++) {
    $month = $sixMonthStart->modify("+{$i} months");
    $key = $month->format('Y-m');
    $chartLabels[] = $month->format('M');
    $chartIncome[] = (float)($chartRows[$key]['income'] ?? 0);
    $chartExpense[] = (float)($chartRows[$key]['expense'] ?? 0);
}

$recentStmt = $pdo->prepare("
    SELECT t.id, t.type, t.title, t.amount, t.transaction_date,
           COALESCE(c.name, 'Tanpa kategori') AS category
    FROM transactions t
    LEFT JOIN categories c ON c.id = t.category_id AND c.user_id = t.user_id
    WHERE t.user_id = ?
    ORDER BY t.transaction_date DESC, t.id DESC
    LIMIT 6
");
$recentStmt->execute([$userId]);
$recentTransactions = $recentStmt->fetchAll();

$expensePercent = ($totalIncome > 0) ? min(100, ($totalExpense / $totalIncome) * 100) : 0;
$monthLabel = $monthStart->format('F Y');
$monthLabelId = [
    'January'=>'Januari','February'=>'Februari','March'=>'Maret','April'=>'April',
    'May'=>'Mei','June'=>'Juni','July'=>'Juli','August'=>'Agustus',
    'September'=>'September','October'=>'Oktober','November'=>'November','December'=>'Desember'
][$monthStart->format('F')] . ' ' . $monthStart->format('Y');
function duitku_rupiah($value): string {
    return 'Rp ' . number_format((float)$value, 0, ',', '.');
}
function duitku_date($value): string {
    $date = new DateTimeImmutable($value);
    $months = [1=>'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    return $date->format('d') . ' ' . $months[(int)$date->format('n')] . ' ' . $date->format('Y');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="DuitKu membantu mencatat dan memantau keuangan pribadi.">
    <title>Dashboard | DuitKu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="js/script.js" defer></script>

    <style>
        /* PROFIL TIM DUITKU */
        .team-section {
            margin: 32px 0;
            scroll-margin-top: 30px;
        }

        .team-section .section-heading {
            margin-bottom: 20px;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .team-card {
            background: #fff;
            border: 1px solid #e8ece8;
            border-radius: 18px;
            padding: 24px;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .team-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 28px rgba(0,0,0,.06);
        }

        .team-avatar {
            width: 88px;
            height: 88px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e5efe6;
            color: #315b42;
            font-size: 30px;
            font-weight: 800;
            margin-bottom: 14px;
        }

        .team-photo {
            width: 88px;
            height: 88px;
            border-radius: 50%;
            object-fit: cover;
            object-position: center;
            display: block;
            margin-bottom: 14px;
            border: 2px solid #e5efe6;
        }

        .team-role {
            display: inline-block;
            color: #477a55;
            background: #edf5ee;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .team-card h3 {
            margin: 12px 0 4px;
            font-size: 18px;
            color: #26352c;
        }

        .team-study {
            color: #849087;
            font-size: 13px;
            margin: 0;
        }

        .team-divider {
            border-top: 1px solid #edf0ed;
            margin: 18px 0;
        }

        .team-card strong {
            font-size: 13px;
        }

        .team-card ul {
            padding-left: 18px;
            margin-bottom: 0;
            color: #68756c;
            font-size: 13px;
            line-height: 1.9;
        }

        .team-intro {
            color: #718078;
            font-size: 14px;
            line-height: 1.7;
            margin: 0 0 20px;
        }

        /* Tombol keluar akun */
        .logout-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 7px 10px;
            border: 1px solid #e7ece8;
            border-radius: 8px;
            background: #fff;
            color: #68776d !important;
            text-decoration: none !important;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.2;
            white-space: nowrap;
            transition: background .18s ease, border-color .18s ease,
                        color .18s ease;
        }

        .logout-button:hover {
            background: #fff3f2;
            border-color: #f0d4d1;
            color: #c94b45 !important;
        }

        .logout-button:focus-visible {
            outline: 2px solid rgba(201, 75, 69, .2);
            outline-offset: 2px;
        }

        @media (max-width: 700px) {
            .team-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<?php if (!empty($_SESSION['auth_success'])): ?>
    <div class="auth-success-toast" role="status">
        <span class="auth-success-icon">✓</span>
        <span><?= htmlspecialchars($_SESSION['auth_success'], ENT_QUOTES, 'UTF-8') ?></span>
        <button type="button" aria-label="Tutup notifikasi" onclick="this.parentElement.remove()">×</button>
    </div>
<?php unset($_SESSION['auth_success']); endif; ?>

<div class="app-shell">

    <!-- SIDEBAR -->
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
            <a class="nav-link active" href="#dashboard-section" data-scroll="dashboard-section">
                <span class="nav-icon">▦</span>Dashboard
            </a>
            <a class="nav-link" href="transaksi.php">
                <span class="nav-icon">⇄</span>Transaksi
            </a>
            <a class="nav-link" href="kategori.php">
                <span class="nav-icon">▤</span>Kategori
            </a>
            <a class="nav-link" href="laporan.php">
                <span class="nav-icon">▥</span>Laporan
            </a>
            <a class="nav-link" href="#profil-tim" data-scroll="profil-tim">
                <span class="nav-icon">♙</span>Profil Tim
            </a>
        </nav>

        <div class="sidebar-bottom">

            <div class="help-card">
                <div class="help-icon">✦</div>
                <strong>Kelola uang lebih baik</strong>
                <p>Catat setiap pemasukan dan pengeluaranmu.</p>
            </div>

            <div class="profile">
                <div class="avatar"><?= htmlspecialchars($userInitial, ENT_QUOTES, 'UTF-8') ?></div>

                <div>
                    <strong><?= htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') ?></strong>
                    <small>Akun pribadi</small>
                </div>

                <a href="auth/logout.php"
                   class="logout-button"
                   title="Keluar dari akun">
                    <span aria-hidden="true">↪</span>
                    Keluar
                </a>
            </div>

        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- HEADER -->
        <header class="topbar">
            <button class="mobile-menu" id="menuToggle" aria-label="Buka menu">☰</button>

            <div>
                <p class="eyebrow">DUITKU PERSONAL FINANCE</p>
                <h1>Dashboard</h1>
                <p class="page-subtitle">Selamat datang kembali! Ini ringkasan keuanganmu.</p>
            </div>

            <div class="topbar-actions">
                <button class="icon-button" aria-label="Notifikasi">♧</button>
                <div class="top-avatar"><?= htmlspecialchars($userInitial, ENT_QUOTES, 'UTF-8') ?></div>
            </div>
        </header>

        <!-- WELCOME BANNER -->
        <section id="dashboard-section" class="welcome-banner">
            <div>
                <span class="banner-tag">RINGKASAN KEUANGAN</span>
                <h2>Kelola uang lebih baik</h2>
                <p>Pantau kondisi keuanganmu dan mulai kebiasaan finansial yang lebih baik.</p>
            </div>

            <div class="banner-art" aria-hidden="true">
                <span class="coin coin-one">Rp</span>
                <span class="coin coin-two">＋</span>
                <span class="banner-chart">↗</span>
            </div>
        </section>

        <!-- RINGKASAN KEUANGAN -->
        <section class="section-heading">
            <div>
                <h2>Ringkasan keuangan</h2>
                <p>Gambaran keuangan pada bulan ini</p>
            </div>
            <button class="select-button">November 2026 <span>⌄</span></button>
        </section>

        <section class="summary-grid">
            <article class="summary-card balance-card">
                <div class="card-top"><span class="summary-label">Total saldo bulan ini</span><span class="card-icon balance-icon">Rp</span></div>
                <h3><?= duitku_rupiah($totalBalance) ?></h3>
                <p class="card-note">Pemasukan dikurangi pengeluaran</p>
                <div class="balance-decoration"></div>
            </article>
            <article class="summary-card">
                <div class="card-top"><span class="summary-label">Total pemasukan</span><span class="card-icon income-icon">↙</span></div>
                <h3><?= duitku_rupiah($totalIncome) ?></h3>
                <p class="card-note"><?= (int)$summary['total_count'] ?> transaksi bulan ini</p>
            </article>
            <article class="summary-card">
                <div class="card-top"><span class="summary-label">Total pengeluaran</span><span class="card-icon expense-icon">↗</span></div>
                <h3><?= duitku_rupiah($totalExpense) ?></h3>
                <p class="card-note">Total uang keluar bulan ini</p>
            </article>
        </section>

        <!-- GRAFIK -->
        <section class="content-grid">
            <article class="panel chart-panel">
                <div class="panel-heading">
                    <div><h2>Arus keuangan</h2><p>Pemasukan dan pengeluaran enam bulan terakhir</p></div>
                    <span class="period-pill">6 bulan terakhir</span>
                </div>
                <div class="chart-wrap"><canvas id="financeChart" aria-label="Grafik pemasukan dan pengeluaran enam bulan terakhir"></canvas></div>
                <div class="chart-legend">
                    <span><i class="legend-dot income-dot"></i>Pemasukan</span>
                    <span><i class="legend-dot expense-dot"></i>Pengeluaran</span>
                </div>
            </article>
            <article class="panel">
                <div class="panel-heading"><div><h2>Ringkasan bulan ini</h2><p><?= htmlspecialchars($monthLabelId, ENT_QUOTES, 'UTF-8') ?></p></div></div>
                <div class="donut-wrap">
                    <div class="donut" style="background:conic-gradient(#df6265 0 <?= number_format($expensePercent, 2, '.', '') ?>%, #eaf0fa <?= number_format($expensePercent, 2, '.', '') ?>% 100%)">
                        <div><strong><?= number_format($expensePercent, 1, ',', '.') ?>%</strong><small>Pengeluaran / pemasukan</small></div>
                    </div>
                </div>
                <div class="budget-row"><span><i class="legend-dot income-dot"></i>Pemasukan</span><strong><?= duitku_rupiah($totalIncome) ?></strong></div>
                <div class="budget-row"><span><i class="legend-dot expense-dot"></i>Pengeluaran</span><strong><?= duitku_rupiah($totalExpense) ?></strong></div>
                <div class="budget-footnote"><?= $totalIncome == 0 && $totalExpense == 0 ? 'Belum ada transaksi pada bulan ini.' : ($totalBalance >= 0 ? 'Pengeluaran masih lebih rendah dari pemasukan.' : 'Pengeluaran melebihi pemasukan bulan ini.') ?></div>
            </article>
        </section>

        <script>
        window.DUITKU_DASHBOARD_DATA = <?= json_encode([
            'labels' => $chartLabels,
            'income' => $chartIncome,
            'expense' => $chartExpense,
            'monthLabel' => $monthLabelId
        ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
        </script>

        <!-- TRANSAKSI TERBARU -->
        <section id="transaksi-section" class="panel transactions-panel">

            <div class="panel-heading">
                <div>
                    <h2>Transaksi terbaru</h2>
                    <p>Aktivitas keuangan terakhir</p>
                </div>
                <a class="text-link" href="transaksi.php">Lihat semua →</a>
            </div>

            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>TRANSAKSI</th>
                            <th>KATEGORI</th>
                            <th>TANGGAL</th>
                            <th>JENIS</th>
                            <th class="align-right">NOMINAL</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (!$recentTransactions): ?>
                        <tr><td colspan="5" class="empty-state">Belum ada transaksi. Tambahkan pemasukan atau pengeluaran pertamamu.</td></tr>
                    <?php else: foreach ($recentTransactions as $transaction): $isIncome = $transaction['type'] === 'income'; ?>
                        <tr>
                            <td><span class="transaction-name"><i class="transaction-symbol <?= $isIncome ? 'bonus' : 'home' ?>"><?= $isIncome ? '↙' : '↗' ?></i><span><strong><?= htmlspecialchars($transaction['title'], ENT_QUOTES, 'UTF-8') ?></strong><small><?= $isIncome ? 'Uang masuk' : 'Uang keluar' ?></small></span></span></td>
                            <td><?= htmlspecialchars($transaction['category'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= duitku_date($transaction['transaction_date']) ?></td>
                            <td><span class="type-badge <?= $isIncome ? 'income-badge' : 'expense-badge' ?>"><?= $isIncome ? 'Pemasukan' : 'Pengeluaran' ?></span></td>
                            <td class="align-right <?= $isIncome ? 'amount-income' : 'amount-expense' ?>"><?= $isIncome ? '+' : '−' ?> <?= duitku_rupiah($transaction['amount']) ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>

        </section>

        <!-- PROFIL TIM DUITKU -->
        <section id="profil-tim" class="team-section">

            <div class="section-heading">
                <div>
                    <h2>Tim Pengembang DuitKu</h2>
                    <p>Kenali anggota kelompok dan kontribusi dalam pengembangan aplikasi.</p>
                </div>
            </div>

            <p class="team-intro">
                DuitKu dikembangkan sebagai aplikasi pencatatan keuangan pribadi
                untuk membantu pengguna mengelola pemasukan dan pengeluaran
                dengan lebih mudah.
            </p>

            <div class="team-grid">

                <article class="team-card">
                    <img
                        src="/assets/foto/fahmi.jpg"
                        alt="Muhammad Fahmi"
                        class="team-photo"
                    >
                    <span class="team-role">Ketua Kelompok</span>
                    <h3>Muhammad Fahmi</h3>
                    <p class="team-study">Teknik Informatika</p>
                    <div class="team-divider"></div>
                    <strong>Tanggung Jawab</strong>
                    <ul>
                        <li>Koordinasi dan pembagian tugas tim</li>
                        <li>Perancangan database MySQL</li>
                        <li>Pengembangan backend PHP</li>
                        <li>Integrasi dan deployment aplikasi</li>
                    </ul>
                </article>

                <article class="team-card">
                    <img
                        src="/assets/foto/agus.jpg?v=5"
                        alt="Agus"
                        class="team-photo"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                    >
                    <div class="team-avatar" style="display:none;">A</div>
                    <span class="team-role">Anggota</span>
                    <h3>Agus</h3>
                    <p class="team-study">Teknik Informatika</p>
                    <div class="team-divider"></div>
                    <strong>Tanggung Jawab</strong>
                    <ul>
                        <li>Analisis kebutuhan pengguna</li>
                        <li>Penyusunan alur penggunaan aplikasi (user flow)</li>
                        <li>Dokumentasi fitur dan sistem DuitKu</li>
                        <li>Pengujian dan evaluasi aplikasi</li>
                    </ul>
                </article>

                <article class="team-card">
                    <img
                        src="/assets/foto/ferro.jpg?v=5"
                        alt="Ferro"
                        class="team-photo"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                    >
                    <div class="team-avatar" style="display:none;">F</div>
                    <span class="team-role">Anggota</span>
                    <h3>Ferro</h3>
                    <p class="team-study">Teknik Informatika</p>
                    <div class="team-divider"></div>
                    <strong>Tanggung Jawab</strong>
                    <ul>
                        <li>Membuat halaman kategori pemasukan dan pengeluaran</li>
                        <li>Membuat form tambah dan tabel daftar kategori</li>
                        <li>Membuat tampilan tombol Edit dan Hapus</li>
                        <li>Menyiapkan rancangan database dan relasinya untuk Tahap 2</li>
                    </ul>
                </article>

                <article class="team-card">
                    <img
                        src="/assets/foto/izy.jpg"
                        alt="Izy"
                        class="team-photo"
                    >
                    <span class="team-role">Anggota</span>
                    <h3>Izy</h3>
                    <p class="team-study">Teknik Informatika</p>
                    <div class="team-divider"></div>
                    <strong>Tanggung Jawab</strong>
                    <ul>
                        <li>Membuat halaman laporan keuangan</li>
                        <li>Menampilkan total pemasukan, pengeluaran, dan saldo</li>
                        <li>Membuat grafik dan tabel riwayat transaksi</li>
                        <li>Membuat pencarian serta filter tanggal dan kategori</li>
                    </ul>
                </article>

            </div>
        </section>
</body>
</html>
