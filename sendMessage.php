<?php
session_start();
$data = json_decode(file_get_contents('php://input'));

header('Content-Type: application/json');
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

if (!isset($_SESSION['name'])) {
    http_response_code(401);
    echo json_encode(['error' => 'You must be logged in to send a message.']);
    exit;
}

if (isset($data->message) && !empty(trim($data->message))) {
    $file = 'messages.json';

    if (!file_exists($file)) {
        file_put_contents($file, '[]');
    }
    $messages = json_decode(file_get_contents($file), true);

    $newMessage = [
        'id' => 'msg_' . uniqid(),
        'sender' => $_SESSION['name'],
        'message' => htmlspecialchars($data->message, ENT_QUOTES, 'UTF-8'),
        'avatar_url' => $_SESSION['profile_pic_url'], // <-- यह नया है
        'timestamp' => time()
    ];

    $messages[] = $newMessage;
    
    if (count($messages) > 100) {
        $messages = array_slice($messages, -100);
    }

    file_put_contents($file, json_encode($messages, JSON_PRETTY_PRINT));

    echo json_encode(['status' => 'success', 'message' => $newMessage]);

} else {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'No message content.'
    ]);
}
?>