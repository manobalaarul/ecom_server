<?php
include_once '../include/cors.php';
include_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

$id = isset($_GET['id']) ? intval($_GET['id']) : null;
$category = isset($_GET['category']) ? intval($_GET['category']) : null;

if ($id) {
    $query = "
        SELECT p.*, c.name AS category_name, s.name AS subcategory_name
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN subcategories s ON p.subcategory_id = s.id
        WHERE p.id = $id
    ";
} elseif ($category) {
    $query = "
        SELECT p.*, c.name AS category_name
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.category_id = $category AND p.status = 1
        ORDER BY p.created_at DESC
    ";
} else {
    $query = "
        SELECT p.*, c.name AS category_name
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.status = 1
        ORDER BY p.created_at DESC
    ";
}

$result = $db->query($query);

$products = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $row['images'] = json_decode($row['images']);
        $products[] = $row;
    }
}

echo json_encode($id ? ($products[0] ?? null) : $products);
?>
