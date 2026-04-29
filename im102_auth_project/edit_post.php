<?php
require_once 'auth_functions.php';
require_once 'validate.php';
require_once 'flash.php';
requireLogin();

if (!isset($_GET['id'])) {
    flashSet('error', 'Missing post ID.');
    header('Location: posts.php');
    exit();
}

$postId = (int)$_GET['id'];
$conn = getDbConnection();

$stmt = $conn->prepare("SELECT id, user_id, content FROM posts WHERE id = ?");
$stmt->bind_param("i", $postId);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if (!$post) {
    $conn->close();
    flashSet('error', 'Post not found.');
    header('Location: posts.php');
    exit();
}

$userId = (int)$_SESSION['user_id'];
$isOwner = ((int)$post['user_id'] === $userId);
if (!$isOwner && !hasAnyRole(['admin', 'editor'])) {
    $conn->close();
    flashSet('error', 'You can only edit your own posts.');
    header('Location: posts.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = validatePost($_POST);
    if (!empty($errors)) {
        $error = implode(' ', $errors);
    } else {
        $content = trim($_POST['content'] ?? '');
        $updateStmt = $conn->prepare("UPDATE posts SET content = ? WHERE id = ?");
        $updateStmt->bind_param("si", $content, $postId);
        $updateStmt->execute();
        $conn->close();
        flashSet('success', 'Post updated successfully.');
        header('Location: posts.php#post-' . $postId);
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container narrow">
        <h1>Edit Post</h1>

        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="edit_post.php?id=<?php echo $postId; ?>">
            <p>
                <label for="content">Post Content (1-500 chars)</label>
                <textarea id="content" name="content" rows="6" maxlength="500" required><?php echo htmlspecialchars($_POST['content'] ?? $post['content']); ?></textarea>
            </p>
            <button type="submit">Save Changes</button>
        </form>

        <div class="actions">
            <a href="posts.php" class="btn">Back to Posts</a>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
