<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET");
header("Access-Control-Allow-Headers: Content-Type");

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/JobsController.php';
//endpoints for jobs
//add-job
//list-jobs
//get-job

$method = $_SERVER['REQUEST_METHOD'];
$endpoint = $_GET['endpoint'] ?? '';

$jobsController = new JobsController($conn);

if ($method === 'POST') {
    switch ($endpoint) {
        case 'add-job':
            // Accept form-data or JSON
            $data = $_POST ?: json_decode(file_get_contents("php://input"), true);
            $jobsController->addJob($data);
            break;

        default:
            http_response_code(404);
            echo json_encode(["error" => "Invalid endpoint"]);
            break;
    }
} elseif ($method === 'GET') {
    switch ($endpoint) {
        case 'list-jobs':
            $jobsController->listJobs();
            break;

        case 'get-job':
            $jobsController->getJob($_GET);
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
