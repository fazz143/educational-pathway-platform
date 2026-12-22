<?php
// manage_courses.php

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

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Fetch universities for the dropdown (used for displaying university names)
$sql_universities = "SELECT university_id, name FROM university";
$result_universities = $conn->query($sql_universities);

if ($result_universities === false) {
    die("Error fetching universities: " . $conn->error);
}

$universities = [];
if ($result_universities->num_rows > 0) {
    while ($row_uni = $result_universities->fetch_assoc()) {
        $universities[] = $row_uni;
    }
}


// Fetch courses
$sql_courses = "SELECT course_id, level, study_area, subject, description, duration, license, intake, entry_requirements, apply_now_link, university_id FROM courses";
$result_courses = $conn->query($sql_courses);

if ($result_courses === false) {
    die("Error fetching courses: " . $conn->error);
}

$courses = [];
if ($result_courses->num_rows > 0) {
    while ($row_course = $result_courses->fetch_assoc()) {
        $courses[] = $row_course;
    }
}

// Close the connection (will be properly closed at the end of the file)
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Courses - Aero Launch Admin</title>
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
            text-align: center;
            margin-bottom: 30px;
            font-weight: 500; /* Lighter font weight for elegance */
            letter-spacing: 0.8px;
        }
        .course-list {
            margin-top: 20px;
            border-collapse: collapse;
            width: 100%;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); /* Softer shadow */
            overflow: hidden;
            border: 1px solid #dee2e6; /* Light grey border */
        }
        .course-list th, .course-list td {
            padding: 15px 20px; /* Increased padding for better spacing */
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 0.95rem;
        }
        .course-list th {
            background-color: #e9ecef; /* Very light grey header */
            color: #555;
            font-weight: 400; /* Lighter font weight for headers */
            text-transform: none; /* Keep header text as is */
        }
        .course-list tbody tr:hover {
            background-color: #f5f5f5;
        }
        .course-list .actions {
            display: flex;
            gap: 8px;
            justify-content: center; /* Center the buttons horizontally */
            align-items: center; /* Vertically align items in the center */
        }
        .button {
            color: white;
            border: none;
            padding: 8px 12px; /* Slightly reduced button padding */
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
            font-size: 0.9rem;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1); /* Subtle button shadow */
            margin: 0; /* Remove default margins */
        }
        .button:hover {
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        }
        .edit-button {
            background-color: #28a745; /* Green for edit */
        }
        .edit-button:hover {
            background-color: #218838;
        }
        .delete-button {
            background-color: #dc3545; /* Red for delete */
        }
        .delete-button:hover {
            background-color: #c82333;
        }
        .add-new-button-container {
            margin-top: 30px; /* Increased margin for separation */
            text-align: right;
        }
        .add-new-button {
            background-color: #6f42c1; /* Soft purple */
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
            font-size: 1rem;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .add-new-button:hover {
            background-color: #856ad8; /* Lighter soft purple on hover */
            box-shadow: 0 3px 7px rgba(0, 0, 0, 0.15);
        }
        .error-message, .success-message {
            padding: 12px 18px;
            margin-top: 15px;
            border-radius: 6px;
            font-size: 0.9rem;
        }
        .error-message {
            background-color: #ffebee;
            color: #d32f2f;
            border: 1px solid #ef9a9a;
        }
        .success-message {
            background-color: #e6f4ea;
            color: #388e3c;
            border: 1px solid #a5d6a7;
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
            <li><a href="course_applicants.php"><i class="fas fa-file-alt"></i> Course Applicants</a></li>
            <li><a href="#"><i class="fas fa-comments"></i> Career Guidance Applicants</a></li>
            <li><a href="#"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <main>
        <h2>Manage Courses</h2>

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

        <div class="add-new-button-container">
            <a href="add_course.php" class="add-new-button">
                Add New Course
            </a>
        </div>

        <table class="course-list">
            <thead>
                <tr>
                    <th>Course ID</th>
                    <th>Level</th>
                    <th>Study Area</th>
                    <th>Subject</th>
                    <th>Description</th>
                    <th>Duration</th>
                    <th>License</th>
                    <th>Intake</th>
                    <th>Entry Requirements</th>
                    <th>Apply Now Link</th>
                    <th>University</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($courses as $course): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($course['course_id']); ?></td>
                        <td><?php echo htmlspecialchars($course['level']); ?></td>
                        <td><?php echo htmlspecialchars($course['study_area']); ?></td>
                        <td><?php echo htmlspecialchars($course['subject']); ?></td>
                        <td><?php echo htmlspecialchars($course['description']); ?></td>
                        <td><?php echo htmlspecialchars($course['duration']); ?></td>
                        <td><?php echo htmlspecialchars($course['license']); ?></td>
                        <td><?php echo htmlspecialchars($course['intake']); ?></td>
                        <td><?php echo htmlspecialchars($course['entry_requirements']); ?></td>
                        <td><?php echo htmlspecialchars($course['apply_now_link']); ?></td>
                        <td>
                            <?php
                                foreach ($universities as $university) {
                                    if ($university['university_id'] == $course['university_id']) {
                                        echo htmlspecialchars($university['name']);
                                        break;
                                    }
                                }
                            ?>
                        </td>
                        <td class="actions">
                            <a href="edit_course.php?course_id=<?php echo $course['course_id']; ?>" class="edit-button button">Edit</a>
                            <form action="delete_course.php" method="post" style="display: inline-block; margin-left: 8px;">
                                <input type="hidden" name="course_id" value="<?php echo $course['course_id']; ?>">
                                <button type="submit" class="delete-button button">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>

    <footer>
        &copy; <?= date("Y") ?> Aero Launch. All rights reserved.
    </footer>

</body>
</html>

<?php
$conn->close();
?>