<?php
require_once 'includes/config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

// Fetch Schools
$schools = $pdo->query("SELECT * FROM schools ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $dept_id = $_POST['dept_id'];
    
    if (empty($full_name) || empty($username) || empty($email) || empty($password) || empty($dept_id)) {
        $error = "All fields are required.";
    } else {
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO users (full_name, username, email, password, role, department_id, is_approved) VALUES (?, ?, ?, ?, 'student', ?, FALSE)");
            $stmt->execute([$full_name, $username, $email, $hashed_password, $dept_id]);
            $success = "Registration successful! Your account is pending administrator approval.";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = "Username or Email already exists.";
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}

include 'includes/header.php';
?>

<main class="container" style="max-width: 600px;">
    <div class="glass-card animate">
        <h2 style="text-align: center; margin-bottom: 1.5rem;">Student Registration</h2>
        
        <?php if ($error): ?>
            <div style="background: rgba(217, 83, 79, 0.1); color: var(--error); padding: 10px; border-radius: 8px; margin-bottom: 1rem; text-align: center;">
                <?php echo h($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div style="background: rgba(40, 167, 69, 0.1); color: var(--success); padding: 20px; border-radius: 8px; margin-bottom: 1rem; text-align: center;">
                <i class="fas fa-check-circle" style="font-size: 2rem; display: block; margin-bottom: 10px;"></i>
                <?php echo h($success); ?>
                <br><br>
                <a href="login.php" class="btn btn-primary">Go to Login</a>
            </div>
        <?php else: ?>
            <form action="register.php" method="POST">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" class="form-control" placeholder="e.g. John Doe" required>
                </div>
                
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
                </div>

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" placeholder="johndoe123" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>School</label>
                    <select id="school_select" class="form-control" required>
                        <option value="">Select School</option>
                        <?php foreach($schools as $s): ?>
                            <option value="<?php echo $s['id']; ?>"><?php echo h($s['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Department</label>
                    <select name="dept_id" id="dept_select" class="form-control" required disabled>
                        <option value="">Select School First</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Register Account</button>
            </form>
            <p style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem;">
                Already have an account? <a href="login.php" style="color: var(--primary-color); font-weight: 600;">Login here</a>
            </p>
        <?php endif; ?>
    </div>
</main>

<script>
    // Simple dynamic department loading
    document.getElementById('school_select').addEventListener('change', function() {
        const schoolId = this.value;
        const deptSelect = document.getElementById('dept_select');
        
        deptSelect.innerHTML = '<option value="">Loading...</option>';
        deptSelect.disabled = true;

        if (schoolId) {
            fetch('get_departments.php?school_id=' + schoolId)
                .then(response => response.json())
                .then(data => {
                    deptSelect.innerHTML = '<option value="">Select Department</option>';
                    data.forEach(dept => {
                        const option = document.createElement('option');
                        option.value = dept.id;
                        option.text = dept.name;
                        deptSelect.appendChild(option);
                    });
                    deptSelect.disabled = false;
                });
        }
    });
</script>

<?php include 'includes/footer.php'; ?>
