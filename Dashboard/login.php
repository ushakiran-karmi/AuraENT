<?php
session_start();

// Simple PHP authentication
$error_message = '';
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Simple validation (replace with your actual authentication logic)
    if ($username === 'admin' && $password === 'password') {
        $_SESSION['username'] = $username;
        header('Location: dashboard.php');
        exit();
    } else {
        $error_message = 'Invalid username or password. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AURAENT - Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Lato 500', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 450px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .login-card {
            padding: 30px;
            text-align: center;
        }

        .logo {
            margin-bottom: 0px;
        }

       

        .logo-img {
            width: 300px;
            height: 150px;
            object-fit: contain;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #1e1e2c;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 14px;
            padding-right: 45px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: #4361ee;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 42px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
        }

        .btn {
            padding: 14px 20px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            width: 100%;
        }

        .btn-primary {
            background: #4361ee;
            color: white;
        }

        .btn-primary:hover {
            background: #3f37c9;
        }

        .login-footer {
            margin-top: 20px;
            font-size: 14px;
            color: #6c757d;
        }

        .login-footer a {
            color: #4361ee;
            text-decoration: none;
            transition: color 0.3s;
        }

        .login-footer a:hover {
            text-decoration: underline;
            color: #3f37c9;
        }

        .error-message {
            color: #dc3545;
            margin-top: 10px;
            font-size: 14px;
            padding: 10px;
            border-radius: 5px;
            background-color: #f8d7da;
            display: <?php echo $error_message ? 'block' : 'none'; ?>;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="logo">
                <h1>
                    <!-- Replace with your actual image path -->
                    <img src="images/logo2.jpg" alt=" Logo" class="logo-img">
                </h1>
            </div>
            <form id="login-form" method="POST" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" placeholder="Enter your username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
                    <i class="fas fa-eye-slash password-toggle" id="password-toggle"></i>
                </div>
                <button type="submit" name="login" class="btn btn-primary">Login</button>
                <?php if ($error_message): ?>
                <div class="error-message" id="error-message">
                    <?php echo $error_message; ?>
                </div>
                <?php endif; ?>
            </form>
           
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const loginForm = document.getElementById('login-form');
            const passwordInput = document.getElementById('password');
            const passwordToggle = document.getElementById('password-toggle');
            
            // Password visibility toggle
            passwordToggle.addEventListener('click', function() {
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    passwordToggle.classList.remove('fa-eye-slash');
                    passwordToggle.classList.add('fa-eye');
                } else {
                    passwordInput.type = 'password';
                    passwordToggle.classList.remove('fa-eye');
                    passwordToggle.classList.add('fa-eye-slash');
                }
            });
            
            // Handle login form submission
            loginForm.addEventListener('submit', function(e) {
                const username = document.getElementById('username').value;
                const password = document.getElementById('password').value;
                
                // Simple validation
                if (username === '' || password === '') {
                    e.preventDefault();
                    const errorDiv = document.getElementById('error-message') || createErrorMessage();
                    errorDiv.style.display = 'block';
                    errorDiv.textContent = 'Please fill in all fields';
                }
            });
            
            function createErrorMessage() {
                const errorDiv = document.createElement('div');
                errorDiv.className = 'error-message';
                errorDiv.id = 'error-message';
                loginForm.appendChild(errorDiv);
                return errorDiv;
            }
        });
    </script>
</body>
</html>