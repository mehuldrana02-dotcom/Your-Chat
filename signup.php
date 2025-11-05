<?php
session_start();
$data = json_decode(file_get_contents('php://input'));

header('Content-Type: application/json');
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

if (!isset($data->name) || !isset($data->email) || !isset($data->password)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
    exit;
}

$file = 'users.json';
if (!file_exists($file)) {
    file_put_contents($file, '[]');
}

$users = json_decode(file_get_contents($file), true);

foreach ($users as $user) {
    if ($user['email'] === $data->email) {
        http_response_code(409); // Conflict
        echo json_encode(['status' => 'error', 'message' => 'This email is already registered.']);
        exit;
    }
}

$hashedPassword = password_hash($data->password, PASSWORD_BCRYPT);
$defaultAvatar = 'uploads/default.png'; // (सुनिश्चित करें कि यह डिफ़ॉल्ट तस्वीर 'uploads' फ़ोल्डर में है)
$defaultWallpaper = 'default';

$newUser = [
    'id' => 'user_' . uniqid(),
    'name' => htmlspecialchars($data->name),
    'email' => htmlspecialchars($data->email),
    'password' => $hashedPassword,
    'profile_pic_url' => $defaultAvatar,
    'wallpaper' => $defaultWallpaper // <-- नया फ़ील्ड
];

$users[] = $newUser;
file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT));

$_SESSION['name'] = $newUser['name'];
$_SESSION['email'] = $newUser['email'];
$_SESSION['profile_pic_url'] = $newUser['profile_pic_url'];
$_SESSION['wallpaper'] = $newUser['wallpaper']; // <-- नया सेशन

echo json_encode([
    'status' => 'success',
    'name' => $newUser['name'],
    'email' => $newUser['email'],
    'profile_pic_url' => $newUser['profile_pic_url'],
    'wallpaper' => $newUser['wallpaper'] // <-- इसे वापस भेजें
]);
?>