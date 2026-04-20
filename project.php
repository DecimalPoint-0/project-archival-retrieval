<?php
require_once 'includes/config.php';

$id = $_GET['id'] ?? 0;

// Fetch project with student and department info
$stmt = $pdo->prepare("SELECT p.*, u.full_name as author, d.name as dept_name, s.name as school_name 
                      FROM projects p 
                      JOIN users u ON p.student_id = u.id 
                      JOIN departments d ON u.department_id = d.id 
                      JOIN schools s ON d.school_id = s.id 
                      WHERE p.id = ?");
$stmt->execute([$id]);
$project = $stmt->fetch();

if (!$project) {
    header("Location: index.php");
    exit;
}

// Increment views (once per session if possible, but keep it simple here)
$stmt = $pdo->prepare("UPDATE projects SET views = views + 1 WHERE id = ?");
$stmt->execute([$id]);

// Handle download request
if (isset($_GET['download'])) {
    $stmt = $pdo->prepare("UPDATE projects SET downloads = downloads + 1 WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: " . $project['file_path']);
    exit;
}

include 'includes/header.php';
?>

<div class="container animate" style="margin-top: 3rem; margin-bottom: 5rem;">
    <div style="display: grid; grid-template-columns: 1fr 350px; gap: 3rem;">
        
        <!-- Main Content -->
        <article>
            <nav style="margin-bottom: 2rem; font-size: 0.9rem;">
                <a href="index.php" style="color: var(--text-secondary);">Repository</a> / 
                <span style="color: var(--primary-color);"><?php echo h($project['dept_name']); ?></span>
            </nav>

            <h1 style="font-family: 'Outfit'; font-weight: 800; line-height: 1.2; margin-bottom: 1.5rem; color: var(--text-color);">
                <?php echo h($project['title']); ?>
            </h1>

            <div style="display: flex; gap: 20px; align-items: center; margin-bottom: 3rem;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 40px; height: 40px; background: var(--secondary-color); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700;">
                        <?php echo substr($project['author'], 0, 1); ?>
                    </div>
                    <div>
                        <div style="font-weight: 600; font-size: 0.9rem;"><?php echo h($project['author']); ?></div>
                        <div style="font-size: 0.8rem; color: var(--text-secondary);">Student Researcher</div>
                    </div>
                </div>
                <div style="height: 30px; width: 1px; background: #eee;"></div>
                <div style="color: var(--text-secondary); font-size: 0.9rem;">
                    <i class="far fa-calendar-alt"></i> Class of <?php echo h($project['year']); ?>
                </div>
            </div>

            <div class="glass-card" style="padding: 2.5rem; margin-bottom: 3rem;">
                <h3 style="margin-bottom: 1.5rem; font-family: 'Outfit';">Abstract</h3>
                <p style="line-height: 1.8; color: var(--text-secondary); white-space: pre-line;">
                    <?php echo h($project['abstract']); ?>
                </p>
            </div>

            <div style="display: flex; gap: 15px;">
                <a href="?id=<?php echo $project['id']; ?>&download=1" class="btn btn-primary" style="padding: 1rem 2rem; border-radius: 12px; font-weight: 700;">
                    <i class="fas fa-file-pdf" style="margin-right: 10px;"></i> Download PDF Document
                </a>
            </div>
        </article>

        <!-- Sidebar Info -->
        <aside>
            <div class="glass-card" style="padding: 1.5rem; margin-bottom: 2rem;">
                <h4 style="margin-bottom: 1rem; border-bottom: 1px solid #eee; padding-bottom: 0.5rem;">Project Details</h4>
                <div style="display: flex; flex-direction: column; gap: 15px;">
                    <div>
                        <label style="font-size:0.75rem; color: var(--text-secondary); text-transform: uppercase;">School</label>
                        <div style="font-weight: 600; font-size: 0.9rem;"><?php echo h($project['school_name']); ?></div>
                    </div>
                    <div>
                        <label style="font-size:0.75rem; color: var(--text-secondary); text-transform: uppercase;">Department</label>
                        <div style="font-weight: 600; font-size: 0.9rem;"><?php echo h($project['dept_name']); ?></div>
                    </div>
                    <div>
                        <label style="font-size:0.75rem; color: var(--text-secondary); text-transform: uppercase;">Supervisor</label>
                        <div style="font-weight: 600; font-size: 0.9rem;"><?php echo h($project['supervisor_name']); ?></div>
                    </div>
                    <div>
                        <label style="font-size:0.75rem; color: var(--text-secondary); text-transform: uppercase;">Status</label>
                        <div style="font-weight: 600; font-size: 0.9rem;">
                            <span style="color: <?php echo $project['status'] === 'approved' ? '#10b981' : '#f59e0b'; ?>">
                                <i class="fas fa-check-circle"></i> Verified Submission
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="glass-card" style="padding: 1.5rem; text-align: center; display: flex; justify-content: space-around;">
               <div>
                   <div style="font-size: 1.5rem; font-weight: 800;"><?php echo h($project['views']); ?></div>
                   <div style="font-size: 0.7rem; color: var(--text-secondary); text-transform: uppercase;">Views</div>
               </div>
               <div style="width: 1px; background: #eee;"></div>
               <div>
                   <div style="font-size: 1.5rem; font-weight: 800;"><?php echo h($project['downloads']); ?></div>
                   <div style="font-size: 0.7rem; color: var(--text-secondary); text-transform: uppercase;">Downloads</div>
               </div>
            </div>
        </aside>

    </div>
</div>

<?php include 'includes/footer.php'; ?>
