<?php
session_start();

// Database credentials (replace with your actual details if different from XAMPP defaults)
$servername = "localhost"; // Most likely correct for local XAMPP
$username = "root";         // Default XAMPP MySQL username
$password = "";             // Default XAMPP MySQL password
$dbname = "aero_launch";     // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize filter variables
$filterAcademicLevel = isset($_GET['filter_academic_level']) ? $_GET['filter_academic_level'] : '';
$filterStudyArea = isset($_GET['filter_study_area']) ? $_GET['filter_study_area'] : '';

// Build the SQL query to fetch courses for Nilai University
$sql = "SELECT * FROM courses WHERE university_id = 1 AND status = 'active'";

if (!empty($filterAcademicLevel) && $filterAcademicLevel != 'all') {
    $levelMapping = [
        'foundation' => 'foundation',
        'undergraduate' => 'bachelors',
        'postgraduate' => 'postgraduate',
        'diploma' => 'diploma',
        'language' => 'language',
        'phd' => 'postgraduate',
        'pilot_training' => 'diploma'
    ];
    if (isset($levelMapping[$filterAcademicLevel])) {
        $sql .= " AND level = '" . $conn->real_escape_string($levelMapping[$filterAcademicLevel]) . "'";
    }
}

if (!empty($filterStudyArea) && $filterStudyArea != 'all') {
    $sql .= " AND study_area = '" . $conn->real_escape_string($filterStudyArea) . "'";
}

$result = $conn->query($sql);
$courses = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Nilai University Courses</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.slim.min.js"></script>
<style>
    .entry-requirements {
        font-size: 14px;
        color: #282727;
    }

    #navbar {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 1000;
}
</style>
</head>
<body class="nilai-courses-page">
    <nav id="navbar">
        <a href="index.php">
            <img src="images/Untitled-1-Recovered.png" alt="Link to Home">
        </a>
        <div class="navigation">
        <ul>
            <li><i id="menu-close" class="fa fa-close"></i></li>
            <li><a  href="index.php">Home</a></li>
            <li><a href="universities.php">Universities</a></li>
            <li><a href="Career Support.php">Career Support</a></li>
            <li>
                <?php
                if (isset($_SESSION['student_id'])) {
                    echo '<a href="student_dashboard.php">My Dashboard</a>';
                } else {
                    echo '<a href="student_login.php" id="login-button" style="color:white;">Login</a>';
                }
                ?>
            </li>
        </ul>
            <i id="menu-btn" class="fa fa-bars"></i>
        </div>
    </nav>
    <div class="left-corner-heading">
        <img src="images/nila.png" alt="Nilai University Logo" class="left-corner-logo" width="120px"   height="50px">
        <h1>Nilai University Courses</h1>
    </div>

    <div class="filter-container">
        <form method="get">
            <label for="filter_academic_level"></label>
            <select id="filter_academic_level" name="filter_academic_level" class="filter-select" onchange="this.form.submit()">
                <option value="all">All Levels</option>
                <option value="foundation" <?= ($filterAcademicLevel == 'foundation' ? 'selected' : '') ?>>Foundation</option>
                <option value="diploma" <?= ($filterAcademicLevel == 'diploma' ? 'selected' : '') ?>>Diploma</option>
                <option value="postgraduate" <?= ($filterAcademicLevel == 'postgraduate' ? 'selected' : '') ?>>Postgraduate</option>

            </select>

            <label for="filter_study_area"></label>
            <select id="filter_study_area" name="filter_study_area" class="filter-select" onchange="this.form.submit()">
                <option value="all">All Areas</option>
                <option value="Business" <?= ($filterStudyArea == 'Business' ? 'selected' : '') ?>>Business</option>
                <option value="Science" <?= ($filterStudyArea == 'Science' ? 'selected' : '') ?>>Science</option>
                <option value="language" <?= ($filterStudyArea == 'language' ? 'selected' : '') ?>>Language</option>
                <option value="Accounting" <?= ($filterStudyArea == 'Accounting' ? 'selected' : '') ?>>Accounting</option>
                <option value="Engineering" <?= ($filterStudyArea == 'Engineering' ? 'selected' : '') ?>>Engineering</option>
                <option value="Computer Science" <?= ($filterStudyArea == 'Computer Science' ? 'selected' : '') ?>>Computer Science</option>
                <option value="Tourism, Hospitality & Events" <?= ($filterStudyArea == 'Tourism, Hospitality & Events' ? 'selected' : '') ?>>Tourism, Hospitality & Events</option>
                <option value="health" <?= ($filterStudyArea == 'health' ? 'selected' : '') ?>>Health</option>
                <option value="finance" <?= ($filterStudyArea == 'finance' ? 'selected' : '') ?>>Finance</option>
                <option value="Philosophy" <?= ($filterStudyArea == 'Philosophy' ? 'selected' : '') ?>>Philosophy</option>
                <option value="Education" <?= ($filterStudyArea == 'Education' ? 'selected' : '') ?>>Education</option>

            </select>
        </form>
    </div>

    <section id="applicationFormSection" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background-color: white; padding: 20px; border: 1px solid #ccc; z-index: 1001; width: 80%; max-width: 600px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
        <div style="position: relative;">
            <h2>Start Your First Application</h2>
            <button type="button" onclick="hideApplicationForm()" style="position: absolute; top: 0; right: 0; border: none; background: none; font-size: 20px; cursor: pointer;">×</button>
        </div>
        <hr>
        <div style="display: flex; align-items: center; margin-bottom: 15px;">
            <h2 id="courseTitle" style="margin: 0;"></h2>
        </div>
        <form id="applicationDetails"  method="post" enctype="multipart/form-data" >
            <input type="hidden" id="hiddenCourseName" name="courseName">
            <input type="hidden" id="hiddenUniversityName" name="universityName" value="Nilai University">
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                <div style="width: 48%;">
                    <label for="fullName">Name:</label><br>
                    <input type="text" id="fullName" name="fullName" style="width: 100%; padding: 8px; box-sizing: border-box;">
                </div>
                <div style="width: 48%;">
                    <label for="email">Email:</label><br>
                    <input type="email" id="email" name="email" style="width: 100%; padding: 8px; box-sizing: border-box;">
                </div>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                <div style="width: 48%;">
                    <label for="country">Country:</label><br>
                    <input type="text" id="country" name="country" style="width: 100%; padding: 8px; box-sizing: border-box;">
                </div>
                <div style="width: 48%;">
                    <label for="contactNumber">Contact No:</label><br>
                    <input type="tel" id="contactNumber" name="contactNumber" style="width: 100%; padding: 8px; box-sizing: border-box;">
                </div>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                <div style="width: 48%;">
                    <label for="gender">Gender (Optional):</label><br>
                    <select id="gender" name="gender" style="width: 100%; padding: 8px; box-sizing: border-box;">
                        <option value="">Select Gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                        <option value="prefer_not_to_say">Prefer not to say</option>
                    </select>
                </div>
                <div style="width: 48%;">
                    <label for="uploadCV">Upload CV:</label><br>
                    <input type="file" id="uploadCV" name="uploadCV" style="width: 100%;">
                </div>
            </div>
            <label for="remarks">Remarks (Optional):</label><br>
            <textarea id="remarks" name="remarks" style="width: 100%; padding: 8px; box-sizing: border-box; margin-bottom: 15px;"></textarea>
            <button type="submit" style="background-color: #ffa600; color: white; padding: 10px 15px; border: none; cursor: pointer; width: 100%;">Submit</button>
        </form>
    </section>
    <div id="overlay" style="display: none;"></div>
    <section class="degree-section" style="padding: 2vw 5vw 2vw 5vw; margin-bottom: -190px;">
    <div class="c-container">
        <?php if (!empty($courses)): ?>
            <?php foreach ($courses as $course): ?>
                <div class="c-card course-card"
                     data-level="<?= strtolower(str_replace(' ', '', $course['level'])) ?>"
                     data-study-area="<?= htmlspecialchars($course['study_area']) ?>">
                    <h2><?= htmlspecialchars($course['subject']) ?></h2><br>
                    <p><i class="fas fa-clock duration-icon"></i> <strong>Duration:</strong> <?= htmlspecialchars($course['duration']) ?></p>
                    <p><i class="fas fa-calendar-alt intake-icon"></i> <strong>Intake:</strong> <?= htmlspecialchars($course['intake']) ?></p>
                    <p><strong>Entry Requirements:</strong></p>
                    <ul class="entry-requirements"><?= nl2br(htmlspecialchars($course['entry_requirements'])) ?></ul><br>
                    <button type="button" class="apply-button" onclick="showApplicationForm('<?= htmlspecialchars($course['subject']) ?>', 'Nilai University', event)">Apply Now</button>
                </div>
            <?php endforeach; ?>
            <?php else: ?>
    <div style="display: flex; justify-content: center; align-items: center; height: 100%;">
        <h1 id="no-courses-message" style="white-space: nowrap; text-align: center; margin-left:150px;">
            Sorry, we couldn't find any courses matching your filters.<br> We'll be adding more courses soon!
        </h1>
    </div>
<?php endif; ?>
    </div>
</section>
<script>
        let currentCourseTitle = "";

        function showApplicationForm(courseTitle, universityName, event) {
            if (event) {
                event.preventDefault();
            }

            // Check if the student is logged in by checking the PHP session variable
            fetch('check_login_status.php') // Create this new PHP file
                .then(response => response.json())
                .then(data => {
                    if (data.logged_in) {
                        // Student is logged in, show the application form
                        document.getElementById('courseTitle').textContent = courseTitle;
                        document.getElementById('hiddenCourseName').value = courseTitle;
                        document.getElementById('hiddenUniversityName').value = universityName;
                        document.getElementById('applicationFormSection').style.display = 'block';
                        document.getElementById('overlay').style.display = 'block';
                        currentCourseTitle = courseTitle;
                    } else {
                        // Student is not logged in, redirect to the login page
                        window.location.href = 'student_login.php';
                    }
                })
                .catch(error => {
                    console.error('Error checking login status:', error);
                    alert('An error occurred while checking login status.');
                });
        }

        function hideApplicationForm() {
            document.getElementById('applicationFormSection').style.display = 'none';
            document.getElementById('overlay').style.display = 'none';
        }

        // The event listener for form submission is now redundant as the form has a direct action attribute.
        // document.getElementById('applicationDetails').addEventListener('submit', function(event) { ... });

        $(document).ready(function() {
            $('.filter-select').on('change', function() {
                this.form.submit(); // Submit the form on filter change
            });
        });
    </script>
    <script>
document.getElementById('applicationDetails').addEventListener('submit', function(event) {
    event.preventDefault(); // Prevent default form submission

    const form = document.getElementById('applicationDetails');
    const formData = new FormData(form);

    fetch('process_course_form.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.success);
            hideApplicationForm(); // Hide the form after successful submission
            form.reset(); // Optionally reset the form
        } else if (data.error) {
            alert("Error: " + data.error);
        }
    })
    .catch(error => {
        alert("An unexpected error occurred: " + error);
        console.error("Error:", error);
    });
});
</script>

    <script src="script.js"></script>

<footer style="margin-top:200px">
    <div class="footer-col">
        <h3>Universities</h3>
        <li><a href="Nilai_Uni.php" style="color: inherit; text-decoration: none;">Nilai University</a></li>
        <li><a href="Euro_uni.php" style="color: inherit; text-decoration: none;">European Pilot Academy</a></li>
        <li><a href="Global_college.php" style="color: inherit; text-decoration: none;">Global College</a></li>
        <li><a href="brighton_uni.php" style="color: inherit; text-decoration: none;">University of Brighton</a></li>
        <li><a href="kingston_uni.php" style="color: inherit; text-decoration: none;">Kingston University</a></li>
        <li><a href="tsi.php" style="color: inherit; text-decoration: none;">Transport and telecommunication Institute</a></li>
</div>
        <div class="footer-col">
            <h3>Services</h3>
            <li>Find Courses</li>
            <li>Career Support</li><li>Visa Help</li>
            <li>Student Safety</li>
        </div>

        <div class="footer-col">
            <h3>Features</h3><li>Course Suggestions</li>
            <li>University Applications</li>
            <li>Visa Help</li>
            <li>University Checks</li></div>

<div class="footer-col">
    <h3>Guides</h3>
    <li>Picking Courses</li>
    <li>Applying to Universities</li>
    <li>Visa Applications</li>
    <li>University Living</li>
</div>


<div class="copyright">
<p>Copyright 2024 All rights reserved | This Website is made by Aero Launch pvt Ltd</p>
<div class="pro-links">
    <a href="https://web.facebook.com/people/Aero-Launch/61565896706200/?_rdc=1&_rdr#" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-facebook"></i></a>
    <a href="https://www.linkedin.com/company/aero-launch/" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-linkedin"></i></a>
    <a href="https://aerolaunch.net/" target="_blank" rel="noopener noreferrer"><i class="fa fa-globe"></i></a>
    <a href="https://www.youtube.com/@aerolaunch" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-youtube"></i></a>
</div>
</div>
</footer>
</body>
</html>