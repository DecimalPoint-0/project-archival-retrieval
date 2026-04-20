<?php
require_once dirname(__DIR__) . '/includes/config.php';

if (!isAdmin()) {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | KSP Archive</title>
    <link rel="stylesheet" href="../assets/css/index.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="background: #f8fafc;">
    
    <nav class="admin-nav">
        <div class="container" style="display: flex; justify-content: space-between; align-items: center; padding: 1rem 0;">
            <a href="dashboard.php" class="logo" style="display: flex; align-items: center; gap: 10px; text-decoration: none; color: var(--primary-color); font-weight: 800; font-family: 'Outfit';">
                <i class="fas fa-shield-alt"></i> KSP ADMIN
            </a>
            <ul class="nav-links" style="display: flex; list-style: none; gap: 30px; margin: 0; padding: 0;">
                <li><a href="dashboard.php">Overview</a></li>
                <li><a href="students.php">Students</a></li>
                <li><a href="projects.php">Projects</a></li>
                <li><a href="../index.php" target="_blank">View Site <i class="fas fa-external-link-alt" style="font-size: 0.7rem;"></i></a></li>
                <li><a href="../logout.php" style="color: #ef4444;"><i class="fas fa-power-off"></i></a></li>
            </ul>
        </div>
    </nav>

    <div style="background: white; border-bottom: 1px solid #e2e8f0; padding: 10px 0;">
        <div class="container">
            <span style="font-size: 0.8rem; color: var(--text-secondary);">Logged in as: <strong><?php echo h($_SESSION['full_name']); ?></strong> (System Admin)</span>
        </div>
    </div>

    <style>
        .admin-nav { background: white; border-bottom: 2px solid var(--secondary-color); position: sticky; top: 0; z-index: 1000; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .nav-links a { text-decoration: none; color: #4b5563; font-weight: 600; font-size: 0.9rem; transition: color 0.2s; }
        .nav-links a:hover { color: var(--secondary-color); }
        .admin-nav .logo { font-size: 1.4rem; letter-spacing: -0.5px; }
        .table-card { background: white; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .admin-btn { padding: 6px 12px; border-radius: 6px; font-size: 0.8rem; font-weight: 600; cursor: pointer; border: none; }
        .btn-approve { background: #d1fae5; color: #065f46; }
        .btn-reject { background: #fee2e2; color: #991b1b; }
        .btn-view { background: #e0f2fe; color: #0369a1; }
    </style>
