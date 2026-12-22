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

// Handle login form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    handleLogin($conn);
} else {
    // If not post, or not login, display the form
    $login_error = isset($_GET['login_error']) ? htmlspecialchars($_GET['login_error']) : '';
    displayLoginForm($login_error);
}

$conn->close();
exit;


function handleLogin($conn) {
    $email = sanitize_input($_POST["email"]);
    $password = sanitize_input($_POST["password"]);

    if (empty($email) || empty($password)) {
        header("Location: student_login.php?login_error=Email and password are required.&login_email=" . urlencode($email));
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: student_login.php?login_error=Invalid email format.&login_email=" . urlencode($email));
        exit();
    }

    $stmt = $conn->prepare("SELECT id, name, email, password FROM students WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($id, $name, $email, $hashedPassword);
        $stmt->fetch();

        if (password_verify($password, $hashedPassword)) {
            // Password is correct, create session
            $_SESSION['student_id'] = $id;
            $_SESSION['student_name'] = $name;
            $_SESSION['student_email'] = $email;
            header("Location: student_dashboard.php"); // Redirect to the main page
            exit();
        } else {
            header("Location: student_login.php?login_error=Invalid password.&login_email=" . urlencode($email));
            exit();
        }
    } else {
        header("Location: student_login.php?login_error=Email not found.&login_email=" . urlencode($email));
        exit();
    }
    $stmt->close();
}

function displayLoginForm($login_error = '') {
    $previousEmailLogin = isset($_GET['login_email']) ? htmlspecialchars($_GET['login_email']) : '';
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Student Login</title>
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
                border-color: #9e00c6;
                outline: 0;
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
            <a href="#" class="close-button">&times;</a>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const closeButton = document.querySelector('.close-button');

    if (closeButton) {
      closeButton.addEventListener('click', function(event) {
        event.preventDefault(); // Prevent the default link behavior
        window.history.back(); // Go back to the previous page in history
      });
    }
  });
</script>
            <div class="logo-container">
                <img src="images/Untitled-1-Recovered.png" alt="Edu Pathway Logo">
            </div>
            <h2 id="modal-header">Login</h2>
            <div id="login-form">
                <form method="post" action="student_login.php">
                    <?php
                    if (isset($_GET['login_error'])) {
                        echo '<div class="error-message" style="display: block;">' . htmlspecialchars($_GET['login_error']) . '</div>';
                    } else {
                        echo '<div class="error-message" style="display: none;"></div>';
                    }
                    ?>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Email" value="<?php echo $previousEmailLogin; ?>" required>
                    </div>
                    <div class="form-group">
                        <div class="password-toggle">
                            <input type="password" name="password" placeholder="Password" id="login-password"  required>
                            <i class="fa fa-eye" id="toggleLoginPassword"></i>
                        </div>
                    </div>
                    <button type="submit" name="login">Login</button>
                    <div class="form-switch">
                        Don't have an account? <a href="student_signup.php" id="signup-switch">Sign up</a>
                    </div>
                </form>
            </div>
        </div>
        <script>
            const loginPasswordInput = document.getElementById('login-password');
            const toggleLoginPasswordIcon = document.getElementById('toggleLoginPassword');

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

            setupPasswordToggle(toggleLoginPasswordIcon, loginPasswordInput);
        </script>
    </body>
    </html>
    <?php
}
?>