<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Registration Form | Polling System</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="/css/style.css">
</head>

<body>

  <div class="register-container">
    <h2>Create Account</h2>
    <form id="registerForm" method="POST" action="/registered">
      @csrf
      <div class="form-group">
        <input type="text" id="name" placeholder="Name" name="name">
        <div class="error" id="nameError"></div>
      </div>

      <div class="form-group">
        <input type="text" id="username" placeholder="Username" name="username">
        <div class="error" id="usernameError"></div>
      </div>

      <div class="form-group">
        <input type="email" id="email" placeholder="Email" name="email">
        <div class="error" id="emailError"></div>
      </div>

      <div class="form-group">
        <input type="password" id="password" placeholder="Password" name="password">
        <i class="fa-solid fa-eye toggle-password" id="togglePassword"></i>
        <div class="error" id="passwordError"></div>
      </div>

      <div class="form-group">
        <input type="password" id="confirmPassword" placeholder="Confirm password" name="password_confirmation">
        <i class="fa-solid fa-eye toggle-password" id="toggleConfirmPassword"></i>
        <div class="error" id="confirmPasswordError"></div>
      </div>

      <button type="submit" class="btn">Register</button>

      <div class="footer-text">
        Already have an account? <a href="/">Login</a>
      </div>
    </form>
  </div>

  <script src="/js/script.js"></script>
</body>

</html>