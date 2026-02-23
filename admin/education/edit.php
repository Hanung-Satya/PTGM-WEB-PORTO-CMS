<?php
$page_title = 'Edit Education';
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
    $stmt = $pdo->prepare("SELECT * FROM education WHERE id = ?");
    $stmt->execute([$id]);
    $education = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$education) {
        header("Location: index.php");
        exit;
    }
} catch (PDOException $e) {
    die("Could not fetch education entry: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $institution = trim($_POST['institution']);
    $degree = trim($_POST['degree']);
    $start_year = filter_var($_POST['start_year'], FILTER_VALIDATE_INT);
    $end_year = !empty($_POST['end_year']) ? filter_var($_POST['end_year'], FILTER_VALIDATE_INT) : null;
    $description = trim($_POST['description']);

    if (empty($institution)) $errors[] = 'Institution is required.';
    if (empty($degree)) $errors[] = 'Degree is required.';
    if (empty($start_year)) $errors[] = 'Start year is required and must be a number.';
    if (!empty($_POST['end_year']) && !$end_year) $errors[] = 'End year must be a number.';

    if (empty($errors)) {
        try {
            $sql = "UPDATE education SET institution = ?, degree = ?, start_year = ?, end_year = ?, description = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$institution, $degree, $start_year, $end_year, $description, $id]);

            $_SESSION['success_message'] = "Education entry updated successfully!";
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
    
    // Repopulate form with submitted data if there are errors
    $education['institution'] = $institution;
    $education['degree'] = $degree;
    $education['start_year'] = $start_year;
    $education['end_year'] = $end_year;
    $education['description'] = $description;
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
            <label for="institution">Institution</label>
            <input type="text" id="institution" name="institution" value="<?php echo htmlspecialchars($education['institution']); ?>" required>
        </div>
        <div class="form-group">
            <label for="degree">Degree</label>
            <input type="text" id="degree" name="degree" value="<?php echo htmlspecialchars($education['degree']); ?>" required>
        </div>
        <div class="form-group">
            <label for="start_year">Start Year</label>
            <input type="number" id="start_year" name="start_year" value="<?php echo htmlspecialchars($education['start_year']); ?>" required>
        </div>
        <div class="form-group">
            <label for="end_year">End Year (leave blank for present)</label>
            <input type="number" id="end_year" name="end_year" value="<?php echo htmlspecialchars($education['end_year']); ?>">
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description"><?php echo htmlspecialchars($education['description']); ?></textarea>
        </div>
        <div class="form-actions">
            <a href="index.php" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Update Education</button>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
