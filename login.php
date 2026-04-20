<?php
require_once 'includes/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            if ($user['role'] === 'student' && !$user['is_approved']) {
                $error = "Your account is pending administrator approval.";
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['full_name'] = $user['full_name'];

                if ($user['role'] === 'admin') {
                    header("Location: admin/dashboard.php");
                } else {
                    header("Location: dashboard.php");
                }
                exit;
            }
        } else {
            $error = "Invalid username or password.";
        }
    } else {
        $error = "Please fill in all fields.";
    }
}

include 'includes/header.php';
?>

<div class="container" style="max-width: 500px; margin-top: 5rem;">
    <div class="glass-card animate" style="padding: 2.5rem;">
        <h2 style="text-align: center; margin-bottom: 2rem; color: var(--primary-color);">Welcome Back</h2>
        
        <?php if ($error): ?>
            <div style="background: rgba(255, 0, 0, 0.1); color: #ff4444; padding: 10px; border-radius: 8px; margin-bottom: 1rem; border: 1px solid rgba(255, 0, 0, 0.2);">
                <i class="fas fa-exclamation-circle"></i> <?php echo h($error); ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" class="form-control" required placeholder="Enter your username">
            </div>
            
            <div class="form-group" style="margin-top: 1.5rem;">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control" required placeholder="Enter your password">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 2rem; border-radius: 12px; padding: 1rem; font-weight: 600;">
                Login to Account
            </button>
        </form>

        <p style="text-align: center; margin-top: 2rem; color: var(--text-secondary);">
            Don't have an account? <a href="register.php" style="color: var(--secondary-color); font-weight: 600;">Register here</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
