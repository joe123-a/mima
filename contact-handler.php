<?php
// Contact form handler for Mina Technologies
header('Content-Type: application/json');

// Check if form was submitted via POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get and sanitize form data
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$service = trim($_POST['service'] ?? '');
$message = trim($_POST['message'] ?? '');

// Validate required fields
$errors = [];
if (empty($name)) $errors[] = 'Name is required';
if (empty($email)) $errors[] = 'Email is required';
if (empty($phone)) $errors[] = 'Phone is required';
if (empty($message)) $errors[] = 'Message is required';

// Validate email format
if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address';
}

// If there are validation errors, return them
if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
    exit;
}

// Email configuration
$to = 'info@mimatechnologies.com'; // Main contact email
$subject = 'New Contact Form Submission - ' . ucfirst($service ?: 'General Inquiry');

// Create email content
$email_content = "
New contact form submission from Mima Technologies website:

Name: {$name}
Email: {$email}
Phone: {$phone}
Service: " . ($service ? ucfirst($service) : 'Not specified') . "

Message:
{$message}

---
Submitted on: " . date('Y-m-d H:i:s') . "
IP Address: " . $_SERVER['REMOTE_ADDR'] . "
";

// Email headers
$headers = [
    'From: noreply@mimatechnologies.com',
    'Reply-To: ' . $email,
    'X-Mailer: PHP/' . phpversion(),
    'Content-Type: text/plain; charset=UTF-8'
];

// Send email
$mail_sent = mail($to, $subject, $email_content, implode("\r\n", $headers));

if ($mail_sent) {
    // Optional: Send confirmation email to customer
    $customer_subject = 'Thank you for contacting Mima Technologies';
    $customer_message = "
Dear {$name},

Thank you for contacting Mima Technologies. We have received your message and will get back to you within 24 hours.

Your inquiry details:
Service: " . ($service ? ucfirst($service) : 'General Inquiry') . "
Message: {$message}

For urgent matters, please call us at:
- 0754 255 223
- 0775 719 283

Best regards,
Mima Technologies Team
";
    
    $customer_headers = [
        'From: info@mimatechnologies.com',
        'X-Mailer: PHP/' . phpversion(),
        'Content-Type: text/plain; charset=UTF-8'
    ];
    
    mail($email, $customer_subject, $customer_message, implode("\r\n", $customer_headers));
    
    echo json_encode([
        'success' => true, 
        'message' => 'Thank you for your message! We will get back to you within 24 hours.'
    ]);
} else {
    echo json_encode([
        'success' => false, 
        'message' => 'Sorry, there was an error sending your message. Please try again or call us directly.'
    ]);
}
?>
