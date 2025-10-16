<?php
include_once '../include/cors.php';
include_once '../../config/database.php';
include_once '../../middleware/auth.php';

$user = authenticate();

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id) && !empty($data->name)) {
    $id = intval($data->id);
    $category_id = intval($data->category_id ?? 0);
    $subcategory_id = intval($data->subcategory_id ?? 0);
    $name = $data->name;
    $slug = strtolower(str_replace(' ', '-', $name));
    $description = $data->description ?? '';
    $price = $data->price ?? 0;
    $discount_price = $data->discount_price ?? 0;
    $images = json_encode($data->images ?? []);
    $customizable = $data->customizable ?? 1;
    $stock = $data->stock ?? 0;
    $status = $data->status ?? 1;

    $query = "
        UPDATE products SET
            category_id = '$category_id',
            subcategory_id = '$subcategory_id',
            name = '$name',
            slug = '$slug',
            description = '$description',
            price = '$price',
            discount_price = '$discount_price',
            images = '$images',
            customizable = '$customizable',
            stock = '$stock',
            status = '$status'
        WHERE id = $id
    ";

    if ($db->query($query)) {
        echo json_encode(["message" => "Product updated successfully"]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Unable to update product"]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Incomplete data"]);
}
?>
