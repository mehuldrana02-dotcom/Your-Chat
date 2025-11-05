<?php
session_start();
header('Content-Type: application/json');
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

if (isset($_SESSION['name']) && isset($_SESSION['email']) && isset($_SESSION['profile_pic_url']) && isset($_SESSION['wallpaper'])) {
    echo json_encode([
        'name' => $_SESSION['name'],
        'email' => $_SESSION['email'],
        'profile_pic_url' => $_SESSION['profile_pic_url'],
        'wallpaper' => $_SESSION['wallpaper'] // <-- नया फ़ील्ड
    ]);
} else {
    http_response_code(401);
    echo json_encode(['error' => 'User not logged in.']);
}
?>