<?php
// add_course.php

// Start session (if not already started)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if admin is logged in (adjust as per your authentication)
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php"); // Redirect to login page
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

// Fetch universities for the dropdown
$sql = "SELECT university_id, name FROM university";
$result = $conn->query($sql);

if ($result === false) {
    die("Error fetching universities: " . $conn->error);
}

$universities = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $universities[] = $row;
    }
}

// Close the connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width-device-width, initial-scale=1.0">
    <title>Add Course</title>
    <style>
        /* White, Grey, Black and Purple Theme */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 20px;
            background-color: #f0f0f0;
            color: #212121;
        }
        form {
            max-width: 700px;
            margin: 0 auto;
            padding: 30px;
            border-radius: 15px;
            background-color: #ffffff;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            border: 1px solid #e0e0e0;
        }
        h2 {
            color: #9c27b0;
            text-align: center;
            margin-bottom: 30px;
            font-weight: 600;
            letter-spacing: 1px;
        }
        label {
            display: block;
            margin-top: 18px;
            color: #555555;
            font-weight: 500;
            font-size: 1rem;
            transition: color 0.3s ease;
        }
        label:hover {
            color: #7e57c2;
        }
        input[type="text"],
        textarea,
        select {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #d1d1d1;
            border-radius: 6px;
            box-sizing: border-box;
            transition: border-color 0.3s ease;
            font-size: 0.95rem;
            background-color: #f8f8f8;
            color: #212121;
        }
        input[type="text"]:focus,
        textarea:focus,
        select:focus {
            border-color: #9c27b0;
            outline: none;
            box-shadow: 0 0 5px rgba(156, 39, 176, 0.2);
        }
        textarea {
            resize: vertical;
            min-height: 120px;
        }
        select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath fill='%235e35b1' d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 20px;
            padding-right: 30px;
        }
        select:focus {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath fill='%239c27b0' d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
        }
        button[type="submit"] {
            background-color: #9c27b0;
            color: white;
            padding: 12px 25px;
            margin-top: 30px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
            font-size: 1.1rem;
            font-weight: 500;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }
        button[type="submit"]:hover {
            background-color: #7b1fa2;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.35);
        }
        button[type="submit"]:active {
            transform: translateY(0);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
        }
        .error-message {
            color: #e64a43;
            margin-top: 15px;
            padding: 12px;
            border: 1px solid #fbe9e7;
            border-radius: 6px;
            background-color: #ffebee;
            font-size: 0.95rem;
            text-align: center;
        }
        .success-message {
            color: #4caf50;
            margin-top: 15px;
            padding: 12px;
            border: 1px solid #e0f2e1;
            border-radius: 6px;
            background-color: #f0f4c3;
            font-size: 0.95rem;
            text-align: center;
        }
      
    </style>
</head>
<body>
    <h2>Add New Course</h2>

    <?php
    // Display error message if set
    if (isset($_GET['error'])) {
        echo '<div class="error-message">' . htmlspecialchars($_GET['error']) . '</div>';
    }
    ?>

    <?php
    // Display success message if set.
    if (isset($_GET['success'])) {
        echo '<div class="success-message">' . htmlspecialchars($_GET['success']) . '</div>';
    }
    ?>

    <form action="process_add_course.php" method="post">
        <div class="university-select-wrapper">
            <label for="university_id">University:</label>
            <select name="university_id" id="university_id" required>
                <option value="" disabled selected>Select a University</option>
                <?php foreach ($universities as $university): ?>
                    <option value="<?php echo $university['university_id']; ?>"><?php echo htmlspecialchars($university['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="level">Level:</label>
            <input type="text" name="level" id="level" required>
        </div>
        <div>
            <label for="study_area">Study Area:</label>
            <input type="text" name="study_area" id="study_area">
        </div>
        <div>
            <label for="subject">Subject:</label>
            <input type="text" name="subject" id="subject" required>
        </div>
        <div>
            <label for="description">Description:</label>
            <textarea name="description" id="description" rows="4"></textarea>
        </div>
        <div>
            <label for="duration">Duration:</label>
            <input type="text" name="duration" id="duration">
        </div>
        <div>
            <label for="license">License:</label>
            <input type="text" name="license" id="license">
        </div>
        <div>
            <label for="intake">Intake:</label>
            <input type="text" name="intake" id="intake">
        </div>
        <div>
            <label for="entry_requirements">Entry Requirements:</label>
            <textarea name="entry_requirements" id="entry_requirements" rows="4" required></textarea>
        </div>
        <div>
            <label for="apply_now_link">Apply Now Link:</label>
            <input type="text" name="apply_now_link" id="apply_now_link">
        </div>

        <button type="submit" name="add_course">Add Course</button>
    </form>
</body>
</html>
