<?php
session_start();

// कैश को रोकें
header('Content-Type: application/json');
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

session_unset();
session_destroy();
echo json_encode(['status' => 'logged_out']);
?>