
<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();

$userName = $_SESSION['user_name'] ?? 'Pengguna';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Tim - DuitKu</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        .team-page {
            padding: 30px;
            max-width: 1200px;
            margin: auto;
        }

        .team-heading {
            margin-bottom: 30px;
        }

        .team-heading h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .team-heading p {
            color: #777;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 22px;
        }

        .team-card {
            background: #fff;
            border-radius: 18px;
            padding: 25px 20px;
            text-align: center;
            border: 1px solid #eee;
            box-shadow: 0 5px 20px rgba(0,0,0,.04);
        }

        .team-photo-wrapper {
            width: 123px;
            height: 123px;
            margin: 0 auto 15px;
            border-radius: 50%;
            overflow: hidden;
            border: 4px solid #f0f3ff;
            box-sizing: border-box;
            background: #e9edff;
        }

        .team-photo {
            display: block !important;
            width: 100% !important;
            height: 100% !important;
            max-width: none !important;
            max-height: none !important;
            min-width: 0 !important;
            min-height: 0 !important;
            border-radius: 50% !important;
            object-fit: cover !important;
            object-position: center !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            opacity: 1 !important;
            visibility: visible !important;
        }

        .team-avatar {
            width: 115px;
            height: 115px;
            border-radius: 50%;
            background: #e9edff;
            color: #4658bd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            font-weight: bold;
            margin: 0 auto 15px;
        }

        .team-card h3 {
            margin: 5px 0;
            font-size: 19px;
        }

        .team-role {
            color: #5367d5;
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .team-study {
            color: #777;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .team-task {
            text-align: left;
            background: #f8f9fc;
            border-radius: 12px;
            padding: 15px;
            font-size: 13px;
            line-height: 1.7;
        }

        .team-task strong {
            display: block;
            margin-bottom: 5px;
        }

        .team-task ul {
            padding-left: 18px;
            margin: 0;
        }

        .team-back {
            display: inline-block;
            margin-bottom: 25px;
            color: #5367d5;
            text-decoration: none;
            font-weight: 600;
        }

        @media(max-width: 600px) {
            .team-page {
                padding: 20px 15px;
            }

            .team-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="team-page">

    <a href="dashboard.php" class="team-back">
        ← Kembali ke Dashboard
    </a>

    <div class="team-heading">
        <h1>Profil Tim DuitKu</h1>
        <p>Kenali anggota tim di balik pengembangan aplikasi DuitKu.</p>
    </div>

    <div class="team-grid">

        <!-- FAHMI -->
        <div class="team-card">

            <div class="team-photo-wrapper">
                <img
                    src="/assets/foto/fahmi.jpg?v=4"
                    alt="Foto Fahmi"
                    class="team-photo"
                    onerror="this.parentElement.style.display='none'; this.parentElement.nextElementSibling.style.display='flex';"
                >
            </div>

            <div class="team-avatar" style="display:none;">F</div>

            <h3>Muhammad Fahmi</h3>
            <div class="team-role">Ketua Kelompok</div>
            <div class="team-study">Teknik Informatika</div>

            <div class="team-task">
                <strong>Tanggung Jawab</strong>
                <ul>
                    <li>Koordinasi dan pembagian tugas tim</li>
                    <li>Perancangan database MySQL</li>
                    <li>Pengembangan backend PHP</li>
                    <li>Integrasi dan deployment aplikasi</li>
                </ul>
            </div>
        </div>

        <!-- AGUS -->
        <div class="team-card">

            <div class="team-photo-wrapper">
                <img
                    src="/assets/foto/agus.jpg?v=4"
                    alt="Foto Agus"
                    class="team-photo"
                    onerror="this.parentElement.style.display='none'; this.parentElement.nextElementSibling.style.display='flex';"
                >
            </div>

            <div class="team-avatar" style="display:none;">A</div>

            <h3>Agus</h3>
            <div class="team-role">Anggota Tim</div>
            <div class="team-study">Teknik Informatika</div>

            <div class="team-task">
                <strong>Tanggung Jawab</strong>
                <ul>
                    <li>Pengembangan tampilan aplikasi</li>
                    <li>Pengaturan HTML dan CSS</li>
                    <li>Perbaikan antarmuka pengguna</li>
                </ul>
            </div>
        </div>

        <!-- FERRO -->
        <div class="team-card">

            <div class="team-photo-wrapper">
                <img
                    src="/assets/foto/ferro.jpg?v=4"
                    alt="Foto Ferro"
                    class="team-photo"
                    onerror="this.parentElement.style.display='none'; this.parentElement.nextElementSibling.style.display='flex';"
                >
            </div>

            <div class="team-avatar" style="display:none;">F</div>

            <h3>Ferro</h3>
            <div class="team-role">Anggota Tim</div>
            <div class="team-study">Teknik Informatika</div>

            <div class="team-task">
                <strong>Tanggung Jawab</strong>
                <ul>
                    <li>Pengembangan fitur transaksi</li>
                    <li>Pengelolaan kategori keuangan</li>
                    <li>Validasi input data</li>
                </ul>
            </div>
        </div>

        <!-- IZY -->
        <div class="team-card">

            <div class="team-avatar">I</div>

            <h3>Izy</h3>
            <div class="team-role">Anggota Tim</div>
            <div class="team-study">Teknik Informatika</div>

            <div class="team-task">
                <strong>Tanggung Jawab</strong>
                <ul>
                    <li>Pengujian aplikasi</li>
                    <li>Penyusunan dokumentasi</li>
                    <li>Review fitur aplikasi</li>
                </ul>
            </div>
        </div>

    </div>
</div>

</body>
</html>
