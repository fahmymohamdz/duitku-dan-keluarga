
<?php
require_once __DIR__ . '/../includes/bootstrap.php';

// Pastikan hanya menerima request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../register.php');
    exit;
}

// Ambil data dari form
$fullName = trim($_POST['full_name'] ?? '');
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

// Validasi input
if (
    $fullName === '' ||
    $username === '' ||
    $email === '' ||
    $password === '' ||
    $confirmPassword === ''
) {
    $_SESSION['error'] = 'Semua kolom wajib diisi.';
    header('Location: ../register.php');
    exit;
}

if (strlen($username) < 3) {
    $_SESSION['error'] = 'Username minimal 3 karakter.';
    header('Location: ../register.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = 'Format email tidak valid.';
    header('Location: ../register.php');
    exit;
}

if (strlen($password) < 8) {
    $_SESSION['error'] = 'Password minimal 8 karakter.';
    header('Location: ../register.php');
    exit;
}

if ($password !== $confirmPassword) {
    $_SESSION['error'] = 'Konfirmasi password tidak cocok.';
    header('Location: ../register.php');
    exit;
}

try {
    // Cek koneksi database
    if (!isset($pdo)) {
        throw new RuntimeException('Koneksi database tidak tersedia.');
    }

    // Cek email atau username yang sudah digunakan
    $check = $pdo->prepare(
        'SELECT id FROM users WHERE email = :email OR username = :username LIMIT 1'
    );

    $check->execute([
        ':email' => $email,
        ':username' => $username
    ]);

    if ($check->fetch()) {
        $_SESSION['error'] = 'Email atau username sudah digunakan.';
        header('Location: ../register.php');
        exit;
    }

    // Simpan akun baru
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $insert = $pdo->prepare(
        'INSERT INTO users (full_name, username, email, password_hash)
         VALUES (:full_name, :username, :email, :password_hash)'
    );

    $insert->execute([
        ':full_name' => $fullName,
        ':username' => $username,
        ':email' => $email,
        ':password_hash' => $passwordHash
    ]);

    $userId = (int) $pdo->lastInsertId();

    // Buat kategori default untuk pengguna baru
    $defaultCategories = [
        ['Gaji', 'income'],
        ['Bonus', 'income'],
        ['Investasi', 'income'],
        ['Hadiah', 'income'],
        ['Makanan', 'expense'],
        ['Transportasi', 'expense'],
        ['Belanja', 'expense'],
        ['Tagihan', 'expense'],
        ['Kesehatan', 'expense'],
        ['Hiburan', 'expense']
    ];

    $categoryQuery = $pdo->prepare(
        'INSERT INTO categories (user_id, name, type)
         VALUES (:user_id, :name, :type)'
    );

    foreach ($defaultCategories as $category) {
        $categoryQuery->execute([
            ':user_id' => $userId,
            ':name' => $category[0],
            ':type' => $category[1]
        ]);
    }

    // Registrasi berhasil: jangan login otomatis
    $_SESSION['success'] = 'Registrasi berhasil! Silakan login menggunakan akun yang sudah dibuat.';

    // Pastikan tidak ada session login otomatis
    unset($_SESSION['user_id'], $_SESSION['user_name']);

    header('Location: ../login.php');
    exit;

} catch (Throwable $e) {
    error_log('DuitKu Registration Error: ' . $e->getMessage());

    $_SESSION['error'] = 'Registrasi gagal. Silakan coba kembali.';
    header('Location: ../register.php');
    exit;
}
