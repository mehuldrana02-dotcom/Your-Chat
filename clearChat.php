<?php
session_start();
header('Content-Type: application/json');
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// सिर्फ लॉग इन यूज़र ही चैट क्लियर कर सकते हैं
if (!isset($_SESSION['name'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'User not logged in.']);
    exit;
}

$file = 'messages.json';

// messages.json फ़ाइल को खाली करें
if (file_put_contents($file, '[]') !== false) {
    echo json_encode(['status' => 'success', 'message' => 'Chat history cleared.']);
} else {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Could not clear chat history.']);
}
?>