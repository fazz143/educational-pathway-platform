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
    <a href="brighton_uni.php">University of Brighton</a> 
</div>


 <div class="university-box"> 
    <div class="content"> 
        <h1>University of Brighton</h1> 
        <p><i class="fa-solid fa-location-dot"></i>  Brighton, East Sussex, UK</p> 
    </div>
    
</div>
<div class="image-container">
    <img src="images/uobi.jpg" alt="Nilai University" class="main-image">
    <div class="logo-container">
        <img src="images/uo.png" alt="Nilai University Logo" class="logo">
    </div>
</div>
<div class="university-description">
    <p>The University of Brighton, with its roots in 1850s Brighton, has evolved into a dynamic and diverse institution across the south coast of England. Embracing core values of inclusivity, sustainability, creativity, and partnership, Brighton offers a transformative educational experience. The university is committed to empowering students with practical skills, critical thinking, and knowledge to make a positive impact on the world, supported by a vibrant and diverse community.</p>
    <p>Brighton's dedication to research and knowledge exchange tackles global challenges and improves lives, providing students the opportunity to learn alongside world-leading experts. The university's contextual offer system ensures fairness and inclusivity, recognizing individual circumstances alongside academic achievements. With a focus on real-world relevance, Brighton's strong partnerships with businesses and organizations provide students with valuable industry insights and career opportunities. The university's commitment to supporting commuter students and fostering a sense of belonging from the moment an offer is accepted highlights its student-centered approach.</p>
    <div class="top-faculties">
        <h2>Academic Areas at the University of Brighton</h2>
        <ul>
            <li>Arts and Humanities</li>
            <li>Business</li>
            <li>Education</li>
            <li>Health and Social Sciences</li>
            <li>Science and Engineering</li>
        </ul>
    </div>
</div>

<div class="why-choose-nilai">
    <h2>Why Choose the University of Brighton?</h2>
    <p>Discover the transformative education and vibrant community at the University of Brighton, where you're empowered to make a positive impact.</p>
    <div class="benefits">
        <div class="benefit">
            <i class="fa-solid fa-users"></i>
            <h3>Inclusive and Diverse Community</h3>
            <p>Join a dynamic and diverse community that champions inclusivity and supports positive change in society.</p>
        </div>
        <div class="benefit">
            <i class="fa-solid fa-lightbulb"></i>
            <h3>Creative and Innovative Learning</h3>
            <p>Engage in a creative learning environment that fosters innovation and develops radical, exciting opportunities.</p>
        </div>
        <div class="benefit">
            <i class="fa-solid fa-globe"></i>
            <h3>Research with Global Impact</h3>
            <p>Learn alongside world-leading experts and contribute to research tackling global challenges.</p>
        </div>
        <div class="benefit">
            <i class="fa-solid fa-briefcase"></i>
            <h3>Career-Focused Opportunities</h3>
            <p>Benefit from strong industry partnerships and gain practical skills that prepare you for a successful career.</p>
        </div>
    </div>
    <a href="brighton_courses.php" class="explore-courses-btn">Explore the Courses</a>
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