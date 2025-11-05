<?php
session_start();
header('Content-Type: application/json');
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

if (!isset($_SESSION['email'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'User not logged in.']);
    exit;
}

$data = json_decode(file_get_contents('php://input'));
$userFile = 'users.json';
$users = json_decode(file_get_contents($userFile), true);

$updated = false;

foreach ($users as $i => $user) {
    if ($user['email'] === $_SESSION['email']) {
        // नाम अपडेट करें
        if (isset($data->name) && !empty($data->name)) {
            $users[$i]['name'] = htmlspecialchars($data->name);
            $_SESSION['name'] = $users[$i]['name'];
            $updated = true;
        }
        
        // वॉलपेपर अपडेट करें
        if (isset($data->wallpaper)) {
            $users[$i]['wallpaper'] = htmlspecialchars($data->wallpaper);
            $_SESSION['wallpaper'] = $users[$i]['wallpaper'];
            $updated = true;
        }
        
        break;
    }
}

if ($updated) {
    file_put_contents($userFile, json_encode($users, JSON_PRETTY_PRINT));
    echo json_encode(['status' => 'success', 'message' => 'Settings updated.']);
} else {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'No valid data provided.']);
}
?>