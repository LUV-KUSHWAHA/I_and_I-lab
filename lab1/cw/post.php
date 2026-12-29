<?php 
require "includes/data.php"; 
  
$id = (int) ($_GET["id"] ?? 0);   // the number after ?id= 
  
$found = null; 
foreach ($posts as $p) { 
    if ($p["id"] == $id) { 
              $found = $p; 
    } 
} 
  
require "includes/header.php"; 
?> 
<section class="posts"> 
  <?php if ($found == null) { ?> 
    <p class="error">Post not found.</p> 
  <?php } else { ?> 
    <article class="post"> 
      <h2><?php echo $found["title"]; ?></h2> 
      <!-- show author, date and body in the same way --> 
      <p><a href="index.php">&larr; Back to all posts</a></p> 
    </article> 
  <?php } ?> 
</section> 
<?php require "includes/footer.php"; ?> 