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
    <a href="Nilai_Uni.php">Nilai University</a> 
</div>


 <div class="university-box"> 
    <div class="content"> 
        <h1>Nilai University</h1> 
        <p><i class="fa-solid fa-location-dot"></i> Nilai, Negeri Sembilan, Malaysia</p> 
    </div>
    
</div>
<div class="image-container">
    <img src="images/nilai_uni2.webp" alt="Nilai University" class="main-image">
    <div class="logo-container">
        <img src="images/nila.png" alt="Nilai University Logo" class="logo">
    </div>
</div>


<div class="university-description">
    <p>Nilai University, established in 1997 and recognized by the Malaysian Ministry of Higher Education, is committed to providing a comprehensive and globally relevant education.  The institution distinguishes itself through its strong academic programs, particularly its Master of Business Administration, which is highly regarded for its industry connections and practical, career-focused curriculum.  Beyond traditional academics, Nilai University emphasizes holistic student development, incorporating character-building courses and professional development modules to ensure graduates are well-prepared for the demands of the modern workforce.</p>
    <p>Located on a 105-acre campus in serene Nilai, the university offers a unique and enriching learning environment.  With students from over 50 countries, Nilai University fosters a vibrant, international community, promoting cultural exchange and global perspectives.  The university provides a diverse range of programs, from aviation to business, and emphasizes practical experience through supervised field sites and industry collaborations.  This approach, combined with a strong focus on research and state-of-the-art facilities, ensures students gain the skills and knowledge necessary to thrive in an increasingly interconnected world.
    </p>
    <div class="top-faculties">
    <h2>Top Faculties at Nilai University</h2>
    <ul>
         <li>Faculty of Business</li>
        <li>Faculty of Engineering and Technology</li>
        <li>Faculty of Hospitality and Tourism</li>
        <li>Faculty of Humanities and Social Sciences</li>
        <li>Faculty of Applied Sciences</li>
        <li>Faculty of Aircraft Maintenance Engineering</li>
        <li>Faculty of Nursing and Health Sciences</li>
        </ul>
    </div>
</div>


<div class="why-choose-nilai">
    <h2>Why Choose Nilai University?</h2>
    <p>Discover the unique advantages of studying at Nilai University, where academic excellence meets practical preparation for the global stage.</p>
    <div class="benefits">
        <div class="benefit">
            <i class="fa-solid fa-graduation-cap"></i>
            <h3>Globally Recognized Education</h3>
            <p>Receive high-quality education recognized in international rankings and accredited for its strong industry connections.</p>
        </div>
        <div class="benefit">
            <i class="fa-solid fa-briefcase"></i>
            <h3>Career-Focused Curriculum</h3>
            <p>Benefit from programs designed to enhance employability, including industry internships and professional development modules.</p>
        </div>
        <div class="benefit">
            <i class="fa-solid fa-globe"></i>
            <h3>International Campus</h3>
            <p>Experience a vibrant, multicultural environment with students from over 50 countries, preparing you for a global career.</p>
        </div>
        <div class="benefit">
            <i class="fa-solid fa-flask"></i>
            <h3>Practical and Research-Driven</h3>
            <p>Extensively engage in hands-on learning through supervised field sites and contribute to research with state-of-the-art facilities.</p>
        </div>
    </div>
    <a href="nilai_courses.php" class="explore-courses-btn">Explore the Courses</a>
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