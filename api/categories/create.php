<?php
include_once '../include/cors.php';
include_once '../../config/database.php';
include_once '../../middleware/auth.php';

$user = authenticate();

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->name)) {
    $slug = strtolower(str_replace(' ', '-', $data->name));
    $name = $data->name;
    $image = $data->image ?? '';
    $status = $data->status ?? 1;

    // Simple SQL query
    $query = "INSERT INTO categories (name, slug, image, status) 
              VALUES ('$name', '$slug', '$image', '$status')";

    if ($db->query($query)) {
        http_response_code(201);
        echo json_encode([
            "message" => "Category created successfully",
            "id" => $db->insert_id
        ]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Failed to create category"]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Incomplete data"]);
}
?>
