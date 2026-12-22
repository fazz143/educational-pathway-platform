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
    <body style="background-color: rgba(243, 242, 242, 0.874);">
      
        <nav id="navbar">
            <a href="index.php">
                <img src="images/Untitled-1-Recovered.png" alt="Link to Home">
            </a>
            <div class="navigation">
            <ul>
        <li><i id="menu-close" class="fa fa-close"></i></li>
        <li><a  href="index.php">Home</a></li>
        <li><a class="active" href="universities.php">Universities</a></li>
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
      
      
      <script>
      window.onscroll = function() {myFunction()};
      
      var navbar = document.getElementById("navbar");
      var sticky = navbar.offsetTop;
      
      function myFunction() {
        if (window.scrollY >= sticky) {
          navbar.classList.add("sticky")
        } 
        else {
          navbar.classList.remove("sticky");
        }
      }
      </script>

<section id ="course-Home">
    <div class="box">
        <h1>Universities</h1>
    </div>
    
</section>

<section id="university-listing">
    <div class="university-grid">
        <div class="university-item">
            <div class="university-logo-container">
                <img src="images/nila.png" class="university-logo-img" alt="Nilai University Logo">
            </div>
            <div class="university-details">
                <h2><a href="Nilai_Uni.php">Nilai University</a></h2>
                <p><i class="fa-solid fa-location-dot"></i> Nilai, Negeri Sembilan, Malaysia</p>
            </div>
            <div class="vertical-hr"></div>
            <div class="university-buttons">
                <a href="Nilai_Courses.php" class="view-courses">View Courses</a>
                <a href="career support.php" class="ask-us">Ask Us</a>
            </div>
        </div>

        <div class="university-item">
            <div class="university-logo-container">
                <img src="images/pilot-academy.png" class="university-logo-img" alt="European Pilot Academy Logo">
            </div>
            <div class="university-details">
                <h2><a href="Euro_uni.php">European Pilot Academy</a></h2>
                <p><i class="fa-solid fa-location-dot"></i> Malta International Airport, LQA 4000, Malta</p>
            </div>
            <div class="vertical-hr"></div>
            <div class="university-buttons">
                <a href="Euro_courses.php" class="view-courses">View Courses</a>
                <a href="career support.php" class="ask-us">Ask Us</a>
            </div>
        </div>

        <div class="university-item">
            <div class="university-logo-container">
                <img src="images/global-college.png" class="university-logo-img" alt="Global College Logo">
            </div>
            <div class="university-details">
                <h2><a href="Global_college.php">Global College</a></h2>
                <p><i class="fa-solid fa-location-dot"></i> SmartCity Malta, Ricasoli SCM 1001, Malta</p>
            </div>
            <div class="vertical-hr"></div>
            <div class="university-buttons">
                <a href="global_Courses.php" class="view-courses">View Courses</a>
                <a href="career support.php" class="ask-us">Ask Us</a>
            </div>
        </div>

        <div class="university-item">
            <div class="university-logo-container">
                <img src="images/uo.png" class="university-logo-img" alt="University of Brighton Logo">
            </div>
            <div class="university-details">
                <h2><a href="brighton_uni.php">University of Brighton</a></h2>
                <p><i class="fa-solid fa-location-dot"></i> Brighton, East Sussex, UK</p>
            </div>
            <div class="vertical-hr"></div>
            <div class="university-buttons">
                <a href="brighton_Courses.php" class="view-courses">View Courses</a>
                <a href="career support.php" class="ask-us">Ask Us</a>
            </div>
        </div>

        <div class="university-item">
            <div class="university-logo-container">
                <img src="images/Capture.PNG" class="university-logo-img" alt="Kingston University Logo">
            </div>
            <div class="university-details">
                <h2><a href="kingston_uni.php">Kingston University</a></h2>
                <p><i class="fa-solid fa-location-dot"></i> Kingston upon Thames, UK</p>
            </div>
            <div class="vertical-hr"></div>
            <div class="university-buttons">
                <a href="kingston_courses.php" class="view-courses">View Courses</a>
                <a href="career support.php" class="ask-us">Ask Us</a>
            </div>
        </div>

        <div class="university-item">
            <div class="university-logo-container">
                <img src="images/TSI.png" class="university-logo-img" alt="TSI Logo">
            </div>
            <div class="university-details">
                <h2><a href="tsi.php">Transport and telecommunication Institute</a></h2>
                <p><i class="fa-solid fa-location-dot"></i> Riga, Latvia</p>
            </div>
            <div class="vertical-hr"></div>
            <div class="university-buttons">
                <a href="TSI_Courses.php" class="view-courses">View Courses</a>
                <a href="career support.php" class="ask-us">Ask Us</a>
            </div>
        </div>

    </div>
</section>

  
<!--footer-->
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

<script>
$('#menu-btn').click(function(){
    $('nav .navigation ul').addClass('active')
});
$('#menu-close').click(function(){
    $('nav .navigation ul').removeClass('active')
});

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>