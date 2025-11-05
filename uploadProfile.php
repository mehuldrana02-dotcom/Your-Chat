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

if (!isset($_FILES['profile_pic'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'No file uploaded.']);
    exit;
}

$file = $_FILES['profile_pic'];

if ($file['error'] !== UPLOAD_ERR_OK) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'File upload error.']);
    exit;
}

if ($file['size'] > 2 * 1024 * 1024) {
    http_response_code(413);
    echo json_encode(['status' => 'error', 'message' => 'File is too large. Max 2MB.']);
    exit;
}

$allowedTypes = ['image/jpeg', 'image/png'];
$fileType = mime_content_type($file['tmp_name']);
if (!in_array($fileType, $allowedTypes)) {
    http_response_code(415);
    echo json_encode(['status' => 'error', 'message' => 'Invalid file type. Only JPG and PNG are allowed.']);
    exit;
}

$uploadDir = 'uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$newFileName = hash('sha256', $_SESSION['email']) . '.jpg'; // सब Jpg के रूप में सेव करें
$targetFile = $uploadDir . $newFileName;

if ($fileType == 'image/png') {
    $image = imagecreatefrompng($file['tmp_name']);
    imagejpeg($image, $targetFile, 90);
    imagedestroy($image);
} else {
    move_uploaded_file($file['tmp_name'], $targetFile);
}

$userFile = 'users.json';
$users = json_decode(file_get_contents($userFile), true);

foreach ($users as $i => $user) {
    if ($user['email'] === $_SESSION['email']) {
        $users[$i]['profile_pic_url'] = $targetFile;
        break;
    }
}
file_put_contents($userFile, json_encode($users, JSON_PRETTY_PRINT));

$_SESSION['profile_pic_url'] = $targetFile;

echo json_encode(['status' => 'success', 'new_url' => $targetFile]);
?>