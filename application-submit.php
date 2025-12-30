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

// Email configuration
$to = 'careers.ourfirstcode@gmail.com';
$smtp_username = 'careers.ourfirstcode@gmail.com';
$smtp_password = 'qzjhyaingkiheju'; // App password for careers email

// Get form data
$position = $_POST['position'] ?? '';
$firstName = $_POST['firstName'] ?? '';
$lastName = $_POST['lastName'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$city = $_POST['city'] ?? '';
$experience = $_POST['experience'] ?? '';
$education = $_POST['education'] ?? '';
$currentCompany = $_POST['currentCompany'] ?? '';
$skills = $_POST['skills'] ?? '';
$portfolio = $_POST['portfolio'] ?? '';
$coverLetter = $_POST['coverLetter'] ?? '';
$availability = $_POST['availability'] ?? '';
$workMode = $_POST['workMode'] ?? '';
$additionalInfo = $_POST['additionalInfo'] ?? '';
$expectedSalary = $_POST['expectedSalary'] ?? '';

// Validate required fields
if (empty($position) || empty($firstName) || empty($lastName) || empty($email) || empty($phone)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
    exit;
}

// Generate application ID
$applicationId = 'APP' . date('Ymd') . rand(1000, 9999);

// Handle file upload
$resumeAttachment = '';
$resumeFileName = '';
if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = 'uploads/resumes/';
    
    // Create directory if it doesn't exist
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $resumeFileName = $applicationId . '_' . basename($_FILES['resume']['name']);
    $resumePath = $uploadDir . $resumeFileName;
    
    // Check file size (5MB limit)
    if ($_FILES['resume']['size'] > 5 * 1024 * 1024) {
        echo json_encode(['success' => false, 'message' => 'Resume file size must be less than 5MB']);
        exit;
    }
    
    // Check file type
    $allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
    if (!in_array($_FILES['resume']['type'], $allowedTypes)) {
        echo json_encode(['success' => false, 'message' => 'Resume must be PDF, DOC, or DOCX format']);
        exit;
    }
    
    if (move_uploaded_file($_FILES['resume']['tmp_name'], $resumePath)) {
        $resumeAttachment = $resumePath;
    }
}

// Email subject and body
$subject = "New Job Application - $position - $firstName $lastName";

$emailBody = "
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .header { background: linear-gradient(135deg, #4a90e2 0%, #357abd 100%); color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; }
        .section { margin-bottom: 25px; }
        .section h3 { color: #4a90e2; border-bottom: 2px solid #e2e8f0; padding-bottom: 5px; }
        .info-row { margin-bottom: 10px; }
        .label { font-weight: bold; color: #2d3748; }
        .value { color: #4a5568; }
        .footer { background: #f8f9fa; padding: 15px; text-align: center; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <div class='header'>
        <h2>New Job Application Received</h2>
        <p>Application ID: $applicationId</p>
    </div>
    
    <div class='content'>
        <div class='section'>
            <h3>Position Information</h3>
            <div class='info-row'><span class='label'>Position:</span> <span class='value'>$position</span></div>
            <div class='info-row'><span class='label'>Expected Salary:</span> <span class='value'>$expectedSalary</span></div>
        </div>
        
        <div class='section'>
            <h3>Personal Information</h3>
            <div class='info-row'><span class='label'>Name:</span> <span class='value'>$firstName $lastName</span></div>
            <div class='info-row'><span class='label'>Email:</span> <span class='value'>$email</span></div>
            <div class='info-row'><span class='label'>Phone:</span> <span class='value'>$phone</span></div>
            <div class='info-row'><span class='label'>City:</span> <span class='value'>$city</span></div>
        </div>
        
        <div class='section'>
            <h3>Professional Information</h3>
            <div class='info-row'><span class='label'>Experience:</span> <span class='value'>$experience</span></div>
            <div class='info-row'><span class='label'>Education:</span> <span class='value'>$education</span></div>
            <div class='info-row'><span class='label'>Current Company:</span> <span class='value'>$currentCompany</span></div>
            <div class='info-row'><span class='label'>Key Skills:</span> <span class='value'>$skills</span></div>
            <div class='info-row'><span class='label'>Portfolio/LinkedIn:</span> <span class='value'>$portfolio</span></div>
        </div>
        
        <div class='section'>
            <h3>Additional Information</h3>
            <div class='info-row'><span class='label'>Availability:</span> <span class='value'>$availability</span></div>
            <div class='info-row'><span class='label'>Work Mode Preference:</span> <span class='value'>$workMode</span></div>
            <div class='info-row'><span class='label'>Resume:</span> <span class='value'>" . ($resumeFileName ? "Attached: $resumeFileName" : "Not provided") . "</span></div>
        </div>";

if (!empty($coverLetter)) {
    $emailBody .= "
        <div class='section'>
            <h3>Cover Letter</h3>
            <div style='background: #f8f9fa; padding: 15px; border-left: 4px solid #4a90e2;'>
                " . nl2br(htmlspecialchars($coverLetter)) . "
            </div>
        </div>";
}

if (!empty($additionalInfo)) {
    $emailBody .= "
        <div class='section'>
            <h3>Additional Information</h3>
            <div style='background: #f8f9fa; padding: 15px; border-left: 4px solid #4a90e2;'>
                " . nl2br(htmlspecialchars($additionalInfo)) . "
            </div>
        </div>";
}

$emailBody .= "
    </div>
    
    <div class='footer'>
        <p>This application was submitted through the OurFirstCode careers website.</p>
        <p>Application received on: " . date('F j, Y \a\t g:i A') . "</p>
    </div>
</body>
</html>";

// Email headers
$headers = "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";
$headers .= "From: OurFirstCode Careers <careers.ourfirstcode@gmail.com>\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";

// Send email
$mailSent = false;

// Try to use PHPMailer if available, otherwise use mail()
if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
    // Use PHPMailer for better email delivery
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;
    
    $mail = new PHPMailer(true);
    
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = $smtp_username;
        $mail->Password = $smtp_password;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        
        $mail->setFrom('careers.ourfirstcode@gmail.com', 'OurFirstCode Careers');
        $mail->addAddress($to);
        $mail->addReplyTo($email, "$firstName $lastName");
        
        if ($resumeAttachment && file_exists($resumeAttachment)) {
            $mail->addAttachment($resumeAttachment, $resumeFileName);
        }
        
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $emailBody;
        
        $mail->send();
        $mailSent = true;
    } catch (Exception $e) {
        error_log("PHPMailer Error: " . $mail->ErrorInfo);
        $mailSent = false;
    }
} else {
    // Fallback to basic mail() function
    $mailSent = mail($to, $subject, $emailBody, $headers);
}

// Send response
if ($mailSent) {
    // Also send confirmation email to applicant
    $confirmationSubject = "Application Received - $position at OurFirstCode";
    $confirmationBody = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .header { background: linear-gradient(135deg, #4a90e2 0%, #357abd 100%); color: white; padding: 20px; text-align: center; }
            .content { padding: 20px; }
        </style>
    </head>
    <body>
        <div class='header'>
            <h2>Thank You for Your Application!</h2>
        </div>
        <div class='content'>
            <p>Dear $firstName $lastName,</p>
            <p>Thank you for applying for the <strong>$position</strong> position at OurFirstCode.</p>
            <p><strong>Application ID:</strong> $applicationId</p>
            <p>We have received your application and will review it carefully. Our HR team will get back to you within 3-5 business days.</p>
            <p>If you have any questions, please feel free to contact us at careers.ourfirstcode@gmail.com</p>
            <p>Best regards,<br>OurFirstCode HR Team</p>
        </div>
    </body>
    </html>";
    
    $confirmationHeaders = "MIME-Version: 1.0\r\n";
    $confirmationHeaders .= "Content-Type: text/html; charset=UTF-8\r\n";
    $confirmationHeaders .= "From: OurFirstCode Careers <careers.ourfirstcode@gmail.com>\r\n";
    
    mail($email, $confirmationSubject, $confirmationBody, $confirmationHeaders);
    
    echo json_encode([
        'success' => true, 
        'message' => 'Application submitted successfully!',
        'applicationId' => $applicationId
    ]);
} else {
    echo json_encode([
        'success' => false, 
        'message' => 'Failed to send application. Please try again or contact us directly.'
    ]);
}
?>