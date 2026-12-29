<?php
$errors = [];
$name = "";
$email = "";
$message = "";
$sent = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if ($name === "") {
        $errors[] = "Name is required.";
    }
    if ($email === "") {
        $errors[] = "Email is required.";
    }
    if ($message === "") {
        $errors[] = "Message is required.";
    }

    if (count($errors) === 0) {
        $sent = true;
    }
}

require "includes/header.php";
?>

<div class="page-main contact-main">
  <section class="content-section">
    <p class="eyebrow">GET IN TOUCH</p>
    <h1>Contact Me</h1>
    <p class="lead">Have a question, an idea or an opportunity to collaborate? Send a message using the form below.</p>
  </section>

  <?php foreach ($errors as $error) { ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
  <?php } ?>

  <?php if ($sent) { ?>
    <div class="success">
      <h2>Thank you, <?php echo htmlspecialchars($name); ?>!</h2>
      <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
      <p><strong>Message:</strong> <?php echo nl2br(htmlspecialchars($message)); ?></p>
    </div>
  <?php } ?>

  <section class="form-card">
    <form action="contact.php" method="post">
      <div class="form-field">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" autocomplete="name" value="<?php echo htmlspecialchars($name); ?>">
      </div>

      <div class="form-field">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" autocomplete="email" value="<?php echo htmlspecialchars($email); ?>">
      </div>

      <div class="form-field">
        <label for="message">Message</label>
        <textarea id="message" name="message" rows="6"><?php echo htmlspecialchars($message); ?></textarea>
      </div>

      <button type="submit">Send Message</button>
    </form>
  </section>
</div>

<?php require "includes/footer.php"; ?>
