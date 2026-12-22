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
    position: fixed; /* This makes the element fixed relative to the viewport */
    top: 0;          /* This positions the top of the element at the top of the viewport */
    left: 0;         /* This positions the left of the element at the left of the viewport */
    width: 100%;     /* Make sure it spans the entire width of the viewport */
    z-index: 1000;   /* Ensure it stays on top of other content (adjust the value if needed) */
    /* Add any other existing styles for your navbar here, like background color, padding, etc. */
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

<div class="breadcrumb">
    <a href="universities.php">Universities</a> > 
    <a href="Euro_uni.php">Global College</a> 
</div>


 <div class="university-box"> 
    <div class="content"> 
        <h1>Global College</h1> 
        <p><i class="fa-solid fa-location-dot"></i>  SmartCity Malta, Ricasoli, Malta</p> 
    </div>
    
</div>
<div class="image-container">
    <img src="images/banner_1553751211.png" alt="Nilai University" class="main-image">
    <div class="logo-container">
        <img src="images/global-college.png" alt="Nilai University Logo" class="logo">
    </div>
</div>

<div class="university-description">
    <p>Global College Malta (GCM) stands as a prestigious and forward-thinking private higher education institution in the Mediterranean region, located in SmartCity Malta. With over a decade of experience, GCM is renowned for its exceptional undergraduate and postgraduate courses, delivering a holistic, world-class education. The college's cross-discipline curricula are designed to equip students with the skills and knowledge necessary for highly rewarding careers in today's global market. GCM fosters strong links with local industry, ensuring students gain practical insights and real-world experience, leading to successful career placements in both Maltese and international organizations.</p>
    <p>GCM caters to a diverse student body, including working professionals, by offering flexible evening classes and modular courses. The college emphasizes personalized support, with dedicated student support executives and academic tutors, ensuring each student's academic journey is seamless and successful. The learning environment is vibrant and stimulating, enriched by the varied experiences of students and lecturers who are industry experts and academic scholars. GCM is committed to providing accessible education, offering financial support plans, access to online resources like EBSCO and Moodle, and ensuring its modern campus is equipped to support all students, including those with specific learning needs.</p>
    <div class="top-schools">
        <h2>Global College Malta: Academic Schools</h2>
        <ul>
            <li>School of Business</li>
            <li>School of Economics & Finance</li>
            <li>School of Health & Social Care</li>
            <li>School of Logistics, Operations & Informatics</li>
        </ul>
    </div>
</div>

<div class="why-choose-nilai">
    <h2>Why Choose Global College Malta?</h2>
    <p>Discover the unique advantages of studying at Global College Malta, where quality education meets career-focused development in a global environment.</p>
    <div class="benefits">
        <div class="benefit">
            <i class="fa-solid fa-graduation-cap"></i>
            <h3>Globally Recognized Qualifications</h3>
            <p>Earn qualifications that are accredited by the Malta Further and Higher Education Authority and recognized internationally.</p>
        </div>
        <div class="benefit">
            <i class="fa-solid fa-briefcase"></i>
            <h3>Career-Focused Curriculum</h3>
            <p>Benefit from courses designed to enhance employability, with strong industry links and practical, real-world applications.</p>
        </div>
        <div class="benefit">
            <i class="fa-solid fa-users"></i>
            <h3>Diverse and Inclusive Community</h3>
            <p>Learn in a multicultural environment, with students and faculty from diverse backgrounds, fostering a global perspective.</p>
        </div>
        <div class="benefit">
            <i class="fa-solid fa-clock"></i>
            <h3>Flexible Learning Options</h3>
            <p>Access flexible learning options, including evening classes and modular courses, catering to the needs of working professionals.</p>
        </div>
    </div>
    <a href="global_courses.php" class="explore-courses-btn">Explore the Courses</a>
</div>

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