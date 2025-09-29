<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/CreativesController.php';

$method = $_SERVER['REQUEST_METHOD'];
$endpoint = $_GET['endpoint'] ?? '';

$creativesController = new CreativesController($conn);

// File upload handling function
function handleFileUpload($file) {
    $allowed_types = [
        'image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp',
        'video/mp4', 'video/avi', 'video/mov', 'video/wmv', 'video/flv',
        'video/webm', 'video/mkv'
    ];
    $max_size = 100 * 1024 * 1024; // 100MB
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ["error" => "File upload failed: " . $file['error']];
    }
    
    if (!in_array($file['type'], $allowed_types)) {
        return ["error" => "File type not allowed. Allowed types: JPG, PNG, GIF, MP4, AVI, MOV, WMV, FLV, WEBM, MKV"];
    }
    
    if ($file['size'] > $max_size) {
        return ["error" => "File too large. Maximum size: 100MB"];
    }
    
    // Create upload directory if it doesn't exist
    $upload_dir = __DIR__ . '/../uploads/creatives/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    // Generate unique filename
    $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $file_extension;
    $filepath = $upload_dir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return [
            "success" => true,
            "filepath" => 'uploads/creatives/' . $filename,
            "filename" => $filename,
            "file_type" => $file['type'],
            "file_size" => $file['size']
        ];
    }
    
    return ["error" => "Failed to save file"];
}

if ($method === 'POST') {
    switch ($endpoint) {
        case 'add-creative':
            $creativesController->addCreative($_POST, $_FILES);
            break;

        case 'delete-creative':
            $creativesController->deleteCreative($_POST);
            break;

        default:
            http_response_code(404);
            echo json_encode(["error" => "Invalid endpoint"]);
            break;
    }
} elseif ($method === 'GET') {
    switch ($endpoint) {
        case 'list-creatives':
            $creativesController->listCreatives($_GET);
            break;

        case 'get-creative':
            $creativesController->getCreative($_GET);
            break;

        case 'list-all-creatives':
            $creativesController->listAllCreatives();
            break;

        default:
            http_response_code(404);
            echo json_encode(["error" => "Invalid endpoint"]);
            break;
    }
} else {
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed"]);
}
?>
