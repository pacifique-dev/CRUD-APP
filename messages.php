<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$logged_user = $_SESSION['user_name'];

if (isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    $conn->query("DELETE FROM messages WHERE id = $del_id");
    header("Location: messages.php?msg=deleted"); exit();
}

$result = $conn->query("SELECT * FROM messages ORDER BY created_at DESC");
$total  = $result ? $result->num_rows : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Messages — CrudApp</title>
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
      <li><a href="messages.php" class="active">Messages</a></li>
      <li><a href="contact.html">Contact</a></li>
    </ul>
    <div class="nav-user">
      <div class="avatar"><?= strtoupper(substr($logged_user,0,1)) ?></div>
      <span class="nav-username"><?= htmlspecialchars($logged_user) ?></span>
      <a href="logout.php" class="btn btn-ghost-white btn-sm">Sign Out</a>
    </div>
  </div>
</nav>

<main style="padding:0 28px 40px;max-width:1120px;margin:0 auto;flex:1;">

  <?php if (isset($_GET['msg']) && $_GET['msg']==='deleted'): ?>
    <div class="alert alert-danger animate-in" style="margin-top:24px;">✓ Message deleted.</div>
  <?php endif; ?>

  <div class="page-header">
    <h1>Messages</h1>
    <p><?= $total ?> message<?= $total!==1?'s':'' ?> received</p>
  </div>

  <div class="action-bar animate-in">
    <h2>All Messages</h2>
    <a href="contact.html" class="btn btn-cyan btn-sm">+ New Message</a>
  </div>

  <div class="table-wrapper animate-in animate-delay-1">
    <table>
      <thead>
        <tr>
          <th>#</th><th>Name</th><th>Email</th><th>Username</th><th>Message</th><th>Date</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td style="color:var(--muted);font-size:.8rem;"><?= $row['id'] ?></td>
            <td><strong><?= htmlspecialchars($row['fname'].' '.$row['lname']) ?></strong></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= $row['username'] ? htmlspecialchars($row['username']) : '<span style="color:var(--muted)">—</span>' ?></td>
            <td style="max-width:240px;">
              <span style="display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                <?= htmlspecialchars($row['message']) ?>
              </span>
            </td>
            <td style="white-space:nowrap;font-size:.82rem;">
              <?= date('M d, Y', strtotime($row['created_at'])) ?>
            </td>
            <td>
              <a href="messages.php?delete=<?= $row['id'] ?>"
                 class="btn btn-danger btn-sm"
                 onclick="return confirm('Delete this message?')">Delete</a>
            </td>
          </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="7" class="text-center text-muted" style="padding:40px;">
              No messages yet. <a href="contact.html">Send the first one →</a>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

</main>

<footer>&copy; <?= date('Y') ?> <span>CrudApp</span> &nbsp;·&nbsp; Built with PHP &amp; MySQL</footer>
</body>
</html>