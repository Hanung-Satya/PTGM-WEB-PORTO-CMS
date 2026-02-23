<?php
require_once 'includes/functions.php';
$profile = get_profile_data();

include 'includes/header.php';
?>

<section class="page-section" id="contact">
    <div class="container">
        <div class="contact-info">
            <h2 class="section-title">Get In Touch</h2>
            <?php if ($profile): ?>
                <p>
                    I'm currently available for freelance work and open to discussing new projects.
                    <br>
                    Feel free to reach out via email.
                </p>
                <a href="mailto:<?php echo htmlspecialchars($profile['contact_email']); ?>" class="email-link">
                    <?php echo htmlspecialchars($profile['contact_email']); ?>
                </a>

                <div style="margin-top: 3rem;">
                    <?php if (!empty($profile['linkedin_url'])): ?>
                        <a href="<?php echo htmlspecialchars($profile['linkedin_url']); ?>" target="_blank" rel="noopener noreferrer" style="margin: 0 1rem;">LinkedIn</a>
                    <?php endif; ?>
                    <?php if (!empty($profile['github_url'])): ?>
                        <a href="<?php echo htmlspecialchars($profile['github_url']); ?>" target="_blank" rel="noopener noreferrer" style="margin: 0 1rem;">GitHub</a>
                    <?php endif; ?>
                </div>

            <?php else: ?>
                <p>Contact information is currently unavailable.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
