<?php
require_once 'includes/functions.php';
$projects = get_all_projects();

include 'includes/header.php';
?>

<section class="page-section" id="projects">
    <div class="container">
        <h2 class="section-title">My Projects</h2>
        
        <?php if (!empty($projects)): ?>
            <div class="project-grid">
                <?php foreach ($projects as $project): ?>
                    <div class="project-card">
                        <div class="project-card-content">
                            <h3><?php echo htmlspecialchars($project['title']); ?></h3>
                            <p class="tech-stack"><?php echo htmlspecialchars($project['tech_stack']); ?></p>
                            <p><?php echo htmlspecialchars($project['description']); ?></p>
                            <?php if (!empty($project['project_url'])): ?>
                                <a href="<?php echo htmlspecialchars($project['project_url']); ?>" target="_blank" rel="noopener noreferrer">View Project</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p style="text-align: center;">No projects are available at the moment. Please check back later.</p>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
