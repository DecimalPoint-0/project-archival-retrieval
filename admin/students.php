<?php
include 'admin_header.php';

// Handle Approval
if (isset($_GET['approve'])) {
    $id = $_GET['approve'];
    $stmt = $pdo->prepare("UPDATE users SET is_approved = 1 WHERE id = ? AND role = 'student'");
    if ($stmt->execute([$id])) {
        $_SESSION['msg'] = "Student approved successfully.";
    }
    header("Location: students.php");
    exit;
}

// Handle Deletion (Optional but good for admin)
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'student'");
    if ($stmt->execute([$id])) {
        $_SESSION['msg'] = "Student record deleted.";
    }
    header("Location: students.php");
    exit;
}

$students = $pdo->query("SELECT u.*, d.name as dept_name FROM users u LEFT JOIN departments d ON u.department_id = d.id WHERE u.role = 'student' ORDER BY u.is_approved ASC, u.created_at DESC")->fetchAll();
?>

<main class="container animate" style="margin-top: 2rem; margin-bottom: 5rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="font-family: 'Outfit'; font-weight: 800;">Manage Students</h1>
        <?php if (isset($_SESSION['msg'])): ?>
            <div style="background: #d1fae5; color: #065f46; padding: 10px 20px; border-radius: 8px; font-size: 0.9rem; font-weight: 600;">
                <i class="fas fa-check-circle"></i> <?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="table-card">
        <table style="width: 100%; border-collapse: collapse;">
            <thead style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                <tr>
                    <th style="padding: 1.2rem; text-align: left;">Full Name / Dept</th>
                    <th style="padding: 1.2rem; text-align: left;">Contact Info</th>
                    <th style="padding: 1.2rem; text-align: center;">Status</th>
                    <th style="padding: 1.2rem; text-align: center;">Joined</th>
                    <th style="padding: 1.2rem; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($students as $s): ?>
                <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s;">
                    <td style="padding: 1.2rem;">
                        <div style="font-weight: 700; color: var(--primary-color);"><?php echo h($s['full_name']); ?></div>
                        <div style="font-size: 0.8rem; color: var(--text-secondary);"><?php echo h($s['dept_name'] ?: 'No Department Assigned'); ?></div>
                    </td>
                    <td style="padding: 1.2rem;">
                        <div style="font-size: 0.9rem;"><?php echo h($s['username']); ?></div>
                        <div style="font-size: 0.8rem; color: var(--text-secondary);"><?php echo h($s['email']); ?></div>
                    </td>
                    <td style="padding: 1.2rem; text-align: center;">
                        <?php if ($s['is_approved']): ?>
                            <span class="badge" style="background: #d1fae5; color: #065f46; font-size: 0.7rem; padding: 4px 10px; border-radius: 4px;">APPROVED</span>
                        <?php else: ?>
                            <span class="badge" style="background: #fef3c7; color: #92400e; font-size: 0.7rem; padding: 4px 10px; border-radius: 4px;">PENDING</span>
                        <?php endif; ?>
                    </td>
                    <td style="padding: 1.2rem; text-align: center; color: var(--text-secondary); font-size: 0.85rem;">
                        <?php echo date('M d, Y', strtotime($s['created_at'])); ?>
                    </td>
                    <td style="padding: 1.2rem; text-align: right;">
                        <?php if (!$s['is_approved']): ?>
                            <a href="?approve=<?php echo $s['id']; ?>" class="admin-btn btn-approve" style="text-decoration: none;"><i class="fas fa-check"></i> Approve</a>
                        <?php endif; ?>
                        <a href="?delete=<?php echo $s['id']; ?>" class="admin-btn btn-reject" style="text-decoration: none; margin-left: 5px;" onclick="return confirm('Are you sure you want to remove this student?')"><i class="fas fa-trash-alt"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

<style>
    tr:hover { background: #fdfdfd; }
    th { color: #64748b; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
</style>

<?php include '../includes/footer.php'; ?>
