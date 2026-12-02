<?php
// update-item.php: edits an EXISTING item, found by its id (no duplicate is created).
// The expiration date stays the same, unless the item is renamed to a different product.
include 'includes/db.php';
include_once 'includes/products.php';

function fail(string $msg): void {
    header('Location: view-items.php?error=' . urlencode($msg));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: view-items.php');
    exit;
}

$returnTo = 'view-items.php';
if (isset($_POST['return_to']) && preg_match('/^view-items\.php(\?[A-Za-z0-9_%&=+.\-]*)?$/', $_POST['return_to'])) {
    $returnTo = $_POST['return_to'];
}

$id       = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
$name     = trim($_POST['name'] ?? '');
$category = trim($_POST['category'] ?? '');
$quantity = filter_var($_POST['quantity'] ?? '', FILTER_VALIDATE_INT);
$price    = filter_var($_POST['price'] ?? '', FILTER_VALIDATE_FLOAT);
$restock  = filter_var($_POST['restock_level'] ?? 5, FILTER_VALIDATE_INT);


if ($id === false || $id < 1) {
    fail('Invalid item ID.');
}
if ($name === '') {
    fail('Name is required.');
}
if ($quantity === false || $quantity < 0) {
    fail('Quantity must be a whole number (0 or more).');
}
if ($price === false || $price < 0) {
    fail('Price must be a number (0 or more).');
}
if ($restock === false || $restock < 0) {
    fail('Restock level must be a whole number (0 or more).');
}

try {
    // What the item looked like before
    $old = $db->prepare('SELECT name, expiration_date FROM items WHERE id = ?');
    $old->execute([$id]);
    $before = $old->fetch(PDO::FETCH_ASSOC);
    if (!$before) {
        fail('Item not found. It may have been deleted already.');
    }

    // Same product: keep its expiration date. Renamed to another product: pick a new one.
    if (product_key($before['name']) === product_key($name)) {
        $expiry = $before['expiration_date'];
    } else {
        $expiry = random_expiration($name);
    }

    // WHERE id = ? makes sure only this one row changes; date_added is left untouched
    $stmt = $db->prepare(
        'UPDATE items
         SET name = ?, quantity = ?, price = ?, category = ?, restock_level = ?, expiration_date = ?
         WHERE id = ?'
    );
    $stmt->execute([$name, $quantity, $price, $category, $restock, $expiry, $id]);
} catch (PDOException $e) {
    fail('Could not update the item. The database may be locked (close DB Browser and try again).');
}



header('Location: ' . $returnTo);
exit;