<?php
$page_title = 'Experience';
require_once '../../config/app.php';
require_once '../../config/db.php';
require_once '../auth/auth_check.php';

try {
    $stmt = $pdo->query("SELECT id, company, role, start_date, end_date FROM experience ORDER BY start_date DESC");
    $experiences = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Error fetching experience: " . $e->getMessage();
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
    <a href="create.php" class="btn btn-primary">Add New Experience</a>
</div>

<div class="content-table-wrapper">
    <table class="content-table">
        <thead>
            <tr>
                <th>Company</th>
                <th>Role</th>
                <th>Dates</th>
                <th width="150">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($experiences)): ?>
                <tr>
                    <td colspan="4" style="text-align: center;">No experiences found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($experiences as $exp): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($exp['company']); ?></td>
                        <td><?php echo htmlspecialchars($exp['role']); ?></td>
                        <td>
                            <?php echo htmlspecialchars(date('M Y', strtotime($exp['start_date']))); ?> - 
                            <?php echo $exp['end_date'] ? htmlspecialchars(date('M Y', strtotime($exp['end_date']))) : 'Present'; ?>
                        </td>
                        <td class="table-actions">
                            <a href="edit.php?id=<?php echo $exp['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                            <a href="delete.php?id=<?php echo $exp['id']; ?>" class="btn btn-sm btn-danger">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
