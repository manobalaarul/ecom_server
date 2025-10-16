<?php
include_once '../include/cors.php';
include_once '../../config/database.php';
include_once '../../middleware/auth.php';

$database = new Database();
$db = $database->getConnection(); // Make sure $db is a mysqli connection

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->email) && !empty($data->password)) {
    $email = $db->real_escape_string($data->email); // Escape input for safety

    $query = "SELECT id, name, email, password, role FROM users WHERE email='$email' LIMIT 1";
    $result = $db->query($query);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if (password_verify($data->password, $row['password'])) {
            $token = JWT::encode([
                'iat' => time(),
                'exp' => time() + (86400 * 7), // 7 days
                'data' => [
                    'id' => $row['id'],
                    'email' => $row['email'],
                    'role' => $row['role']
                ]
            ], "snaptales_secret_key_2024");

            echo json_encode([
                "message" => "Login successful",
                "token" => $token,
                "user" => [
                    "id" => $row['id'],
                    "name" => $row['name'],
                    "email" => $row['email'],
                    "role" => $row['role']
                ]
            ]);
        } else {
            http_response_code(401);
            echo json_encode([
                "success" => false,
                "error" => true,
                "data" => [
                    "message" => "Invalid credentials"
                ]
            ]);
        }
    } else {
        http_response_code(401);
        echo json_encode([
            "success" => false,
            "error" => true,
            "data" => [
                "message" => "User not found"
            ]
        ]);

    }
} else {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "error" => true,
        "data" => [
            "message" => "Incomplete data"
        ]
    ]);
}
?>
