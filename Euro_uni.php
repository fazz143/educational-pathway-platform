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
    <a href="Euro_uni.php">European Pilot Academy</a> 
</div>


 <div class="university-box"> 
    <div class="content"> 
        <h1>European Pilot Academy</h1> 
        <p><i class="fa-solid fa-location-dot"></i>  Malta International Airport, Malta</p> 
    </div>
    
</div>
<div class="image-container">
    <img src="images/euro2.jpg" alt="Nilai University" class="main-image">
    <div class="logo-container">
        <img src="images/pilot-academy.png" alt="Nilai University Logo" class="logo">
    </div>
</div>


<div class="university-description">
    <p>European Pilot Academy (EPA) is a leading institution for aspiring pilots, located at Malta International Airport and certified under EASA regulations. Founded in 1993, EPA has over 30 years of experience and has trained more than 3,500 pilots from around the globe. The academy is known for its expert instructors, modern aircraft, and state-of-the-art facilities, providing a professional and student-focused learning environment. EPA offers a flexible modular training approach, catering to both hobbyists and those aiming for an airline career, with programs ranging from Private Pilot License (PPL) to the full “Zero to Airline” pathway.</p>
    <p>EPA’s strategic location in Malta offers real-world aviation exposure with excellent flying weather, making it ideal for consistent training. The academy emphasizes practical experience and personalized support, ensuring students achieve their goals. With a strong track record of successful graduates and a commitment to excellence, EPA is a gateway to a rewarding career in aviation. The academy’s modern fleet, including Tecnam and Piper aircraft, along with advanced flight simulators, provides students with a comprehensive training experience. Additionally, EPA fosters a supportive community, as highlighted by numerous testimonials from past students who praise the professional team, engaging training, and positive learning environment.</p>
    <div class="top-faculties">
        <h2>European Pilot Academy: Training and Services</h2>
        <ul>
            <li>Private Pilot License (PPL) Training</li>
            <li>Commercial Pilot License (CPL) Training</li>
            <li>Instrument Rating (IR) and Multi-Engine Rating (ME) Training</li>
            <li>Airline Transport Pilot License (ATPL) Training ("Zero to Airline" Pathway)</li>
            <li>Flight Simulator Training</li>
            <li>Trial Flight Experiences (Tecnam and Piper Aircraft)</li>
            <li>Aircraft Type Specific Training (Tecnam and Piper)</li>
            <li>Advanced Training (UPRT, Night Rating, Flight Instructor Rating)</li>
        </ul>
    </div>
</div>


<div class="why-choose-nilai">
    <h2>Why Choose European Pilot Academy?</h2>
<p>Discover the unique advantages of choosing European Pilot Academy, where professional flight training meets a pathway to a rewarding aviation career.</p>
<div class="benefits">
    <div class="benefit">
        <i class="fa-solid fa-plane"></i>
        <h3>EASA Certified Training</h3>
        <p>Receive training that meets the rigorous standards of the European Aviation Safety Agency, ensuring globally recognized qualifications.</p>
    </div>
    <div class="benefit">
        <i class="fa-solid fa-user-tie"></i>
        <h3>Expert Instructors and Modern Facilities</h3>
        <p>Learn from experienced instructors using state-of-the-art aircraft and simulators, providing a professional and effective learning environment.</p>
    </div>
    <div class="benefit">
        <i class="fa-solid fa-map-marked-alt"></i>
        <h3>Strategic Location in Malta</h3>
        <p>Benefit from a prime location with excellent flying weather and real-world aviation exposure at Malta International Airport.</p>
    </div>
    <div class="benefit">
        <i class="fa-solid fa-route"></i>
        <h3>Flexible Modular Training</h3>
        <p>Tailor your training to your goals, whether you're starting with a PPL or pursuing the full "Zero to Airline" pathway.</p>
    </div>
</div>
<a href="euro_courses.php" class="explore-courses-btn">Explore the Courses</a>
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