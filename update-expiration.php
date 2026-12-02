
<?php
include 'includes/db.php';
include_once 'includes/products.php';

function fail(string $message): void {
    header('Location: view-items.php?error=' . urlencode($message));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: view-items.php');
    exit;
}

$id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
$date = trim($_POST['expiration_date'] ?? '');

if (!$id || $id < 1) {
    fail('Invalid item ID.');
}

if ($date === '') {
    fail('Please select an expiration date.');
}

$parsedDate = DateTime::createFromFormat('!Y-m-d', $date);

if (!$parsedDate || $parsedDate->format('Y-m-d') !== $date) {
    fail('Invalid expiration date.');
}

$stmt = $db->prepare('SELECT name FROM items WHERE id = ?');
$stmt->execute([$id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    fail('Item not found.');
}

// Expiration customization is only allowed for products without images.
if (product_image($item['name']) !== '') {
    fail('Expiration customization is only available for items without images.');
}

$update = $db->prepare(
    'UPDATE items SET expiration_date = ? WHERE id = ?'
);

$update->execute([$date, $id]);

header('Location: view-items.php');
exit;
