<?php
session_start();

// Database connection (Keep your connection details)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "aero_launch";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if (empty($email) || empty($password)) {
        header("Location: admin.php?error=Invalid email address or password.&email=" . urlencode($email) . "&password=" . urlencode($password));
        exit();
    } else {
        $sql = "SELECT id, email, password FROM admins WHERE email='$email' LIMIT 1";
        $result = $conn->query($sql);

        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            if ($password === $row["password"]) {
                $_SESSION["admin_id"] = $row["id"];
                $_SESSION["admin_email"] = $row["email"];
                header("Location: admin_dashboard.php");
                exit();
            } else {
                header("Location: admin.php?error=Invalid email address or password.&email=" . urlencode($email) . "&password=" . urlencode($password));
                exit();
            }
        } else {
            header("Location: admin.php?error=Invalid email address or password.&email=" . urlencode($email) . "&password=" . urlencode($password));
            exit();
        }
    }
}
$conn->close();
?>