<?php
require_once '../includes/db.php';
header('Content-Type: application/json');

try {
    $extensionToDelete = isset($_GET['extension']) ? strtolower($_GET['extension']) : '';

    if (empty($extensionToDelete)) {
        throw new Exception("Please provide an 'extension' parameter (e.g., ?extension=gif or ?extension=webp).");
    }

    // Ensure the extension starts with a dot for safe LIKE comparison
    if (str_starts_with($extensionToDelete, '.')) {
        $searchPattern = '%' . $extensionToDelete;
    } else {
        $searchPattern = '%.' . $extensionToDelete;
    }

    // 1. Find all files with the specified extension
    $stmt = $pdo->prepare("SELECT id, url, thumbnail FROM images WHERE url LIKE ? OR url LIKE ?");
    $stmt->execute([$searchPattern, strtoupper($searchPattern)]); // Check for both lower and upper case in DB
    $filesToDelete = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $deletedCount = 0;
    
    foreach ($filesToDelete as $file) {
        // Delete Main File
        if (!str_starts_with($file['url'], 'http')) { // Only delete local files
             $filePath = '../' . $file['url'];
             if (file_exists($filePath)) {
                 unlink($filePath);
             }
        }

        // Delete Thumbnail (if local and matches extension)
        if ($file['thumbnail'] && !str_starts_with($file['thumbnail'], 'http') && str_ends_with(strtolower($file['thumbnail']), $extensionToDelete)) {
            $thumbPath = '../' . $file['thumbnail'];
            if (file_exists($thumbPath)) {
                unlink($thumbPath);
            }
        }
        
        $deletedCount++;
    }

    // 2. Delete from DB
    if ($deletedCount > 0) {
        $stmt = $pdo->prepare("DELETE FROM images WHERE url LIKE ? OR url LIKE ?");
        $stmt->execute([$searchPattern, strtoupper($searchPattern)]);
    }

    echo json_encode([
        'success' => true, 
        'message' => "Operation complete. Deleted $deletedCount files with extension .$extensionToDelete."
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>