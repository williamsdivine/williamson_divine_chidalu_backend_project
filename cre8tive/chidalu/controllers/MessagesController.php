<?php
require_once __DIR__ . '/../models/messages.php';

class MessagesController {
    private $messagesModel;

    public function __construct($conn) {
        $this->messagesModel = new Messages($conn);
    }

    public function sendMessage($data) {
        if (!isset($data['sender_id']) || !isset($data['receiver_id']) || !isset($data['job_id']) || !isset($data['message'])) {
            http_response_code(400);
            echo json_encode(["error" => "Sender ID, receiver ID, job ID, and message are required"]);
            exit;
        }
        echo json_encode($this->messagesModel->sendMessage(
            $data['sender_id'],
            $data['receiver_id'],
            $data['job_id'],
            $data['message']
        ));
    }

    public function getMessages($query) {
        if (!isset($query['job_id']) || !isset($query['user1_id']) || !isset($query['user2_id'])) {
            http_response_code(400);
            echo json_encode(["error" => "Job ID and both user IDs are required"]);
            exit;
        }
        echo json_encode($this->messagesModel->getMessages(
            $query['job_id'],
            $query['user1_id'],
            $query['user2_id']
        ));
    }
}
?>


