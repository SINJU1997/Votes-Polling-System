<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Polling System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="/css/style.css">
    
</head>

<body>
    <div class="login-container">
        @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
        @endif

        <h2>Login</h2>

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                <p class="err">{{ $error }}</p>
                @endforeach
            </ul>
        </div>
        @endif

        <form id="loginForm" method="post" action="/login">
            @csrf
            <div class="form-group">
                <input type="text" id="email" placeholder="Email or Username" name="emailOrUsername">
                <div class="error" id="emailError"></div>
            </div>

            <div class="form-group">
                <input type="password" id="password" placeholder="Password" name="password">
                <i class="fa-solid fa-eye toggle-password" id="togglePassword"></i>
                <div class="error" id="passwordError"></div>
            </div>

            <button type="submit" class="btn">Login</button>

            <div class="footer-text">
                Don’t have an account? <a href="/register">Register</a>
            </div>
        </form>
    </div>

    <script src="/js/script.js"></script>
</body>

</html>