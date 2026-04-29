<?php
require_once 'auth_functions.php';
require_once 'flash.php';
requireLogin();

$conn = getDbConnection();
$userId = (int)$_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT 
        p.id,
        p.user_id,
        p.content,
        p.created_at,
        u.username,
        u.full_name,
        (SELECT COUNT(*) FROM likes l WHERE l.post_id = p.id) AS like_count,
        (SELECT id FROM likes l2 WHERE l2.post_id = p.id AND l2.user_id = ?) AS my_like_id
    FROM posts p
    JOIN users u ON p.user_id = u.id
    ORDER BY p.created_at DESC
");
$stmt->bind_param("i", $userId);
$stmt->execute();
$postsResult = $stmt->get_result();

$postIds = [];
$posts = [];
while ($row = $postsResult->fetch_assoc()) {
    $posts[] = $row;
    $postIds[] = (int)$row['id'];
}

$commentsByPost = [];
if (!empty($postIds)) {
    $placeholders = implode(',', array_fill(0, count($postIds), '?'));
    $types = str_repeat('i', count($postIds));
    $csql = "
        SELECT c.id, c.post_id, c.user_id, c.content, c.created_at, u.username
        FROM comments c
        JOIN users u ON c.user_id = u.id
        WHERE c.post_id IN ($placeholders)
        ORDER BY c.created_at ASC
    ";
    $cstmt = $conn->prepare($csql);
    $cstmt->bind_param($types, ...$postIds);
    $cstmt->execute();
    $cres = $cstmt->get_result();
    while ($c = $cres->fetch_assoc()) {
        $pid = (int)$c['post_id'];
        if (!isset($commentsByPost[$pid])) {
            $commentsByPost[$pid] = [];
        }
        $commentsByPost[$pid][] = $c;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feed</title>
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
                <a href="profile.php" class="btn btn-ghost">Profile</a>
                <a href="logout.php" class="btn btn-ghost">Logout</a>
            </div>
        </div>
    </div>

    <div class="page">
        <div class="layout">
            <div class="sidebar">
                <div class="card sidebar-card">
                    <div class="card-title">Menu</div>
                    <div class="menu">
                        <a href="posts.php">Feed</a>
                        <a href="create_post.php">Create Post</a>
                        <a href="dashboard.php">Dashboard</a>
                        <a href="profile.php">My Profile</a>
                    </div>
                </div>
            </div>

            <div class="feed">
                <div class="card">
                    <div class="card-title">Feed</div>

                    <?php $error = flashGet('error'); ?>
                    <?php if ($error): ?>
                        <div class="error"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>

                    <?php $success = flashGet('success'); ?>
                    <?php if ($success): ?>
                        <div class="success"><?php echo htmlspecialchars($success); ?></div>
                    <?php endif; ?>

                    <div class="actions">
                        <a href="create_post.php" class="btn">Create New Post</a>
                        <a href="dashboard.php" class="btn btn-ghost">Dashboard</a>
                    </div>
                </div>

                <?php foreach ($posts as $post): ?>
                    <?php
                        $pid = (int)$post['id'];
                        $isOwner = ((int)$post['user_id'] === $userId);
                        $canManage = $isOwner || hasAnyRole(['admin', 'editor']);
                        $liked = !empty($post['my_like_id']);
                        $likeCount = (int)($post['like_count'] ?? 0);
                        $comments = $commentsByPost[$pid] ?? [];
                    ?>
                    <div class="post" id="post-<?php echo $pid; ?>">
                        <div class="post-meta">
                            <div class="post-author">
                                <strong><?php echo htmlspecialchars($post['username']); ?></strong>
                                <small><?php echo htmlspecialchars($post['created_at']); ?></small>
                            </div>
                            <?php if ($canManage): ?>
                                <a href="delete_post.php?id=<?php echo $pid; ?>" class="btn btn-danger" onclick="return confirm('Delete this post?');">Delete</a>
                            <?php endif; ?>
                        </div>

                        <div class="post-content">
                            <?php echo nl2br(htmlspecialchars($post['content'])); ?>
                        </div>

                        <div class="post-actions">
                            <form method="POST" action="like.php" style="margin:0;">
                                <input type="hidden" name="post_id" value="<?php echo $pid; ?>">
                                <button type="submit" class="action-btn"><?php echo $liked ? 'Unlike' : 'Like'; ?> (<?php echo $likeCount; ?>)</button>
                            </form>
                            <a href="#post-<?php echo $pid; ?>" class="btn btn-ghost">Comment</a>
                        </div>

                        <div class="comments">
                            <div class="card-title" style="margin:0 0 8px;">Comments</div>
                            <?php if (empty($comments)): ?>
                                <p class="muted">No comments yet.</p>
                            <?php else: ?>
                                <?php foreach ($comments as $c): ?>
                                    <div class="comment-item">
                                        <strong><?php echo htmlspecialchars($c['username']); ?></strong>
                                        <div><?php echo nl2br(htmlspecialchars($c['content'])); ?></div>
                                        <div class="meta"><?php echo htmlspecialchars($c['created_at']); ?></div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>

                            <form method="POST" action="comment.php">
                                <input type="hidden" name="post_id" value="<?php echo $pid; ?>">
                                <textarea name="content" rows="2" maxlength="200" placeholder="Write a comment (1-200 chars)..." required></textarea>
                                <div class="actions">
                                    <button type="submit">Post Comment</button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>
