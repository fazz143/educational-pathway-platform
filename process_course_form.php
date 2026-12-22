<?php
// Ensure that only JSON is outputted
header('Content-Type: application/json');

// Disable error reporting for production
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);

// Start the session to access student ID
session_start();

// Check if the student is logged in
if (!isset($_SESSION["student_id"])) {
    http_response_code(403); // Forbidden
    echo json_encode(['error' => 'You must be logged in to apply for a course.']);
    exit();
}

// Retrieve the logged-in student's ID
$student_id = $_SESSION["student_id"];

// Database credentials
$host = "localhost";
$username = "root";
$password = "";
$database = "aero_launch";

// Connect to the database
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    http_response_code(500); // Internal Server Error
    echo json_encode(['error' => 'Database connection failed: ' . mysqli_connect_error()]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $courseName = mysqli_real_escape_string($conn, $_POST["courseName"]);
    $universityName = mysqli_real_escape_string($conn, $_POST["universityName"]);
    $fullName = mysqli_real_escape_string($conn, $_POST["fullName"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $country = mysqli_real_escape_string($conn, $_POST["country"]);
    $contactNumber = mysqli_real_escape_string($conn, $_POST["contactNumber"]);
    $gender = isset($_POST["gender"]) ? mysqli_real_escape_string($conn, $_POST["gender"]) : null;
    $remarks = isset($_POST["remarks"]) ? mysqli_real_escape_string($conn, $_POST["remarks"]) : null;
    $cvFileName = null; // Initialize to null

    // Handle file upload for CV
    if (isset($_FILES["uploadCV"]) && $_FILES["uploadCV"]["error"] == 0) {
        $allowed = array("pdf", "doc", "docx");
        $filename = $_FILES["uploadCV"]["name"];
        $fileext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($fileext, $allowed)) {
            $tempname = $_FILES["uploadCV"]["tmp_name"];
            $cvFileName = uniqid() . "." . $fileext;
            $uploadDir = "uploads/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            if (!move_uploaded_file($tempname, $uploadDir . $cvFileName)) {
                http_response_code(500);
                echo json_encode(['error' => 'Failed to upload CV.']);
                mysqli_close($conn);
                exit();
            }
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid file type for CV. Only PDF, DOC, and DOCX are allowed.']);
            mysqli_close($conn);
            exit();
        }
    } elseif (isset($_FILES["uploadCV"]) && $_FILES["uploadCV"]["error"] != 0) {
        // Handle other upload errors
        http_response_code(400);
        echo json_encode(['error' => 'CV upload error: ' . $_FILES["uploadCV"]["error"]]);
        mysqli_close($conn);
        exit();
    }

    // Construct SQL query INCLUDING student_id
    $sql = "INSERT INTO course_applications (course_name, university_name, name, email, country, contact_no, gender, cv_file, remarks, student_id)
            VALUES ('$courseName', '$universityName', '$fullName', '$email', '$country', '$contactNumber', '$gender', '$cvFileName', '$remarks', '$student_id')";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['success' => 'Application submitted successfully!']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Error submitting application: ' . mysqli_error($conn)]);
    }

    mysqli_close($conn);
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Invalid request method. Only POST is allowed.']);
}

?>