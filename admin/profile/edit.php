<?php
$page_title = 'Edit Profile';
require_once '../../config/app.php';
require_once '../../config/db.php';
require_once '../auth/auth_check.php';

$errors = [];
$success = '';

// There is only one profile entry, with id=1
$profile_id = 1;

try {
    $stmt = $pdo->prepare("SELECT * FROM profile WHERE id = ?");
    $stmt->execute([$profile_id]);
    $profile = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$profile) {
        // Optional: If profile doesn't exist, create a placeholder
        $pdo->exec("INSERT INTO profile (id) VALUES (1)");
        $stmt->execute([$profile_id]);
        $profile = $stmt->fetch(PDO::FETCH_ASSOC);
    }

} catch (PDOException $e) {
    die("Could not fetch profile: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $introduction = trim($_POST['introduction']);
    $tagline = trim($_POST['tagline']);
    $profile_description = trim($_POST['profile_description']);
    $contact_email = filter_var(trim($_POST['contact_email']), FILTER_VALIDATE_EMAIL);
    $phone_number = trim($_POST['phone_number']);
    $linkedin_url = filter_var(trim($_POST['linkedin_url']), FILTER_VALIDATE_URL);
    $github_url = filter_var(trim($_POST['github_url']), FILTER_VALIDATE_URL);

    if (empty($introduction)) $errors[] = 'Introduction is required.';
    if (empty($tagline)) $errors[] = 'Tagline is required.';
    if (empty($profile_description)) $errors[] = 'Profile description is required.';
    if (empty($contact_email)) $errors[] = 'A valid contact email is required.';
    if (!empty($_POST['linkedin_url']) && $linkedin_url === false) $errors[] = 'LinkedIn URL is not a valid URL.';
    if (!empty($_POST['github_url']) && $github_url === false) $errors[] = 'GitHub URL is not a valid URL.';


    if (empty($errors)) {
        try {
            $sql = "UPDATE profile SET introduction = ?, tagline = ?, profile_description = ?, contact_email = ?, phone_number = ?, linkedin_url = ?, github_url = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$introduction, $tagline, $profile_description, $contact_email, $phone_number, $linkedin_url, $github_url, $profile_id]);
            
            $_SESSION['success_message'] = "Profile updated successfully!";

            header("Location: edit.php");
            exit;
            
        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
}

include '../includes/header.php';
?>

<?php if (isset($_SESSION['success_message'])): ?>
    <div class="success-message"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <div class="error-message">
        <?php foreach ($errors as $error): ?>
            <p><?php echo htmlspecialchars($error); ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="form-container">
    <form action="edit.php" method="POST">
        <div class="form-group">
            <label for="introduction">Introduction (Main Name/Title)</label>
            <input type="text" id="introduction" name="introduction" value="<?php echo htmlspecialchars($profile['introduction'] ?? ''); ?>" required>
        </div>
        <div class="form-group">
            <label for="tagline">Tagline</label>
            <textarea id="tagline" name="tagline" required><?php echo htmlspecialchars($profile['tagline'] ?? ''); ?></textarea>
        </div>
        <div class="form-group">
            <label for="profile_description">Full Profile Description</label>
            <textarea id="profile_description" name="profile_description" required><?php echo htmlspecialchars($profile['profile_description'] ?? ''); ?></textarea>
        </div>
        <div class="form-group">
            <label for="contact_email">Contact Email</label>
            <input type="email" id="contact_email" name="contact_email" value="<?php echo htmlspecialchars($profile['contact_email'] ?? ''); ?>" required>
        </div>
        <div class="form-group">
            <label for="phone_number">Phone Number</label>
            <input type="tel" id="phone_number" name="phone_number" value="<?php echo htmlspecialchars($profile['phone_number'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label for="linkedin_url">LinkedIn URL</label>
            <input type="url" id="linkedin_url" name="linkedin_url" value="<?php echo htmlspecialchars($profile['linkedin_url'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label for="github_url">GitHub URL</label>
            <input type="url" id="github_url" name="github_url" value="<?php echo htmlspecialchars($profile['github_url'] ?? ''); ?>">
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Profile</button>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
