<?php
require_once __DIR__ . '/../models/jobs.php';

class JobsController {
    private $jobsModel;

    public function __construct($conn) {
        $this->jobsModel = new Jobs($conn);
    }

    public function addJob($data) {
        if (!isset($data['user_id']) || !isset($data['title']) || !isset($data['description'])) {
            http_response_code(400);
            echo json_encode(["error" => "User ID, title, and description are required"]);
            exit;
        }

        $budget = $data['budget'] ?? null;
        $deadline = $data['deadline'] ?? null;
        echo json_encode($this->jobsModel->addJob(
            $data['user_id'],
            $data['title'],
            $data['description'],
            $budget,
            $deadline
        ));
    }

    public function listJobs() {
        echo json_encode($this->jobsModel->listJobs());
    }

    public function getJob($query) {
        if (!isset($query['job_id'])) {
            http_response_code(400);
            echo json_encode(["error" => "Job ID is required"]);
            exit;
        }
        echo json_encode($this->jobsModel->getJob($query['job_id']));
    }
}
?>


