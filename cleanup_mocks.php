<?php
require_once 'includes/db.php';

try {
    // Delete only mock data (urls starting with http/https that are NOT local uploads)
    // Local uploads are stored as 'assets/uploads/...' (relative) or full url containing localhost/ngrok
    // Mock data in setup_database.sql was 'https://picsum.photos...'
    
    $sql = "DELETE FROM images WHERE url LIKE 'https://picsum.photos%'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    
    // Also clear relationships
    $sqlTags = "DELETE FROM image_tags WHERE image_id NOT IN (SELECT id FROM images)";
    $pdo->exec($sqlTags);

    echo "Cleanup complete. Mock data removed. User uploads preserved.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>