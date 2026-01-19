<?php
header('Content-Type: application/json');
error_reporting(0); // Suppress PHP warnings in output

session_start();

$content_file = __DIR__ . '/content/content.json';
$images_dir = __DIR__ . '/content/images/';
$action = $_GET['action'] ?? '';

// Allow images list without auth (for dashboard)
$public_actions = ['images'];

// Check if logged in for protected actions
if (!in_array($action, $public_actions)) {
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
}

switch ($action) {
    case 'save':
        // Save content
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        
        if (!$data) {
            echo json_encode(['error' => 'Invalid JSON']);
            exit;
        }
        
        // Validate and save
        if (file_put_contents($content_file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['error' => 'Failed to save']);
        }
        break;
        
    case 'upload':
        // Upload image
        if (!isset($_FILES['image'])) {
            echo json_encode(['error' => 'No file uploaded']);
            exit;
        }
        
        $file = $_FILES['image'];
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        
        if (!in_array($file['type'], $allowed_types)) {
            echo json_encode(['error' => 'Invalid file type']);
            exit;
        }
        
        if ($file['size'] > 5 * 1024 * 1024) {
            echo json_encode(['error' => 'File too large (max 5MB)']);
            exit;
        }
        
        // Generate unique filename
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9]/', '-', pathinfo($file['name'], PATHINFO_FILENAME)) . '.' . $ext;
        
        if (!is_dir($images_dir)) {
            mkdir($images_dir, 0755, true);
        }
        
        if (move_uploaded_file($file['tmp_name'], $images_dir . $filename)) {
            echo json_encode([
                'success' => true,
                'path' => 'images/' . $filename,
                'filename' => $filename
            ]);
        } else {
            echo json_encode(['error' => 'Failed to upload']);
        }
        break;
        
    case 'images':
        // List images
        $images = [];
        if (is_dir($images_dir)) {
            $files = scandir($images_dir);
            foreach ($files as $file) {
                if ($file !== '.' && $file !== '..' && preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $file)) {
                    $images[] = $file;
                }
            }
        }
        echo json_encode(['images' => $images]);
        break;
        
    case 'delete-image':
        // Delete image
        $input = json_decode(file_get_contents('php://input'), true);
        $filename = basename($input['filename'] ?? '');
        
        if ($filename && file_exists($images_dir . $filename)) {
            if (unlink($images_dir . $filename)) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['error' => 'Failed to delete']);
            }
        } else {
            echo json_encode(['error' => 'File not found']);
        }
        break;
    
    case 'save_blog':
        // Save blog posts
        $input = file_get_contents('php://input');
        $blogPosts = json_decode($input, true);
        
        if ($blogPosts === null && $input !== 'null' && $input !== '[]') {
            echo json_encode(['error' => 'Invalid JSON']);
            exit;
        }
        
        // Load existing content and update blog
        $content = json_decode(file_get_contents($content_file), true);
        $content['blog'] = $blogPosts ?: [];
        
        if (file_put_contents($content_file, json_encode($content, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['error' => 'Failed to save']);
        }
        break;
        
    default:
        echo json_encode(['error' => 'Invalid action']);
}
