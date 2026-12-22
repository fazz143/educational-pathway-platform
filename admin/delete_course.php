<?php
// delete_course.php

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['course_id']) && is_numeric($_POST['course_id'])) {
    $course_id = $_POST['course_id'];

    // Database Connection (same as manage_courses.php)
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "aero_launch";

    $conn = new mysqli($servername, $username, $password, $database);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Prepare and execute the SQL DELETE statement
    $sql = "DELETE FROM courses WHERE course_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $course_id);

    if ($stmt->execute()) {
        // Course deleted successfully, redirect with a success message
        header("Location: manage_courses.php?success=Course deleted successfully.");
        exit();
    } else {
        // Error deleting course, redirect with an error message
        header("Location: manage_courses.php?error=Error deleting course: " . $stmt->error);
        exit();
    }

    $stmt->close();
    $conn->close();

} else {
    // Invalid request or course_id, redirect with an error message
    header("Location: manage_courses.php?error=Invalid delete request.");
    exit();
}
?>