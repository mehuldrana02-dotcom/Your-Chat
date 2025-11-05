<?php
session_start();

// कैश को रोकें
header('Content-Type: application/json');
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

if (!isset($_SESSION['name'])) {
    http_response_code(401); 
    echo json_encode(['error' => 'You must be logged in to see messages.']);
    exit;
}

$file = 'messages.json';

if (!file_exists($file)) {
    file_put_contents($file, '[]');
}

$messages = file_get_contents($file);
echo $messages;
?>