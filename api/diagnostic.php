
<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

try {
    require_once __DIR__ . '/../includes/bootstrap.php';
    require_login();

    $userId = current_user_id();

    echo "User ID: " . htmlspecialchars((string) $userId) . "<br>";

    $stmt = $pdo->prepare(
        'SELECT
            t.id,
            t.category_id,
            t.type,
            t.title,
            t.description,
            t.amount,
            t.transaction_date,
            c.name AS category
         FROM transactions t
         LEFT JOIN categories c
            ON c.id = t.category_id
            AND c.user_id = t.user_id
         WHERE t.user_id = ?
         ORDER BY t.transaction_date DESC, t.id DESC'
    );

    $stmt->execute([$userId]);

    echo "Query transaksi berhasil.<br>";
    echo "Jumlah transaksi: " . $stmt->rowCount();

} catch (Throwable $e) {
    echo "<strong>ERROR:</strong> ";
    echo htmlspecialchars($e->getMessage());
}
