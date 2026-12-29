<?php
require "includes/projects-data.php";
require "includes/header.php";
?>

<div class="page-main">
  <section class="content-section">
    <p class="eyebrow">WHAT I'M WORKING ON</p>
    <h1>Projects &amp; Learning</h1>
    <p class="lead">A selection of academic, technical and creative work that reflects what I am learning.</p>
  </section>

  <section class="project-grid" aria-label="Project cards">
    <?php foreach ($projects as $project) { ?>
      <article class="project-card">
        <span class="project-number"><?php echo htmlspecialchars($project["number"]); ?></span>
        <h2><?php echo htmlspecialchars($project["title"]); ?></h2>
        <p><?php echo htmlspecialchars($project["description"]); ?></p>
        <ul class="tag-list">
          <?php foreach ($project["technologies"] as $technology) { ?>
            <li><?php echo htmlspecialchars($technology); ?></li>
          <?php } ?>
        </ul>
      </article>
    <?php } ?>
  </section>
</div>

<?php require "includes/footer.php"; ?>
