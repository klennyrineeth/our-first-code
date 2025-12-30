<?php
// Careers Contact SMTP System for careers.ourfirstcode@gmail.com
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

// SMTP Configuration for careers.ourfirstcode@gmail.com
$smtp_host = 'smtp.gmail.com';
$smtp_port = 587;
$smtp_username = 'careers.ourfirstcode@gmail.com';
$smtp_password = 'qzjhyaingkiheju'; // Careers Gmail app password
$to_email = 'careers.ourfirstcode@gmail.com';
$from_name = 'OurFirstCode Careers';

// Create reference ID
$reference_id = 'OFC-CAREER-' . date('Ymd') . '-' . substr(md5($email . time()), 0, 6);

// Email configuration
$domain = $_SERVER['HTTP_HOST'];
$from_email = "careers@$domain";

try {
    // === SEND NOTIFICATION EMAIL TO CAREERS TEAM ===
    $business_subject = 'Career Inquiry: ' . $subject;
    
    $business_body = "New Career Application from OurFirstCode Website\n\n";
    $business_body .= "=== APPLICANT INFORMATION ===\n";
    $business_body .= "Name: " . $name . "\n";
    $business_body .= "Email: " . $email . "\n";
    $business_body .= "Subject: " . $subject . "\n\n";
    $business_body .= "=== APPLICATION MESSAGE ===\n";
    $business_body .= $message . "\n\n";
    $business_body .= "=== SUBMISSION DETAILS ===\n";
    $business_body .= "Reference ID: " . $reference_id . "\n";
    $business_body .= "Submitted: " . date('Y-m-d H:i:s') . "\n";
    $business_body .= "IP Address: " . $_SERVER['REMOTE_ADDR'] . "\n";
    $business_body .= "User Agent: " . $_SERVER['HTTP_USER_AGENT'] . "\n\n";
    $business_body .= "NEXT STEPS FOR HR TEAM:\n";
    $business_body .= "• Review the application within 24 hours\n";
    $business_body .= "• Respond to the candidate via email\n";
    $business_body .= "• If profile matches requirements, schedule initial screening\n";
    $business_body .= "• Conduct technical interviews for qualified candidates\n";
    $business_body .= "• Update candidate status in your tracking system\n\n";
    $business_body .= "Please respond to this career application promptly to maintain candidate engagement.\n";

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

    // === SEND AUTO-REPLY TO APPLICANT ===
    $auto_reply_sent = false;
    
    if ($business_sent) {
        $auto_reply_subject = 'Thank you for your interest in OurFirstCode! 🚀';
        $auto_reply_body = "Dear $name,\n\n";
        $auto_reply_body .= "Thank you for reaching out to OurFirstCode! We have received your career inquiry and are excited to learn more about you.\n\n";
        $auto_reply_body .= "YOUR APPLICATION DETAILS:\n";
        $auto_reply_body .= "Subject: $subject\n";
        $auto_reply_body .= "Received: " . date('F j, Y \a\t g:i A') . "\n";
        $auto_reply_body .= "Reference ID: $reference_id\n\n";
        $auto_reply_body .= "WHAT HAPPENS NEXT:\n";
        $auto_reply_body .= "• Our HR team will review your application within 24 hours\n";
        $auto_reply_body .= "• If your profile matches our requirements, we'll contact you for an initial conversation\n";
        $auto_reply_body .= "• Qualified candidates will be invited for technical interviews and team meetings\n";
        $auto_reply_body .= "• We'll keep you updated throughout the entire process\n\n";
        $auto_reply_body .= "WHILE YOU WAIT:\n";
        $auto_reply_body .= "• Explore our website to learn more about our company culture and projects\n";
        $auto_reply_body .= "• Follow us on social media for the latest updates and tech insights\n";
        $auto_reply_body .= "• Check out our portfolio to see the amazing work we do\n";
        $auto_reply_body .= "• Browse our blog for industry tips and company news\n\n";
        $auto_reply_body .= "CONTACT US:\n";
        $auto_reply_body .= "Email: careers.ourfirstcode@gmail.com\n";
        $auto_reply_body .= "Phone: +91 9177898222\n";
        $auto_reply_body .= "General Inquiries: ourfirstcode@gmail.com\n\n";
        $auto_reply_body .= "We appreciate your patience and look forward to potentially welcoming you to the OurFirstCode family!\n\n";
        $auto_reply_body .= "Best regards,\n";
        $auto_reply_body .= "OurFirstCode Careers Team\n";
        $auto_reply_body .= "Innovate. Achieve. Grow.\n\n";
        $auto_reply_body .= "---\n";
        $auto_reply_body .= "This is an automated response. Please do not reply to this email directly.\n";
        $auto_reply_body .= "For questions, contact us at careers.ourfirstcode@gmail.com";

        $auto_reply_headers = "From: OurFirstCode Careers Team <careers@$domain>\r\n";
        $auto_reply_headers .= "Reply-To: careers.ourfirstcode@gmail.com\r\n";
        $auto_reply_headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        $auto_reply_headers .= "X-Auto-Response-Suppress: All\r\n";
        $auto_reply_headers .= "X-Reference-ID: $reference_id\r\n";

        $auto_reply_sent = mail($email, $auto_reply_subject, $auto_reply_body, $auto_reply_headers);
    }

    // Save submission data
    $backup_data = [
        'timestamp' => date('Y-m-d H:i:s'),
        'reference_id' => $reference_id,
        'form_type' => 'careers',
        'name' => $name,
        'email' => $email,
        'subject' => $subject,
        'message' => $message,
        'to_email' => $to_email,
        'ip' => $_SERVER['REMOTE_ADDR'],
        'user_agent' => $_SERVER['HTTP_USER_AGENT'],
        'business_sent' => $business_sent,
        'auto_reply_sent' => $auto_reply_sent,
        'method' => 'PHP mail() - Careers'
    ];

    // Save to careers submissions file
    file_put_contents('careers_contact_submissions.json', json_encode($backup_data) . "\n", FILE_APPEND | LOCK_EX);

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

    file_put_contents('careers_contact_log.json', json_encode($log_entry) . "\n", FILE_APPEND | LOCK_EX);

    // Return success response
    if ($business_sent) {
        echo json_encode([
            'success' => true,
            'message' => 'Thank you for your career inquiry! We have received your application and will get back to you within 24 hours. You should also receive a confirmation email shortly.',
            'details' => [
                'reference_id' => $reference_id,
                'auto_reply_sent' => $auto_reply_sent,
                'to_email' => $to_email,
                'method' => 'Careers SMTP'
            ]
        ]);
    } else {
        echo json_encode([
            'success' => true,
            'message' => 'Thank you for your career inquiry! Your application has been received and saved. Our HR team will review it and get back to you within 24 hours.',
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
        'form_type' => 'careers',
        'name' => $name,
        'email' => $email,
        'subject' => $subject,
        'message' => $message,
        'error' => $e->getMessage(),
        'ip' => $_SERVER['REMOTE_ADDR'],
        'business_sent' => false,
        'auto_reply_sent' => false
    ];

    file_put_contents('careers_contact_submissions.json', json_encode($error_data) . "\n", FILE_APPEND | LOCK_EX);

    echo json_encode([
        'success' => true,
        'message' => 'Thank you for your career inquiry! Your application has been received and saved. Our HR team will review it and get back to you within 24 hours.',
        'details' => [
            'reference_id' => $reference_id,
            'saved_locally' => true,
            'note' => 'Processed offline'
        ]
    ]);
}
?>