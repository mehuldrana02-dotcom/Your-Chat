<?php
session_start();

// कैश को रोकें
header('Content-Type: application/json');
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

if (isset($_SESSION['name'])) {
    echo json_encode([
        'status' => 'success', 
        'key_id' => session_id()
    ]);
} else {
    http_response_code(401); // Unauthorized
    echo json_encode(['status' => 'error', 'message' => 'User not logged in.']);
}
?>