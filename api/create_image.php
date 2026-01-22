<?php
header('Content-Type: application/json');
require_once '../includes/db.php';

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Check if file exists
    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'No file uploaded or upload error.']);
        exit;
    }

    $file = $_FILES['file'];
    $title = isset($_POST['title']) ? trim($_POST['title']) : 'Untitled';
    $author = isset($_POST['author']) ? trim($_POST['author']) : 'Anonymous';
    $note = isset($_POST['note']) ? trim($_POST['note']) : '';
    $type = isset($_POST['type']) ? $_POST['type'] : 'image';

    // File Validation
    $allowedImageTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $allowedVideoTypes = ['video/mp4', 'video/webm', 'video/ogg'];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);

    if (!in_array($mimeType, $allowedImageTypes) && !in_array($mimeType, $allowedVideoTypes)) {
         http_response_code(400);
         echo json_encode(['success' => false, 'error' => 'Invalid file type: ' . $mimeType]);
         exit;
    }

    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newFilename = uniqid('asset_', true) . '.' . $extension;
    $uploadDir = '../assets/uploads/';
    $destination = $uploadDir . $newFilename;
    $publicUrl = 'assets/uploads/' . $newFilename; // URL to save in DB

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        
        // Thumbnail Logic
        if (in_array($mimeType, $allowedVideoTypes)) {
            $type = 'video';
            
            // Check if a custom thumbnail was uploaded via Blob/File
            if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
                $thumbExtension = 'jpg'; // We typically send JPEG blobs from JS
                $thumbFilename = uniqid('thumb_', true) . '.' . $thumbExtension;
                $thumbDestination = $uploadDir . $thumbFilename;
                
                if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $thumbDestination)) {
                    $thumbnail = 'assets/uploads/' . $thumbFilename;
                } else {
                    $thumbnail = 'https://picsum.photos/seed/video_placeholder/1200/800'; 
                }
            } else {
                $thumbnail = 'https://picsum.photos/seed/video_placeholder/1200/800'; 
            }
            
            // Videos default to NOW() since extracting metadata in pure PHP is hard without FFmpeg/getID3
            $createdAt = date('Y-m-d H:i:s');

        } else {
            $type = 'image';
            $thumbnail = $publicUrl;
            
            // Try to extract EXIF Date
            $createdAt = date('Y-m-d H:i:s'); // Default
            if ($mimeType === 'image/jpeg') {
                try {
                    $exif = @exif_read_data($destination);
                    if ($exif && isset($exif['DateTimeOriginal'])) {
                        // EXIF date format is usually "YYYY:MM:DD HH:MM:SS"
                        // MySQL expects "YYYY-MM-DD HH:MM:SS"
                        $createdAt = date('Y-m-d H:i:s', strtotime($exif['DateTimeOriginal']));
                    }
                } catch (Exception $e) {
                    // Ignore EXIF errors, stick to default
                }
            }
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO images (type, url, thumbnail, title, author, aspect_ratio, created_at, note) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$type, $publicUrl, $thumbnail, $title, $author, 1.5, $createdAt, $note]);

            echo json_encode(['success' => true, 'message' => 'File uploaded successfully.', 'url' => $publicUrl]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'DB Error: ' . $e->getMessage()]);
        }

    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Failed to move uploaded file.']);
    }

} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
?>