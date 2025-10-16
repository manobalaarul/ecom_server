<?php
include_once '../include/cors.php';
include_once '../../config/database.php';
include_once '../../middleware/auth.php';

$user = authenticate();

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->name) && !empty($data->category_id)) {

    $category_id = intval($data->category_id);
    $name = $data->name;
    $slug = strtolower(str_replace(' ', '-', $name));
    $image = $data->image ?? '';
    $status = $data->status ?? 1;

    $query = "
        INSERT INTO subcategories (category_id, name, slug, image, status)
        VALUES ('$category_id', '$name', '$slug', '$image', '$status')
    ";

    if ($db->query($query)) {
        http_response_code(201);
        echo json_encode([
            "message" => "Subcategory created successfully",
            "id" => $db->insert_id
        ]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Unable to create subcategory"]);
    }

} else {
    http_response_code(400);
    echo json_encode(["message" => "Incomplete data"]);
}
?>
