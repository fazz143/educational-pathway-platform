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

// Process login form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if (empty($email) || empty($password)) {
        $_SESSION['login_error'] = "Email and password are required!";
        header("Location: " . $_SERVER['HTTP_REFERER']); // Redirect back to the page where the form was submitted
        exit();
    } else {
        $stmt = $conn->prepare("SELECT id, email, password FROM students WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row["password"])) {
                $_SESSION["student_id"] = $row["id"];
                $_SESSION["student_email"] = $row["email"];
                header("Location: student_dashboard.php"); // Redirect to dashboard on success
                exit();
            } else {
                $_SESSION['login_error'] = "Incorrect password!";
                header("Location: " . $_SERVER['HTTP_REFERER']); // Redirect back
                exit();
            }
        } else {
            $_SESSION['login_error'] = "Email not found!";
            header("Location: " . $_SERVER['HTTP_REFERER']); // Redirect back
            exit();
        }
        $stmt->close();
    }
}

$conn->close();
?>