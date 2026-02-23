<?php
$page_title = 'Edit Project';
require_once '../../config/app.php';
require_once '../../config/db.php';
require_once '../auth/auth_check.php';

$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
    header("Location: index.php");
    exit;
}

$errors = [];

// Fetch existing project
try {
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->execute([$id]);
    $project = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$project) {
        header("Location: index.php");
        exit;
    }
} catch (PDOException $e) {
    die("Could not fetch project: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $tech_stack = trim($_POST['tech_stack']);
    $project_url = trim($_POST['project_url']);
    $image_url = trim($_POST['image_url']);

    if (empty($title)) {
        $errors[] = 'Title is required.';
    }
    if (empty($description)) {
        $errors[] = 'Description is required.';
    }
    if (empty($tech_stack)) {
        $errors[] = 'Tech stack is required.';
    }

    if (empty($errors)) {
        try {
            $sql = "UPDATE projects SET title = ?, description = ?, tech_stack = ?, project_url = ?, image_url = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$title, $description, $tech_stack, $project_url, $image_url, $id]);

            $_SESSION['success_message'] = "Project updated successfully!";
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
    // Update project array with submitted values to display in form
    $project['title'] = $title;
    $project['description'] = $description;
    $project['tech_stack'] = $tech_stack;
    $project['project_url'] = $project_url;
    $project['image_url'] = $image_url;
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
            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($project['title']); ?>" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" required><?php echo htmlspecialchars($project['description']); ?></textarea>
        </div>
        <div class="form-group">
            <label for="tech_stack">Tech Stack</label>
            <input type="text" id="tech_stack" name="tech_stack" value="<?php echo htmlspecialchars($project['tech_stack']); ?>" required>
        </div>
        <div class="form-group">
            <label for="project_url">Project URL</label>
            <input type="url" id="project_url" name="project_url" value="<?php echo htmlspecialchars($project['project_url']); ?>">
        </div>
        <div class="form-group">
            <label for="image_url">Image URL</label>
            <input type="url" id="image_url" name="image_url" value="<?php echo htmlspecialchars($project['image_url']); ?>">
        </div>
        <div class="form-actions">
            <a href="index.php" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Update Project</button>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
