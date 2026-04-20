<?php
include 'admin_header.php';

// Action Handling
if (isset($_GET['approve'])) {
    $id = $_GET['approve'];
    $stmt = $pdo->prepare("UPDATE projects SET status = 'approved' WHERE id = ?");
    if ($stmt->execute([$id])) {
        $_SESSION['msg'] = "Project approved and published.";
    }
    header("Location: projects.php");
    exit;
}

if (isset($_GET['reject'])) {
    $id = $_GET['reject'];
    $stmt = $pdo->prepare("UPDATE projects SET status = 'rejected' WHERE id = ?");
    if ($stmt->execute([$id])) {
        $_SESSION['msg'] = "Project submission rejected.";
    }
    header("Location: projects.php");
    exit;
}

$projects = $pdo->query("SELECT p.*, u.full_name, d.name as dept_name 
                         FROM projects p 
                         JOIN users u ON p.student_id = u.id 
                         JOIN departments d ON u.department_id = d.id 
                         ORDER BY FIELD(p.status, 'pending', 'rejected', 'approved'), p.created_at DESC")->fetchAll();
?>

<main class="container animate" style="margin-top: 2rem; margin-bottom: 5rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="font-family: 'Outfit'; font-weight: 800;">Manage Project Submissions</h1>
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
                    <th style="padding: 1.2rem; text-align: left;">Project Details</th>
                    <th style="padding: 1.2rem; text-align: left;">Student / Dept</th>
                    <th style="padding: 1.2rem; text-align: center;">Status</th>
                    <th style="padding: 1.2rem; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($projects as $p): ?>
                <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s;">
                    <td style="padding: 1.2rem;">
                        <div style="font-weight: 700; color: var(--primary-color);"><?php echo h($p['title']); ?></div>
                        <div style="font-size: 0.8rem; color: var(--text-secondary);">Year: <?php echo h($p['year']); ?> | Supervisor: <?php echo h($p['supervisor_name']); ?></div>
                    </td>
                    <td style="padding: 1.2rem;">
                        <div style="font-size: 0.9rem; font-weight: 600;"><?php echo h($p['full_name']); ?></div>
                        <div style="font-size: 0.8rem; color: var(--text-secondary);"><?php echo h($p['dept_name']); ?></div>
                    </td>
                    <td style="padding: 1.2rem; text-align: center;">
                        <span style="font-size: 0.7rem; padding: 4px 10px; border-radius: 4px; font-weight: 700; background: <?php 
                            echo $p['status'] === 'approved' ? '#d1fae5; color: #065f46;' : 
                                ($p['status'] === 'rejected' ? '#fee2e2; color: #991b1b;' : '#fef3c7; color: #92400e;');
                        ?>">
                            <?php echo strtoupper($p['status']); ?>
                        </span>
                    </td>
                    <td style="padding: 1.2rem; text-align: right; white-space: nowrap;">
                        <a href="../project.php?id=<?php echo $p['id']; ?>" class="admin-btn btn-view" target="_blank" style="text-decoration: none;"><i class="fas fa-eye"></i></a>
                        <?php if ($p['status'] === 'pending' || $p['status'] === 'rejected'): ?>
                            <a href="?approve=<?php echo $p['id']; ?>" class="admin-btn btn-approve" style="text-decoration: none; margin-left: 5px;"><i class="fas fa-check"></i> Approve</a>
                        <?php endif; ?>
                        <?php if ($p['status'] === 'pending' || $p['status'] === 'approved'): ?>
                            <a href="?reject=<?php echo $p['id']; ?>" class="admin-btn btn-reject" style="text-decoration: none; margin-left: 5px;" onclick="return confirm('Reject this submission?')"><i class="fas fa-times"></i> Reject</a>
                        <?php endif; ?>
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
