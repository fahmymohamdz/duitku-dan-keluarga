<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();
date_default_timezone_set('Asia/Jakarta');

$userId = current_user_id();
$userName = $_SESSION['user_name'] ?? 'Pengguna';
$initial = strtoupper(substr($userName, 0, 1));

$period = $_GET['period'] ?? 'month';
if (!in_array($period, ['month', 'all'], true)) $period = 'month';

$monthStart = new DateTimeImmutable('first day of this month');
$nextMonth = $monthStart->modify('+1 month');
$periodLabel = $monthStart->format('F Y');
$monthNames = [
    'January'=>'Januari','February'=>'Februari','March'=>'Maret','April'=>'April',
    'May'=>'Mei','June'=>'Juni','July'=>'Juli','August'=>'Agustus',
    'September'=>'September','October'=>'Oktober','November'=>'November','December'=>'Desember'
];
$periodLabelId = $monthNames[$monthStart->format('F')] . ' ' . $monthStart->format('Y');

$baseSql = "
    SELECT t.id, t.type, t.title, t.amount, t.transaction_date,
           COALESCE(c.name, 'Tanpa kategori') AS category
    FROM transactions t
    LEFT JOIN categories c ON c.id = t.category_id AND c.user_id = t.user_id
    WHERE t.user_id = ?
";
$params = [$userId];
if ($period === 'month') {
    $baseSql .= " AND t.transaction_date >= ? AND t.transaction_date < ?";
    $params[] = $monthStart->format('Y-m-d');
    $params[] = $nextMonth->format('Y-m-d');
}
$baseSql .= " ORDER BY t.transaction_date DESC, t.id DESC";
$stmt = $pdo->prepare($baseSql);
$stmt->execute($params);

$transactions = $stmt->fetchAll();

// EXPORT CSV: hanya mengekspor transaksi milik user yang sedang login
// dan mengikuti filter periode yang sedang dipilih.
if (($_GET['export'] ?? '') === 'csv') {
    $filenamePeriod = $period === 'month'
        ? 'laporan-' . $monthStart->format('Y-m')
        : 'laporan-semua-transaksi';

    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filenamePeriod . '.csv"');
    header('Cache-Control: no-store, no-cache, must-revalidate');

    $output = fopen('php://output', 'w');

    // BOM agar karakter UTF-8 terbaca dengan baik oleh Microsoft Excel.
    fwrite($output, "\xEF\xBB\xBF");

    fputcsv($output, [
        'Tanggal',
        'Keterangan',
        'Kategori',
        'Jenis',
        'Nominal'
    ]);

    foreach ($transactions as $row) {
        $safeText = static function ($value): string {
            $value = (string)$value;
            // Mencegah formula injection saat CSV dibuka di spreadsheet.
            if ($value !== '' && preg_match('/^[=+\-@]/', $value)) {
                return "'" . $value;
            }
            return $value;
        };

        fputcsv($output, [
            $row['transaction_date'],
            $safeText($row['title']),
            $safeText($row['category']),
            $row['type'] === 'income' ? 'Pemasukan' : 'Pengeluaran',
            number_format((float)$row['amount'], 2, '.', '')
        ]);
    }

    fclose($output);
    exit;
}

$income = 0.0; $expense = 0.0;
$spending = [];
foreach ($transactions as $transaction) {
    $amount = (float)$transaction['amount'];
    if ($transaction['type'] === 'income') $income += $amount;
    else {
        $expense += $amount;
        $key = $transaction['category'];
        $spending[$key] = ($spending[$key] ?? 0) + $amount;
    }
}
arsort($spending);
$balance = $income - $expense;

$chartStmt = $pdo->prepare("
    SELECT DATE_FORMAT(transaction_date, '%Y-%m') AS month_key,
           SUM(CASE WHEN type='income' THEN amount ELSE 0 END) AS income,
           SUM(CASE WHEN type='expense' THEN amount ELSE 0 END) AS expense
    FROM transactions
    WHERE user_id = ? AND transaction_date >= ? AND transaction_date < ?
    GROUP BY DATE_FORMAT(transaction_date, '%Y-%m')
    ORDER BY month_key
");
$sixStart = $monthStart->modify('-5 months');
$chartStmt->execute([$userId, $sixStart->format('Y-m-d'), $nextMonth->format('Y-m-d')]);
$chartRows = [];
foreach ($chartStmt->fetchAll() as $row) $chartRows[$row['month_key']] = $row;
$chartValues = [];
$maxChart = 0;
for ($i=0; $i<6; $i++) {
    $month = $sixStart->modify("+{$i} months");
    $key = $month->format('Y-m');
    $in = (float)($chartRows[$key]['income'] ?? 0);
    $out = (float)($chartRows[$key]['expense'] ?? 0);
    $chartValues[] = ['label'=>$monthNames[$month->format('F')] ?? $month->format('M'), 'short'=>$month->format('M'), 'income'=>$in, 'expense'=>$out];
    $maxChart = max($maxChart, $in, $out);
}
if ($maxChart <= 0) $maxChart = 1;

function report_rupiah($value): string { return 'Rp ' . number_format((float)$value, 0, ',', '.'); }
function report_date($value): string {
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

    <title>Laporan | DuitKu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">

    

<style>
/* Logo DuitKu pada sidebar */
.brand-mark img {
    display: block;
    width: 42px;
    height: 42px;
    object-fit: contain;
}

/* Detail transaksi laporan */
.report-detail-panel {
    margin-top: 16px;
    padding: 22px;
}
.report-detail-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 18px;
}
.report-detail-heading h2 {
    margin: 0 0 5px;
    color: #26382e;
    font-size: 18px;
}
.report-detail-heading p {
    margin: 0;
    color: #829087;
    font-size: 13px;
}
.report-detail-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}
.report-export-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 40px;
    padding: 9px 14px;
    border: 0;
    border-radius: 10px;
    background: #416f59;
    color: #fff;
    font: inherit;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;
}
.report-export-button:hover { background: #345c49; }
.report-detail-table-wrap { width: 100%; overflow-x: auto; }
.report-detail-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}
.report-detail-table th {
    padding: 12px 14px;
    background: #f6f8f6;
    color: #829087;
    text-align: left;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;
}
.report-detail-table td {
    padding: 14px;
    border-bottom: 1px solid #edf1ed;
    color: #405148;
    font-size: 13px;
}
.report-detail-table tbody tr:last-child td { border-bottom: 0; }
.report-detail-table .amount-cell {
    text-align: right;
    font-weight: 700;
    white-space: nowrap;
}
.report-type-badge {
    display: inline-flex;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}
.report-type-income { background: #eaf5ed; color: #3e8059; }
.report-type-expense { background: #fbefed; color: #bd6a5e; }
.report-detail-empty {
    padding: 28px 12px !important;
    color: #89958d !important;
    text-align: center;
}
.report-detail-count {
    margin-top: 12px;
    color: #89958d;
    font-size: 12px;
}
@media (max-width: 640px) {
    .report-detail-panel { padding: 16px; }
    .report-detail-heading { align-items: flex-start; flex-direction: column; }
    .report-detail-actions, .report-export-button { width: 100%; }
}

</style>
</head>

<body>

<div class="app-shell">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <a class="brand" href="dashboard.php">
            <span class="brand-mark"><img src="assets/foto/duitku-icon.png" alt="Logo DuitKu"></span>

            <span>
                <strong>DuitKu</strong>
                <small>Keuangan pribadi</small>
            </span>
        </a>

        <div class="menu-label">MENU UTAMA</div>

        <nav class="nav-menu" aria-label="Navigasi utama">

            <a class="nav-link" href="dashboard.php">
                <span class="nav-icon">▦</span>
                Dashboard
            </a>

            <a class="nav-link" href="transaksi.php">
                <span class="nav-icon">⇄</span>
                Transaksi
            </a>

            <a class="nav-link" href="kategori.php">
                <span class="nav-icon">▤</span>
                Kategori
            </a>

            <a class="nav-link active" href="laporan.php">
                <span class="nav-icon">▥</span>
                Laporan
            </a>
            
            <a class="nav-link" href="dashboard.php#profil-tim">
    			<span class="nav-icon">♙</span>Profil Tim
			</a>

        </nav>

        <div class="sidebar-bottom">

            <div class="help-card">
                <div class="help-icon">✦</div>

                <strong>Kelola uang lebih baik</strong>

                <p>
                    Pahami kebiasaan keuanganmu dari waktu ke waktu.
                </p>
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

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">

            <button
                class="mobile-menu"
                id="menuToggle"
                aria-label="Buka menu"
            >
                ☰
            </button>

            <div>
                <p class="eyebrow">KEUANGAN PRIBADI</p>

                <h1>Laporan</h1>

                <p class="page-subtitle">
                    Lihat ringkasan dan perkembangan keuanganmu.
                </p>
            </div>

            <div class="topbar-actions">

                <button class="icon-button" aria-label="Notifikasi">
                    ♧
                </button>

                <div class="top-avatar">
                    <?= htmlspecialchars($initial, ENT_QUOTES, 'UTF-8') ?>
                </div>

            </div>

        </header>

        <!-- REPORT CONTROLS -->
        <div class="report-controls">

            <div>
                <strong>Ringkasan keuangan</strong>

                <p>
                    Pantau arus uang berdasarkan periode.
                </p>
            </div>

            <form method="get" class="report-period-form"><select id="periodSelect" name="period" aria-label="Pilih periode" onchange="this.form.submit()">
                <option value="month" <?= $period === 'month' ? 'selected' : '' ?>><?= htmlspecialchars($periodLabelId, ENT_QUOTES, 'UTF-8') ?></option>
                <option value="all" <?= $period === 'all' ? 'selected' : '' ?>>Semua transaksi</option>
            </select></form>

        </div>

        <!-- REPORT SUMMARY -->
        <section class="report-summary">

            <article class="summary-card">

                <div class="card-top">
                    <span class="summary-label">Pemasukan</span>
                    <span class="card-icon income-icon">↙</span>
                </div>

                <h3 id="reportIncome"><?= report_rupiah($income) ?></h3>

                <p class="card-note">
                    Total uang masuk
                </p>

            </article>

            <article class="summary-card">

                <div class="card-top">
                    <span class="summary-label">Pengeluaran</span>
                    <span class="card-icon expense-icon">↗</span>
                </div>

                <h3 id="reportExpense"><?= report_rupiah($expense) ?></h3>

                <p class="card-note">
                    Total uang keluar
                </p>

            </article>

            <article class="summary-card">

                <div class="card-top">
                    <span class="summary-label">Sisa saldo</span>
                    <span class="card-icon balance-icon">◈</span>
                </div>

                <h3 id="reportBalance"><?= report_rupiah($balance) ?></h3>

                <p class="card-note">
                    Pemasukan dikurangi pengeluaran
                </p>

            </article>

        </section>

        <!-- REPORT GRID -->
        <section class="report-grid">

            <!-- CASH FLOW CHART -->
            <article class="panel report-chart-panel">

                <div class="report-panel-heading">

                    <div>
                        <h2>Arus keuangan</h2>

                        <p>
                            Perbandingan pemasukan dan pengeluaran
                        </p>
                    </div>

                    <span class="report-period-label"><?= $period === "month" ? strtoupper($monthStart->format("M Y")) : "SEMUA DATA" ?></span>

                </div>

                <div class="chart-legend">

                    <span>
                        <i class="legend-dot income-dot"></i>
                        Pemasukan
                    </span>

                    <span>
                        <i class="legend-dot expense-dot"></i>
                        Pengeluaran
                    </span>

                </div>

                <div class="bar-chart" aria-label="Grafik arus keuangan enam bulan terakhir">
                    <?php foreach ($chartValues as $monthData):
                        $incomeHeight = ($monthData['income'] / $maxChart) * 100;
                        $expenseHeight = ($monthData['expense'] / $maxChart) * 100;
                    ?>
                    <div class="bar-group">
                        <div class="bars">
                            <i class="bar income-bar" style="height:<?= number_format($incomeHeight, 2, '.', '') ?>%"></i>
                            <i class="bar expense-bar" style="height:<?= number_format($expenseHeight, 2, '.', '') ?>%"></i>
                        </div>
                        <span><?= htmlspecialchars($monthData['short'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="chart-footnote">Grafik berdasarkan transaksi yang tersimpan di akunmu.</div>

            </article>

            <!-- SPENDING -->
            <article class="panel spending-panel">

                <div class="report-panel-heading">

                    <div>
                        <h2>Pengeluaran</h2>

                        <p>
                            Berdasarkan kategori
                        </p>
                    </div>

                </div>

                <div class="spending-list">
                    <?php if (!$spending): ?>
                        <p class="empty-state">Belum ada data pengeluaran untuk periode ini.</p>
                    <?php else: ?>
                        <?php
                        $spendingColors = ['amber','blue','rose','sage','violet'];
                        $spendingIcons = ['♧','↗','▣','⌂','✦'];
                        $spendingIndex = 0;
                        foreach ($spending as $categoryName => $amount):
                            $percent = $expense > 0 ? ($amount / $expense) * 100 : 0;
                            $color = $spendingColors[$spendingIndex % count($spendingColors)];
                            $icon = $spendingIcons[$spendingIndex % count($spendingIcons)];
                            $spendingIndex++;
                        ?>
                        <div class="spending-item">
                            <span class="spending-icon <?= $color ?>"><?= $icon ?></span>
                            <div class="spending-info">
                                <div><strong><?= htmlspecialchars($categoryName, ENT_QUOTES, 'UTF-8') ?></strong><small><?= number_format($percent, 1, ',', '.') ?>% dari pengeluaran</small></div>
                                <b><?= report_rupiah($amount) ?></b>
                                <div class="spending-track"><i style="width:<?= number_format($percent, 2, '.', '') ?>%"></i></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

            </article>

        </section>


        <!-- DETAIL TRANSAKSI -->
        <section class="panel report-detail-panel">
            <div class="report-detail-heading">
                <div>
                    <h2>Detail transaksi</h2>
                    <p>Rincian pemasukan dan pengeluaran berdasarkan periode yang dipilih.</p>
                </div>

                <div class="report-detail-actions">
                    <a
                        class="report-export-button"
                        href="laporan.php?period=<?= htmlspecialchars($period, ENT_QUOTES, 'UTF-8') ?>&amp;export=csv"
                        title="Unduh detail transaksi dalam format CSV">
                        ↓ Export Excel / CSV
                    </a>
                </div>
            </div>

            <div class="report-detail-table-wrap">
                <table class="report-detail-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th>Kategori</th>
                            <th>Jenis</th>
                            <th style="text-align:right;">Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$transactions): ?>
                            <tr>
                                <td colspan="5" class="report-detail-empty">
                                    Belum ada transaksi pada periode ini.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($transactions as $transaction): ?>
                                <tr>
                                    <td><?= htmlspecialchars(report_date($transaction['transaction_date']), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($transaction['title'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($transaction['category'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td>
                                        <?php if ($transaction['type'] === 'income'): ?>
                                            <span class="report-type-badge report-type-income">Pemasukan</span>
                                        <?php else: ?>
                                            <span class="report-type-badge report-type-expense">Pengeluaran</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="amount-cell">
                                        <?= report_rupiah($transaction['amount']) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <p class="report-detail-count">
                Menampilkan <?= count($transactions) ?> transaksi
                <?= $period === 'month' ? 'pada ' . htmlspecialchars($periodLabelId, ENT_QUOTES, 'UTF-8') : 'dari seluruh periode' ?>.
            </p>
        </section>

        <!-- INSIGHT -->
        <section class="panel insight-panel">

            <div class="insight-mark">✦</div>

            <div>

                <strong>Catatan keuangan</strong>

                <p><?= $spending ? 'Kategori pengeluaran terbesar saat ini adalah ' . htmlspecialchars((string)array_key_first($spending), ENT_QUOTES, 'UTF-8') . '. Gunakan ringkasan ini untuk mengevaluasi pengeluaranmu.' : 'Belum ada transaksi pada periode ini. Tambahkan transaksi terlebih dahulu agar laporan keuanganmu tampil di sini.' ?></p>

            </div>

        </section>

        <!-- DEMO NOTICE -->
        <p class="demo-notice-page">Laporan diperbarui otomatis berdasarkan transaksi yang tersimpan di akunmu.</p>

        <!-- FOOTER -->
        <footer class="footer">

            © 2026 DuitKu · Pencatatan Keuangan Pribadi

            <span>
                Dirancang untuk mengelola keuangan lebih bijak.
            </span>

        </footer>

    </main>

</div>

</body>
</html>
