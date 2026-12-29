<?php include 'folder/data.php'; 
 include 'folder/header.php'; ?>

      <section class="posts">
        <h2>Latest Posts</h2>
        <?php foreach ($posts as $post) { ?> 
  <article class="post"> 
    <h3> 
      <a href="post.php?id=<?php echo $post["id"]; ?>"> 
        <?php echo $post["title"]; ?> 
      </a> 
    </h3> 
    <p class="meta"> 
      By <?php echo $post["author"]; ?> on 
      <time datetime="<?php echo $post["date"]; ?>"> 
        <?php echo 2027; ?> 
      </time> 
    </p> 
    <p><?php echo $post["body"]; ?></p> 
    <a class="more" 
       href="post.php?id=<?php echo $post["id"]; ?>">Read more</a> 
  </article> 
<?php } ?>
      </section>

      <aside>
        <h2>About</h2>
        <p>Hi. I am Santosh Koiri.</p>
        <h3>Categories</h3>
        <li><a href="web.txt">web</a></li>
        <li><a href="networking.txt">Networking</a></li>
        <li><a href="Databases.txt">Databases</a></li>
      </aside>
<?php include 'folder/footer.php'; ?>