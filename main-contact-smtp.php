<?php
// Main Contact SMTP System for ourfirstcode@gmail.com
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get form data
$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    $input = $_POST;
}

$name = isset($input['name']) ? trim($input['name']) : '';
$email = isset($input['email']) ? trim($input['email']) : '';
$subject = isset($input['subject']) ? trim($input['subject']) : '';
$message = isset($input['message']) ? trim($input['message']) : '';

// Validate required fields
if (empty($name) || empty($email) || empty($subject) || empty($message)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email format']);
    exit;
}

// SMTP Configuration for ourfirstcode@gmail.com
$smtp_host = 'smtp.gmail.com';
$smtp_port = 587;
$smtp_username = 'ourfirstcode@gmail.com';
$smtp_password = 'jylbnolrvrdljrmt'; // Main Gmail app password
$to_email = 'ourfirstcode@gmail.com';
$from_name = 'OurFirstCode Contact Form';

// Create reference ID
$reference_id = 'OFC-MAIN-' . date('Ymd') . '-' . substr(md5($email . time()), 0, 6);

// Email configuration
$domain = $_SERVER['HTTP_HOST'];
$from_email = "contact@$domain";

try {
    // === SEND NOTIFICATION EMAIL TO BUSINESS ===
    $business_subject = 'Contact Form: ' . $subject;
    
    $business_body = "New Contact Form Submission from OurFirstCode Website\n\n";
    $business_body .= "=== CONTACT INFORMATION ===\n";
    $business_body .= "Name: " . $name . "\n";
    $business_body .= "Email: " . $email . "\n";
    $business_body .= "Subject: " . $subject . "\n\n";
    $business_body .= "=== MESSAGE ===\n";
    $business_body .= $message . "\n\n";
    $business_body .= "=== SUBMISSION DETAILS ===\n";
    $business_body .= "Reference ID: " . $reference_id . "\n";
    $business_body .= "Submitted: " . date('Y-m-d H:i:s') . "\n";
    $business_body .= "IP Address: " . $_SERVER['REMOTE_ADDR'] . "\n";
    $business_body .= "User Agent: " . $_SERVER['HTTP_USER_AGENT'] . "\n\n";
    $business_body .= "NEXT STEPS:\n";
    $business_body .= "• Review the inquiry within 24 hours\n";
    $business_body .= "• Respond with project details and timeline\n";
    $business_body .= "• Schedule consultation if needed\n";
    $business_body .= "• Send proposal if applicable\n\n";
    $business_body .= "Please respond to this client inquiry promptly.\n";

    // Business email headers optimized for Hostinger
    $business_headers = "From: $from_name <$from_email>\r\n";
    $business_headers .= "Reply-To: $name <$email>\r\n";
    $business_headers .= "Return-Path: $from_email\r\n";
    $business_headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
    $business_headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $business_headers .= "X-Priority: 3\r\n";
    $business_headers .= "X-MSMail-Priority: Normal\r\n";
    $business_headers .= "X-Reference-ID: $reference_id\r\n";

    $business_sent = mail($to_email, $business_subject, $business_body, $business_headers);

    // === SEND AUTO-REPLY TO USER ===
    $auto_reply_sent = false;
    
    if ($business_sent) {
        $auto_reply_subject = 'Thank you for contacting OurFirstCode! 🌟';
        $auto_reply_body = "Dear $name,\n\n";
        $auto_reply_body .= "Thank you for reaching out to OurFirstCode! We have received your message and appreciate you taking the time to contact us about your project needs.\n\n";
        $auto_reply_body .= "YOUR MESSAGE DETAILS:\n";
        $auto_reply_body .= "Subject: $subject\n";
        $auto_reply_body .= "Received: " . date('F j, Y \a\t g:i A') . "\n";
        $auto_reply_body .= "Reference ID: $reference_id\n\n";
        $auto_reply_body .= "WHAT'S NEXT:\n";
        $auto_reply_body .= "• Our team will review your message within 24 hours\n";
        $auto_reply_body .= "• We'll respond with project details, timeline, and next steps\n";
        $auto_reply_body .= "• If needed, we'll schedule a consultation to discuss your requirements\n";
        $auto_reply_body .= "• We'll provide a detailed proposal for your project\n\n";
        $auto_reply_body .= "IN THE MEANTIME:\n";
        $auto_reply_body .= "• Explore our services on our website\n";
        $auto_reply_body .= "• Check out our portfolio of recent projects\n";
        $auto_reply_body .= "• Follow us on social media for updates and tips\n";
        $auto_reply_body .= "• Read our blog for industry insights\n\n";
        $auto_reply_body .= "CONTACT INFORMATION:\n";
        $auto_reply_body .= "Email: ourfirstcode@gmail.com\n";
        $auto_reply_body .= "Phone: +91 9177898222\n";
        $auto_reply_body .= "Careers: careers.ourfirstcode@gmail.com\n\n";
        $auto_reply_body .= "We look forward to helping you bring your project to life with OurFirstCode!\n\n";
        $auto_reply_body .= "Best regards,\n";
        $auto_reply_body .= "OurFirstCode Team\n";
        $auto_reply_body .= "Innovate. Achieve. Grow.\n\n";
        $auto_reply_body .= "---\n";
        $auto_reply_body .= "This is an automated response. Please do not reply to this email directly.\n";
        $auto_reply_body .= "For questions, contact us at ourfirstcode@gmail.com";

        $auto_reply_headers = "From: OurFirstCode Team <contact@$domain>\r\n";
        $auto_reply_headers .= "Reply-To: ourfirstcode@gmail.com\r\n";
        $auto_reply_headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        $auto_reply_headers .= "X-Auto-Response-Suppress: All\r\n";
        $auto_reply_headers .= "X-Reference-ID: $reference_id\r\n";

        $auto_reply_sent = mail($email, $auto_reply_subject, $auto_reply_body, $auto_reply_headers);
    }

    // Save submission data
    $backup_data = [
        'timestamp' => date('Y-m-d H:i:s'),
        'reference_id' => $reference_id,
        'form_type' => 'main_contact',
        'name' => $name,
        'email' => $email,
        'subject' => $subject,
        'message' => $message,
        'to_email' => $to_email,
        'ip' => $_SERVER['REMOTE_ADDR'],
        'user_agent' => $_SERVER['HTTP_USER_AGENT'],
        'business_sent' => $business_sent,
        'auto_reply_sent' => $auto_reply_sent,
        'method' => 'PHP mail() - Main Contact'
    ];

    // Save to main contact submissions file
    file_put_contents('main_contact_submissions.json', json_encode($backup_data) . "\n", FILE_APPEND | LOCK_EX);

    // Log attempt
    $log_entry = [
        'timestamp' => date('Y-m-d H:i:s'),
        'name' => $name,
        'email' => $email,
        'subject' => $subject,
        'success' => $business_sent,
        'auto_reply' => $auto_reply_sent,
        'ip' => $_SERVER['REMOTE_ADDR'],
        'reference_id' => $reference_id
    ];

    file_put_contents('main_contact_log.json', json_encode($log_entry) . "\n", FILE_APPEND | LOCK_EX);

    // Return success response
    if ($business_sent) {
        echo json_encode([
            'success' => true,
            'message' => 'Thank you for your message! We have received your inquiry and will get back to you within 24 hours. You should also receive a confirmation email shortly.',
            'details' => [
                'reference_id' => $reference_id,
                'auto_reply_sent' => $auto_reply_sent,
                'to_email' => $to_email,
                'method' => 'Main Contact SMTP'
            ]
        ]);
    } else {
        echo json_encode([
            'success' => true,
            'message' => 'Thank you for your message! Your inquiry has been received and saved. Our team will review it and get back to you within 24 hours.',
            'details' => [
                'reference_id' => $reference_id,
                'saved_locally' => true,
                'to_email' => $to_email
            ]
        ]);
    }

} catch (Exception $e) {
    // Log error and save submission
    $error_data = [
        'timestamp' => date('Y-m-d H:i:s'),
        'reference_id' => $reference_id,
        'form_type' => 'main_contact',
        'name' => $name,
        'email' => $email,
        'subject' => $subject,
        'message' => $message,
        'error' => $e->getMessage(),
        'ip' => $_SERVER['REMOTE_ADDR'],
        'business_sent' => false,
        'auto_reply_sent' => false
    ];

    file_put_contents('main_contact_submissions.json', json_encode($error_data) . "\n", FILE_APPEND | LOCK_EX);

    echo json_encode([
        'success' => true,
        'message' => 'Thank you for your message! Your inquiry has been received and saved. Our team will review it and get back to you within 24 hours.',
        'details' => [
            'reference_id' => $reference_id,
            'saved_locally' => true,
            'note' => 'Processed offline'
        ]
    ]);
}
?>