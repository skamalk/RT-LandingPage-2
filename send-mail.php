<?php
// Configuration - change only this recipient address to receive inquiries.
$to = "your-email@example.com";
$from = "noreply@yourdomain.com";
$subject = "New Landing Page Inquiry";
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  exit('Method not allowed.');
}
function clean($value)
{
  return trim(strip_tags(str_replace(["\r", "\n"], ' ', (string)$value)));
}
$name = clean($_POST['name'] ?? '');
$email = clean($_POST['email'] ?? '');
$phone = clean($_POST['phone'] ?? '');
$company = clean($_POST['company'] ?? '');
$message = clean($_POST['message'] ?? '');
$formSubject = clean($_POST['subject'] ?? '');
if ($name === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^[0-9+() .-]{7,20}$/', $phone)) {
  http_response_code(422);
  exit('Please return to the form and provide valid required details.');
}
if (preg_match('/[\r\n]/', $email . $name)) {
  http_response_code(400);
  exit('Invalid input.');
}
$ip = filter_var($_SERVER['REMOTE_ADDR'] ?? 'Unknown', FILTER_VALIDATE_IP) ?: 'Unknown';
$agent = clean($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown');
$body = "New Landing Page Inquiry\n\nName: $name\nEmail: $email\nPhone: $phone\nCompany: $company\nSubject: $formSubject\nMessage:\n$message\n\nSubmission Date: " . date('Y-m-d H:i:s T') . "\nIP Address: $ip\nUser Agent: $agent\n";
$headers = "From: $from\r\nReply-To: $email\r\nMIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\n";
if (!mail($to, $subject, $body, $headers)) {
  http_response_code(500);
  exit('Unable to send your request at this time.');
}
header('Location: thank-you.html', true, 303);
exit;
