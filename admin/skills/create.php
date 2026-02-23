<?php
$page_title = 'Add Skill';
require_once '../../config/app.php';
require_once '../../config/db.php';
require_once '../auth/auth_check.php';

$name = '';
$proficiency = 80;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $proficiency = filter_var($_POST['proficiency'], FILTER_VALIDATE_INT, [
        "options" => ["min_range" => 0, "max_range" => 100]
    ]);

    if (empty($name)) {
        $errors[] = 'Skill name is required.';
    }
    if ($proficiency === false) {
        $errors[] = 'Proficiency must be a number between 0 and 100.';
    }

    if (empty($errors)) {
        try {
            $sql = "INSERT INTO skills (name, proficiency) VALUES (?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$name, $proficiency]);

            $_SESSION['success_message'] = "Skill added successfully!";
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
            <label for="name">Skill Name</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
        </div>
        <div class="form-group">
            <label for="proficiency">Proficiency (0-100)</label>
            <input type="number" id="proficiency" name="proficiency" value="<?php echo htmlspecialchars($proficiency); ?>" min="0" max="100" required>
        </div>
        <div class="form-actions">
            <a href="index.php" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Add Skill</button>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
