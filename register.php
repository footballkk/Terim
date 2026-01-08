<?php
session_start();

// Grab messages if they exist
$successMessage = $_SESSION['register_success'] ?? null;
$errorMessage   = $_SESSION['register_error'] ?? null;

// Clear messages so they only show once
$_SESSION['register_success'] = null;
$_SESSION['register_error'] = null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registration Form</title>
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600&display=swap" rel="stylesheet">
<style>
  /* Reset */
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background: linear-gradient(135deg, #ff7f50, #ffb347);
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
  }

  .register-container {
    background: #fff;
    padding: 2rem 2.5rem;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    width: 100%;
    max-width: 400px;
    text-align: center;
  }

  .register-container h1 {
    margin-bottom: 1.5rem;
    color: #333;
    font-size: 1.75rem;
  }

  form {
    display: flex;
    flex-direction: column;
    gap: 1rem;
  }

  label {
    text-align: left;
    font-weight: 600;
    color: #555;
    margin-bottom: 0.25rem;
  }

  input[type="text"],
  input[type="email"],
  input[type="password"] {
    width: 100%;
    padding: 0.75rem 1rem;
    border-radius: 8px;
    border: 1px solid #ccc;
    outline: none;
    transition: all 0.3s ease;
  }

  input[type="text"]:focus,
  input[type="email"]:focus,
  input[type="password"]:focus {
    border-color: #ff7f50;
    box-shadow: 0 0 8px rgba(255, 127, 80, 0.2);
  }

  input[type="submit"] {
    padding: 0.75rem 1rem;
    border: none;
    border-radius: 8px;
    background-color: #ff7f50;
    color: #fff;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
  }

  input[type="submit"]:hover {
    background-color: #e36b3d;
  }

  .login-link {
    margin-top: 0.75rem;
    font-size: 0.9rem;
    color: #555;
  }

  .login-link a {
    color: #ff7f50;
    text-decoration: none;
    font-weight: 600;
  }

  .login-link a:hover {
    text-decoration: underline;
  }

  /* Responsive */
  @media (max-width: 500px) {
    .register-container {
      padding: 1.5rem 1.5rem;
    }
    h1 {
      font-size: 1.5rem;
    }
  }
</style>
</head>
<body>

<div class="register-container">
  <h1>Register an Account</h1>
  <?php if ($successMessage): ?>
    <div style="background: #d4edda; color: #155724; padding: 0.75rem; border-radius: 8px; margin-bottom: 1rem;">
        <?php echo $successMessage; ?>
    </div>
<?php endif; ?>
<?php if ($errorMessage): ?>
    <div style="background: #f8d7da; color: #721c24; padding: 0.75rem; border-radius: 8px; margin-bottom: 1rem;">
        <?php echo $errorMessage; ?>
    </div>
<?php endif; ?>
  <form action="register_process.php" method="post">
    <div>
      <label for="name">Name</label>
      <input type="text" name="name" id="name" placeholder="Enter your name" required>
    </div>

    <div>
      <label for="email">Email</label>
      <input type="email" name="email" id="email" placeholder="Enter your email" required>
    </div>

    <div>
      <label for="password">Password</label>
      <input type="password" name="password" id="password" placeholder="Enter your password" required>
    </div>

    <input type="submit" value="Register">
  </form>

  <p class="login-link">Already have an account? <a href="login.html">Login</a></p>
</div>

</body>
</html>
