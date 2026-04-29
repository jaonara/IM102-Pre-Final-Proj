<?php
session_start();
require_once 'validate.php';
require_once 'auth_functions.php';

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = validateRegistration($_POST);

    // Week 3 + Week 6 challenge checks.
    if (empty($_POST['confirm_password'])) {
        $errors[] = "Confirm Password is required";
    } else {
        $passwordMatchError = validatePasswordMatch($_POST['password'] ?? '', $_POST['confirm_password']);
        if ($passwordMatchError !== null) {
            $errors[] = $passwordMatchError;
        }
    }

    if (empty($errors)) {
        try {
            // Check if username or email already exists.
            $conn = getDbConnection();

            $username = $_POST['username'];
            $email = $_POST['email'];
            $fullName = trim($_POST['full_name'] ?? '');

            $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->bind_param("ss", $username, $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $errors[] = "Username or email already exists!";
            } else {
                // Insert new user with default role.
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $role = 'user';
                $stmt = $conn->prepare("INSERT INTO users (username, email, password_hash, full_name, role) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $username, $email, $password, $fullName, $role);
                $stmt->execute();
                $success = "Registration successful! <a href='login.php'>Login here</a>";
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
    <title>Register</title>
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
                <a href="login.php" class="btn btn-ghost">Login</a>
            </div>
        </div>
    </div>

    <div class="page">
        <div class="card narrow">
            <div class="card-title">Create your account</div>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $error): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="success"><?php echo $success; ?></div>
    <?php else: ?>
        <form method="post" action="register.php">
            <p>
                <label class="muted">Username</label>
                <input type="text" name="username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" autocomplete="username">
            </p>
            <p>
                <label class="muted">Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" autocomplete="email">
            </p>
            <p>
                <label class="muted">Full Name</label>
                <input type="text" name="full_name" value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>" autocomplete="name">
            </p>
            <p>
                <label class="muted">Password</label>
                <input type="password" name="password" autocomplete="new-password">
            </p>
            <p>
                <label class="muted">Confirm Password</label>
                <input type="password" name="confirm_password" autocomplete="new-password">
            </p>
            <div class="actions">
                <button type="submit">Create account</button>
                <a href="login.php" class="btn btn-ghost">Back to login</a>
            </div>
        </form>
    <?php endif; ?>

        </div>
    </div>
</body>
</html>
