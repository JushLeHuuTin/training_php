<?php
ini_set('session.save_handler', 'redis');
ini_set('session.save_path', 'tcp://127.0.0.1:6379');
session_start();
// 1) chỉ POST
// if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
//     http_response_code(405);
//     echo "Method Not Allowed";
//     exit;
// }

// 2) phải login
// if (!isset($_SESSION['id'])) {
//     http_response_code(403);
//     echo "Access denied";
//     exit;
// }
// 3) kiểm tra CSRF token
// die();
$token = $_GET['csrf_token'] ?? "";
if (empty($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
    http_response_code(403);
    echo "CSRF validation failed";
    exit;
}
require_once 'models/UserModel.php';
$userModel = new UserModel();
$user = NULL; //Add new user
$id = NULL;

if (!empty($_GET['id'])) {
    $id = $_GET['id'];
    $userModel->deleteUserById($id);//Delete existing user
}
header('location: list_users.php');
?>