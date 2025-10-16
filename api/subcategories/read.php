<?php
include_once '../include/cors.php';
include_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

$id = isset($_GET['id']) ? intval($_GET['id']) : null;
$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : null;

if ($id) {
    $query = "
        SELECT s.*, c.name AS category_name
        FROM subcategories s
        LEFT JOIN categories c ON s.category_id = c.id
        WHERE s.id = $id
    ";
} elseif ($category_id) {
    $query = "
        SELECT *
        FROM subcategories
        WHERE category_id = $category_id AND status = 1
        ORDER BY created_at DESC
    ";
} else {
    $query = "
        SELECT s.*, c.name AS category_name
        FROM subcategories s
        LEFT JOIN categories c ON s.category_id = c.id
        WHERE s.status = 1
        ORDER BY s.created_at DESC
    ";
}

$result = $db->query($query);

$subcategories = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $subcategories[] = $row;
    }
}

echo json_encode($id ? ($subcategories[0] ?? null) : $subcategories);
?>
