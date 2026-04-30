<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$logged_user = $_SESSION['user_name'];

if (isset($_GET['delete'])) {
  $del_id = (int) $_GET['delete'];
  $conn->query("DELETE FROM users WHERE id = $del_id");
  header("Location: dashboard.php?msg=deleted");
  exit();
}

$result = $conn->query("SELECT * FROM users ORDER BY id DESC");
$total = $conn->query("SELECT COUNT(*) AS c FROM users")->fetch_assoc()['c'];
$male_count = $conn->query("SELECT COUNT(*) AS c FROM users WHERE gender='Male'")->fetch_assoc()['c'];
$fem_count = $conn->query("SELECT COUNT(*) AS c FROM users WHERE gender='Female'")->fetch_assoc()['c'];

$msg_count = 0;
$chk = $conn->query("SHOW TABLES LIKE 'messages'");
if ($chk && $chk->num_rows > 0)
  $msg_count = $conn->query("SELECT COUNT(*) AS c FROM messages")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — CrudApp</title>
  <link rel="stylesheet" href="style.css">
</head>

<body class="wrapper">

  <nav class="navbar">
    <div class="navbar-inner">
      <a href="dashboard.php" class="navbar-brand">
        <span class="brand-dot"></span>Crud<span>App</span>
      </a>
      <ul class="nav-links">
        <li><a href="dashboard.php" class="active">Users</a></li>
        <li><a href="messages.php">Messages</a></li>
        <li><a href="contact.html">Contact</a></li>
      </ul>
      <div class="nav-user">
        <div class="avatar"><?= strtoupper(substr($logged_user, 0, 1)) ?></div>
        <span class="nav-username"><?= htmlspecialchars($logged_user) ?></span>
        <a href="logout.php" class="btn btn-ghost-white btn-sm">Sign Out</a>
      </div>
    </div>
  </nav>

  <main style="padding:0 28px 40px;max-width:1120px;margin:0 auto;flex:1;">

    <div class="page-header">
      <h1>Dashboard</h1>
      <p>Manage users and monitor activity across your application</p>
    </div>

    <?php if (isset($_GET['msg'])): ?>
      <?php if ($_GET['msg'] === 'deleted'): ?>
        <div class="alert alert-danger animate-in">✓ User removed successfully.</div>
      <?php elseif ($_GET['msg'] === 'updated'): ?>
        <div class="alert alert-success animate-in">✓ User updated successfully.</div>
      <?php endif; ?>
    <?php endif; ?>

    <!-- Stats -->
    <div class="stats-grid">
      <div class="stat-card animate-in">
        <div class="stat-icon cyan">👥</div>
        <div class="stat-info">
          <div class="stat-number"><?= $total ?></div>
          <div class="stat-label">Total Users</div>
        </div>
      </div>
      <div class="stat-card animate-in animate-delay-1">
        <div class="stat-icon blue">♂</div>
        <div class="stat-info">
          <div class="stat-number"><?= $male_count ?></div>
          <div class="stat-label">Male</div>
        </div>
      </div>
      <div class="stat-card animate-in animate-delay-2">
        <div class="stat-icon yellow">♀</div>
        <div class="stat-info">
          <div class="stat-number"><?= $fem_count ?></div>
          <div class="stat-label">Female</div>
        </div>
      </div>
      <div class="stat-card animate-in animate-delay-3">
        <div class="stat-icon green">✉</div>
        <div class="stat-info">
          <div class="stat-number"><?= $msg_count ?></div>
          <div class="stat-label">Messages</div>
        </div>
      </div>
    </div>

    <!-- Table -->
    <div class="animate-in animate-delay-2">
      <div class="action-bar">
        <h2>All Users</h2>
        <a href="signup.html" class="btn btn-cyan btn-sm">+ Add User</a>
      </div>

      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
            
              <th>Full Name</th>
              <th>Email Address</th>
              <th>Gender</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
              <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
               
                  <td>
                    <div class="flex items-center gap-2">
                      <div class="avatar" style="width:28px;height:28px;font-size:.68rem;">
                        <?= strtoupper(substr($row['fname'], 0, 1)) ?>
                      </div>
                      <strong><?= htmlspecialchars($row['fname'] . ' ' . $row['lname']) ?></strong>
                    </div>
                  </td>
                  <td><?= htmlspecialchars($row['email']) ?></td>
                  <td><span
                      class="badge badge-<?= strtolower($row['gender']) ?>"><?= htmlspecialchars($row['gender']) ?></span>
                  </td>
                  <td>
                    <div class="flex gap-2">
                      <a href="update.php?id=<?= $row['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
                      <a href="dashboard.php?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                        onclick="return confirm('Delete this user permanently?')">Delete</a>
                    </div>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="5" class="text-center text-muted" style="padding:40px;">
                  No users found. <a href="signup.html">Add the first one →</a>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </main>
</body>

</html>