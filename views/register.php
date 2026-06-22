<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link rel="stylesheet" href="/css/style.css">
  <style>
    .register-header {
      text-align: center;
    }

    .register-form {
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
      <h1 class="register-header">Register</h1>
      <div class="auth-card">
        <?php if (isset($_GET["error"])) : ?>
          <div class="alert alert-error">
            Something went wrong
          </div>
        <?php endif ?>

        <div id="password-error" class="alert alert-error" style="display: none;">
          Passwords do not match!
        </div>

        <form action="/register" method="post" class="register-form">
          <input
            type="text"
            name="username"
            class="input-field"
            placeholder="Enter your username"
            required>
          <input
            type="email"
            name="email"
            class="input-field"
            placeholder="Enter your email"
            required>
          <input
            type="number"
            name="phone"
            class="input-field"
            placeholder="Enter your phone"
            required>
          <input
            type="text"
            name="address"
            class="input-field"
            placeholder="Enter your address"
            required>
          <input
            name="password"
            type="password"
            class="input-field"
            placeholder="Enter your password"
            required>
          <input
            type="password"
            name="confirm-password"
            class="input-field"
            placeholder="Confirm your password"
            required>
          <button type="submit" class="btn-primary">
            Register
          </button>
        </form>
        <div class="text-container">
          <a
            href="/login" class="auth-text-link">
            Already have an account?
            <span class="highlight">Login here</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</body>
<script src="/js/register.js"></script>

</html>
