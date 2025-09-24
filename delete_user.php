<?php
require_once 'models/UserModel.php';
$userModel = new UserModel();

// CSRF helper
require_once __DIR__ . '/configs/csrf.php';

// Only allow POST for destructive action
if (strtoupper($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    require_csrf();
    $id = $_POST['id'] ?? null;
    if (!empty($id)) {
        $userModel->deleteUserById($id);//Delete existing user
    }
}
header('location: list_users.php');
exit;
?>