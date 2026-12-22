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
        header("Location: admin.php?error=Invalid email address or password.&email=" . urlencode($email));
        exit();
    } else {
        $stmt = $conn->prepare("SELECT id, email, password FROM admins WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row["password"])) {
                $_SESSION["admin_id"] = $row["id"];
                $_SESSION["admin_email"] = $row["email"];
                header("Location: admin_dashboard.php");
                exit();
            } else {
                header("Location: admin.php?error=Invalid email address or password.&email=" . urlencode($email));
                exit();
            }
        } else {
            header("Location: admin.php?error=Invalid email address or password.&email=" . urlencode($email));
            exit();
        }
    }
}
$conn->close();
?>
