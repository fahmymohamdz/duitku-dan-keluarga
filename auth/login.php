
<?php

require_once __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../login.php');
    exit;
}

$identity = trim($_POST['identity'] ?? '');
$password = $_POST['password'] ?? '';

if ($identity === '' || $password === '') {
    $_SESSION['auth_error'] = 'Email/username dan password wajib diisi.';
    header('Location: ../login.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT id, full_name, username, email, password_hash
     FROM users
     WHERE email = ? OR username = ?
     LIMIT 1'
);

$stmt->execute([
    strtolower($identity),
    $identity
]);

$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    $_SESSION['auth_error'] = 'Email/username atau password tidak sesuai.';
    header('Location: ../login.php');
    exit;
}

session_regenerate_id(true);

$_SESSION['user_id'] = (int) $user['id'];
$_SESSION['user_name'] = $user['full_name'];

header('Location: ../dashboard.php');
exit;
