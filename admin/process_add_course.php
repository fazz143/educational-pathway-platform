<?php
// process_add_course.php

// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if admin is logged in
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

// Database Connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "aero_launch";

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize messages
$successMessage = "";
$errorMessage = "";

if (isset($_POST['add_course'])) {
    // Sanitize and validate input data. Use the correct field names from the form.
    $universityId = isset($_POST["university_id"]) ? mysqli_real_escape_string($conn, $_POST["university_id"]) : null;
    $level = isset($_POST['level']) ? mysqli_real_escape_string($conn, $_POST['level']) : '';
    $studyArea = isset($_POST['study_area']) ? mysqli_real_escape_string($conn, $_POST['study_area']) : '';
    $subject = isset($_POST['subject']) ? mysqli_real_escape_string($conn, $_POST['subject']) : '';
    $description = isset($_POST['description']) ? mysqli_real_escape_string($conn, $_POST['description']) : '';
    $duration = isset($_POST['duration']) ? mysqli_real_escape_string($conn, $_POST['duration']) : '';
    $license = isset($_POST['license']) ? mysqli_real_escape_string($conn, $_POST['license']) : '';
    $intake = isset($_POST['intake']) ? mysqli_real_escape_string($conn, $_POST['intake']) : '';
    $entryRequirements = isset($_POST['entry_requirements']) ? mysqli_real_escape_string($conn, $_POST['entry_requirements']) : '';
    $applyNowLink = isset($_POST['apply_now_link']) ? mysqli_real_escape_string($conn, $_POST['apply_now_link']) : '';
    $status = 'active'; // Default status

    // Validation for required fields
    if ($universityId !== null && !empty($duration) && !empty($entryRequirements)) {
        // Corrected SQL query to match the table structure
        $sql = "INSERT INTO courses (university_id, level, study_area, subject, description, duration, license, intake, entry_requirements, apply_now_link, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        if ($stmt === false) {
            $errorMessage = "Error preparing statement: " . $conn->error;
            error_log("Error preparing statement: " . $conn->error . " SQL: " . $sql);
            header("Location: add_course.php?error=" . urlencode($errorMessage));
            exit();
        } else {
            // Corrected bind_param to match the table structure
            $stmt->bind_param("sssssssssss", $universityId, $level, $studyArea, $subject, $description, $duration, $license, $intake, $entryRequirements, $applyNowLink, $status);

            if ($stmt->execute()) {
                $successMessage = "Course added successfully!";
                // Redirect back to add_course.php with success message
                header("Location: add_course.php?success=" . urlencode($successMessage));
                exit();
            } else {
                $errorMessage = "Error adding course: " . $stmt->error;
                error_log("Error executing statement: " . $stmt->error);
                header("Location: add_course.php?error=" . urlencode($errorMessage));
                exit();
            }
            $stmt->close();
        }
    } else {
        $errorMessage = "University, Duration, and Entry Requirements are required.";
        error_log("Missing required fields: " . json_encode($_POST));
        header("Location: add_course.php?error=" . urlencode($errorMessage));
        exit();
    }
} else {
    // If the page is accessed without submitting the form
    header("Location: add_course.php");
    exit();
}

$conn->close();
?>
