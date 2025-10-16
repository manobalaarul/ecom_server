<?php
include_once '../include/cors.php';
include_once '../../config/database.php';
include_once '../../middleware/auth.php';

$user = authenticate();

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->products) && is_array($data->products) && count($data->products) <= 6) {

    // Clear existing special products
    $db->query("DELETE FROM special_products");

    // Insert new special products
    foreach ($data->products as $index => $product_id) {
        $position = $index + 1;
        $product_id = intval($product_id); // basic safety for numeric ID
        $db->query("INSERT INTO special_products (product_id, position) VALUES ($product_id, $position)");
    }

    echo json_encode(["message" => "Special products updated successfully"]);

} else {
    http_response_code(400);
    echo json_encode(["message" => "Invalid data. Max 6 products allowed"]);
}
?>
