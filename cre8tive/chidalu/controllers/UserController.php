<?php
require_once __DIR__ . '/../models/user.php';

class UserController {
    private $userModel;

    public function __construct($conn) {
        $this->userModel = new User($conn);
    }

    public function signup($data) {
        if (!isset($data['fullname']) || !isset($data['email'])) {
            http_response_code(400);
            echo json_encode(["error" => "Fullname and email are required"]);
            exit;
        }
        echo json_encode($this->userModel->signup($data['fullname'], $data['email']));
    }

    public function login($data) {
        if (!isset($data['email'])) {
            http_response_code(400);
            echo json_encode(["error" => "Email is required"]);
            exit;
        }
        echo json_encode($this->userModel->login($data['email']));
    }

    public function verifyOtp($data) {
        if (!isset($data['email']) || !isset($data['otp'])) {
            http_response_code(400);
            echo json_encode(["error" => "Email and OTP are required"]);
            exit;
        }
        echo json_encode($this->userModel->verifyOtp($data['email'], $data['otp']));
    }

    public function updateProfile($data) {
        if (!isset($data['email']) || !isset($data['fullname']) || !isset($data['description'])) {
            http_response_code(400);
            echo json_encode(["error" => "Email, fullname, and description are required"]);
            exit;
        }
        echo json_encode($this->userModel->updateProfile($data['email'], $data['fullname'], $data['description']));
    }
}
?>


