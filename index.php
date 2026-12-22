<?php
session_start();
?>
<!DOCTYPE html>
<head>
    <title> Edu Pathway </title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.slim.min.js" ></script>
    <style>
        #navbar {
    position: fixed; 
    top: 0;          
    left: 0;         
    width: 100%;    
    z-index: 1000;   

}

</style>
</head>
<body>


    <nav id="navbar">
        <a href="index.php">
            <img src="images/Untitled-1-Recovered.png" alt="Link to Home">
        </a>
        <div class="navigation">
        <ul>
    <li><i id="menu-close" class="fa fa-close"></i></li>
    <li><a class="active" href="index.php">Home</a></li>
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

<section id ="Home">
    <div class="text">
        <h1><font face="Gill Sans Extrabold">Looking for Courses <br>or Career Help?</h1>

    <br>
    <h2>We've got you covered. Find your ideal program or get<br> personalized career guidance.
    </h2></font><br>
    <div class="btn">
        <div class="dropdown">
            <a class="Purple dropdown-toggle" href="#">Find Courses</a>
            <div class="dropdown-content">
                <a href="nilai_courses.php">Courses of Nilai University</a>
                <hr class="dropdown-divider">
                <a href="Euro_courses.php">Courses of European Pilot Academy</a>
                <hr class="dropdown-divider">
                <a href="global_courses.php">Courses of Global College</a>
                <hr class="dropdown-divider">
                <a href="brighton_courses.php">Courses of University of Brighton</a>
                <hr class="dropdown-divider">
                <a href="kingston_courses.php">Courses of Kingston University</a>
                <hr class="dropdown-divider">
                <a href="tsi_courses.php">Courses of Transport and telecommunication Institute</a>
            </div>
        </div>
        <a class="outline-orange" href="Career Support.php">Career Support</a>
    </div>
    </div>
</section>

<section id="plan-education">
    <div class="plan-box">
        <h1>How we can help you?</h1>
        <p>We simplify your path to higher education, at no extra cost.</p>
        <div class="plan-features">
            <div class="feature">
                <div class="icon-box">
                    <i class="fa fa-search fa-3x"></i>
                </div>
                <h3>Find Courses</h3>
                <p>Aero Launch acts as your centralized hub, helping you choose the right courses. Our team provides expert consultations to guide you.</p>
            </div>
            <div class="feature">
                <div class="icon-box">
                    <i class="fa fa-university fa-3x"></i>
                </div>
                <h3>University Connections</h3>
                <p>We facilitate direct interaction with universities. After you express your wish to join a course by filling out the form, we'll arrange meetings for you.</p>
            </div>
            <div class="feature">
                <div class="icon-box">
                    <i class="fa fa-plane fa-3x"></i>
                </div>
                <h3>Visa & Travel Assistance</h3>
                <p>We guarantee comprehensive visa and passport arrangements, from application to university arrival, ensuring a smooth transition.</p>
            </div>
            <div class="feature">
                <div class="icon-box">
                    <i class="fa fa-shield fa-3x"></i>
                </div>
                <h3>Parental Assurance</h3>
                <p>We guarantee a secure study environment for students, by the Aero Launch team visiting universities to assess accommodation and academic standards.</p>
            </div>
        </div>
    </div>
</section>


<div class="partnering-section">
    <h2>Partnering with the world's leading universities </h2>
    <div class="partner-marquee-container">
        <div class="partner-marquee">
            <img src="images/nila.png"  class="marquee-logo" >
            <img src="images/pilot-academy.png"  class="marquee-logo">
            <img src="images/global-college.png" class="marquee-logo">
            <img src="images/uo.png"  class="marquee-logo">
            <img src="images/Capture.PNG"  class="marquee-logo">
            <img src="images/TSI.png" class="marquee-logo">
            <img src="images/nila.png"  class="marquee-logo" >
            <img src="images/pilot-academy.png"  class="marquee-logo">
            <img src="images/global-college.png"  class="marquee-logo">
            <img src="images/uo.png"  class="marquee-logo">
            <img src="images/Capture.PNG"  class="marquee-logo">
            <img src="images/TSI.png"  class="marquee-logo">
        </div>
    </div>
</div>
<section id="about-container">
    <div class="about-text">
        <h1>Welcome to <font color="orange">Educational Pathway</font></h1> <br>
        <p>Aero Launch Educational Pathway Platform is  your one-stop shop for achieving your educational dreams.  Find the perfect courses, connect with top universities, and simplify your visa and travel arrangements. Our expert team provides guidance at every step, from course selection to university life.  We prioritize your safety and well-being, with our team conducting thorough university assessments to ensure a secure and supportive learning environment.  Embark on your educational journey with confidence – Educational Pathway is here to make your aspirations a reality.</p><br>
        <br>
        <div class="btn">
            <a class="outline-yellow" href="universities.php">Start Find Now</a>
        </div>
    </div>
    <div class="about-img">
        <img src="images/cu-3.jpg">
    </div>
</section>
<section id="course">
    <h1>Find Your Perfect Fit: Universities & Course Selections</h1>
    <p>Discover a wide range of academic programs offered by our partner universities. Browse through their offerings to find the courses that align with your educational goals.</p>
    <div class="course-box">
        <div class="courses">
            <div class="university-logo">
                <img src="images/nilai_uni.png" class="uni-main-image" alt="Nilai University">
            </div>
            <div class="uni-logo-below">
                <img src="images/nila.png" class="uni-below-image" alt="Nilai University Logo">
            </div><br>
            <div class="details">
                <h3><a href="Nilai_Uni.php">Nilai University</a></h3>
            </div><br>
            <div class="details">
                <a href="Nilai_Courses.php" class="view-program">View Courses</a>
            </div><br><br>
        </div>

        <div class="courses">
            <div class="university-logo">
                <img src="images/euro2.jpg" alt="European Pilot Academyalt="European Pilot Academy" class="uni-main-image">
            </div>
            <div class="uni-logo-below">
                <img src="images/pilot-academy.png" class="uni-below-image" alt="European Pilot Academy Logo">
            </div><br>
            <div class="details">
                <h3><a href="Euro_uni.php">European Pilot Academy</a></h3>
            </div><br>
            <div class="details">
                <a href="Euro_courses.php" class="view-program">View Courses</a>
            </div><br><br>
        </div>

        <div class="courses">
            <div class="university-logo">
                <img src="images/global_uni.webp" alt="Global College" class="uni-main-image">
            </div>
            <div class="uni-logo-below">
                <img src="images/global-college.png" class="uni-below-image" alt="Global College Logo">
            </div><br>
            <div class="details">
                <h3><a href="Global_college.php">Global College</a></h3>
            </div><br>
            <div class="details">
                <a href="global_courses.php" class="view-program">View Courses</a>
            </div><br><br>
        </div>

        <div class="courses">
            <div class="university-logo">
                <img src="images/UOB_uni.jpg" alt="University of Brighton" class="uni-main-image">
            </div>
            <div class="uni-logo-below">
                <img src="images/uo.png" class="uni-below-image" alt="University of Brighton Logo">
            </div>
            <div class="details">
                <br><h3><a href="brighton_uni.php">University of Brighton</a></h3>
            </div><br>
            <div class="details">
                <a href="brighton_courses.php" class="view-program">View Courses</a>
            </div><br><br>
        </div>

        <div class="courses">
            <div class="university-logo">
                <img src="images/kingston_uni.jpg" alt="Kingston University" class="uni-main-image">
            </div>
            <div class="uni-logo-below">
                <img src="images/Capture.PNG" class="uni-below-image" alt="Kingston University Logo">
            </div><br>
            <div class="details">
                <h3><a href="kingston_uni.php">Kingston University</a></h3>
            </div><br>
            <div class="details">
                <a href="kingston_courses.php" class="view-program">View Courses</a>
            </div><br><br>
        </div>

        <div class="courses">
            <div class="university-logo">
                <img src="images/TSI_uni.jpg" alt="Transport and telecommunication Institute" class="uni-main-image">
            </div>
            <div class="uni-logo-below">
                <img src="images/TSI.png" class="uni-below-image" alt="TSI Logo">
            </div><br>
            <div class="details">
                <h3><a href="tsi.php">TSI</a></h3>
            </div><br>
            <div class="details">
                <a href="tsi_courses.php" class="view-program">View Courses</a>
            </div><br><br>
        </div>
    </div>
</section>
    <section class="homecareer">
        <h1>Career challenges? We'll empower you</h1>
        <div class="button-container">
            <button><a href="career support.php">Career Support</a></button>
        </div>
    </section>
<footer>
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
            <li>Career Support</li>
            <li>Visa Help</li>
            <li>Student Safety</li>
        </div>

        <div class="footer-col">
            <h3>Features</h3>
            <li>Course Suggestions</li>
            <li>University Applications</li>
            <li>Visa Help</li>
            <li>University Checks</li>
        </div>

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