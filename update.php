<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$id   = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res  = $stmt->get_result();
if ($res->num_rows === 0) { header("Location: dashboard.php"); exit(); }
$user = $res->fetch_assoc();
$stmt->close();

$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['update'])) {
    $fname  = trim($_POST['firstname']);
    $lname  = trim($_POST['lastname']);
    $email  = trim($_POST['email']);
    $gender = $_POST['gender'];

    if (empty($fname)||empty($lname)||empty($email)) {
        $error = "All fields are required.";
    } else {
        $upd = $conn->prepare("UPDATE users SET fname=?,lname=?,email=?,gender=? WHERE id=?");
        $upd->bind_param("ssssi",$fname,$lname,$email,$gender,$id);
        $upd->execute(); $upd->close(); $conn->close();
        header("Location: dashboard.php?msg=updated"); exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit User — CrudApp</title>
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
      <li><a href="contact.html">Contact</a></li>
    </ul>
    <div class="nav-user">
      <a href="logout.php" class="btn btn-ghost-white btn-sm">Sign Out</a>
    </div>
  </div>
</nav>

<main style="padding:0 28px 40px;max-width:580px;margin:0 auto;flex:1;">

  <div class="page-header">
    <h1>Edit User</h1>
    <p>Updating record for ID <strong style="color:#fff">#<?= $id ?></strong></p>
  </div>

  <?php if ($error): ?>
    <div class="alert alert-danger">⚠ <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <div class="card animate-in">
    <div class="card-title">User Details</div>
    <form action="update.php?id=<?= $id ?>" method="POST">

      <div class="form-row">
        <div class="form-group">
          <label>First Name</label>
          <input type="text" name="firstname" class="form-control"
                 value="<?= htmlspecialchars($user['fname']) ?>" required>
        </div>
        <div class="form-group">
          <label>Last Name</label>
          <input type="text" name="lastname" class="form-control"
                 value="<?= htmlspecialchars($user['lname']) ?>" required>
        </div>
      </div>

      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" class="form-control"
               value="<?= htmlspecialchars($user['email']) ?>" required>
      </div>

      <div class="form-group">
        <label>Gender</label>
        <div class="radio-group">
          <label class="radio-label">
            <input type="radio" name="gender" value="Male"
              <?= $user['gender']==='Male'?'checked':'' ?>> Male
          </label>
          <label class="radio-label">
            <input type="radio" name="gender" value="Female"
              <?= $user['gender']==='Female'?'checked':'' ?>> Female
          </label>
        </div>
      </div>

      <hr class="divider">
      <div class="flex gap-3">
        <button type="submit" name="update" class="btn btn-primary">Save Changes</button>
        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
      </div>

    </form>
  </div>

</main>

<footer>&copy; <?= date('Y') ?> <span>CrudApp</span> &nbsp;·&nbsp; Built with PHP &amp; MySQL</footer>
</body>
</html>