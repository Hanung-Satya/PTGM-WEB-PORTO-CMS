<?php
$page_title = 'Dashboard';
require_once '../config/app.php';
require_once '../config/db.php';
require_once 'auth/auth_check.php';

$project_count = $skill_count = $experience_count = $education_count = 0;
$recent_projects = [];
$recent_skills = [];
$error = null;

try {
    // Fetch summary counts
    $project_count = $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn();
    $skill_count = $pdo->query("SELECT COUNT(*) FROM skills")->fetchColumn();
    $experience_count = $pdo->query("SELECT COUNT(*) FROM experience")->fetchColumn();
    $education_count = $pdo->query("SELECT COUNT(*) FROM education")->fetchColumn();

    // Fetch recent activity
    $recent_projects = $pdo->query("SELECT id, title FROM projects ORDER BY id DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
    $recent_skills = $pdo->query("SELECT id, name FROM skills ORDER BY id DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $error = "Error fetching dashboard data: " . $e->getMessage();
}

include 'includes/header.php';
?>

<?php if ($error): ?>
    <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<!-- Stat Cards -->
<div class="dashboard-grid">
    <div class="stat-card">
        <h3>Total Projects</h3>
        <p><?php echo htmlspecialchars($project_count); ?></p>
    </div>
    <div class="stat-card">
        <h3>Total Skills</h3>
        <p><?php echo htmlspecialchars($skill_count); ?></p>
    </div>
    <div class="stat-card">
        <h3>Experience Entries</h3>
        <p><?php echo htmlspecialchars($experience_count); ?></p>
    </div>
    <div class="stat-card">
        <h3>Education Entries</h3>
        <p><?php echo htmlspecialchars($education_count); ?></p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: var(--spacing-xl); margin-top: var(--spacing-xl);">
    
    <!-- Recent Activity -->
    <div class="dashboard-section recent-activity">
        <h2>Recent Activity</h2>
        <ul>
            <?php if (empty($recent_projects) && empty($recent_skills)): ?>
                <li>No recent activity to display.</li>
            <?php else: ?>
                <?php foreach($recent_projects as $item): ?>
                    <li>
                        <strong>New Project:</strong>
                        <a href="projects/edit.php?id=<?php echo $item['id']; ?>">
                            <?php echo htmlspecialchars($item['title']); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
                 <?php foreach($recent_skills as $item): ?>
                    <li>
                        <strong>New Skill:</strong>
                        <a href="skills/edit.php?id=<?php echo $item['id']; ?>">
                            <?php echo htmlspecialchars($item['name']); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>

    <!-- Quick Actions -->
    <div class="dashboard-section quick-actions">
        <h2>Quick Actions</h2>
        <div class="actions-grid">
            <a href="projects/create.php" class="btn btn-primary" style="width: 100%;">Add New Project</a>
            <a href="skills/create.php" class="btn btn-secondary" style="width: 100%;">Add New Skill</a>
            <a href="profile/edit.php" class="btn btn-secondary" style="width: 100%;">Update Profile</a>
        </div>
    </div>

</div>

<?php include 'includes/footer.php'; ?>
