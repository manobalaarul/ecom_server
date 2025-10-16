<?php
include_once '../include/cors.php';
include_once '../../config/database.php';
include_once '../../middleware/auth.php';

$user = authenticate();

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->items) && !empty($data->shipping_address)) {
    // Disable autocommit to start transaction
    $db->autocommit(false);

    $order_number = 'ST' . time() . rand(100, 999);
    $user_id = intval($user->id);
    $total_amount = floatval($data->total_amount);
    $shipping_name = $db->real_escape_string($data->shipping_address->name);
    $shipping_phone = $db->real_escape_string($data->shipping_address->phone);
    $shipping_address = $db->real_escape_string($data->shipping_address->address);
    $shipping_city = $db->real_escape_string($data->shipping_address->city);
    $shipping_state = $db->real_escape_string($data->shipping_address->state);
    $shipping_pincode = $db->real_escape_string($data->shipping_address->pincode);
    $payment_method = $db->real_escape_string($data->payment_method);
    $notes = isset($data->notes) ? $db->real_escape_string($data->notes) : '';

    try {
        // Insert order
        $order_query = "
            INSERT INTO orders (
                user_id, order_number, total_amount, 
                shipping_name, shipping_phone, shipping_address, 
                shipping_city, shipping_state, shipping_pincode, 
                payment_method, notes
            ) VALUES (
                $user_id, '$order_number', $total_amount, 
                '$shipping_name', '$shipping_phone', '$shipping_address', 
                '$shipping_city', '$shipping_state', '$shipping_pincode', 
                '$payment_method', '$notes'
            )
        ";

        if (!$db->query($order_query)) {
            throw new Exception($db->error);
        }
        $order_id = $db->insert_id;

        // Insert order items
        foreach ($data->items as $item) {
            $product_id = intval($item->product_id);
            $quantity = intval($item->quantity);
            $price = floatval($item->price);
            $customization_data = $db->real_escape_string(json_encode($item->customization ?? []));

            $item_query = "
                INSERT INTO order_items (order_id, product_id, quantity, price, customization_data)
                VALUES ($order_id, $product_id, $quantity, $price, '$customization_data')
            ";

            if (!$db->query($item_query)) {
                throw new Exception($db->error);
            }
        }

        // Insert status history
        $history_query = "
            INSERT INTO order_status_history (order_id, status, notes)
            VALUES ($order_id, 'pending', 'Order placed')
        ";

        if (!$db->query($history_query)) {
            throw new Exception($db->error);
        }

        // Commit transaction
        $db->commit();
        $db->autocommit(true); // Restore autocommit

        http_response_code(201);
        echo json_encode([
            "message" => "Order created successfully",
            "order_id" => $order_id,
            "order_number" => $order_number
        ]);

    } catch (Exception $e) {
        $db->rollback();
        $db->autocommit(true); // Restore autocommit
        http_response_code(503);
        echo json_encode([
            "message" => "Unable to create order",
            "error" => $e->getMessage()
        ]);
    }

} else {
    http_response_code(400);
    echo json_encode(["message" => "Incomplete data"]);
}
?>
