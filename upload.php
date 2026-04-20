<?php
require_once 'includes/config.php';

if (!isLoggedIn() || !isStudent()) {
    header("Location: login.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $abstract = $_POST['abstract'] ?? '';
    $year = $_POST['year'] ?? '';
    $supervisor = $_POST['supervisor_name'] ?? '';
    $student_id = $_SESSION['user_id'];

    // File validation
    if (isset($_FILES['project_file']) && $_FILES['project_file']['error'] === 0) {
        $allowed = ['pdf'];
        $filename = $_FILES['project_file']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (!in_array($ext, $allowed)) {
            $error = "Only PDF files are allowed.";
        } elseif ($_FILES['project_file']['size'] > 10 * 1024 * 1024) { // 10MB limit
            $error = "File size exceeds 10MB limit.";
        } else {
            $new_filename = uniqid('project_', true) . '.' . $ext;
            $upload_path = 'uploads/' . $new_filename;

            if (move_uploaded_file($_FILES['project_file']['tmp_name'], $upload_path)) {
                $stmt = $pdo->prepare("INSERT INTO projects (student_id, title, abstract, year, supervisor_name, file_path) VALUES (?, ?, ?, ?, ?, ?)");
                if ($stmt->execute([$student_id, $title, $abstract, $year, $supervisor, $upload_path])) {
                    $success = "Project submitted successfully! It is now pending administrator approval.";
                } else {
                    $error = "Database error. Please try again.";
                }
            } else {
                $error = "Failed to upload file.";
            }
        }
    } else {
        $error = "Please select a valid PDF file.";
    }
}

include 'includes/header.php';
?>

<div class="container animate" style="max-width: 800px; margin-top: 3rem; margin-bottom: 5rem;">
    <div class="glass-card" style="padding: 2.5rem;">
        <h1 style="font-family: 'Outfit'; font-weight: 800; margin-bottom: 0.5rem;">Submit Project</h1>
        <p style="color: var(--text-secondary); margin-bottom: 2rem;">Upload your research for archival and retrieval.</p>

        <?php if ($error): ?>
            <div style="background: rgba(255, 0, 0, 0.1); color: #ff4444; padding: 15px; border-radius: 8px; margin-bottom: 2rem; border: 1px solid rgba(255, 0, 0, 0.2);">
                <i class="fas fa-exclamation-circle"></i> <?php echo h($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div style="background: rgba(16, 185, 129, 0.1); color: #10b981; padding: 15px; border-radius: 8px; margin-bottom: 2rem; border: 1px solid rgba(16, 185, 129, 0.2);">
                <i class="fas fa-check-circle"></i> <?php echo h($success); ?>
                <div style="margin-top: 10px;">
                    <a href="dashboard.php" class="btn btn-primary btn-sm">Go to Dashboard</a>
                </div>
            </div>
        <?php endif; ?>

        <form action="upload.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Project Title</label>
                <input type="text" name="title" class="form-control" required placeholder="Enter the full title of your project">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-top: 1.5rem;">
                <div class="form-group">
                    <label>Academic Year</label>
                    <input type="number" name="year" class="form-control" required min="2000" max="<?php echo date('Y'); ?>" value="<?php echo date('Y'); ?>">
                </div>
                <div class="form-group">
                    <label>Supervisor Name</label>
                    <input type="text" name="supervisor_name" class="form-control" required placeholder="e.g. Dr. Jane Doe">
                </div>
            </div>

            <div class="form-group" style="margin-top: 1.5rem;">
                <label>Abstract</label>
                <textarea name="abstract" class="form-control" required style="height: 150px;" placeholder="Provide a brief summary of your work..."></textarea>
            </div>

            <div class="form-group" style="margin-top: 1.5rem;">
                <label>Project Document (PDF only)</label>
                <div style="border: 2px dashed rgba(0,0,0,0.1); padding: 2rem; text-align: center; border-radius: 12px; cursor: pointer; transition: background 0.3s;" id="drop-zone">
                    <i class="fas fa-cloud-upload-alt" style="font-size: 2.5rem; color: var(--secondary-color); margin-bottom: 1rem;"></i>
                    <p id="file-name">Click to browse or drag and drop your PDF here</p>
                    <input type="file" name="project_file" id="project_file" required accept=".pdf" style="display: none;">
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 2rem; padding: 1rem; border-radius: 12px; font-weight: 700;">
                <i class="fas fa-paper-plane" style="margin-right: 8px;"></i> Submit for Approval
            </button>
        </form>
    </div>
</div>

<script>
    const dropZone = document.getElementById('drop-zone');
    const fileInput = document.getElementById('project_file');
    const fileName = document.getElementById('file-name');

    dropZone.onclick = () => fileInput.click();

    fileInput.onchange = (e) => {
        if (e.target.files.length > 0) {
            fileName.textContent = "Selected: " + e.target.files[0].name;
            dropZone.style.background = "rgba(16, 185, 129, 0.05)";
            dropZone.style.borderColor = "#10b981";
        }
    };
</script>

<?php include 'includes/footer.php'; ?>
