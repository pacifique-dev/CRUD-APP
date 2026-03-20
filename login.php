<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In — CrudApp</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="auth-page">
  <div class="auth-box">

    <h1 class="auth-box-title">Login</h1>

    <?php if (!empty($_GET['error'])): ?>
      <div class="alert alert-danger">⚠ Invalid email or password.</div>
    <?php endif; ?>

    <?php if (!empty($_GET['logout'])): ?>
      <div class="alert alert-success">✓ You've been signed out.</div>
    <?php endif; ?>

    <form action="authenticate.php" method="POST" novalidate>

      <div class="form-group">
        <label for="username">Email</label>
        <input type="text" id="username" name="username"
               class="form-control" placeholder="steve@gmail.com"
               required autofocus autocomplete="email">
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password"
               class="form-control" placeholder="••••••••••••••••"
               required autocomplete="current-password">
      </div>

      <div style="margin-top: 8px;">
        <button type="submit" name="submit" class="btn btn-primary btn-full">
          LOGIN
        </button>
      </div>

    </form>

    <div class="auth-footer">
      Don't have an account? <a href="signup.html">Create one</a>
    </div>

  </div>
</div>

</body>
</html>