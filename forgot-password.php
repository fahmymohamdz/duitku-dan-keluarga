
<?php
require_once __DIR__ . '/includes/bootstrap.php';

redirect_if_logged_in();

$errorMessage = $_SESSION['error'] ?? '';
$successMessage = $_SESSION['success'] ?? '';

unset($_SESSION['error'], $_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - DuitKu</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .forgot-container {
            width: min(420px, 90%);
            margin: 70px auto;
            padding: 32px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,.07);
        }
        .forgot-container h2 { margin-bottom: 10px; }
        .forgot-container p { color: #78847e; line-height: 1.6; }
        .forgot-container input {
            width: 100%;
            padding: 13px;
            margin: 10px 0 16px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
        }
        .forgot-container button {
            width: 100%;
            padding: 13px;
            border: 0;
            border-radius: 8px;
            background: #198754;
            color: white;
            font-weight: 600;
            cursor: pointer;
        }
        .message {
            padding: 12px;
            border-radius: 8px;
            margin: 15px 0;
            font-size: 14px;
        }
        .error { background: #fff0ef; color: #b42318; }
        .success { background: #eaf8ef; color: #16743b; }
        .back-link {
            display: block;
            margin-top: 20px;
            text-align: center;
            color: #198754;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <main class="forgot-container">
        <h2>Lupa Password?</h2>
        <p>Masukkan email yang terdaftar. Kami akan mengirimkan instruksi untuk mengatur ulang password kamu.</p>

        <?php if ($errorMessage): ?>
            <div class="message error">
                <?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if ($successMessage): ?>
            <div class="message success">
                <?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form action="auth/forgot-password.php" method="POST">
            <label for="email">Email terdaftar</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="nama@email.com"
                required
            >

            <button type="submit">Kirim Link Reset</button>
        </form>

        <a href="login.php" class="back-link">← Kembali ke Login</a>
    </main>
</body>
</html>
