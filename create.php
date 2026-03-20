<?php
include 'connection.php';

if (isset($_POST['submit'])) {

    $first_name = trim($_POST['firstname']);
    $last_name  = trim($_POST['lastname']);
    $email      = trim($_POST['email']);
    $password   = trim($_POST['password']);
    $gender     = $_POST['gender'];

    // Basic validation
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } else {
        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Use prepared statement to prevent SQL injection
        $stmt = $conn->prepare(
            "INSERT INTO users (fname, lname, email, password, gender)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssss", $first_name, $last_name, $email, $hashed_password, $gender);

        if ($stmt->execute()) {
            $success = "Account created successfully!";
        } else {
            $error = "Error: " . $conn->error;
        }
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
  <title>Sign Up — CrudApp</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="auth-page">
  <div class="auth-box animate-in">

    <div class="auth-logo">
      <h1>Crud<span>App</span></h1>
      <p>Create your account to get started</p>
    </div>

    <?php if (!empty($success)): ?>
      <div class="alert alert-success">
        ✓ <?= htmlspecialchars($success) ?>
      </div>
      <div class="text-center mt-2">
        <a href="login.php" class="btn btn-primary">Go to Login</a>
      </div>
    <?php else: ?>

      <?php if (!empty($error)): ?>
        <div class="alert alert-danger">⚠ <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form action="create.php" method="POST" novalidate>

        <div class="form-row">
          <div class="form-group">
            <label for="firstname">First Name</label>
            <input type="text" id="firstname" name="firstname"
                   class="form-control" placeholder="John"
                   value="<?= htmlspecialchars($_POST['firstname'] ?? '') ?>" required>
          </div>
          <div class="form-group">
            <label for="lastname">Last Name</label>
            <input type="text" id="lastname" name="lastname"
                   class="form-control" placeholder="Doe"
                   value="<?= htmlspecialchars($_POST['lastname'] ?? '') ?>" required>
          </div>
        </div>

        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email"
                 class="form-control" placeholder="you@example.com"
                 value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password"
                 class="form-control" placeholder="••••••••" required>
        </div>

        <div class="form-group">
          <label>Gender</label>
          <div class="radio-group">
            <label class="radio-label">
              <input type="radio" name="gender" value="Male"
                <?= (($_POST['gender'] ?? 'Male') === 'Male') ? 'checked' : '' ?>> Male
            </label>
            <label class="radio-label">
              <input type="radio" name="gender" value="Female"
                <?= (($_POST['gender'] ?? '') === 'Female') ? 'checked' : '' ?>> Female
            </label>
          </div>
        </div>

        <button type="submit" name="submit" class="btn btn-primary btn-full mt-2">
          Create Account
        </button>

      </form>

      <div class="auth-footer">
        Already have an account? <a href="login.php">Sign in</a>
      </div>

    <?php endif; ?>

  </div>
</div>

</body>
</html>