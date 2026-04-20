<?php
try {
    $pdo = new PDO('mysql:host=localhost', 'root', '');
    $stmt = $pdo->query("SHOW DATABASES LIKE 'ksp_archive'");
    if ($stmt->fetch()) {
        echo "DB_FOUND\n";
        $pdo->exec("USE ksp_archive");
        $stmt = $pdo->query("SELECT username, password, role FROM users WHERE username = 'admin'");
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($admin) {
            echo "ADMIN_FOUND\n";
            echo "ROLE: " . $admin['role'] . "\n";
            // Check if standard admin123 works with this hash
            if (password_verify('admin123', $admin['password'])) {
                echo "PASSWORD_VALID (admin123)\n";
            } elseif (password_verify('password', $admin['password'])) {
                echo "PASSWORD_VALID (password)\n";
            } else {
                echo "PASSWORD_INVALID\n";
            }
        } else {
            echo "ADMIN_NOT_FOUND\n";
        }
    } else {
        echo "DB_NOT_FOUND\n";
    }
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
?>
