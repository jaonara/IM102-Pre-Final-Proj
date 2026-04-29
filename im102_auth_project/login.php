<?php
session_start();
require_once 'validate.php';
require_once 'auth_functions.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = validateLogin($_POST);

    if (empty($errors)) {
        $username = $_POST['username'];
        $password = $_POST['password'];

        try {
            $conn = getDbConnection();
            $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
            $stmt->bind_param("ss", $username, $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();

                if (password_verify($password, $user['password_hash'])) {
                    // Login success.
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];

                    // Redirect based on role.
                    if ($user['role'] === 'admin') {
                        header('Location: admin_dashboard.php');
                    } elseif ($user['role'] === 'editor') {
                        header('Location: editor_dashboard.php');
                    } else {
                        header('Location: dashboard.php');
                    }
                    exit();
                } else {
                    $errors[] = "Incorrect password!";
                }
            } else {
                $errors[] = "User not found!";
            }

            $conn->close();
        } catch (Exception $e) {
            logError($e->getMessage());
            $errors[] = "Something went wrong. Please try again later.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="login.php">
                <span class="brand-badge">f</span>
                IM102 Social
            </a>
            <div class="topbar-actions">
                <a href="register.php" class="btn btn-ghost">Create account</a>
            </div>
        </div>
    </div>

    <div class="page">
        <div class="card narrow">
            <div class="card-title">Login</div>

    <?php if (isset($_GET['message']) && $_GET['message'] === 'logged_out'): ?>
        <div class="success">You have been logged out successfully.</div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $error): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

            <form method="POST" action="login.php">
                <p>
                    <label class="muted">Username or Email</label>
                    <input type="text" name="username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" autocomplete="username">
                </p>
                <p>
                    <label class="muted">Password</label>
                    <input type="password" name="password" autocomplete="current-password">
                </p>
                <div class="actions">
                    <button type="submit">Login</button>
                    <a href="register.php" class="btn btn-ghost">Register</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
