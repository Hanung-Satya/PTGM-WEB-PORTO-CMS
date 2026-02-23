<?php
require_once 'includes/functions.php';
$profile = get_profile_data();

include 'includes/header.php';
?>

<div class="hero">
    <?php if ($profile): ?>
        <h1 class="fade-in"><?php echo htmlspecialchars($profile['introduction']); ?></h1>
        <p class="tagline fade-in-delay"><?php echo htmlspecialchars($profile['tagline']); ?></p>
    <?php else: ?>
        <h1>Welcome</h1>
        <p class="tagline">Content is being updated. Please check back soon.</p>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
