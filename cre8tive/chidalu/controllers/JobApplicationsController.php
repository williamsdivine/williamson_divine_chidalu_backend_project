<?php
require_once __DIR__ . '/../models/job_applications.php';

class JobApplicationsController {
    private $applicationsModel;

    public function __construct($conn) {
        $this->applicationsModel = new JobApplications($conn);
    }

    public function applyForJob($data) {
        if (!isset($data['job_id']) || !isset($data['applicant_id']) || !isset($data['cover_letter'])) {
            http_response_code(400);
            echo json_encode(["error" => "Job ID, applicant ID, and cover letter are required"]);
            exit;
        }
        echo json_encode($this->applicationsModel->applyForJob(
            $data['job_id'],
            $data['applicant_id'],
            $data['cover_letter']
        ));
    }

    public function listApplications($query) {
        if (!isset($query['job_id'])) {
            http_response_code(400);
            echo json_encode(["error" => "Job ID is required"]);
            exit;
        }
        echo json_encode($this->applicationsModel->listApplications($query['job_id']));
    }
}
?>


