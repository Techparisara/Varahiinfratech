<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

require_once __DIR__ . '/../config/config.php';

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

$name = trim($input['name'] ?? '');
$email = trim($input['email'] ?? '');
$phone = trim($input['phone'] ?? '');
$service = trim($input['service'] ?? '');
$project_location = trim($input['project_location'] ?? '');
$message = trim($input['message'] ?? '');

$errors = [];
if (empty($name)) $errors[] = 'Name is required';
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
if (empty($phone)) $errors[] = 'Phone is required';
if (empty($message)) $errors[] = 'Message is required';

if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

try {
    $stmt = Database::prepare("INSERT INTO enquiries (name, email, phone, service, project_location, message, status) VALUES (:name, :email, :phone, :service, :project_location, :message, 'new')");
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':phone' => $phone,
        ':service' => $service,
        ':project_location' => $project_location,
        ':message' => $message,
    ]);

    $enquiry = [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'service' => $service,
        'project_location' => $project_location,
        'message' => $message,
    ];

    if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
        try {
            require_once __DIR__ . '/../config/mail.php';
            Mailer::sendEnquiryNotification($enquiry);
            Mailer::sendCustomerConfirmation($enquiry);
        } catch (Exception $e) {
            error_log('Mail error: ' . $e->getMessage());
        }
    }

    echo json_encode(['success' => true, 'message' => 'Enquiry submitted successfully.']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error. Please try again.']);
}
