<?php
include 'admin_header.php';

// Stats
$total_students = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();
$pending_students = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student' AND is_approved = 0")->fetchColumn();
$total_projects = $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn();
$pending_projects = $pdo->query("SELECT COUNT(*) FROM projects WHERE status = 'pending'")->fetchColumn();

// Recent Projects
$recent_projects = $pdo->query("SELECT p.*, u.full_name FROM projects p JOIN users u ON p.student_id = u.id ORDER BY p.created_at DESC LIMIT 5")->fetchAll();
?>

<main class="container animate" style="margin-top: 2rem; margin-bottom: 5rem;">
    <h1 style="font-family: 'Outfit'; font-weight: 800; margin-bottom: 2rem;">System Overview</h1>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
        <div class="table-card" style="padding: 1.5rem;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <div style="font-size: 0.8rem; color: var(--text-secondary); text-transform: uppercase;">Total Students</div>
                    <div style="font-size: 2rem; font-weight: 800; font-family: 'Outfit';"><?php echo $total_students; ?></div>
                </div>
                <i class="fas fa-user-graduate" style="font-size: 2.5rem; color: #e2e8f0;"></i>
            </div>
            <div style="margin-top: 10px; font-size: 0.8rem;">
                <span style="color: #f59e0b; font-weight: 700;"><?php echo $pending_students; ?></span> pending approval
            </div>
        </div>

        <div class="table-card" style="padding: 1.5rem;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <div style="font-size: 0.8rem; color: var(--text-secondary); text-transform: uppercase;">Total Projects</div>
                    <div style="font-size: 2rem; font-weight: 800; font-family: 'Outfit';"><?php echo $total_projects; ?></div>
                </div>
                <i class="fas fa-book" style="font-size: 2.5rem; color: #e2e8f0;"></i>
            </div>
            <div style="margin-top: 10px; font-size: 0.8rem;">
                <span style="color: #f59e0b; font-weight: 700;"><?php echo $pending_projects; ?></span> pending review
            </div>
        </div>

        <div class="table-card" style="padding: 1.5rem;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <div style="font-size: 0.8rem; color: var(--text-secondary); text-transform: uppercase;">Downloads</div>
                    <div style="font-size: 2rem; font-weight: 800; font-family: 'Outfit';"><?php 
                        echo $pdo->query("SELECT SUM(downloads) FROM projects")->fetchColumn() ?: 0; 
                    ?></div>
                </div>
                <i class="fas fa-download" style="font-size: 2.5rem; color: #e2e8f0;"></i>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
        <!-- Recent Projects -->
        <section>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h3 style="font-family: 'Outfit';">Recent Project Submissions</h3>
                <a href="projects.php" style="font-size: 0.85rem; color: var(--secondary-color); font-weight: 600;">View All</a>
            </div>
            <div class="table-card">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                        <tr>
                            <th style="padding: 1rem; text-align: left; font-size: 0.75rem;">Project</th>
                            <th style="padding: 1rem; text-align: left; font-size: 0.75rem;">Student</th>
                            <th style="padding: 1rem; text-align: center; font-size: 0.75rem;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recent_projects as $p): ?>
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 1rem;">
                                <div style="font-weight: 600; font-size: 0.9rem;"><?php echo h($p['title']); ?></div>
                                <div style="font-size: 0.75rem; color: var(--text-secondary);"><?php echo $p['year']; ?></div>
                            </td>
                            <td style="padding: 1rem; font-size: 0.9rem; color: var(--text-secondary);"><?php echo h($p['full_name']); ?></td>
                            <td style="padding: 1rem; text-align: center;">
                                <span style="font-size: 0.7rem; padding: 3px 8px; border-radius: 4px; background: <?php echo $p['status'] === 'approved' ? '#d1fae5; color: #065f46;' : '#fef3c7; color: #92400e;'; ?>">
                                    <?php echo strtoupper($p['status']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Quick Actions -->
        <aside>
            <h3 style="font-family: 'Outfit'; margin-bottom: 1rem;">Quick Actions</h3>
            <div class="table-card" style="padding: 1rem; display: flex; flex-direction: column; gap: 10px;">
                <a href="students.php" class="btn btn-outline" style="text-align: left; padding: 12px; font-size: 0.9rem;">
                    <i class="fas fa-user-plus" style="margin-right: 10px; width: 20px;"></i> Approve Students
                </a>
                <a href="projects.php" class="btn btn-outline" style="text-align: left; padding: 12px; font-size: 0.9rem;">
                    <i class="fas fa-check-double" style="margin-right: 10px; width: 20px;"></i> Review Projects
                </a>
                <a href="../database.sql" class="btn btn-outline" style="text-align: left; padding: 12px; font-size: 0.9rem;">
                    <i class="fas fa-database" style="margin-right: 10px; width: 20px;"></i> Backup Data
                </a>
            </div>
        </aside>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
