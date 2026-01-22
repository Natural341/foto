<?php
header('Content-Type: application/json');
require_once '../includes/db.php';

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);

    $id = isset($input['id']) ? $input['id'] : null;
    
    if (!$id) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'No ID provided']);
        exit;
    }

    // Build Query dynamically based on input
    $fields = [];
    $params = [':id' => $id];

    if (isset($input['rating'])) {
        $fields[] = "rating = :rating";
        $params[':rating'] = (int)$input['rating'];
    }

    if (isset($input['filters'])) {
        $fields[] = "filters = :filters";
        $params[':filters'] = $input['filters']; // JSON string
    }

    if (empty($fields)) {
        echo json_encode(['success' => true, 'message' => 'No changes made']);
        exit;
    }

    try {
        $sql = "UPDATE images SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
}
?>