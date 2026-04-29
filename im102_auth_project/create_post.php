<?php
require_once 'auth_functions.php';
require_once 'validate.php';
require_once 'flash.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = validatePost($_POST);

    if (!empty($errors)) {
        flashSet('error', implode(' ', $errors));
        header('Location: create_post.php');
        exit();
    }

    try {
        $conn = getDbConnection();
        $content = trim($_POST['content'] ?? '');
        $userId = (int)$_SESSION['user_id'];

        $stmt = $conn->prepare("INSERT INTO posts (user_id, content) VALUES (?, ?)");
        $stmt->bind_param("is", $userId, $content);
        $stmt->execute();
        $conn->close();

        flashSet('success', 'Post created!');
        header('Location: posts.php');
        exit();
    } catch (Exception $e) {
        logError($e->getMessage());
        flashSet('error', 'Something went wrong. Please try again later.');
        header('Location: create_post.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Post</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="posts.php">
                <span class="brand-badge">f</span>
                IM102 Social
            </a>
            <div class="topbar-actions">
                <span class="chip">
                    <?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?>
                </span>
                <a href="posts.php" class="btn btn-ghost">Feed</a>
                <a href="logout.php" class="btn btn-ghost">Logout</a>
            </div>
        </div>
    </div>

    <div class="page">
        <div class="container narrow">
            <div class="card-title">Create Post</div>

            <?php $error = flashGet('error'); ?>
            <?php if ($error): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php $success = flashGet('success'); ?>
            <?php if ($success): ?>
                <div class="success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <form method="POST" action="create_post.php">
                <p>
                    <label for="content" class="muted">What’s on your mind?</label>
                    <textarea id="content" name="content" rows="5" maxlength="500" required><?php echo htmlspecialchars($_POST['content'] ?? ''); ?></textarea>
                </p>
                <div class="actions">
                    <button type="submit">Post</button>
                    <a href="posts.php" class="btn btn-ghost">Cancel</a>
                </div>
            </form>

        </div>
    </div>
</body>
</html>
