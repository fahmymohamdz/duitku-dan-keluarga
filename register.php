
<?php
require_once __DIR__ . '/includes/bootstrap.php';

// Jika sudah login, langsung arahkan ke Dashboard.
redirect_if_logged_in();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | DuitKu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">
    <script src="js/auth-ui.js" defer></script>
</head>

<body class="auth-body">

<main class="auth-layout">

    <!-- BRAND PANEL -->
    <section class="auth-brand-panel">

        <a class="auth-brand" href="index.php">
            <span class="brand-mark">
                <span class="icon-wallet">₮</span>
            </span>

            <span>
                <strong>DuitKu</strong>
                <small>Keuangan pribadi</small>
            </span>
        </a>

        <div class="auth-message">

            <span class="auth-kicker">MULAI PERJALANANMU</span>

            <h1>
                Bangun kebiasaan finansial yang lebih
                <em>baik.</em>
            </h1>

            <p>
                Kelola pemasukan dan pengeluaranmu dengan
                lebih mudah bersama DuitKu.
            </p>

            <div class="auth-illustration">

                <div class="illustration-card">

                    <span class="illustration-label">
                        Keuangan lebih terarah
                    </span>

                    <strong>DuitKu</strong>

                    <div class="illustration-bars">
                        <i></i>
                        <i></i>
                        <i></i>
                        <i></i>
                        <i></i>
                        <i></i>
                        <i></i>
                    </div>

                    <span class="illustration-caption">
                        Mulai dari langkah kecil
                    </span>

                </div>

                <span class="floating-coin">↗</span>
                <span class="floating-spark">✦</span>

            </div>
        </div>

        <div class="auth-brand-footer">
            © 2026 DuitKu · Pencatatan Keuangan Pribadi
        </div>

    </section>

    <!-- REGISTER FORM PANEL -->
    <section class="auth-form-panel">

        <div class="auth-form-wrap">

            <div class="auth-mobile-brand">
                <span class="brand-mark">
                    <span class="icon-wallet">₮</span>
                </span>

                <strong>DuitKu</strong>
            </div>

            <div class="auth-heading">

                <span class="auth-kicker">BUAT AKUN BARU</span>

                <h2>Daftar akunmu</h2>

                <p>
                    Isi data berikut untuk mulai menggunakan DuitKu.
                </p>

            </div>

            <form
                class="auth-form"
                id="registerForm"
                method="POST"
                action="auth/register.php"
            >

                <label>
                    Nama lengkap

                    <input
                        type="text"
                        name="full_name"
                        placeholder="Masukkan nama lengkap"
                        autocomplete="name"
                        required
                    >
                </label>

                <label>
                    Username

                    <input
                        type="text"
                        name="username"
                        placeholder="Minimal 3 karakter"
                        minlength="3"
                        autocomplete="username"
                        required
                    >
                </label>

                <label>
                    Email

                    <input
                        type="email"
                        name="email"
                        placeholder="nama@email.com"
                        autocomplete="email"
                        required
                    >
                </label>

                <label>
                    Password

                    <span class="password-field">

                        <input
                            type="password"
                            id="registerPassword"
                            name="password"
                            placeholder="Minimal 8 karakter"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            data-toggle="registerPassword"
                        >
                            Lihat
                        </button>

                    </span>
                </label>

                <label>
                    Konfirmasi password

                    <span class="password-field">

                        <input
                            type="password"
                            id="confirmPassword"
                            name="confirm_password"
                            placeholder="Ulangi password"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            data-toggle="confirmPassword"
                        >
                            Lihat
                        </button>

                    </span>
                </label>

                <?php if (!empty($_SESSION['auth_error'])): ?>

                    <p class="auth-feedback">
                        <?= htmlspecialchars(
                            $_SESSION['auth_error'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </p>

                    <?php unset($_SESSION['auth_error']); ?>

                <?php endif; ?>

                <p
                    class="auth-feedback"
                    id="registerFeedback"
                    aria-live="polite"
                ></p>

                <button class="auth-submit" type="submit">
                    Buat Akun <span>→</span>
                </button>

            </form>

            <p class="auth-switch">
                Sudah punya akun?
                <a href="login.php">Masuk sekarang</a>
            </p>

            <p class="auth-security">
                🔒 Data keuanganmu bersifat pribadi.
            </p>

        </div>

    </section>

</main>

</body>
</html>
