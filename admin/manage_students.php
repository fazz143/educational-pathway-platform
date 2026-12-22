<?php
// manage_students.php

session_start();
if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "aero_launch");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$query = "SELECT id, name, email, password FROM students";
$result = $conn->query($query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Students - Aero Launch</title>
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

        h2 {
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: left;
        }
        th {
            background: #eee;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        a.back-link {
            display: inline-block;
            margin-top: 20px;
            color: #9b59b6;
            text-decoration: none;
        }
        a.back-link:hover {
            text-decoration: underline;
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
            <?php if (isset($_SESSION["admin_name"])): ?>
                <span class="welcome-admin">Welcome, <?= htmlspecialchars($_SESSION["admin_name"]) ?>!</span>
            <?php else: ?>
                <span class="welcome-admin">Welcome, Admin!</span>
            <?php endif; ?>
        </div>
    </header>

    <aside class="sidebar">
        <div class="sidebar-logo">
            <img src="../images/Untitled-1-Recovered.png" class="logo">
        </div>
        <ul class="sidebar-menu">
            <li><a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="manage_students.php"><i class="fas fa-users"></i> Manage Students</a></li>
            <li><a href="manage_courses.php"><i class="fas fa-graduation-cap"></i> Manage Courses</a></li>
            <li><a href="course_applicants.php"><i class="fas fa-file-alt"></i> Course Applicants</a></li>
            <li><a href="career_guidance_applicants.php"><i class="fas fa-comments"></i> Career Guidance Applicants</a></li>
            <li><a href="admin_logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </aside>

    <main>
        <h2>Manage Registered Students</h2>

        <?php if ($result && $result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Password</th>

                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['password']) ?></td>

                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No students registered yet.</p>
        <?php endif; ?>

       
    </main>

    <footer>
        &copy; <?= date("Y") ?> Aero Launch. All rights reserved.
    </footer>

</body>
</html>

<?php
$conn->close();
?>