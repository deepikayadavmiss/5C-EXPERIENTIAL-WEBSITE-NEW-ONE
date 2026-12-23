<?php
// Receives the homepage enquiry form and emails it to the team.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function finish($code, $ok) {
    http_response_code($code);
    echo json_encode(array('ok' => $ok));
    exit;
}
function field($key, $max) {
    $v = isset($_POST[$key]) && is_string($_POST[$key]) ? $_POST[$key] : '';
    $v = trim(preg_replace('/[\x00-\x1F\x7F]+/', ' ', $v)); // no line breaks: blocks header injection
    return function_exists('mb_substr') ? mb_substr($v, 0, $max, 'UTF-8') : substr($v, 0, $max);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') finish(405, false);
if (field('website', 200) !== '') finish(200, true); // hidden field, only bots fill it in

$name  = field('name', 100);
$email = field('email', 200);
if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) finish(422, false);

$body = "New enquiry from 5cexperiential.com\n\n"
      . "Name: $name\n"
      . "Email: $email\n"
      . "Phone: " . field('phone', 40) . "\n"
      . "Event type: " . field('type', 80) . "\n"
      . "City: " . field('city', 80) . "\n"
      . "Approx. date: " . field('date', 80) . "\n"
      . "Guests: " . field('guests', 40) . "\n";

$headers = "From: 5C Website <contact@5cexperiential.com>\r\n"
         . "Reply-To: $email\r\n"
         . "MIME-Version: 1.0\r\n"
         . "Content-Type: text/plain; charset=UTF-8";

$sent = mail('contact@5cexperiential.com', 'New website enquiry', $body, $headers, '-fcontact@5cexperiential.com');
finish($sent ? 200 : 500, $sent);
