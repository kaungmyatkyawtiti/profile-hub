<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="/css/style.css">
  <style>
    .login-header {
      text-align: center;
    }

    .login-form {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .text-container {
      margin-top: 15px;
      text-align: center;
    }
  </style>
</head>

<body>
  <div class="centered-layout">
    <div class="auth-container">
      <h1 class="login-header">Login</h1>
      <div class="auth-card">
        <?php if (isset($_GET["registered"])) : ?>
          <div class="alert alert-success">
            Account created. Please login
          </div>
        <?php endif ?>

        <?php if (isset($_GET["incorrect"])) : ?>
          <div class="alert alert-error">
            Incorrect Eamil or Password
          </div>
        <?php endif ?>

        <form action="/login" method="post" class="login-form">
          <input
            type="email"
            name="email"
            class="input-field"
            placeholder="Enter your email"
            required>
          <input
            type="password"
            name="password"
            class="input-field"
            placeholder="Enter your password"
            required>

          <button type="submit" class="btn-primary">
            Login
          </button>
        </form>
        <div class="text-container">
          <a
            href="/register" class="auth-text-link">
            Don't have an account?
            <span class="highlight">Register here</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</body>

</html>
