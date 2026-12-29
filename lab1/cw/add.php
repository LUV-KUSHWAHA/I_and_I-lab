<?php include 'folder/header.php'; ?>
      <section class="posts">
        <h2>Add New Post</h2>
        <form method="post" action="add.php">
          <fieldset>
            <legend>Post details</legend>
            <label for="title">Title</label>
            <input type="text" id="title" name="title" required />
            <label for="author">Author</label>
            <input type="text" id="author" name="author" required />
            <label for="body">Body</label>
            <textarea id="body" name="body" rows="6" required></textarea>
            <button type="submit">Publish</button>
          </fieldset>
        </form>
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
