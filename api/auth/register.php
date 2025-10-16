<?php
include_once '../include/cors.php';
include_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->name) && !empty($data->email) && !empty($data->password)) {
    $name = addslashes($data->name);
    $email = addslashes($data->email);
    $phone = addslashes($data->phone ?? '');
    $password_hash = password_hash($data->password, PASSWORD_BCRYPT);

    $sql = "INSERT INTO users (name, email, password, phone) 
            VALUES ('$name', '$email', '$password_hash', '$phone')";

    if ($db->query($sql)) {
        http_response_code(201);
        echo json_encode(["message" => "User registered successfully"]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "Unable to register user"]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Incomplete data"]);
}
?>
