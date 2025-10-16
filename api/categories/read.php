<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection(); // $db should be a mysqli connection

$id = isset($_GET['id']) ? intval($_GET['id']) : null;

if ($id) {
    $query = "SELECT * FROM categories WHERE id = $id LIMIT 1";
    $result = $db->query($query);
    $category = $result->fetch_assoc();
    echo json_encode($category);
} else {
    $query = "SELECT * FROM categories WHERE status = 1 ORDER BY created_at DESC";
    $result = $db->query($query);
    
    $categories = [];
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
    echo json_encode(array(
        'success' => true,
        'error' => false,
        'data' => $categories
    ));
}
?>
