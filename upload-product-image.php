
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

if (!$id || $id < 1) {
    fail('Invalid item ID.');
}

$stmt = $db->prepare('SELECT name FROM items WHERE id = ?');
$stmt->execute([$id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    fail('Item not found.');
}

// Do not allow replacing an image through this upload option.
if (product_image($item['name']) !== '') {
    fail('This item already has an image.');
}

if (!isset($_FILES['product_image']) ||
    $_FILES['product_image']['error'] !== UPLOAD_ERR_OK) {
    fail('Please select an image to upload.');
}

$file = $_FILES['product_image'];

if ($file['size'] > 5 * 1024 * 1024) {
    fail('Image must be 5 MB or smaller.');
}

$imageInfo = getimagesize($file['tmp_name']);

if (!$imageInfo) {
    fail('The selected file is not a valid image.');
}

$mime = $imageInfo['mime'];

$extensions = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp'
];

if (!isset($extensions[$mime])) {
    fail('Only JPG, PNG, and WEBP images are allowed.');
}

$slug = product_slug($item['name']);

if ($slug === '') {
    fail('Invalid product name.');
}

$folder = __DIR__ . '/Images/products/';

if (!is_dir($folder) && !mkdir($folder, 0755, true)) {
    fail('Could not create the product image folder.');
}

$filename = $slug . '.' . $extensions[$mime];
$destination = $folder . $filename;

if (file_exists($destination)) {
    fail('An image with this filename already exists.');
}

if (!move_uploaded_file($file['tmp_name'], $destination)) {
    fail('Could not save the image.');
}

header('Location: view-items.php');
exit;
