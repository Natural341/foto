<?php
require_once '../includes/db.php';
header('Content-Type: application/json');

try {
    // 1. Get all files to delete them physically
    $stmt = $pdo->query("SELECT url, thumbnail FROM images");
    $allImages = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $deletedFiles = 0;
    
    foreach ($allImages as $img) {
        // Delete Main File
        // URLs are stored like 'assets/uploads/file.jpg' or full URLs
        // We need to resolve them relative to this api file (which is in /api)
        // So we look in ../assets/uploads/...
        
        // Skip external URLs (picsum etc) for unlink, but they will be deleted from DB
        if (!str_starts_with($img['url'], 'http')) {
             $filePath = '../' . $img['url'];
             if (file_exists($filePath)) {
                 unlink($filePath);
                 $deletedFiles++;
             }
        }

        // Delete Thumbnail (if it's a local file and different from main url)
        if ($img['thumbnail'] && !str_starts_with($img['thumbnail'], 'http') && $img['thumbnail'] !== $img['url']) {
            $thumbPath = '../' . $img['thumbnail'];
            if (file_exists($thumbPath)) {
                unlink($thumbPath);
            }
        }
    }

    // 2. Wipe Database Tables
    // Disable foreign key checks to allow truncating
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
    $pdo->exec("TRUNCATE TABLE image_tags");
    $pdo->exec("TRUNCATE TABLE images");
    // Also clear tags if you want a full reset, or keep them. Let's keep tags definitions for future use.
    // $pdo->exec("TRUNCATE TABLE tags"); 
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

    echo json_encode([
        'success' => true, 
        'message' => "System Zeroed. Deleted $deletedFiles physical files and all database records."
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>