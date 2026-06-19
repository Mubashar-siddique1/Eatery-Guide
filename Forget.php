<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Eatery Guide</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="forget.css">
    <link rel="stylesheet" href="animations.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Animated Background -->
    <div class="password-bg">
        <div class="password-bg-circles"></div>
    </div>

    <!-- Main Container -->
    <div class="password-container slide-up">
        <div class="password-header">
            <a href="inde.php" class="logo">Eatery<span>Guide</span></a>
            <h1>Reset Your Password</h1>
            <p>Enter your email and we'll send you a link to reset your password</p>
        </div>

        <form id="passwordForm" class="password-form">
            <div class="form-group">
                <input type="email" id="email" name="email" required>
                <label for="email">Email Address</label>
                <div class="underline"></div>
                <i class="fas fa-envelope input-icon"></i>
            </div>
            
            <button type="submit" class="btn-reset">
                <span>Send Reset Link</span>
                <i class="fas fa-paper-plane"></i>
            </button>
            
            <div class="back-to-login">
                <i class="fas fa-arrow-left"></i>
                <a href="login.html">Back to Login</a>
            </div>
        </form>

        <!-- Success Message (hidden by default) -->
        <div class="success-message">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2>Email Sent!</h2>
            <p>We've sent a password reset link to your email address</p>
            <p class="email-display"></p>
            <div class="success-options">
                <a href="login.html" class="btn-login">Return to Login</a>
                <a href="#" class="btn-resend">Resend Email</a>
            </div>
        </div>
    </div>

    <script src="forget.js"></script>
</body>
</html>