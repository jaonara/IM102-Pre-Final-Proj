<?php
require_once 'auth_functions.php';
require_once 'flash.php';
require_once 'validate.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: posts.php');
    exit();
}

$postId = (int)($_POST['post_id'] ?? 0);
if ($postId <= 0) {
    flashSet('error', 'Invalid post.');
    header('Location: posts.php');
    exit();
}

$errors = validateComment($_POST);
if (!empty($errors)) {
    flashSet('error', implode(' ', $errors));
    header('Location: posts.php#post-' . $postId);
    exit();
}

try {
    $conn = getDbConnection();
    $userId = (int)$_SESSION['user_id'];
    $content = trim($_POST['content'] ?? '');

    $stmt = $conn->prepare("SELECT id FROM posts WHERE id = ?");
    $stmt->bind_param("i", $postId);
    $stmt->execute();
    $postExists = $stmt->get_result()->num_rows === 1;

    if (!$postExists) {
        $conn->close();
        flashSet('error', 'Post not found.');
        header('Location: posts.php');
        exit();
    }

    $ins = $conn->prepare("INSERT INTO comments (user_id, post_id, content) VALUES (?, ?, ?)");
    $ins->bind_param("iis", $userId, $postId, $content);
    $ins->execute();

    $conn->close();
    flashSet('success', 'Comment added!');
    header('Location: posts.php#post-' . $postId);
    exit();
} catch (Exception $e) {
    logError($e->getMessage());
    flashSet('error', 'Something went wrong. Please try again later.');
    header('Location: posts.php');
    exit();
}
?>

