<?php require_once 'core/dbConfig.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Library Admin</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="split-container">
        <div class="left-panel">
            <div class="background-image"></div>
        </div>
        
        <div class="right-panel">
            <div class="form-wrapper">
                <form action="core/handleForms.php" method="POST">
                    <h1>Create Account</h1>
                    <p class="subtitle">Register your admin details.</p>
                    
                    <p>
                        <label>Username</label>
                        <input type="text" name="username" required placeholder="Enter desired username">
                    </p>
                    <p>
                        <label>Password</label>
                        <input type="password" name="password" required placeholder="8 characters or more">
                    </p>
                    
                    <input type="submit" name="registerUserBtn" value="Sign Up">
                    
                    <p class="account-prompt">
                        Already have an account? <a href="login.php">Login here</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</body>
</html>