<?php
header('Content-Type: application/json');
require_once '../includes/db.php';

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Get raw posted data
    $data = json_decode(file_get_contents("php://input"));

    if (!isset($data->id)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'No ID provided.']);
        exit;
    }

    $id = intval($data->id);

    try {
        // First get the file paths to delete them from server
        $stmt = $pdo->prepare("SELECT url, thumbnail, type FROM images WHERE id = ?");
        $stmt->execute([$id]);
        $image = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$image) {
            http_response_code(404);
            echo json_encode(['success' => false, 'error' => 'Asset not found.']);
            exit;
        }

        // Delete the DB record first (or after, depending on preference. Usually safest to delete DB first to prevent orphans if file delete fails, or vice versa)
        // Let's delete DB row first.
        $deleteStmt = $pdo->prepare("DELETE FROM images WHERE id = ?");
        $deleteStmt->execute([$id]);

        // Now try to delete files
        $baseDir = '../'; // Relative to api/ folder
        
        // Delete main file
        $filePath = $baseDir . $image['url'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Delete thumbnail if it's different from url (video thumbs or separate thumbs)
        // and if it's not a remote URL (starts with http)
        if ($image['thumbnail'] && $image['thumbnail'] !== $image['url'] && !str_starts_with($image['thumbnail'], 'http')) {
             $thumbPath = $baseDir . $image['thumbnail'];
             if (file_exists($thumbPath)) {
                 unlink($thumbPath);
             }
        }

        echo json_encode(['success' => true, 'message' => 'Asset deleted successfully.']);

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'DB Error: ' . $e->getMessage()]);
    }

} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
?>