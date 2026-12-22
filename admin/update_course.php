<?php
// update_course.php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and sanitize the form data
    $course_id = $_POST['course_id'];
    $level = $_POST['level'];
    $study_area = $_POST['study_area'];
    $subject = $_POST['subject'];
    $description = $_POST['description'];
    $duration = $_POST['duration'];
    $license = $_POST['license'];
    $intake = $_POST['intake'];
    $entry_requirements = $_POST['entry_requirements'];
    $apply_now_link = $_POST['apply_now_link'];
    $university_id = $_POST['university_id'];

    // Database Connection
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "aero_launch";

    $conn = new mysqli($servername, $username, $password, $database);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Prepare and execute the SQL UPDATE statement
    $sql = "UPDATE courses SET level=?, study_area=?, subject=?, description=?, duration=?, license=?, intake=?, entry_requirements=?, apply_now_link=?, university_id=? WHERE course_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssssii", $level, $study_area, $subject, $description, $duration, $license, $intake, $entry_requirements, $apply_now_link, $university_id, $course_id);

    if ($stmt->execute()) {
        // Course updated successfully, redirect with a success message
        header("Location: manage_courses.php?success=Course updated successfully.");
        exit();
    } else {
        // Error updating course, redirect with an error message
        header("Location: manage_courses.php?error=Error updating course: " . $stmt->error);
        exit();
    }

    $stmt->close();
    $conn->close();

} else {
    // If the page is accessed directly without a POST request
    header("Location: manage_courses.php");
    exit();
}
?>