<?php
session_start();
$data = json_decode(file_get_contents('php://input'));

header('Content-Type: application/json');
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

if (!isset($data->email) || !isset($data->password)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Email and password are required.']);
    exit;
}

$file = 'users.json';
if (!file_exists($file)) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'User database not found.']);
    exit;
}

$users = json_decode(file_get_contents($file), true);
$userFound = null;

foreach ($users as $user) {
    if ($user['email'] === $data->email) {
        $userFound = $user;
        break;
    }
}

if ($userFound && password_verify($data->password, $userFound['password'])) {
    $_SESSION['name'] = $userFound['name'];
    $_SESSION['email'] = $userFound['email'];
    $_SESSION['profile_pic_url'] = $userFound['profile_pic_url'];
    $_SESSION['wallpaper'] = $userFound['wallpaper']; // <-- नया सेशन

    echo json_encode([
        'status' => 'success',
        'name' => $userFound['name'],
        'email' => $userFound['email'],
        'profile_pic_url' => $userFound['profile_pic_url'],
        'wallpaper' => $userFound['wallpaper'] // <-- इसे वापस भेजें
    ]);
} else {
    http_response_code(401);
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid email or password.'
    ]);
}
?>