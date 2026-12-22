<?php
// admin_logout.php

session_start();

// Unset all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to the admin login page
header("Location: admin.php"); // Adjust the filename if your login page is named differently
exit();
?>