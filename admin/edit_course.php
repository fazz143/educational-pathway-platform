<?php
// edit_course.php

// Start session (if not already started)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if admin is logged in (adjust as per your authentication)
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.html"); // Redirect to login page
    exit();
}

// Database Connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "aero_launch";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch universities for the dropdown
$sql_universities = "SELECT university_id, name FROM university";
$result_universities = $conn->query($sql_universities);
$universities = [];
if ($result_universities && $result_universities->num_rows > 0) {
    while ($row_uni = $result_universities->fetch_assoc()) {
        $universities[] = $row_uni;
    }
}

// Process the course ID and fetch course data
if (isset($_GET['course_id']) && is_numeric($_GET['course_id'])) {
    $course_id = $_GET['course_id'];

    $sql = "SELECT * FROM courses WHERE course_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $course_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $course_data = $result->fetch_assoc();
    } else {
        header("Location: manage_courses.php?error=Course not found.");
        exit();
    }

    $stmt->close();

} else {
    header("Location: manage_courses.php?error=Invalid course ID.");
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course - Aero Launch Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
            display: grid;
            grid-template-columns: 250px 1fr;
            grid-template-rows: auto 1fr auto;
            grid-template-areas:
                "sidebar header"
                "sidebar main"
                "sidebar footer";
            height: 100vh;
        }

        /* Header */
        header {
            grid-area: header;
            background-color: #fff;
            color: #333;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
        }

        .logo-container {
            display: flex;
            align-items: center;
            margin-left: 20px;
        }

        .logo {
            max-height: 40px;
            margin-right: 15px;
        }

        .admin-info {
            font-weight: bold;
        }

        .welcome-admin {
            background: linear-gradient(135deg, #8e44ad, #9b59b6); /* Purple gradient */
            color: #fff;
            padding: 10px 15px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            font-size: 1.1em;
            letter-spacing: 0.5px;
        }

        /* Sidebar */
        .sidebar {
            grid-area: sidebar;
            background-color: #2c3e50;
            color: #fff;
            padding-top: 30px;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
            align-items: center; /* Center items horizontally */
        }

        .sidebar-logo {
            margin-bottom: 30px;
        }

        .sidebar-logo img {
            max-width: 150px;
            height: auto;
            opacity: 0.8;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
            width: 100%; /* Make menu take full width of sidebar */
        }

        .sidebar-menu li a {
            display: block;
            padding: 15px 20px;
            text-decoration: none;
            color: #ecf0f1;
            transition: background-color 0.2s ease;
            border-left: 5px solid transparent;
        }

        .sidebar-menu li a:hover {
            background-color: rgba(255, 255, 255, 0.05);
            border-left-color: #9b59b6; /* Purple hover accent */
        }

        .sidebar-menu li a i {
            margin-right: 10px;
        }

        /* Main Content */
        main {
            grid-area: main;
            padding: 30px;
            background-color: #fff;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
            border-radius: 8px;
            margin: 20px;
            overflow-y: auto; /* In case the content is long */
        }

        h2 {
            color: #6f42c1; /* Soft purple */
            text-align: left;
            margin-bottom: 20px;
        }

        form {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
            display: grid;
            grid-gap: 15px;
        }

        form div {
            display: flex;
            flex-direction: column;
        }

        label {
            font-weight: bold;
            margin-bottom: 5px;
            color: #555;
        }

        input[type="text"],
        input[type="url"],
        textarea,
        select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20fill%3D%22%23555%22%20viewBox%3D%220%200%20256%20448%22%20aria-hidden%3D%22true%22%3E%3Cpath%20d%3DM119.5%20148.5L3.5%208.5C-4.7%201.5%202.9-5.5%209.5%202.5L128%20221.5l118.5-219c6.6-8%2014.2-2.5%209.5%205.5l-116%20140z%22%3E%3C/path%3E%3C/svg%3E');
            background-repeat: no-repeat;
            background-position: right 10px top 50%;
            background-size: 16px 8px;
        }

        button.button {
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s ease;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        button.update-button {
            background-color: #6f42c1; /* Soft purple */
        }

        button.update-button:hover {
            background-color: #856ad8; /* Lighter soft purple */
        }

        /* Style for the cancel link */
        .form-actions a.button.cancel-button {
            background-color: #f0ad4e; /* Orange */
            color: white; /* Ensure text is readable on orange */
            text-decoration: none; /* Remove default underline */
            padding: 10px 15px;
            border-radius: 4px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            display: inline-block; /* Treat it like a block for padding/margin */
            text-align: center;
        }

        .form-actions a.button.cancel-button:hover {
            background-color: #eea236; /* Darker orange */
        }

        .form-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        /* Footer */
        footer {
            grid-area: footer;
            background-color: #2c3e50;
            color: #fff;
            text-align: center;
            padding: 15px;
            font-size: 0.9em;
            border-top: 1px solid #34495e;
        }
    </style>
</head>
<body>

    <header>
        <div class="logo-container">
            <h1>Admin Dashboard</h1>
        </div>
        <div class="admin-info">
            <span class="welcome-admin">Welcome, Admin!</span>
        </div>
    </header>

    <aside class="sidebar">
        <div class="sidebar-logo">
            <img src="../images/Untitled-1-Recovered.png" class="logo">
        </div>
        <ul class="sidebar-menu">
            <li><a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="#"><i class="fas fa-users"></i> Manage Students</a></li>
            <li><a href="manage_courses.php"><i class="fas fa-graduation-cap"></i> Manage Courses</a></li>
            <li><a href="#"><i class="fas fa-file-alt"></i> Course Applicants</a></li>
            <li><a href="#"><i class="fas fa-comments"></i> Career Guidance Applicants</a></li>
            <li><a href="#"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <main>
        <h2>Edit Course</h2>
        <form action="update_course.php" method="post">
            <input type="hidden" name="course_id" value="<?php echo htmlspecialchars($course_data['course_id']); ?>">

            <div>
                <label for="level">Level:</label>
                <input type="text" id="level" name="level" value="<?php echo htmlspecialchars($course_data['level']); ?>" required>
            </div>
            <div>
                <label for="study_area">Study Area:</label>
                <input type="text" id="study_area" name="study_area" value="<?php echo htmlspecialchars($course_data['study_area']); ?>" required>
            </div>
            <div>
                <label for="subject">Subject:</label>
                <input type="text" id="subject" name="subject" value="<?php echo htmlspecialchars($course_data['subject']); ?>" required>
            </div>
            <div>
                <label for="description">Description:</label>
                <textarea id="description" name="description"><?php echo htmlspecialchars($course_data['description']); ?></textarea>
            </div>
            <div>
                <label for="duration">Duration:</label>
                <input type="text" id="duration" name="duration" value="<?php echo htmlspecialchars($course_data['duration']); ?>">
            </div>
            <div>
                <label for="license">License:</label>
                <input type="text" id="license" name="license" value="<?php echo htmlspecialchars($course_data['license']); ?>">
            </div>
            <div>
                <label for="intake">Intake:</label>
                <input type="text" id="intake" name="intake" value="<?php echo htmlspecialchars($course_data['intake']); ?>">
            </div>
            <div>
                <label for="entry_requirements">Entry Requirements:</label>
                <textarea id="entry_requirements" name="entry_requirements"><?php echo htmlspecialchars($course_data['entry_requirements']); ?></textarea>
            </div>
            <div>
                <label for="apply_now_link">Apply Now Link:</label>
                <input type="url" id="apply_now_link" name="apply_now_link" value="<?php echo htmlspecialchars($course_data['apply_now_link']); ?>">
            </div>
            <div>
                <label for="university_id">University:</label>
                <select id="university_id" name="university_id">
                    <?php foreach ($universities as $university): ?>
                        <option value="<?php echo htmlspecialchars($university['university_id']); ?>"
                            <?php if ($course_data['university_id'] == $university['university_id']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($university['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="button update-button">Update Course</button>
                <a href="manage_courses.php" class="button cancel-button">Cancel</a>
            </div>
        </form>
    </main>

    <footer>
        &copy; <?= date("Y") ?> Aero Launch. All rights reserved.
    </footer>

</body>
</html>