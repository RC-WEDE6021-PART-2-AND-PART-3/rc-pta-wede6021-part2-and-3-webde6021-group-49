<?php
header('Content-Type: application/json');

require_once 'db_connect.php';

$query = "
    SELECT p.*, u.username AS seller
    FROM products p
    JOIN users u ON p.user_id = u.id
    ORDER BY p.created_at DESC
";
$result = mysqli_query($conn, $query);

if (!$result) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to fetch products']);
    exit;
}

$products = [];
while ($row = mysqli_fetch_assoc($result)) {
  
    $scheme = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
    $row['image_url'] = null;
    if (!empty($row['image_path'])) {
        $row['image_url'] = $scheme . '://' . $_SERVER['HTTP_HOST'] . '/' . $row['image_path'];
    }
    $products[] = $row;
}

echo json_encode([
    'success' => true,
    'products' => $products
]);