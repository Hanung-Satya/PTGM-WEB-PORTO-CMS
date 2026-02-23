<?php
$page_title = 'Add Education';
require_once '../../config/app.php';
require_once '../../config/db.php';
require_once '../auth/auth_check.php';

$institution = $degree = $start_year = $end_year = $description = '';
$errors = [];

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
            $sql = "INSERT INTO education (institution, degree, start_year, end_year, description) VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$institution, $degree, $start_year, $end_year, $description]);
            
            $_SESSION['success_message'] = "Education entry added successfully!";
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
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
    <form action="create.php" method="POST">
        <div class="form-group">
            <label for="institution">Institution</label>
            <input type="text" id="institution" name="institution" value="<?php echo htmlspecialchars($institution); ?>" required>
        </div>
        <div class="form-group">
            <label for="degree">Degree</label>
            <input type="text" id="degree" name="degree" value="<?php echo htmlspecialchars($degree); ?>" required>
        </div>
        <div class="form-group">
            <label for="start_year">Start Year</label>
            <input type="number" id="start_year" name="start_year" value="<?php echo htmlspecialchars($start_year); ?>" required>
        </div>
        <div class="form-group">
            <label for="end_year">End Year (leave blank for present)</label>
            <input type="number" id="end_year" name="end_year" value="<?php echo htmlspecialchars($end_year); ?>">
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description"><?php echo htmlspecialchars($description); ?></textarea>
        </div>
        <div class="form-actions">
            <a href="index.php" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Add Education</button>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
