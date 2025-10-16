<?php
include_once '../include/cors.php';
include_once '../../config/database.php';
include_once '../../middleware/auth.php';

$user = authenticate();

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id)) {
    $id = intval($data->id); // simple safety measure

    $query = "DELETE FROM categories WHERE id = $id";

    if ($db->query($query)) {
        echo json_encode(["message" => "Category deleted successfully"]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Unable to delete category"]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "ID required"]);
}
?>
