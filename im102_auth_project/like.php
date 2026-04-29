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

try {
    $conn = getDbConnection();
    $userId = (int)$_SESSION['user_id'];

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

    $check = $conn->prepare("SELECT id FROM likes WHERE user_id = ? AND post_id = ?");
    $check->bind_param("ii", $userId, $postId);
    $check->execute();
    $liked = $check->get_result()->num_rows === 1;

    if ($liked) {
        $del = $conn->prepare("DELETE FROM likes WHERE user_id = ? AND post_id = ?");
        $del->bind_param("ii", $userId, $postId);
        $del->execute();
        flashSet('success', 'Like removed.');
    } else {
        $ins = $conn->prepare("INSERT INTO likes (user_id, post_id) VALUES (?, ?)");
        $ins->bind_param("ii", $userId, $postId);
        $ins->execute();
        flashSet('success', 'Post liked!');
    }

    $conn->close();
    header('Location: posts.php#post-' . $postId);
    exit();
} catch (Exception $e) {
    logError($e->getMessage());
    flashSet('error', 'Something went wrong. Please try again later.');
    header('Location: posts.php');
    exit();
}
?>

