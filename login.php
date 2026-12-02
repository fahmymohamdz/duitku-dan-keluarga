
<?php
require_once __DIR__ . '/includes/bootstrap.php';
redirect_if_logged_in();

$successMessage = $_SESSION['success'] ?? '';
unset($_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Masuk | DuitKu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">
    <script src="js/auth-ui.js" defer></script>

    <style>
        .auth-success-message {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 13px 15px;
            margin-bottom: 20px;
            border: 1px solid #ccebd5;
            border-radius: 11px;
            background: #effaf2;
            color: #247343;
            font-size: 13px;
            line-height: 1.6;
        }

        .auth-success-message .success-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #d7f2df;
            font-weight: 700;
        }

        .auth-success-message strong {
            display: block;
            margin-bottom: 2px;
            font-weight: 700;
        }
    </style>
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

            <span class="auth-kicker">ATUR KEUANGANMU</span>

            <h1>
                Mulai kelola uang dengan lebih
                <em>terarah.</em>
            </h1>

            <p>
                Catat pemasukan, pantau pengeluaran,
                dan rencanakan masa depanmu dalam satu tempat.
            </p>

            <div class="auth-illustration">

                <div class="illustration-card">
                    <span class="illustration-label">Total saldo</span>

                    <strong>Rp 8.450.000</strong>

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
                        Ringkasan keuanganmu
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

    <!-- LOGIN FORM PANEL -->
    <section class="auth-form-panel">

        <div class="auth-form-wrap">

            <div class="auth-mobile-brand">
                <span class="brand-mark">
                    <span class="icon-wallet">₮</span>
                </span>
                <strong>DuitKu</strong>
            </div>

            <div class="auth-heading">

                <span class="auth-kicker">
                    SELAMAT DATANG KEMBALI
                </span>

                <h2>Masuk ke akunmu</h2>

                <p>
                    Masukkan detail akun untuk melanjutkan.
                </p>

            </div>

            <!-- NOTIFIKASI REGISTRASI BERHASIL -->
            <?php if (!empty($successMessage)): ?>
                <div class="auth-success-message" role="status">
                    <span class="success-icon">✓</span>

                    <div>
                        <strong>Registrasi berhasil!</strong>
                        <?= htmlspecialchars(
                            $successMessage,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </div>
                </div>
            <?php endif; ?>

            <form
                class="auth-form"
                id="loginForm"
                method="post"
                action="auth/login.php"
            >

                <label>
                    Email atau username

                    <input
                        type="text"
                        id="loginIdentity"
                        name="identity"
                        placeholder="Masukkan email atau username"
                        autocomplete="username"
                        required
                    >
                </label>

                <label>
                    Password

                    <span class="password-field">

                        <input
                            type="password"
                            id="loginPassword"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            data-toggle="loginPassword"
                        >
                            Lihat
                        </button>

                    </span>
                </label>

                <div class="auth-form-meta">

                    <label class="remember-option">
                        <input
                            type="checkbox"
                            id="rememberMe"
                            name="remember_me"
                        >
                        <span>Ingat saya</span>
                    </label>

                    <a href="forgot-password.php" class="muted-link">
                        Lupa password?
                    </a>

                </div>

                <button class="auth-submit" type="submit">
                    Masuk <span>→</span>
                </button>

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
                    id="loginFeedback"
                    aria-live="polite"
                ></p>

            </form>

            <p class="auth-switch">
                Belum punya akun?
                <a href="register.php">Daftar sekarang</a>
            </p>

            <p class="auth-security">
                🔒 Akun dan data keuanganmu bersifat pribadi.
            </p>

        </div>

    </section>

</main>

</body>
</html>
```