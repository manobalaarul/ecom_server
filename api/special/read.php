<?php
include_once '../../config/database.php';
include_once '../include/cors.php';

$database = new Database();
$db = $database->getConnection();

$query = "
    SELECT p.*, sp.position
    FROM special_products sp
    JOIN products p ON sp.product_id = p.id
    WHERE p.status = 1
    ORDER BY sp.position ASC
";

$result = $db->query($query);

$products = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $row['images'] = json_decode($row['images']);
        $products[] = $row;
    }
}

echo json_encode($products);
?>
