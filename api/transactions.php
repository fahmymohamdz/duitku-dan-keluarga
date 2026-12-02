<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$userId = current_user_id();
$method = $_SERVER['REQUEST_METHOD'];

function request_data(): array {
    $raw = file_get_contents('php://input');
    if ($raw !== false && trim($raw) !== '') {
        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) json_response(['error' => 'Format data tidak valid.'], 400);
        return $decoded;
    }
    return $_POST;
}
function validate_transaction(array $data): array {
    $type = $data['type'] ?? '';
    $title = trim((string)($data['title'] ?? ''));
    $amount = filter_var($data['amount'] ?? null, FILTER_VALIDATE_FLOAT);
    $date = (string)($data['transaction_date'] ?? '');
    $categoryId = ($data['category_id'] ?? '') !== '' && $data['category_id'] !== null
        ? (int)$data['category_id'] : null;

    if (!in_array($type, ['income', 'expense'], true)) json_response(['error' => 'Jenis transaksi tidak valid.'], 422);
    if ($title === '' || mb_strlen($title) > 150) json_response(['error' => 'Nama transaksi wajib diisi (maksimal 150 karakter).'], 422);
    if ($amount === false || $amount <= 0) json_response(['error' => 'Nominal harus lebih besar dari nol.'], 422);
    $dateObj = DateTime::createFromFormat('!Y-m-d', $date);
    if (!$dateObj || $dateObj->format('Y-m-d') !== $date) json_response(['error' => 'Tanggal transaksi tidak valid.'], 422);

    return [$type, $title, (float)$amount, $date, $categoryId, trim((string)($data['description'] ?? ''))];
}
function validate_category(PDO $pdo, int $userId, ?int $categoryId, string $type): void {
    if ($categoryId === null) return;
    $check = $pdo->prepare('SELECT id FROM categories WHERE id = ? AND user_id = ? AND type = ? LIMIT 1');
    $check->execute([$categoryId, $userId, $type]);
    if (!$check->fetch()) json_response(['error' => 'Kategori tidak valid untuk jenis transaksi ini.'], 422);
}

if ($method === 'GET') {
    $stmt = $pdo->prepare("
        SELECT t.id, t.category_id, t.type, t.title, t.description, t.amount,
               t.transaction_date, COALESCE(c.name, 'Tanpa kategori') AS category
        FROM transactions t
        LEFT JOIN categories c ON c.id = t.category_id AND c.user_id = t.user_id
        WHERE t.user_id = ?
        ORDER BY t.transaction_date DESC, t.id DESC
    ");
    $stmt->execute([$userId]);
    json_response(['data' => $stmt->fetchAll()]);
}

if ($method === 'POST' || $method === 'PUT') {
    $data = request_data();
    [$type, $title, $amount, $date, $categoryId, $description] = validate_transaction($data);
    validate_category($pdo, $userId, $categoryId, $type);

    if ($method === 'POST') {
        $stmt = $pdo->prepare('INSERT INTO transactions (user_id, category_id, type, title, description, amount, transaction_date) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$userId, $categoryId, $type, $title, $description ?: null, $amount, $date]);
        json_response(['message' => 'Transaksi berhasil disimpan.', 'id' => (int)$pdo->lastInsertId()], 201);
    }

    $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
    if (!$id || $id < 1) json_response(['error' => 'ID transaksi tidak valid.'], 422);
    $stmt = $pdo->prepare('UPDATE transactions SET category_id=?, type=?, title=?, description=?, amount=?, transaction_date=? WHERE id=? AND user_id=?');
    $stmt->execute([$categoryId, $type, $title, $description ?: null, $amount, $date, $id, $userId]);
    if ($stmt->rowCount() === 0) {
        $check = $pdo->prepare('SELECT id FROM transactions WHERE id=? AND user_id=?');
        $check->execute([$id, $userId]);
        if (!$check->fetch()) json_response(['error' => 'Transaksi tidak ditemukan.'], 404);
    }
    json_response(['message' => 'Transaksi berhasil diperbarui.']);
}

if ($method === 'DELETE') {
    $data = request_data();
    $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
    if (!$id || $id < 1) json_response(['error' => 'ID transaksi tidak valid.'], 422);
    $stmt = $pdo->prepare('DELETE FROM transactions WHERE id=? AND user_id=?');
    $stmt->execute([$id, $userId]);
    if ($stmt->rowCount() === 0) json_response(['error' => 'Transaksi tidak ditemukan.'], 404);
    json_response(['message' => 'Transaksi berhasil dihapus.']);
}

header('Allow: GET, POST, PUT, DELETE');
json_response(['error' => 'Method tidak diizinkan.'], 405);
