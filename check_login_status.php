<?php
session_start();

// Check if the student_id session variable is set
if (isset($_SESSION['student_id'])) {
    $response = ['logged_in' => true];
} else {
    $response = ['logged_in' => false];
}

// Return the response as JSON
header('Content-Type: application/json');
echo json_encode($response);
?>