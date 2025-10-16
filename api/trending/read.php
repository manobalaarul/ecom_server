<?php
include_once '../include/cors.php';
include_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

$query = "
    SELECT p.*, tp.position
    FROM trending_products tp
    JOIN products p ON tp.product_id = p.id
    WHERE p.status = 1
    ORDER BY tp.position ASC
";

$result = $db->query($query);

$products = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        // Decode images JSON
        $row['images'] = json_decode($row['images']);
        $products[] = $row;
    }
}

echo json_encode($products);
?>
