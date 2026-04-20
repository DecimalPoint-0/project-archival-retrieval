<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=ksp_archive', 'root', '');
    $new_hash = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
    if ($stmt->execute([$new_hash])) {
        echo "ADMIN_PASSWORD_UPDATED_TO_ADMIN123\n";
    } else {
        echo "UPDATE_FAILED\n";
    }
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
?>
