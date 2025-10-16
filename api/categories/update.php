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
    $name = $data->name;
    $slug = strtolower(str_replace(' ', '-', $name));
    $image = $data->image ?? '';
    $status = $data->status ?? 1;

    $query = "UPDATE categories 
              SET name = '$name', slug = '$slug', image = '$image', status = '$status' 
              WHERE id = $id";

    if ($db->query($query)) {
        echo json_encode(["message" => "Category updated successfully"]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Unable to update category"]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Incomplete data"]);
}
?>
