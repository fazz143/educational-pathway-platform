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
        <li><a href="index.php">Home</a></li>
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
    <a href="kingston_uni.php">Kingston University</a> 
</div>


 <div class="university-box"> 
    <div class="content"> 
        <h1>Kingston University</h1> 
        <p><i class="fa-solid fa-location-dot"></i> Kingston upon Thames, UK</p> 
    </div>
    
</div>
<div class="image-container">
    <img src="images/Kingston-University-Campus-View.png" alt="Nilai University" class="main-image">
    <div class="logo-container">
        <img src="images/Capture.PNG" alt="Nilai University Logo" class="logo">
    </div>
</div>

<div class="university-description">
    <p>Kingston University London, established in 1899, is a dynamic institution committed to providing a transformative education that prepares students for the challenges of a rapidly evolving global workforce. The university is renowned for its sector-leading Future Skills campaign, embedding crucial employability skills into every undergraduate course. This innovative approach, informed by research with leading businesses, ensures graduates are highly sought after by employers. Kingston University also excels in research, with a significant portion rated as world-leading or internationally excellent, addressing critical societal issues.</p>
    <p>Located just a short train journey from central London, Kingston University offers a vibrant and diverse community with students from over 140 countries. The university's commitment to high-quality teaching and student experience is evidenced by its TEF Gold ratings in all categories. With strong rankings in various disciplines, including fashion, geography, and social sciences, Kingston provides a rich academic environment. The university's focus on practical application and industry collaboration, coupled with state-of-the-art facilities, fosters a learning experience that is both academically rigorous and professionally relevant.</p>
    <div class="top-faculties">
        <h2>Academic Faculties at Kingston University London</h2>
        <ul>
            <li>Faculty of Art, Design & Architecture</li>
            <li>Faculty of Business and Social Sciences</li>
            <li>Faculty of Health, Social Care & Education</li>
            <li>Faculty of Science, Engineering & Computing</li>
        </ul>
    </div>
</div>

<div class="why-choose-nilai">
    <h2>Why Choose Kingston University London?</h2>
    <p>Experience a transformative education at Kingston University, where future-focused learning meets a vibrant, inclusive community.</p>
    <div class="benefits">
        <div class="benefit">
            <i class="fa-solid fa-graduation-cap"></i>
            <h3>Future Skills Focused Education</h3>
            <p>Develop in-demand skills through our sector-leading Future Skills campaign, ensuring you're ready for the modern workplace.</p>
        </div>
        <div class="benefit">
            <i class="fa-solid fa-briefcase"></i>
            <h3>Career-Driven Learning</h3>
            <p>Benefit from programs designed with industry input, enhancing your employability through practical experience and real-world application.</p>
        </div>
        <div class="benefit">
            <i class="fa-solid fa-globe"></i>
            <h3>Diverse and International Community</h3>
            <p>Join a vibrant, multicultural environment with students from over 140 countries, fostering a global perspective.</p>
        </div>
        <div class="benefit">
            <i class="fa-solid fa-flask"></i>
            <h3>Research-Informed Teaching</h3>
            <p>Learn from world-leading experts and engage with research that addresses significant societal challenges.</p>
        </div>
    </div>
    <a href="kingston_courses.php" class="explore-courses-btn">Explore the Courses</a>
</div>
<!--footer--><footer>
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