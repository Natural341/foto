<?php
// Remove time limit for large imports
set_time_limit(0);
ini_set('memory_limit', '512M');

require_once '../includes/db.php';
header('Content-Type: application/json');

// Configuration
$sourceFolder = '../nayinom'; 
$destinationFolder = '../assets/uploads';
$allowedImages = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$allowedVideos = ['mp4', 'webm', 'ogg', 'mov'];

$response = ['imported' => 0, 'skipped' => 0, 'errors' => [], 'logs' => []];

try {
    if (!is_dir($sourceFolder)) {
        throw new Exception("Source folder 'nayinom' not found.");
    }

    $files = scandir($sourceFolder);
    $files = array_diff($files, ['.', '..']);

    // Pre-fetch existing titles to avoid DB queries in loop
    $existingTitles = [];
    $stmt = $pdo->query("SELECT title FROM images WHERE note = 'Imported from nayinom folder'");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $existingTitles[$row['title']] = true;
    }

    foreach ($files as $file) {
        $sourcePath = $sourceFolder . '/' . $file;
        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        $title = pathinfo($file, PATHINFO_FILENAME);

        // Skip if already imported
        if (isset($existingTitles[$title])) {
            $response['skipped']++;
            continue;
        }

        if (is_dir($sourcePath)) continue;

        $type = '';
        if (in_array($extension, $allowedImages)) $type = 'image';
        elseif (in_array($extension, $allowedVideos)) $type = 'video';
        else continue;

        $newFilename = uniqid('import_', true) . '.' . $extension;
        $destPath = $destinationFolder . '/' . $newFilename;
        $publicUrl = 'assets/uploads/' . $newFilename;

        if (copy($sourcePath, $destPath)) {
            
            // Metadata Extraction
            $createdAt = date('Y-m-d H:i:s');
            $foundDate = false;

            // 1. Try to parse date from filename (e.g., IMG-20230521-WA0001 or 20231217_153022)
            // Matches YYYYMMDD or YYYY-MM-DD
            if (preg_match('/(20\d{2})[-_]?(\d{2})[-_]?(\d{2})/', $file, $matches)) {
                $possibleDate = "$matches[1]-$matches[2]-$matches[3]";
                if (strtotime($possibleDate)) {
                    $createdAt = $possibleDate . ' 12:00:00'; // Set to noon to be safe
                    $foundDate = true;
                }
            }
            
            // 2. Try EXIF if it's an image and no filename date found (or to get more precise time)
            if ($type === 'image' && ($extension === 'jpg' || $extension === 'jpeg')) {
                try {
                    $exif = @exif_read_data($destPath);
                    if ($exif && isset($exif['DateTimeOriginal'])) {
                        $createdAt = date('Y-m-d H:i:s', strtotime($exif['DateTimeOriginal']));
                        $foundDate = true;
                    }
                } catch (Exception $e) {}
            } 
            
            // 3. Fallback to file modification time if nothing else worked
            if (!$foundDate && $type === 'video') {
                $fileTime = filemtime($sourcePath);
                if ($fileTime) $createdAt = date('Y-m-d H:i:s', $fileTime);
            }

            $thumbnail = ($type === 'video') ? 'https://picsum.photos/seed/video_placeholder/1200/800' : $publicUrl;

            $stmt = $pdo->prepare("INSERT INTO images (type, url, thumbnail, title, author, aspect_ratio, created_at, note) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $type, $publicUrl, $thumbnail, $title, 'Imported', 1.5, $createdAt, 'Imported from nayinom folder'
            ]);

            $response['imported']++;
        } else {
            $response['errors'][] = "Failed to copy: $file";
        }
    }

    echo json_encode($response);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>