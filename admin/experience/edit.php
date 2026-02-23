<?php
$page_title = 'Edit Experience';
require_once '../../config/app.php';
require_once '../../config/db.php';
require_once '../auth/auth_check.php';

$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
    header("Location: index.php");
    exit;
}

$errors = [];

try {
    $stmt = $pdo->prepare("SELECT * FROM experience WHERE id = ?");
    $stmt->execute([$id]);
    $experience = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$experience) {
        header("Location: index.php");
        exit;
    }
} catch (PDOException $e) {
    die("Could not fetch experience: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company = trim($_POST['company']);
    $role = trim($_POST['role']);
    $start_date = trim($_POST['start_date']);
    $end_date = !empty($_POST['end_date']) ? trim($_POST['end_date']) : null;
    $description = trim($_POST['description']);

    if (empty($company)) $errors[] = 'Company is required.';
    if (empty($role)) $errors[] = 'Role is required.';
    if (empty($start_date)) $errors[] = 'Start date is required.';
    if (empty($description)) $errors[] = 'Description is required.';

    if (empty($errors)) {
        try {
            $sql = "UPDATE experience SET company = ?, role = ?, start_date = ?, end_date = ?, description = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$company, $role, $start_date, $end_date, $description, $id]);

            $_SESSION['success_message'] = "Experience entry updated successfully!";
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
    
    // Repopulate form with submitted data if there are errors
    $experience['company'] = $company;
    $experience['role'] = $role;
    $experience['start_date'] = $start_date;
    $experience['end_date'] = $end_date;
    $experience['description'] = $description;
}

include '../includes/header.php';
?>

<?php if (!empty($errors)): ?>
    <div class="error-message">
        <?php foreach ($errors as $error): ?>
            <p><?php echo htmlspecialchars($error); ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="form-container">
    <form action="edit.php?id=<?php echo $id; ?>" method="POST">
        <div class="form-group">
            <label for="company">Company</label>
            <input type="text" id="company" name="company" value="<?php echo htmlspecialchars($experience['company']); ?>" required>
        </div>
        <div class="form-group">
            <label for="role">Role</label>
            <input type="text" id="role" name="role" value="<?php echo htmlspecialchars($experience['role']); ?>" required>
        </div>
        <div class="form-group">
            <label for="start_date">Start Date</label>
            <input type="date" id="start_date" name="start_date" value="<?php echo htmlspecialchars($experience['start_date']); ?>" required>
        </div>
        <div class="form-group">
            <label for="end_date">End Date (leave blank for present)</label>
            <input type="date" id="end_date" name="end_date" value="<?php echo htmlspecialchars($experience['end_date'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" required><?php echo htmlspecialchars($experience['description']); ?></textarea>
        </div>
        <div class="form-actions">
            <a href="index.php" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Update Experience</button>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
