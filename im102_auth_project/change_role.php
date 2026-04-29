<?php
require_once 'auth_functions.php';
requireRole('admin');

if (!isset($_GET['id']) || !isset($_GET['role'])) {
    die('Missing parameters');
}

$id = (int)$_GET['id'];
$newRole = $_GET['role'];
$allowedRoles = ['admin', 'editor', 'user'];

if (!in_array($newRole, $allowedRoles, true)) {
    die('Invalid role');
}

$conn = getDbConnection();
$stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
$stmt->bind_param("si", $newRole, $id);
$stmt->execute();
$conn->close();

header('Location: admin_users.php');
exit();
?>
