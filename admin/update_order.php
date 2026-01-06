<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit('Unauthorized');
}

require_once 'layouts/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $table = $_POST['table'] ?? '';
    $order = $_POST['order'] ?? '';
    
    if (!in_array($table, ['achievements', 'rewards', 'gallery','news','testimonials','services'])) {
        http_response_code(400);
        exit('Invalid table');
    }
    
    if (empty($order) || !is_array($order)) {
        http_response_code(400);
        exit('Invalid order data');
    }
    
    try {
        $conn->begin_transaction();
        
        foreach ($order as $position => $id) {
            $id = intval($id);
            $position = intval($position) + 1; // Convert to 1-based indexing
            
            $stmt = $conn->prepare("UPDATE $table SET order_position = ? WHERE id = ?");
            $stmt->bind_param('ii', $position, $id);
            $stmt->execute();
            $stmt->close();
        }
        
        $conn->commit();
        echo json_encode(['success' => true]);
        
    } catch (Exception $e) {
        $conn->rollback();
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
} else {
    http_response_code(405);
    exit('Method not allowed');
}
?> 