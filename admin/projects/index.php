<?php
$page_title = 'Projects';
require_once '../../config/app.php';
require_once '../../config/db.php';
require_once '../auth/auth_check.php';

try {
    $stmt = $pdo->query("SELECT id, title, tech_stack FROM projects ORDER BY id DESC");
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Error fetching projects: " . $e->getMessage();
}

include '../includes/header.php';
?>

<?php if (isset($_SESSION['success_message'])): ?>
    <div class="success-message"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="page-header">
    <a href="create.php" class="btn btn-primary">Add New Project</a>
</div>

<div class="content-table-wrapper">
    <table class="content-table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Tech Stack</th>
                <th width="150">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($projects)): ?>
                <tr>
                    <td colspan="3" style="text-align: center;">No projects found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($projects as $project): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($project['title']); ?></td>
                        <td><?php echo htmlspecialchars($project['tech_stack']); ?></td>
                        <td class="table-actions">
                            <a href="edit.php?id=<?php echo $project['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                            <a href="delete.php?id=<?php echo $project['id']; ?>" class="btn btn-sm btn-danger">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
