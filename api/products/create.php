<?php
include_once '../include/cors.php';
include_once '../../config/database.php';
include_once '../../middleware/auth.php';

$user = authenticate();

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->name) && !empty($data->category_id) && !empty($data->price)) {

    $category_id = intval($data->category_id);
    $subcategory_id = intval($data->subcategory_id ?? 0);
    $name = $data->name;
    $slug = strtolower(str_replace(' ', '-', $name));
    $description = $data->description ?? '';
    $price = $data->price;
    $discount_price = $data->discount_price ?? 0;
    $images = json_encode($data->images ?? []);
    $customizable = $data->customizable ?? 1;
    $stock = $data->stock ?? 0;
    $status = $data->status ?? 1;

    $query = "
        INSERT INTO products 
        (category_id, subcategory_id, name, slug, description, price, discount_price, images, customizable, stock, status)
        VALUES 
        ('$category_id', '$subcategory_id', '$name', '$slug', '$description', '$price', '$discount_price', '$images', '$customizable', '$stock', '$status')
    ";

    if ($db->query($query)) {
        http_response_code(201);
        echo json_encode([
            "message" => "Product created successfully",
            "id" => $db->insert_id
        ]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Unable to create product"]);
    }

} else {
    http_response_code(400);
    echo json_encode(["message" => "Incomplete data"]);
}
?>
