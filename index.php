<?php
require_once 'includes/config.php';

// Search and Filtering logic
$search = $_GET['q'] ?? '';
$school_id = $_GET['school'] ?? '';
$dept_id = $_GET['dept'] ?? '';

// Build Query
$query = "SELECT p.*, d.name as dept_name, s.name as school_name 
          FROM projects p 
          JOIN users u ON p.student_id = u.id 
          JOIN departments d ON u.department_id = d.id 
          JOIN schools s ON d.school_id = s.id 
          WHERE p.status = 'approved'";

$params = [];

if (!empty($search)) {
    $query .= " AND (p.title LIKE :search OR p.abstract LIKE :search OR u.full_name LIKE :search)";
    $params['search'] = "%$search%";
}

if (!empty($school_id)) {
    $query .= " AND s.id = :school_id";
    $params['school_id'] = $school_id;
}

if (!empty($dept_id)) {
    $query .= " AND d.id = :dept_id";
    $params['dept_id'] = $dept_id;
}

$query .= " ORDER BY p.created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$projects = $stmt->fetchAll();

// Fetch Schools for filter
$schools = $pdo->query("SELECT * FROM schools ORDER BY name")->fetchAll();

include 'includes/header.php';
?>

<section class="hero animate">
    <div class="container">
        <h1>KSP Project Repository</h1>
        <p>Explore high-quality research and projects from Kogi State Polytechnic Students.</p>
        <form action="index.php" method="GET" class="glass-card" style="max-width: 800px; margin: 0 auto; padding: 1rem;">
            <div style="display: flex; gap: 10px;">
                <input type="text" name="q" placeholder="Search by title, author, or keyword..." class="form-control" value="<?php echo h($search); ?>">
                <button type="submit" class="btn btn-primary">Search</button>
            </div>
        </form>
    </div>
</section>

<main class="container">
    <div style="display: grid; grid-template-columns: 300px 1fr; gap: 2rem;">
        <!-- Filters Sidebar -->
        <aside class="glass-card" style="height: fit-content; padding: 1.5rem;">
            <h3 style="margin-bottom: 1rem;">Filters</h3>
            <form action="index.php" method="GET">
                <div class="form-group">
                    <label>By School</label>
                    <select name="school" class="form-control" onchange="this.form.submit()">
                        <option value="">All Schools</option>
                        <?php foreach($schools as $s): ?>
                            <option value="<?php echo $s['id']; ?>" <?php echo $school_id == $s['id'] ? 'selected' : ''; ?>>
                                <?php echo h($s['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-outline" style="width: 100%;">Apply Filters</button>
                <a href="index.php" style="display: block; text-align: center; margin-top: 10px; color: var(--text-secondary); font-size: 0.9rem;">Clear All</a>
            </form>
        </aside>

        <!-- Project List -->
        <section>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h2>Repository (<?php echo count($projects); ?>)</h2>
            </div>

            <?php if (empty($projects)): ?>
                <div class="glass-card" style="text-align: center; padding: 3rem;">
                    <i class="fas fa-search" style="font-size: 3rem; color: #ddd; margin-bottom: 1rem;"></i>
                    <p>No projects found matching your criteria.</p>
                </div>
            <?php else: ?>
                <div style="display: grid; gap: 1.5rem;">
                    <?php foreach($projects as $p): ?>
                        <div class="glass-card shadow-hover" style="display: flex; flex-direction: column; gap: 10px; transition: transform 0.3s;">
                            <div style="display: flex; justify-content: space-between;">
                                <span style="font-size: 0.8rem; color: var(--secondary-color); font-weight: 700; text-transform: uppercase;">
                                    <?php echo h($p['dept_name']); ?>
                                </span>
                                <span style="font-size: 0.8rem; color: var(--text-secondary);">
                                    <?php echo h($p['year']); ?>
                                </span>
                            </div>
                            <h3><a href="project.php?id=<?php echo $p['id']; ?>" style="text-decoration: none; color: var(--primary-color);"><?php echo h($p['title']); ?></a></h3>
                            <p style="color: var(--text-secondary); font-size: 0.9rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                <?php echo h($p['abstract']); ?>
                            </p>
                            <div style="margin-top: 10px; display: flex; align-items: center; gap: 15px;">
                                <a href="project.php?id=<?php echo $p['id']; ?>" class="btn btn-primary btn-sm">View Details</a>
                                <span style="font-size: 0.8rem; color: var(--text-secondary);">
                                    <i class="fas fa-eye"></i> <?php echo $p['views']; ?> | <i class="fas fa-download"></i> <?php echo $p['downloads']; ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>

<style>
    .shadow-hover:hover {
        transform: translateY(-5px);
        border-color: var(--secondary-color);
    }
    .btn-sm { padding: 0.5rem 1rem; font-size: 0.9rem; }
</style>

<?php include 'includes/footer.php'; ?>
