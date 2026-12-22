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
    <a href="TSI.php">Transport and telecommunication Institute</a> 
</div>


 <div class="university-box"> 
    <div class="content"> 
        <h1>Transport and telecommunication Institute</h1> 
        <p><i class="fa-solid fa-location-dot"></i> Riga, Latvia</p> 
    </div>
    
</div>
<div class="image-container">
    <img src="images/tsi uni.jpg" alt="Nilai University" class="main-image">
    <div class="logo-container">
        <img src="images/TSI.png" alt="Nilai University Logo" class="logo">
    </div>
</div>

<div class="university-description">
    <p>Transport and Telecommunication Institute (TSI), a leading private technical university in Latvia, is dedicated to providing high-quality, applied education in STEM fields. With a focus on innovation and industry relevance, TSI offers unique study programs, including the only AI and data analytics courses in Latvia. The university's commitment to practical learning is demonstrated through its modern facilities, including 20 labs and specialized aviation training centers. TSI fosters an international environment with a diverse faculty and student body, preparing graduates for successful careers in a globalized world.</p>
    <p>TSI's strategic vision emphasizes leadership in the Baltic Sea region, driven by values of ambition, excellence, equity, social responsibility, and openness. The university's strong industry partnerships, with over 300 business partners and 10,200 graduates, ensure that students gain valuable networking opportunities and practical experience. Accredited for a maximum period and recognized in prestigious global rankings, TSI stands out for its commitment to quality education and research, supported by its Innovation and Entrepreneurship Center and various exchange programs like Erasmus+.</p>
    <div class="top-faculties">
        <h2>Academic Areas at TSI</h2>
        <ul>
            <li>Faculty of Computer Science and Telecommunications</li>
            <li>Faculty of Management Science</li>
            <li>Faculty of Transport and Logistics</li>
            <li>Faculty of Aviation</li>
        </ul>
    </div>
</div>

<div class="why-choose-nilai">
    <h2>Why Choose Transport and Telecommunication Institute (TSI)?</h2>
    <p>Discover the unique advantages of studying at TSI, where innovative education meets practical, industry-relevant training.</p>
    <div class="benefits">
        <div class="benefit">
            <i class="fa-solid fa-graduation-cap"></i>
            <h3>Industry-Relevant, Accredited Education</h3>
            <p>Receive high-quality, accredited education with unique programs in AI and data analytics, preparing you for in-demand careers.</p>
        </div>
        <div class="benefit">
            <i class="fa-solid fa-briefcase"></i>
            <h3>Practical Experience and Networking</h3>
            <p>Benefit from modern labs, industry partnerships, and career support, ensuring you gain hands-on experience and valuable connections.</p>
        </div>
        <div class="benefit">
            <i class="fa-solid fa-globe"></i>
            <h3>International and Diverse Environment</h3>
            <p>Study in a multicultural setting with a diverse faculty and student body, fostering a global perspective and cross-cultural skills.</p>
        </div>
        <div class="benefit">
            <i class="fa-solid fa-flask"></i>
            <h3>Innovative and Research-Driven Learning</h3>
            <p>Engage with cutting-edge technologies and research through modern facilities and specialized centers, enhancing your learning experience.</p>
        </div>
    </div>
    <a href="TSI_courses.php" class="explore-courses-btn">Explore the Courses</a>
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