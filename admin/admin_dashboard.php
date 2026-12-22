<?php
// admin_dashboard.php

// Start session if not started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Redirect if admin is not logged in
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "aero_launch";

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch total registered students
function getTotalRegisteredStudents($conn) {
    $query = "SELECT COUNT(id) AS total FROM students";
    $result = $conn->query($query);
    return ($result && $result->num_rows > 0) ? $result->fetch_assoc()['total'] : 0;
}

// Fetch total courses
function getTotalCourses($conn) {
    $query = "SELECT COUNT(course_id) AS total FROM courses";
    $result = $conn->query($query);
    return ($result && $result->num_rows > 0) ? $result->fetch_assoc()['total'] : 0;
}

// Fetch recent course applications count (for the widget)
function getRecentCourseApplicationsCount($conn, $limit = 3) {
    $query = "SELECT COUNT(id) AS total FROM course_applications ORDER BY submitted_at DESC LIMIT $limit";
    $result = $conn->query($query);
    return ($result && $result->num_rows > 0) ? $result->fetch_assoc()['total'] : 0;
}

// Fetch recent course applications (for the table)
function getRecentCourseApplications($conn, $limit = 3) {
    $query = "SELECT id, name, email, course_name, submitted_at FROM course_applications ORDER BY submitted_at DESC LIMIT $limit";
    $result = $conn->query($query);
    if (!$result) {
        error_log("Error fetching recent course applications: " . $conn->error);
        return false;
    }
    return $result;
}

// Fetch recent career guidance applications count (for the widget)
function getRecentCareerGuidanceApplicationsCount($conn, $limit = 3) {
    $query = "SELECT COUNT(cg_id) AS total FROM career_guidance ORDER BY submitted_at DESC LIMIT $limit";
    $result = $conn->query($query);
    return ($result && $result->num_rows > 0) ? $result->fetch_assoc()['total'] : 0;
}

// Fetch recent career guidance applications (for the table)
function getRecentCareerGuidanceApplications($conn, $limit = 3) {
    $query = "SELECT cg_id AS id, name, email, submitted_at FROM career_guidance ORDER BY submitted_at DESC LIMIT $limit";
    $result = $conn->query($query);
    if (!$result) {
        error_log("Error fetching career guidance applications: " . $conn->error);
        return false;
    }
    return $result;
}

// Load data
$totalStudents = getTotalRegisteredStudents($conn);
$totalCourses = getTotalCourses($conn);
$recentCourseApplicationsCount = getRecentCourseApplicationsCount($conn);
$recentCourseApplications = getRecentCourseApplications($conn);
$recentCareerGuidanceApplicationsCount = getRecentCareerGuidanceApplicationsCount($conn);
$recentCareerGuidanceApplications = getRecentCareerGuidanceApplications($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Aero Launch</title>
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

        /* Beautiful "Welcome Admin!" */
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
        }

        .dashboard-widgets {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); /* Slightly wider widgets */
            gap: 20px;
            margin-bottom: 30px;
        }

        .widget {
            background-color: #fff;
            padding: 20px;
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08); /* Slightly stronger shadow */
            border-left: 5px solid #9b59b6; /* Purple accent */
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 120px; /* Fixed height for consistency */
        }

        .widget h3 {
            margin-top: 0;
            color: #555;
            font-size: 1.1em;
            margin-bottom: 5px;
        }

        .widget-info {
            font-size: 1.8em;
            font-weight: bold;
            color: #2c3e50;
        }

        .widget-icon {
            font-size: 2.5em;
            color: #aaa;
            opacity: 0.6;
            align-self: flex-end; /* Align icon to the right/bottom */
        }

        .dashboard-section {
            margin-bottom: 30px;
            padding: 20px;
            background-color: #fff;
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08); /* Consistent shadow */
            border-top: 3px solid #a569bd; /* Another purple accent */
        }

        .dashboard-section h2 {
            color: #333;
            margin-top: 0;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 15px;
            font-size: 1.4em;
        }

        .dashboard-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            border: 1px solid #ddd; /* Add border to the table */
        }

        .dashboard-table th, .dashboard-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        .dashboard-table th {
            background-color: #f9f9f9;
            font-weight: bold;
            color: #666;
        }

        .dashboard-table tr:nth-child(even) {
            background-color: #f2f2f2; /* Add subtle row background */
        }

        .dashboard-table a {
            color: #9b59b6; /* Purple link color */
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .dashboard-table a:hover {
            color: #8e44ad; /* Darker purple on hover */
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

        /* Style for the widget link */
        .widget-link {
            display: block;
            text-decoration: none;
            color: inherit; /* Inherit text color from parent */
            cursor: pointer; /* Indicate it's clickable */
        }

        .widget-link:hover .widget {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Slightly stronger shadow on hover */
        }

        /* Button style for "View All" links */
        .view-all-button {
            display: inline-block;
            padding: 10px 15px;
            background-color: #9b59b6; /* Purple button */
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1em;
            text-decoration: none;
            transition: background-color 0.3s ease;
            margin-top: 15px; /* Add space above the button */
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        .view-all-button:hover {
            background-color: #8e44ad; /* Darker purple on hover */
            box-shadow: 0 3px 7px rgba(0, 0, 0, 0.3);
        }

        .view-all-button:active {
            background-color: #7a3795; /* Even darker purple on active */
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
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
            <li><a href="#"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="manage_students.php"><i class="fas fa-users"></i> Manage Students</a></li>
            <li><a href="manage_courses.php"><i class="fas fa-graduation-cap"></i> Manage Courses</a></li>
            <li><a href="course_applicants.php"><i class="fas fa-file-alt"></i> Course Applicants</a></li>
            <li><a href="career_guidance_applicants.php"><i class="fas fa-comments"></i> Career Guidance Applicants</a></li>
            <li><a href="admin_logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <main>
        <div class="dashboard-widgets">
            <div class="widget">
                <h3><i class="fas fa-users"></i> Registered Students</h3>
                <div class="widget-info"><?= $totalStudents ?></div>
                <i class="fas fa-users widget-icon"></i>
            </div>
            <div class="widget">
                <h3><i class="fas fa-graduation-cap"></i> Total Courses</h3>
                <div class="widget-info"><?= $totalCourses ?></div>
                <i class="fas fa-graduation-cap widget-icon"></i>
            </div>
            <a href="course_applications.php" class="widget-link">
                <div class="widget">
                    <h3><i class="fas fa-file-alt"></i> Recent Course Applicants</h3>
                    <div class="widget-info"><?= $recentCourseApplicationsCount ?></div>
                    <i class="fas fa-file-alt widget-icon"></i>
                </div>
            </a>
            <div class="widget">
                <h3><i class="fas fa-comments"></i> Recent Guidance Applicants</h3>
                <div class="widget-info"><?= $recentCareerGuidanceApplicationsCount ?></div>
                <i class="fas fa-comments widget-icon"></i>
            </div>
        </div>

        <div class="dashboard-section">
            <h2>Recent Course Applications</h2>
            <?php if ($recentCourseApplications && $recentCourseApplications->num_rows > 0): ?>
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Course Applied For</th>
                            <th>Submitted At</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $recentCourseApplications->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['id']) ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= htmlspecialchars($row['course_name']) ?></td>
                                <td><?= htmlspecialchars($row['submitted_at']) ?></td>
                                
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <a href="course_applicants.php" class="view-all-button">View All Applications</a>
            <?php else: ?>
                <p>No recent course applications.</p>
            <?php endif; ?>
        </div>

        <div class="dashboard-section">
            <h2>Recent Career Guidance Applications</h2>
            <?php if ($recentCareerGuidanceApplications && $recentCareerGuidanceApplications->num_rows > 0): ?>
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Submitted At</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $recentCareerGuidanceApplications->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['id']) ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['email']) ?></td>
                                <td><?= htmlspecialchars($row['submitted_at']) ?></td>
                                
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <a href="career_guidance_applicants.php" class="view-all-button">View All Applications</a>
            <?php else: ?>
                <p>No recent career guidance applications.</p>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        &copy; <?= date("Y") ?> Aero Launch. All rights reserved.
    </footer>

</body>
</html>

<?php
$conn->close();
?>
