<?php
include_once '../include/cors.php';
include_once '../../config/database.php';
include_once '../../middleware/auth.php';

$user = authenticate();

$database = new Database();
$db = $database->getConnection();

$id = isset($_GET['id']) ? intval($_GET['id']) : null;

if ($id) {
    // Get order with user details
    $query = "
        SELECT o.*, u.name AS user_name, u.email AS user_email 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        WHERE o.id = $id
    ";
    $result = $db->query($query);
    $order = $result->fetch_assoc();

    if (!$order) {
        http_response_code(404);
        echo json_encode(["message" => "Order not found"]);
        exit;
    }

    // Get order items
    $item_query = "
        SELECT oi.*, p.name AS product_name, p.images 
        FROM order_items oi 
        JOIN products p ON oi.product_id = p.id 
        WHERE oi.order_id = $id
    ";
    $item_result = $db->query($item_query);
    $order['items'] = [];
    while ($row = $item_result->fetch_assoc()) {
        $row['images'] = json_decode($row['images']);
        $row['customization_data'] = json_decode($row['customization_data']);
        $order['items'][] = $row;
    }

    // Get status history
    $history_query = "
        SELECT * FROM order_status_history 
        WHERE order_id = $id 
        ORDER BY created_at ASC
    ";
    $history_result = $db->query($history_query);
    $order['status_history'] = [];
    while ($row = $history_result->fetch_assoc()) {
        $order['status_history'][] = $row;
    }

    echo json_encode($order);

} else {
    // Get all orders — admin or user-specific
    if ($user->role === 'admin') {
        $query = "
            SELECT o.*, u.name AS user_name 
            FROM orders o 
            JOIN users u ON o.user_id = u.id 
            ORDER BY o.created_at DESC
        ";
    } else {
        $user_id = intval($user->id);
        $query = "
            SELECT * FROM orders 
            WHERE user_id = $user_id 
            ORDER BY created_at DESC
        ";
    }

    $result = $db->query($query);
    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }

    echo json_encode($orders);
}
?>
