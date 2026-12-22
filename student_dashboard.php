<?php
session_start();

if (!isset($_SESSION["student_id"])) {
    header("Location: student_login.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$database = "aero_launch";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$student_id = $_SESSION["student_id"];

echo "\n"; // Debugging

$sql_student = "SELECT name, email FROM students WHERE id = $student_id";
$result_student = $conn->query($sql_student);
$student_data = $result_student->fetch_assoc();
$student_name = htmlspecialchars($student_data['name'] ?? 'Student');
$student_email = htmlspecialchars($student_data['email'] ?? '');

// Fetch interested courses (as you have it)
$sql_interested_courses = "SELECT c.course_name
                            FROM interested_courses ic
                            JOIN courses c ON ic.course_id = c.course_id
                            WHERE ic.student_id = $student_id";
$result_interested_courses = $conn->query($sql_interested_courses);
$interested_courses = [];
if ($result_interested_courses && $result_interested_courses->num_rows > 0) {
    while ($row = $result_interested_courses->fetch_assoc()) {
        $interested_courses[] = htmlspecialchars($row['course_name']);
    }
}

// Modified query to fetch course name and university name for applied courses
$sql_applied_courses_details = "SELECT course_name, university_name, submitted_at
                                    FROM course_applications
                                    WHERE student_id = $student_id
                                    ORDER BY submitted_at DESC LIMIT 5";
$result_applied_courses_details = $conn->query($sql_applied_courses_details);

echo "\n"; // Debugging

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Aero Launch</title>
    <link rel="stylesheet" href="style.css"> <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <style>
        /* Basic dashboard styles - you might want to keep or adjust these */
        body {
            margin: 0;
            background-color: #f7f7f7;
            color: #333;
            line-height: 1.6;
        }

        .dashboard-container {
            max-width: 1000px;
            margin: 80px auto 40px; /* Adjusted top margin to accommodate navbar */
            padding: 30px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-top: 150px;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 20px;
            margin-bottom: 30px;
            border-bottom: 2px solid #eee;
        }

        .dashboard-title {
            font-size: 2.8em;
            color: #673ab7;
            margin: 0;
        }

        .logo-container {
            margin-right: 20px;
        }

        .logo {
            max-height: 40px;
            vertical-align: middle;
        }

        .logout-button {
            background-color: #e65100;
            color: #fff;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 1em;
            transition: background-color 0.3s ease;
        }

        .logout-button:hover {
            background-color: #d84315;
        }

        .profile-card {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 6px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            border-left: 5px solid #673ab7;
        }

        .profile-info {
            margin-left: 20px;
        }

        .profile-info h2 {
            margin-top: 0;
            color: #512da8;
            margin-bottom: 5px;
            font-size:30px;
        }

        .profile-info p {
            color: #777;
            margin-bottom: 8px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .dashboard-widget {
            background-color: #fff;
            padding: 20px;
            border-radius: 6px;
            box-shadow: 0 1px 5px rgba(0, 0, 0, 0.05);
            border-left: 5px solid #673ab7;
        }

        .dashboard-widget h3 {
            color: #512da8;
            margin-top: 0;
            margin-bottom: 15px;
        }

        .widget-list {
            list-style: none;
            padding: 0;
        }

        .widget-list li {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
            color: #555;
        }

        .widget-list li:last-child {
            border-bottom: none;
        }

        .widget-list li span {
            font-weight: bold;
            color: #333;
        }

        .student-name {
            font-weight: bold;
            color: #e65100;
            font-size:30px;
        }

        #navbar {
            position: fixed; /* This makes the element fixed relative to the viewport */
            top: 0;         /* This positions the top of the element at the top of the viewport */
            left: 0;        /* This positions the left of the element at the left of the viewport */
            width: 100%;     /* Make sure it spans the entire width of the viewport */
            z-index: 1000;}
    </style>
</head>
<body>
    <nav id="navbar">
        <a href="index.php">
            <img src="images/Untitled-1-Recovered.png" alt="Aero Launch Logo">
        </a>
        <div class="navigation">
        <ul>
            <li><i id="menu-close" class="fa fa-close"></i></li>
            <li><a  href="index.php">Home</a></li>
            <li><a href="universities.php">Universities</a></li>
            <li><a href="Career Support.php">Career Support</a></li>
            <li >
                <?php
                if (isset($_SESSION['student_id'])) {
                    echo '<a href="student_dashboard.php"  class="active" >My Dashboard</a>';
                } else {
                    echo '<a href="student_login.php" id="login-button" style="color:white;">Login</a>';
                }
                ?>
            </li>
        </ul>
            <i id="menu-btn" class="fa fa-bars"></i>
        </div>
    </nav>

    <div class="dashboard-container">
        <div class="dashboard-header">
            <div class="logo-container">
                <img src="images/Untitled-1-Recovered.png" alt="Aero Launch Logo" class="logo">
            </div>
            <h1 class="dashboard-title">Student Dashboard</h1>
            <a href="logout.php" class="logout-button">Logout</a>
        </div>

        <div class="profile-card">
            <div class="profile-info">
                <h2>Welcome, <span class="student-name"><?= $student_name ?></span></h2>
                <p>Email: <?= $student_email ?></p>
            </div>
        </div>

        <div class="dashboard-grid">

        <div class="dashboard-widget">
    <h3>Recent Course Applications</h3>
    <?php
    if ($result_applied_courses_details) {
        if ($result_applied_courses_details->num_rows > 0) {
            echo '<ul class="widget-list">';
            while ($row = $result_applied_courses_details->fetch_assoc()) {
                $course = htmlspecialchars($row['course_name']);
                $university = htmlspecialchars($row['university_name']);
                $datetime = date('M j, Y h:i A', strtotime($row['submitted_at']));

                echo '<li>';
                echo "  <strong>$course</strong> at <strong>$university</strong> on <strong>$datetime</strong>";
                echo '</li>';
            }
            echo '</ul>';
        } else {
            echo '<p>No recent course applications.</p>';
        }
    } else {
        echo "Error executing query: " . $conn->error;
    }
    ?>
</div>


            <div class="dashboard-widget">
    <h3>Recent Career Guidance Requests</h3>
    <?php
    // Make sure you have a valid $student_id and $conn defined earlier
    $sql_career_requests = "SELECT submitted_at 
                            FROM career_guidance 
                            WHERE student_id = $student_id 
                            ORDER BY submitted_at DESC 
                            LIMIT 3";

    $result_career_requests = $conn->query($sql_career_requests);
    $career_requests = [];

    if ($result_career_requests && $result_career_requests->num_rows > 0) {
        while ($row = $result_career_requests->fetch_assoc()) {
            $career_requests[] = ['date' => htmlspecialchars($row['submitted_at'])];
        }
    }

    if (!empty($career_requests)): ?>
        <ul class="widget-list">
            <?php foreach ($career_requests as $request): ?>
                <li>
                    submitted a career guidance request on 
                    <strong><?= date('M j, Y h:i A', strtotime($request['date'])) ?></strong>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>No recent career guidance requests.</p>
    <?php endif; ?>
</div>

        </div>

        <script>
            const menuBtn = document.getElementById('menu-btn');
            const menuClose = document.getElementById('menu-close');
            const navigation = document.querySelector('.navigation');

            if (menuBtn) {
                menuBtn.addEventListener('click', () => {
                    navigation.classList.add('active');
                });
            }

            if (menuClose) {
                menuClose.addEventListener('click', () => {
                    navigation.classList.remove('active');
                });
            }
        </script>
</body>
</html>
<?php
$conn->close();
?>