<?php
include_once '../include/cors.php';
include_once '../../config/database.php';
include_once '../../middleware/auth.php';

$user = authenticate();

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->id)) {
    $id = intval($data->id); // basic safety for numeric ID

    $query = "DELETE FROM subcategories WHERE id = $id";

    if ($db->query($query)) {
        echo json_encode(["message" => "Subcategory deleted successfully"]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Unable to delete subcategory"]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "ID required"]);
}
?>
