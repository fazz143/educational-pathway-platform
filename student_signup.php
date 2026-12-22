<?php
session_start();

// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "aero_launch";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to sanitize input data
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Handle signup form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['signup'])) {
    handleSignup($conn);
} else {
    // If not post, display the form
    $signup_error = isset($_GET['signup_error']) ? htmlspecialchars($_GET['signup_error']) : '';
    displaySignupForm($signup_error);
}

$conn->close();
exit;

function handleSignup($conn) {
    $name = sanitize_input($_POST["name"]);
    $email = sanitize_input($_POST["email"]);
    $password = sanitize_input($_POST["password"]);
    $confirm_password = sanitize_input($_POST["confirm_password"]);

    // Basic input validation
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        header("Location: student_signup.php?signup_error=All fields are required.&signup_name=" . urlencode($name) . "&signup_email=" . urlencode($email));
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: student_signup.php?signup_error=Invalid email format.&signup_name=" . urlencode($name) . "&signup_email=" . urlencode($email));
        exit();
    }

    if ($password !== $confirm_password) {
        header("Location: student_signup.php?signup_error=Passwords do not match.&signup_name=" . urlencode($name) . "&signup_email=" . urlencode($email));
        exit();
    }

    // Check if email already exists
    $stmt_check = $conn->prepare("SELECT email FROM students WHERE email = ?");
    $stmt_check->bind_param("s", $email);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
        header("Location: student_signup.php?signup_error=Email already exists.&signup_name=" . urlencode($name) . "&signup_email=" . urlencode($email));
        $stmt_check->close();
        exit();
    }
    $stmt_check->close();

    // Hash the password securely
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert the new user into the database
    $stmt_insert = $conn->prepare("INSERT INTO students (name, email, password) VALUES (?, ?, ?)");
    $stmt_insert->bind_param("sss", $name, $email, $hashedPassword);

    if ($stmt_insert->execute()) {
        // Registration successful, you might want to redirect to login or a success page
        header("Location: student_signup.php?signup_success=1"); // Or redirect to login
        exit();
    } else {
        header("Location: student_signup.php?signup_error=Registration failed. Please try again.&signup_name=" . urlencode($name) . "&signup_email=" . urlencode($email));
        exit();
    }
    $stmt_insert->close();
}

function displaySignupForm($signup_error = '') {
    $previousNameSignup = isset($_GET['signup_name']) ? htmlspecialchars($_GET['signup_name']) : '';
    $previousEmailSignup = isset($_GET['signup_email']) ? htmlspecialchars($_GET['signup_email']) : '';
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Student Signup</title>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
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
            .auth-container {
                background-color: #ffffff;
                padding: 40px;
                border-radius: 10px;
                box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
                width: 400px;
                text-align: center;
                position: relative; /* To position the close button */
            }
            .logo-container {
                margin-bottom: -20px;
            }
            .logo-container img {
                max-width: 300px;
                height: auto;
            }
            h2 {
                color: #343a40;
                margin-bottom: 30px;
                font-size: 1.8rem;
                font-weight: 500;
            }
            .form-group {
                margin-bottom: 25px;
                text-align: left;
            }

            input[type="email"],
            input[type="password"],
            input[type="text"] {
                width: 100%;
                padding: 12px;
                margin: 2px 0;
                display: inline-block;
                border: 1px solid #ddd;
                border-radius: 4px;
                box-sizing: border-box;
                font-size: 16px;
            }
            input[type="email"]:focus,
            input[type="password"]:focus,
            input[type="text"]:focus {
                border-color: #9e00c6;outline: 0;
                box-shadow: 0 0 0 0.2rem rgba(158, 0, 198, 0.25);
            }
            .password-toggle {
                position: relative;
            }
            .password-toggle input[type="password"],
            .password-toggle input[type="text"] {
                width: 100%;
                padding: 12px;
                margin: 2px 0;
                display: inline-block;
                border: 1px solid #ddd;
                border-radius: 4px;
                box-sizing: border-box;
                font-size: 16px;
                padding-right: 35px;
            }
            .password-toggle i {
                position: absolute;
                right: 15px;
                top: 15px;
                cursor: pointer;
                color: #aaa;
                font-size: 16px;
            }
            button[type="submit"] {
                background-color: #9e00c6;
                color: white;
                padding: 14px 20px;
                margin: 8px 0;
                border: none;
                border-radius: 4px;
                cursor: pointer;
                width: 100%;
                font-size: 16px;
            }
            button[type="submit"]:hover {
                background-color: #ffa200;
            }
            .error-message {
                margin-bottom: 20px;
                font-size: 0.9rem;
                color: #dc3545;
                text-align: left;
                padding: 10px;
                background-color: #ffebee;
                border: 1px solid #ef9a9a;
                border-radius: 5px;
            }
            .error-message[style*="display: none;"] {
                padding: 0;
                border: none;
                background-color: transparent;
                margin-bottom: 0;
            }
            .success-message {
                margin-bottom: 20px;
                font-size: 0.9rem;
                color: #155724;
                text-align: center;
                padding: 10px;
                background-color: #d4edda;
                border: 1px solid #c3e6cb;
                border-radius: 5px;
            }
            .form-switch {
                margin-top: 20px;
                text-align: center;
            }
            .form-switch a {
                color: #9e00c6;
                text-decoration: none;
            }
            .form-switch a:hover {
                text-decoration: underline;
            }

            .close-button {
                position: absolute;
                top: 10px;
                right: 15px;
                font-size: 1.5rem;
                color: #aaa;
                text-decoration: none;
                cursor: pointer;
            }
            .close-button:hover {
                color: #666;
            }
        </style>
    </head>
    <body>
        <div class="auth-container">
            <a href="index.php" class="close-button">&times;</a>
            <div class="logo-container">
                <img src="images/Untitled-1-Recovered.png" alt="Edu Pathway Logo">
            </div>
            <h2 id="modal-header">Sign up</h2>
            <div id="signup-form">
                <form method="post" action="student_signup.php">
                    <?php
                    if (isset($_GET['signup_error'])) {
                        echo '<div class="error-message" style="display: block;">' . htmlspecialchars($_GET['signup_error']) . '</div>';
                    } else {
                        echo '<div class="error-message" style="display: none;"></div>';
                    }
                    if (isset($_GET['signup_success'])): ?>
                        <div class="success-message">Registration successful!.</div>
                    <?php endif; ?>
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Name" value="<?php echo $previousNameSignup; ?>" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Email" value="<?php echo $previousEmailSignup; ?>" required>
                    </div>
                    <div class="form-group">
                        <div class="password-toggle">
                            <input type="password" name="password" placeholder="Password" id="create-password" required>
                            <i class="fa fa-eye" id="toggleCreatePassword"></i>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="password-toggle">
                            <input type="password" name="confirm_password" placeholder="Confirm Password" id="confirm-password" required>
                            <i class="fa fa-eye" id="toggleConfirmPassword"></i>
                        </div>
                    </div>
                    <button type="submit" name="signup">Sign up</button>
                    <div class="form-switch">
                        Already have an account? <a href="student_login.php" id="login-switch">Login</a>
                    </div>
                </form>
            </div>

        </div>
        <script>
            const toggleCreatePassword = document.getElementById('toggleCreatePassword');
            const createPasswordInput = document.getElementById('create-password');
            const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
            const confirmPasswordInput = document.getElementById('confirm-password');

            function setupPasswordToggle(toggleElement, inputElement) {
                if (toggleElement && inputElement) {
                    toggleElement.addEventListener('click', function() {
                        const type = inputElement.getAttribute('type') === 'password' ? 'text' : 'password';
                        inputElement.setAttribute('type', type);
                        this.classList.toggle('fa-eye');
                        this.classList.toggle('fa-eye-slash');
                    });
                }
            }

            setupPasswordToggle(toggleCreatePassword, createPasswordInput);
            setupPasswordToggle(toggleConfirmPassword, confirmPasswordInput);
        </script>
    </body>
    </html>
    <?php
}
?>