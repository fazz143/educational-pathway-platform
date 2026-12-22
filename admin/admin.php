<!DOCTYPE html>
<head>
    <title>Admin Login - Edu Pathway</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .admin-login-container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            width: 400px;
            text-align: center;
        }
        .logo-container {
            margin-bottom: -20px;
        }
        .logo-container img {
            max-width: 300px; /* Adjust size as needed */
            height: auto;
        }
        h3 {
            color: #343a40;
            margin-bottom: 30px;
            font-size: 1.8rem;
            font-weight: 500;
        }
        .form-group {
            margin-bottom: 25px;
            text-align: left;
        }
        label {
            display: block;
            margin-bottom: 10px;
            color: #495057;
            font-size: 1rem;
            font-weight: bold;
        }
        input[type="email"],
        input[type="password"],
        input[type="text"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ced4da;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 1rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
        input[type="email"]:focus,
        input[type="password"]:focus,
        input[type="text"]:focus {
            border-color: #9e00c6; /* Purple focus outline for all text inputs */
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(158, 0, 198, 0.25); /* Purple shadow */
        }
        .password-toggle {
            position: relative;
            display: flex;
            align-items: center;
        }
        .password-toggle input[type="password"],
        .password-toggle input[type="text"] {
            padding-right: 35px; /* Add padding to the right to make space for the icon */
            border-radius: 6px;
            border-right: 1px solid #ced4da; /* Ensure the right border is present on the input */
        }
        .password-toggle i {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
        }
        button[type="submit"] {
            background-color: #9e00c6; /* Purple color */
            color: white;
            padding: 14px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
            font-size: 1.1rem;
            transition: background-color 0.15s ease-in-out;
        }
        button[type="submit"]:hover {
            background-color: #7b0099; /* Darker purple */
        }
        .error-message {
            margin-bottom: 20px; /* Add some space below the error */
            font-size: 0.9rem;
            color: #dc3545;
            text-align: left; /* Align error text to the left */
            padding: 10px; /* Add some padding for better visual appearance */
            background-color: #ffebee; /* Light red background */
            border: 1px solid #ef9a9a; /* Light red border */
            border-radius: 5px; /* Add some rounded corners */
        }
        .error-message[style*="display: none;"] { /* Style for when error is hidden */
            padding: 0;
            border: none;
            background-color: transparent;
            margin-bottom: 0;
        }
        p {
            margin-top: 25px;
            font-size: 0.9rem;
            color: #6c757d;
            text-align: center;
        }
        p a {
            color: #ff8400;
            text-decoration: none;
            font-weight: 500;
        }
        p a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="admin-login-container">
        <div class="logo-container">
            <img src="../images/Untitled-1-Recovered.png" alt="Edu Pathway Logo">
        </div>
        <h3>Admin Login</h3>
        <form id="admin-login-form" action="admin_login.php" method="POST">
            <?php
            if (isset($_GET['error'])) {
                echo '<div id="login-message" class="error-message" style="display: block;">' . htmlspecialchars($_GET['error']) . '</div>';
            } else {
                echo '<div id="login-message" class="error-message" style="display: none;"></div>';
            }

            // Store previously entered values
            $previousEmail = isset($_GET['email']) ? htmlspecialchars($_GET['email']) : '';
            $previousPassword = isset($_GET['password']) ? htmlspecialchars($_GET['password']) : '';
            ?>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" value="<?php echo $previousEmail; ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-toggle">
                    <input type="password" id="password" name="password" placeholder="Enter your password" value="<?php echo $previousPassword; ?>" required>
                    <i class="fa fa-eye" id="togglePassword"></i>
                </div>
            </div>
            <button type="submit">Admin Login</button>
        </form>
        <p><a href="../home.html">Back to Home</a></p>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function setupPasswordToggle(toggleElementId, inputElementId) {
                const toggleElement = document.getElementById(toggleElementId);
                const inputElement = document.getElementById(inputElementId);
                if (toggleElement && inputElement) {
                    toggleElement.addEventListener('click', function() {
                        const type = inputElement.getAttribute('type') === 'password' ? 'text' : 'password';
                        inputElement.setAttribute('type', type);
                        this.classList.toggle('fa-eye');
                        this.classList.toggle('fa-eye-slash');
                    });
                }
            }
            setupPasswordToggle('togglePassword', 'password');
        });
    </script>
</body>
</html>