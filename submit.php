<?php
include 'connection.php';
$error = ''; $success = '';

if (isset($_POST['submit'])) {
    $fname    = trim($_POST['fname']);
    $lname    = trim($_POST['lname']);
    $email    = trim($_POST['email']);
    $username = trim($_POST['username']);
    $message  = trim($_POST['message']);

    session_start();
    $user_id = $_SESSION['user_id'] ?? 0;

    if (empty($fname)||empty($lname)||empty($email)||empty($message)) {
        $error = "Please fill in all required fields.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO messages (fname,lname,email,username,message,user_id) VALUES (?,?,?,?,?,?)"
        );
        $stmt->bind_param("sssssi",$fname,$lname,$email,$username,$message,$user_id);
        $success = $stmt->execute() ? "Message sent successfully!" : "Error: ".$conn->error;
        $stmt->close();
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact — CrudApp</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="wrapper">

<nav class="navbar">
  <div class="navbar-inner">
    <a href="dashboard.php" class="navbar-brand">
      <span class="brand-dot"></span>Crud<span>App</span>
    </a>
    <ul class="nav-links">
      <li><a href="dashboard.php">Users</a></li>
      <li><a href="messages.php">Messages</a></li>
      <li><a href="contact.html" class="active">Contact</a></li>
    </ul>
    <div class="nav-user">
      <a href="logout.php" class="btn btn-ghost-white btn-sm">Sign Out</a>
    </div>
  </div>
</nav>

<main style="padding:0 28px 40px;max-width:680px;margin:0 auto;flex:1;">

  <div class="page-header">
    <h1>Contact Us</h1>
    <p>Send a message — it will be stored in the database</p>
  </div>

  <?php if ($success): ?>
    <div class="alert alert-success animate-in">✓ <?= htmlspecialchars($success) ?></div>
    <div class="flex gap-3 animate-in animate-delay-1">
      <a href="contact.html" class="btn btn-secondary">Send Another</a>
      <a href="messages.php" class="btn btn-primary">View Messages →</a>
    </div>
  <?php else: ?>

    <?php if ($error): ?>
      <div class="alert alert-danger">⚠ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card animate-in">
      <div class="card-title">New Message</div>
      <form action="submit.php" method="POST" novalidate>

        <div class="form-row">
          <div class="form-group">
            <label>First Name</label>
            <input type="text" name="fname" class="form-control"
                   placeholder="John" value="<?= htmlspecialchars($_POST['fname']??'') ?>" required>
          </div>
          <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="lname" class="form-control"
                   placeholder="Doe" value="<?= htmlspecialchars($_POST['lname']??'') ?>" required>
          </div>
        </div>

        <div class="form-group">
          <label>Email Address</label>
          <input type="email" name="email" class="form-control"
                 placeholder="you@example.com" value="<?= htmlspecialchars($_POST['email']??'') ?>" required>
        </div>

        <div class="form-group">
          <label>Username <span style="color:var(--muted);font-weight:500;text-transform:none;">(optional)</span></label>
          <input type="text" name="username" class="form-control"
                 placeholder="@handle" value="<?= htmlspecialchars($_POST['username']??'') ?>">
        </div>

        <div class="form-group">
          <label>Your Message</label>
          <textarea name="message" class="form-control"
                    placeholder="Write your message here…" required><?= htmlspecialchars($_POST['message']??'') ?></textarea>
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Send Message →</button>

      </form>
    </div>

  <?php endif; ?>

</main>

<footer>&copy; <?= date('Y') ?> <span>CrudApp</span> &nbsp;·&nbsp; Built with PHP &amp; MySQL</footer>
</body>
</html>