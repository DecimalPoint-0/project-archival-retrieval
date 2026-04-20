<?php
require_once 'includes/config.php';

if (!isLoggedIn() || !isStudent()) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get student's projects
$stmt = $pdo->prepare("SELECT * FROM projects WHERE student_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$my_projects = $stmt->fetchAll();

// Get stats
$stats = [
    'total' => count($my_projects),
    'approved' => 0,
    'pending' => 0,
    'rejected' => 0
];

foreach ($my_projects as $p) {
    if ($p['status'] === 'approved') $stats['approved']++;
    elseif ($p['status'] === 'pending') $stats['pending']++;
    elseif ($p['status'] === 'rejected') $stats['rejected']++;
}

include 'includes/header.php';
?>

<div class="container animate" style="margin-top: 3rem; margin-bottom: 5rem;">
    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2rem;">
        <div>
            <h1 style="font-family: 'Outfit'; font-weight: 800;">Student Dashboard</h1>
            <p style="color: var(--text-secondary);">Welcome, <?php echo h($_SESSION['full_name']); ?></p>
        </div>
        <a href="upload.php" class="btn btn-primary" style="display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-plus"></i> Submit New Project
        </a>
    </div>

    <!-- Stats Row -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
        <div class="glass-card" style="padding: 1.5rem; border-left: 4px solid var(--secondary-color);">
            <div style="color: var(--text-secondary); font-size: 0.9rem; font-weight: 600;">SUBMITTED</div>
            <div style="font-size: 2rem; font-weight: 800; font-family: 'Outfit';"><?php echo $stats['total']; ?></div>
        </div>
        <div class="glass-card" style="padding: 1.5rem; border-left: 4px solid #10b981;">
            <div style="color: var(--text-secondary); font-size: 0.9rem; font-weight: 600;">APPROVED</div>
            <div style="font-size: 2rem; font-weight: 800; font-family: 'Outfit';"><?php echo $stats['approved']; ?></div>
        </div>
        <div class="glass-card" style="padding: 1.5rem; border-left: 4px solid #f59e0b;">
            <div style="color: var(--text-secondary); font-size: 0.9rem; font-weight: 600;">PENDING</div>
            <div style="font-size: 2rem; font-weight: 800; font-family: 'Outfit';"><?php echo $stats['pending']; ?></div>
        </div>
    </div>

    <!-- Projects List -->
    <section>
        <h2 style="margin-bottom: 1.5rem; font-family: 'Outfit';">My Submissions</h2>
        <?php if (empty($my_projects)): ?>
            <div class="glass-card" style="text-align: center; padding: 4rem;">
                <img src="https://illustrations.popsy.co/amber/working-from-home.svg" alt="Empty" style="width: 200px; margin-bottom: 1.5rem; opacity: 0.7;">
                <p style="color: var(--text-secondary); font-size: 1.1rem;">You haven't submitted any projects yet.</p>
                <a href="upload.php" class="btn btn-outline" style="margin-top: 1rem;">Start First Submission</a>
            </div>
        <?php else: ?>
            <div class="glass-card" style="padding: 0; overflow: hidden;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead style="background: rgba(0,0,0,0.05);">
                        <tr>
                            <th style="padding: 1rem; text-align: left;">Project Title</th>
                            <th style="padding: 1rem; text-align: center;">Year</th>
                            <th style="padding: 1rem; text-align: center;">Status</th>
                            <th style="padding: 1rem; text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($my_projects as $p): ?>
                            <tr style="border-bottom: 1px solid rgba(0,0,0,0.05);">
                                <td style="padding: 1.2rem;">
                                    <div style="font-weight: 600;"><?php echo h($p['title']); ?></div>
                                    <div style="font-size: 0.8rem; color: var(--text-secondary);">Submitted on <?php echo date('M d, Y', strtotime($p['created_at'])); ?></div>
                                </td>
                                <td style="padding: 1.2rem; text-align: center;"><?php echo h($p['year']); ?></td>
                                <td style="padding: 1.2rem; text-align: center;">
                                    <span class="badge" style="background: <?php 
                                        echo $p['status'] === 'approved' ? '#d1fae5; color: #065f46;' : 
                                            ($p['status'] === 'rejected' ? '#fee2e2; color: #991b1b;' : '#fef3c7; color: #92400e;');
                                    ?>">
                                        <?php echo ucfirst($p['status']); ?>
                                    </span>
                                </td>
                                <td style="padding: 1.2rem; text-align: center;">
                                    <a href="project.php?id=<?php echo $p['id']; ?>" class="btn-icon" title="View Details"><i class="fas fa-eye"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>

<style>
    .badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
    }
    .btn-icon {
        color: var(--primary-color);
        font-size: 1.1rem;
        transition: color 0.2s;
    }
    .btn-icon:hover { color: var(--secondary-color); }
    table tr:hover { background: rgba(0,0,0,0.02); }
    th { color: var(--text-secondary); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; }
</style>

<?php include 'includes/footer.php'; ?>
