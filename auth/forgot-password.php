
<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Hanya menerima request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../forgot-password.php');
    exit;
}

$email = trim($_POST['email'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = 'Masukkan alamat email yang valid.';
    header('Location: ../forgot-password.php');
    exit;
}

try {
    // Ambil konfigurasi email
    $mailConfig = require __DIR__ . '/../config/mail.php';

    // Cari pengguna berdasarkan email
    $stmt = $pdo->prepare(
        'SELECT id, email FROM users WHERE email = :email LIMIT 1'
    );

    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    // Pesan umum untuk menjaga privasi pengguna
    $genericMessage = 'Jika email terdaftar, link reset password akan dikirimkan. Silakan periksa inbox atau folder spam.';

    if ($user) {
        // Hapus token lama yang belum digunakan
        $delete = $pdo->prepare(
            'DELETE FROM password_resets
             WHERE user_id = :user_id AND used_at IS NULL'
        );

        $delete->execute([':user_id' => $user['id']]);

        // Buat token acak
        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);

        // Token berlaku 30 menit
        $expiresAt = date('Y-m-d H:i:s', time() + 1800);

        // Simpan hash token
        $insert = $pdo->prepare(
            'INSERT INTO password_resets
             (user_id, token_hash, expires_at)
             VALUES (:user_id, :token_hash, :expires_at)'
        );

        $insert->execute([
            ':user_id' => $user['id'],
            ':token_hash' => $tokenHash,
            ':expires_at' => $expiresAt
        ]);

        // Link reset untuk XAMPP lokal
        $resetLink = 'http://localhost/duitku/reset-password.php?token='
            . urlencode($token);

        // Kirim email menggunakan PHPMailer
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host = $mailConfig['host'];
        $mail->SMTPAuth = true;
        $mail->Username = $mailConfig['username'];
        $mail->Password = $mailConfig['password'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = (int) $mailConfig['port'];

        $mail->CharSet = 'UTF-8';

        $mail->setFrom(
            $mailConfig['from_email'],
            $mailConfig['from_name']
        );

        $mail->addAddress($user['email']);

        $mail->isHTML(true);
        $mail->Subject = 'Reset Password - DuitKu';

        $safeLink = htmlspecialchars(
            $resetLink,
            ENT_QUOTES,
            'UTF-8'
        );

        $mail->Body = '
            <div style="font-family:Arial,sans-serif;max-width:560px;margin:auto;color:#333;">
                <h2 style="color:#198754;">Reset Password DuitKu</h2>

                <p>Halo,</p>

                <p>
                    Kami menerima permintaan untuk mengatur ulang
                    password akun DuitKu kamu.
                </p>

                <p>Silakan klik tombol berikut untuk membuat password baru:</p>

                <p style="margin:30px 0;">
                    <a href="' . $safeLink . '"
                       style="background:#198754;color:#fff;padding:13px 22px;
                       text-decoration:none;border-radius:8px;">
                        Reset Password
                    </a>
                </p>

                <p>
                    Link ini hanya berlaku selama <strong>30 menit</strong>
                    dan hanya dapat digunakan satu kali.
                </p>

                <p>
                    Jika kamu tidak meminta reset password,
                    abaikan email ini.
                </p>

                <hr>

                <small style="color:#888;">
                    Email otomatis dari DuitKu. Jangan membalas email ini.
                </small>
            </div>
        ';

        $mail->AltBody =
            "Reset password DuitKu. Buka link berikut: " . $resetLink .
            ". Link berlaku selama 30 menit.";

        $mail->send();
    }

    $_SESSION['success'] = $genericMessage;

    header('Location: ../forgot-password.php');
    exit;

} catch (Throwable $e) {
    error_log('DuitKu Forgot Password Error: ' . $e->getMessage());

    $_SESSION['error'] =
        'Email reset belum berhasil diproses. Silakan periksa konfigurasi email dan coba kembali.';

    header('Location: ../forgot-password.php');
    exit;
}
