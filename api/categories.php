
<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$userId = current_user_id();

function category_request_data(): array
{
    $data = json_decode(file_get_contents('php://input'), true);
    return is_array($data) ? $data : $_POST;
}

function validate_category_data(array $data): array
{
    $name = trim($data['name'] ?? '');
    $type = $data['type'] ?? '';

    if ($name === '' || mb_strlen($name) > 35) {
        json_response(['error' => 'Nama kategori wajib diisi (maksimal 35 karakter).'], 422);
    }

    if (!in_array($type, ['income', 'expense'], true)) {
        json_response(['error' => 'Jenis kategori tidak valid.'], 422);
    }

    $icon = $data['icon'] ?? null;
    $color = $data['color'] ?? 'sage';

    $allowedColors = ['sage', 'blue', 'amber', 'rose', 'violet'];

    if (!in_array($color, $allowedColors, true)) {
        json_response(['error' => 'Warna kategori tidak valid.'], 422);
    }

    return [
        'name' => $name,
        'type' => $type,
        'icon' => $icon,
        'color' => $color
    ];
}

$method = $_SERVER['REQUEST_METHOD'];

// READ
if ($method === 'GET') {
    $stmt = $pdo->prepare(
        'SELECT id, name, type, icon, color
         FROM categories
         WHERE user_id = ?
         ORDER BY type, name'
    );

    $stmt->execute([$userId]);

    json_response(['data' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
}

// CREATE
if ($method === 'POST') {
    $data = validate_category_data(category_request_data());

    try {
        $stmt = $pdo->prepare(
            'INSERT INTO categories (user_id, name, type, icon, color)
             VALUES (?, ?, ?, ?, ?)'
        );

        $stmt->execute([
            $userId,
            $data['name'],
            $data['type'],
            $data['icon'],
            $data['color']
        ]);

        json_response([
            'message' => 'Kategori berhasil ditambahkan.',
            'id' => (int) $pdo->lastInsertId()
        ], 201);

    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            json_response(['error' => 'Kategori tersebut sudah ada.'], 409);
        }

        json_response(['error' => 'Gagal menyimpan kategori.'], 500);
    }
}

// UPDATE
if ($method === 'PUT') {
    $data = category_request_data();
    $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        json_response(['error' => 'ID kategori tidak valid.'], 422);
    }

    $category = validate_category_data($data);

    try {
        $stmt = $pdo->prepare(
            'UPDATE categories
             SET name = ?, type = ?, icon = ?, color = ?
             WHERE id = ? AND user_id = ?'
        );

        $stmt->execute([
            $category['name'],
            $category['type'],
            $category['icon'],
            $category['color'],
            $id,
            $userId
        ]);

        if ($stmt->rowCount() === 0) {
            $check = $pdo->prepare(
                'SELECT id FROM categories WHERE id = ? AND user_id = ?'
            );
            $check->execute([$id, $userId]);

            if (!$check->fetch()) {
                json_response(['error' => 'Kategori tidak ditemukan.'], 404);
            }
        }

        json_response(['message' => 'Kategori berhasil diperbarui.']);

    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            json_response(['error' => 'Kategori tersebut sudah ada.'], 409);
        }

        json_response(['error' => 'Gagal memperbarui kategori.'], 500);
    }
}

// DELETE
if ($method === 'DELETE') {
    $data = category_request_data();
    $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        json_response(['error' => 'ID kategori tidak valid.'], 422);
    }

    try {
        $stmt = $pdo->prepare(
            'DELETE FROM categories WHERE id = ? AND user_id = ?'
        );

        $stmt->execute([$id, $userId]);

        if ($stmt->rowCount() === 0) {
            json_response(['error' => 'Kategori tidak ditemukan.'], 404);
        }

        json_response(['message' => 'Kategori berhasil dihapus.']);

    } catch (PDOException $e) {
        json_response([
            'error' => 'Kategori tidak dapat dihapus. Pastikan kategori tidak sedang digunakan oleh transaksi.'
        ], 409);
    }
}

json_response(['error' => 'Method tidak diizinkan.'], 405);
