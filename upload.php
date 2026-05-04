<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Error: Only POST requests allowed.');
}
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
require_once 'db_connect.php';
$userEmail = $_SESSION['user'];
$userStmt = mysqli_prepare($conn, "SELECT id, username FROM users WHERE email = ?");
mysqli_stmt_bind_param($userStmt, 's', $userEmail);
mysqli_stmt_execute($userStmt);
$result = mysqli_stmt_get_result($userStmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($userStmt);

if (!$user) {
    header('Location: dashboard.php?message=User not found. Please log in again.');
    exit;
}
$title = trim($_POST['title'] ?? '');
$price = trim($_POST['price'] ?? '');
$category = trim($_POST['category'] ?? '');
$size = trim($_POST['size'] ?? '');
$condition = trim($_POST['condition'] ?? '');
$description = trim($_POST['description'] ?? '');

if ($title === '' || !is_numeric($price) || $price <= 0) {
    header('Location: dashboard.php?message=Error: Please provide a valid title and price.');
    exit;
}

$imagePath = null; 
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['image'];
    $allowedTypes = ['image/png', 'image/jpeg', 'image/webp', 'image/gif'];
    if (!in_array($file['type'], $allowedTypes)) {
        header('Location: dashboard.php?message=Error: Invalid image type. Only PNG, JPEG, WebP, GIF allowed.');
        exit;
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        header('Location: dashboard.php?message=Error: Image must be smaller than 5 MB.');
        exit;
    }
    $uploadDir = __DIR__ . '/uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $safeName = uniqid('prod_', true) . '.' . strtolower($extension);
    $destination = $uploadDir . $safeName;
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        $imagePath = 'uploads/' . $safeName;
    } else {
        header('Location: dashboard.php?message=Error: Failed to save the image.');
        exit;
    }
}
$insert = mysqli_prepare($conn,
    "INSERT INTO products (user_id, name, price, category, size, `condition`, description, image_path)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
);
mysqli_stmt_bind_param($insert, 'isdsssss',
    $user['id'], $title, $price, $category, $size, $condition, $description, $imagePath
);
$success = mysqli_stmt_execute($insert);

if (!$success) {
    header('Location: dashboard.php?message=Error: Failed to save product to database.');
    exit;
}
header('Location: dashboard.php?message=Success: Item listed! Check the Browse tab.');
exit;
?>