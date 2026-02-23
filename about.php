<?php
require_once 'includes/functions.php';
$profile = get_profile_data();
$educations = get_all_education();

include 'includes/header.php';
?>

<section class="page-section" id="about">
    <div class="container">
        <h2 class="section-title">About Me</h2>
        <div class="about-content">
            <?php if ($profile): ?>
                <p><?php echo nl2br(htmlspecialchars($profile['profile_description'])); ?></p>
            <?php else: ?>
                <p>Detailed profile information is currently unavailable.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="page-section" id="education">
    <div class="container">
        <h2 class="section-title">Education</h2>
        <div class="experience-timeline">
            <?php if (!empty($educations)): ?>
                <?php foreach ($educations as $edu): ?>
                    <div class="timeline-item">
                        <h4><?php echo htmlspecialchars($edu['institution']); ?></h4>
                        <p class="role"><?php echo htmlspecialchars($edu['degree']); ?></p>
                        <p class="date">
                            <?php echo htmlspecialchars($edu['start_year']); ?> - 
                            <?php echo $edu['end_year'] ? htmlspecialchars($edu['end_year']) : 'Present'; ?>
                        </p>
                        <?php if(!empty($edu['description'])): ?>
                            <p><?php echo htmlspecialchars($edu['description']); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No education history listed.</p>
            <?php endif; ?>
        </div>
    </div>
</section>


<?php include 'includes/footer.php'; ?>
