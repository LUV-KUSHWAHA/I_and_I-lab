<?php
$page = basename($_SERVER["PHP_SELF"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Personal website of Santosh Koiri, a computer engineering student.">
  <title>Santosh Koiri</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="site-header">
    <div class="header-inner">
      <a class="brand" href="index.php">Santosh<span>.</span></a>
      <nav aria-label="Main navigation">
        <ul>
          <li><a class="<?php echo $page === "index.php" ? "active" : ""; ?>" href="index.php">About Me</a></li>
          <li><a class="<?php echo $page === "projects.php" ? "active" : ""; ?>" href="projects.php">Projects</a></li>
          <li><a class="<?php echo $page === "contact.php" ? "active" : ""; ?>" href="contact.php">Contact</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="container">
