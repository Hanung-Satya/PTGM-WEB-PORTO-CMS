<?php
$page_title = 'Skills';
require_once '../../config/app.php';
require_once '../../config/db.php';
require_once '../auth/auth_check.php';

try {
    $stmt = $pdo->query("SELECT id, name, proficiency FROM skills ORDER BY proficiency DESC");
    $skills = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Error fetching skills: " . $e->getMessage();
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
    <a href="create.php" class="btn btn-primary">Add New Skill</a>
</div>

<div class="content-table-wrapper">
    <table class="content-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Proficiency (%)</th>
                <th width="150">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($skills)): ?>
                <tr>
                    <td colspan="3" style="text-align: center;">No skills found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($skills as $skill): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($skill['name']); ?></td>
                        <td><?php echo htmlspecialchars($skill['proficiency']); ?></td>
                        <td class="table-actions">
                            <a href="edit.php?id=<?php echo $skill['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                            <a href="delete.php?id=<?php echo $skill['id']; ?>" class="btn btn-sm btn-danger">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
