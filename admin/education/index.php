<?php
$page_title = 'Education';
require_once '../../config/app.php';
require_once '../../config/db.php';
require_once '../auth/auth_check.php';

try {
    $stmt = $pdo->query("SELECT * FROM education ORDER BY end_year DESC");
    $educations = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Error fetching education: " . $e->getMessage();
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
    <a href="create.php" class="btn btn-primary">Add New Education</a>
</div>

<div class="content-table-wrapper">
    <table class="content-table">
        <thead>
            <tr>
                <th>Institution</th>
                <th>Degree</th>
                <th>Year</th>
                <th width="150">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($educations)): ?>
                <tr>
                    <td colspan="4" style="text-align: center;">No education entries found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($educations as $edu): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($edu['institution']); ?></td>
                        <td><?php echo htmlspecialchars($edu['degree']); ?></td>
                        <td>
                            <?php echo htmlspecialchars($edu['start_year']); ?> - 
                            <?php echo $edu['end_year'] ? htmlspecialchars($edu['end_year']) : 'Present'; ?>
                        </td>
                        <td class="table-actions">
                            <a href="edit.php?id=<?php echo $edu['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                            <a href="delete.php?id=<?php echo $edu['id']; ?>" class="btn btn-sm btn-danger">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
