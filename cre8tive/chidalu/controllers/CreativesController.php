<?php
require_once __DIR__ . '/../models/creatives.php';

class CreativesController {
    private $creativesModel;

    public function __construct($conn) {
        $this->creativesModel = new Creatives($conn);
    }

    public function addCreative($postData, $files) {
        if (!isset($postData['user_id']) || !isset($postData['title'])) {
            http_response_code(400);
            echo json_encode(["error" => "User ID and title are required"]);
            exit;
        }

        $user_id = $postData['user_id'];
        $title = $postData['title'];
        $description = $postData['description'] ?? '';
        $media_url = '';
        $file_type = '';
        $file_size = 0;

        if (isset($files['media']) && $files['media']['error'] !== UPLOAD_ERR_NO_FILE) {
            $upload_result = $this->handleFileUpload($files['media']);
            if (isset($upload_result['error'])) {
                http_response_code(400);
                echo json_encode($upload_result);
                exit;
            }
            $media_url = $upload_result['filepath'];
            $file_type = $upload_result['file_type'];
            $file_size = $upload_result['file_size'];
        }

        echo json_encode($this->creativesModel->addCreative(
            $user_id,
            $title,
            $description,
            $media_url,
            $file_type,
            $file_size
        ));
    }

    public function deleteCreative($postData) {
        if (!isset($postData['creative_id']) || !isset($postData['user_id'])) {
            http_response_code(400);
            echo json_encode(["error" => "Creative ID and User ID are required"]);
            exit;
        }
        echo json_encode($this->creativesModel->deleteCreative(
            $postData['creative_id'],
            $postData['user_id']
        ));
    }

    public function listCreatives($query) {
        if (!isset($query['user_id'])) {
            http_response_code(400);
            echo json_encode(["error" => "User ID is required"]);
            exit;
        }
        echo json_encode($this->creativesModel->listCreatives($query['user_id']));
    }

    public function getCreative($query) {
        if (!isset($query['creative_id'])) {
            http_response_code(400);
            echo json_encode(["error" => "Creative ID is required"]);
            exit;
        }
        echo json_encode($this->creativesModel->getCreative($query['creative_id']));
    }

    public function listAllCreatives() {
        echo json_encode($this->creativesModel->listAllCreatives());
    }

    private function handleFileUpload($file) {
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

        $upload_dir = __DIR__ . '/../uploads/creatives/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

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
}
?>


