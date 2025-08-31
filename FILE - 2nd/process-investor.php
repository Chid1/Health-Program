<?php
// Investor form processing script
if ($_POST) {
    // Sanitize input data
    $investor_name = htmlspecialchars(trim($_POST['investor_name']));
    $investor_email = filter_var(trim($_POST['investor_email']), FILTER_SANITIZE_EMAIL);
    $investor_phone = htmlspecialchars(trim($_POST['investor_phone']));
    $business_area = htmlspecialchars(trim($_POST['business_area']));
    $investment_range = htmlspecialchars(trim($_POST['investment_range']));
    $investor_type = htmlspecialchars(trim($_POST['investor_type']));
    $investment_interest = htmlspecialchars(trim($_POST['investment_interest']));
    $accredited = isset($_POST['accredited_investor']) ? 'Yes' : 'No';
    
    // Validate email
    if (!filter_var($investor_email, FILTER_VALIDATE_EMAIL)) {
        header('Location: index.php?error=invalid_email');
        exit;
    }
    
    // Email configuration
    $to = "investors@vertini.com";
    $subject = "New Investment Interest - " . ucfirst($business_area) . " Division";
    
    // Email body
    $email_body = "
    New investment interest received:
    
    Investor Name: $investor_name
    Email: $investor_email
    Phone: $investor_phone
    Business Area: $business_area
    Investment Range: $investment_range
    Investor Type: $investor_type
    Accredited Investor: $accredited
    
    Investment Interest:
    $investment_interest
    
    Submitted on: " . date('Y-m-d H:i:s') . "
    ";
    
    // Email headers
    $headers = "From: $investor_email\r\n";
    $headers .= "Reply-To: $investor_email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    // Send email
    if (mail($to, $subject, $email_body, $headers)) {
        header('Location: index.php?success=investor_interest_sent');
    } else {
        header('Location: index.php?error=email_failed');
    }
    exit;
} else {
    header('Location: index.php');
    exit;
}
?>