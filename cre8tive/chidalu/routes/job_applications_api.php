<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET");
header("Access-Control-Allow-Headers: Content-Type");

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/JobApplicationsController.php';

$method = $_SERVER['REQUEST_METHOD'];
$endpoint = $_GET['endpoint'] ?? '';
//endpoints for job applications
//apply-for-job
//list-applications

$applicationsController = new JobApplicationsController($conn);

if ($method === 'POST') {
    switch ($endpoint) {
        case 'apply-for-job':
            $data = $_POST ?: json_decode(file_get_contents("php://input"), true);
            $applicationsController->applyForJob($data);
            break;

        default:
            http_response_code(404);
            echo json_encode(["error" => "Invalid endpoint"]);
            break;
    }
} elseif ($method === 'GET') {
    switch ($endpoint) {
        case 'list-applications':
            $applicationsController->listApplications($_GET);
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
