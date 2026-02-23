<?php
require_once 'includes/functions.php';
$skills = get_all_skills();
$experiences = get_all_experience();

include 'includes/header.php';
?>

<section class="page-section" id="skills-experience">
    <div class="container">
        <h2 class="section-title">Skills & Experience</h2>
        <div class="skills-experience-grid">
            
            <div class="skills-list">
                <h3>My Skills</h3>
                <?php if (!empty($skills)): ?>
                    <?php foreach ($skills as $skill): ?>
                        <div class="skill-item">
                            <div class="skill-info">
                                <span><?php echo htmlspecialchars($skill['name']); ?></span>
                                <span><?php echo htmlspecialchars($skill['proficiency']); ?>%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-level" style="width: <?php echo htmlspecialchars($skill['proficiency']); ?>%;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No skills listed currently.</p>
                <?php endif; ?>
            </div>

            <div class="experience-timeline">
                <h3>Work Experience</h3>
                <?php if (!empty($experiences)): ?>
                    <?php foreach ($experiences as $exp): ?>
                        <div class="timeline-item">
                            <h4><?php echo htmlspecialchars($exp['company']); ?></h4>
                            <p class="role"><?php echo htmlspecialchars($exp['role']); ?></p>
                            <p class="date">
                                <?php echo htmlspecialchars(date('M Y', strtotime($exp['start_date']))); ?> - 
                                <?php echo $exp['end_date'] ? htmlspecialchars(date('M Y', strtotime($exp['end_date']))) : 'Present'; ?>
                            </p>
                            <p><?php echo nl2br(htmlspecialchars($exp['description'])); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No work experience listed.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
