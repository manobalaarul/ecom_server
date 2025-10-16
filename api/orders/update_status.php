<?php
include_once '../include/cors.php';
include_once '../../config/database.php';
include_once '../../middleware/auth.php';

$user = authenticate();

// Only admin can update order status
if ($user->role !== 'admin') {
    http_response_code(403);
    echo json_encode(["message" => "Admin access required"]);
    exit();
}

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->order_id) && !empty($data->status)) {
    $order_id = intval($data->order_id);
    $status = $db->real_escape_string($data->status);
    $notes = isset($data->notes) ? $db->real_escape_string($data->notes) : '';

    // Start transaction
    $db->autocommit(false);

    $update_query = "UPDATE orders SET status = '$status' WHERE id = $order_id";
    $history_query = "INSERT INTO order_status_history (order_id, status, notes) VALUES ($order_id, '$status', '$notes')";

    $update_result = $db->query($update_query);
    $history_result = $db->query($history_query);

    if ($update_result && $history_result) {
        $db->commit();
        echo json_encode(["message" => "Order status updated successfully"]);
    } else {
        $db->rollback();
        http_response_code(503);
        echo json_encode([
            "message" => "Unable to update status",
            "error" => $db->error
        ]);
    }

    // Restore autocommit
    $db->autocommit(true);

} else {
    http_response_code(400);
    echo json_encode(["message" => "Incomplete data"]);
}
?>
