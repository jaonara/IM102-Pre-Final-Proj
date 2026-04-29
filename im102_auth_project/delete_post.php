<?php
require_once 'auth_functions.php';
require_once 'flash.php';
requireLogin();

if (!isset($_GET['id'])) {
    flashSet('error', 'Missing post ID.');
    header('Location: posts.php');
    exit();
}

$postId = (int)$_GET['id'];

try {
    $conn = getDbConnection();
    $userId = (int)$_SESSION['user_id'];

    $stmt = $conn->prepare("SELECT user_id FROM posts WHERE id = ?");
    $stmt->bind_param("i", $postId);
    $stmt->execute();
    $post = $stmt->get_result()->fetch_assoc();

    if (!$post) {
        $conn->close();
        flashSet('error', 'Post not found.');
        header('Location: posts.php');
        exit();
    }

    $isOwner = ((int)$post['user_id'] === $userId);
    if (!$isOwner && !hasAnyRole(['admin', 'editor'])) {
        $conn->close();
        flashSet('error', 'You can only delete your own posts.');
        header('Location: posts.php');
        exit();
    }

    $del = $conn->prepare("DELETE FROM posts WHERE id = ?");
    $del->bind_param("i", $postId);
    $del->execute();
    $conn->close();

    flashSet('success', 'Post deleted successfully.');
    header('Location: posts.php');
    exit();
} catch (Exception $e) {
    logError($e->getMessage());
    flashSet('error', 'Something went wrong. Please try again later.');
    header('Location: posts.php');
    exit();
}

?>
