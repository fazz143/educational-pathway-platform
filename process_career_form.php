<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database credentials
$host = "localhost";
$username = "root";
$password = "";
$database = "aero_launch";

// Connect to the database
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Database connection failed.']);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Set header early
    header('Content-Type: application/json');

    // Retrieve and sanitize form data
    $name = $_POST["name"] ?? '';
    $email = $_POST["email"] ?? '';
    $mobile = $_POST["mobile"] ?? '';
    $time = $_POST["time"] ?? '';
    $domain = $_POST["domain"] ?? '';
    $student_id = $_POST["student_id"] ?? ''; // Retrieve student_id

    // Validate input
    if (empty($student_id)) {
        http_response_code(400);
        echo json_encode(['error' => 'Student ID is missing or empty.']);
        exit();
    }

    if (empty($name) || empty($email) || empty($mobile)) {
        http_response_code(400);
        echo json_encode(['error' => 'Please fill in all required fields.']);
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid email format.']);
        exit();
    }

    // Prepare SQL query using prepared statements
    $stmt = $conn->prepare("INSERT INTO career_guidance (name, email, mobile_number, consultation_time, domain, student_id) 
                            VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt === false) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to prepare SQL statement.']);
        exit();
    }

    // Bind the parameters to the statement
    $stmt->bind_param("sssssi", $name, $email, $mobile, $time, $domain, $student_id);

    // Execute the prepared statement
    if ($stmt->execute()) {
        echo json_encode(['success' => 'Application submitted successfully!']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error executing SQL query: ' . $stmt->error]);
    }

    // Close the statement and connection
    $stmt->close();
    mysqli_close($conn);
} else {
    http_response_code(405);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Invalid request method. Only POST is allowed.']);
}
?>
