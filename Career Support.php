<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edu Pathway - Career Support</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.slim.min.js"></script>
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
    <li><a href="index.php">Home</a></li>
    <li><a href="universities.php">Universities</a></li>
    <li><a class="active" href="Career Support.php">Career Support</a></li>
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

    <div id="main-content">
        <section id="intro-section">
            <div class="intro-content">
                <h1><font face="Gill Sans Extrabold">Navigate career challenges,<br> with our guidance</font></h1>
                <button class="btn-career-support open-form-button">Get Career Support</button>
            </div>
			 
        </section>

        <section id="career-support">
         <span>  <h4> Our Career Support Services</h4></span>
           <h1>Empower Your Career Journey for Greater Success</h1>
            <div class="career-support-box-container">
                <div class="career-support-box">
                    <div class="career-support-details">
                        <h6>Career Mentoring</h6>
                        <p>Get personalized support to hear their problems and guide them towards solutions.</p>
                    </div>
                </div>
                <div class="career-support-box">
                    <div class="career-support-details">
                        <h6>Job & Internship Support</h6>
                        <p>We provide assistance in finding the right job or internship opportunities.</p>
                    </div>
                </div>
                <div class="career-support-box">
                    <div class="career-support-details">
                        <h6>Course Selection Guidance</h6>
                        <p>Choose the right courses based on your career aspirations and skill development needs.</p>
                    </div>
                </div>
				<div class="career-support-box">
                <div class="career-support-details">
                    <h6>Networking Opportunities</h6>
                    <p>Connect with industry professionals and expand your network.</p>
                </div>
            </div>
            <div class="career-support-box">
                <div class="career-support-details">
                    <h6>Skill Development Workshops</h6>
                    <p>Enhance your skills with our targeted workshops.</p>
                </div>
            </div>
            <div class="career-support-box">
                <div class="career-support-details">
                    <h6>Career Advancement Strategies</h6>
                    <p>Get strategic advice for long-term career growth and advancement.</p>
                </div>
            </div>
            </div>
        </section>
    </div>
	<section id="about-container" style="margin-top:-150px">
	 <div class="about-img" style=" border-radius: 10px;">
        <img src="images/new.png" style="border-radius:0 50px 50px 50px;" >
    </div>
    <div class="about-text">
        <h1>Struggling? <font color="orange">You’re not alone on this journey</font></h1> <br>
           <button class="btn-career-support open-form-button">Get Career Support</button>
    </div>
   
</section>


	
	<section class="career-videos">
  <h2 class="section-title">Career Boosters: Explore These Powerful Videos From Aero Launch</h2>
  <div class="video-grid">
    <iframe src="https://www.youtube.com/embed/bdofeiqXjYk" allowfullscreen></iframe>
    <iframe src="https://www.youtube.com/embed/kujFlHSbc0k" allowfullscreen></iframe>
    <iframe src="https://www.youtube.com/embed/n3hdNekIUYE" allowfullscreen></iframe>
    <iframe src="https://www.youtube.com/embed/y6RpDDptGL4" allowfullscreen></iframe>
    <iframe src="https://www.youtube.com/embed/_khNQkZrkWU" allowfullscreen></iframe>
    <iframe src="https://www.youtube.com/embed/lWgJxXiEOQY" allowfullscreen></iframe>
  </div>
</section>


    <div id="career-form" style="display: none;">
        <h2>Get Career Guidance</h2>
        <i id="form-close" class="fa fa-close" style="cursor: pointer; position: absolute; top: 10px; right: 10px;"></i>
        <form id="career-form-data"  action="process_career_form.php" method="post">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="mobile">Mobile Number</label>
                <input type="tel" id="mobile" name="mobile" required>
            </div>
            <div class="form-group">
                <label for="time">Preferred Consultation Time</label>
                <select id="time" name="time">
                    <option value="9am-10am">9:00 AM - 10:00 AM</option>
                    <option value="10am-11am">10:00 AM - 11:00 AM</option>
                    <option value="11am-12pm">11:00 AM - 12:00 PM</option>
                    <option value="12pm-1pm">12:00 PM - 1:00 PM</option>
                    <option value="1pm-2pm">1:00 PM - 2:00 PM</option>
                    <option value="2pm-3pm">2:00 PM - 3:00 PM</option>
                    <option value="3pm-4pm">3:00 PM - 4:00 PM</option>
                    <option value="4pm-5pm">4:00 PM - 5:00 PM</option>
                </select>
            </div>
            <div class="form-group">
                <label for="domain">Select Domain</label>
                <select id="domain" name="domain">
                    <option value="IT">IT</option>
                    <option value="Aviation">Aviation</option>
                    <option value="Finance">Finance</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <input type="hidden" name="student_id" value="<?php echo $_SESSION['student_id']; ?>">
            <div class="form-group">
                <button type="submit">Submit</button>
            </div>
        </form>
    </div>

    <div id="page-overlay"></div>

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
    // Sticky Navbar Script
    window.onscroll = function() {myFunction()};
    var navbar = document.getElementById("navbar");
    if (navbar) {
        var sticky = navbar.offsetTop;
    }

    function myFunction() {
        if (navbar) {
            if (window.scrollY >= sticky) {
                if (navbar.classList) {
                    navbar.classList.add("sticky");
                }
            } else {
                if (navbar.classList) {
                    navbar.classList.remove("sticky");
                }
            }
        }
    }

    // Mobile Menu Toggle
    $(document).ready(function() {
        if ($('#menu-btn').length > 0) {
            $('#menu-btn').click(function() {
                $('nav .navigation ul').addClass('active');
            });
        }
        if ($('#menu-close').length > 0) {
            $('#menu-close').click(function() {
                $('nav .navigation ul').removeClass('active');
            });
        }
    });

    // Career Form Logic
    document.addEventListener('DOMContentLoaded', function() {
        const openFormButtons = document.querySelectorAll('.open-form-button');
        const careerForm = document.getElementById('career-form');
        const formClose = document.getElementById('form-close');
        const pageOverlay = document.getElementById('page-overlay');
        const mainContent = document.getElementById('main-content');
        const careerFormData = document.getElementById('career-form-data');

        const isLoggedIn = <?php echo isset($_SESSION['student_id']) ? 'true' : 'false'; ?>;

        if (openFormButtons) {
            openFormButtons.forEach(button => {
                button.addEventListener('click', function() {
                    if (isLoggedIn) {
                        if (careerForm) careerForm.style.display = 'block';
                        showOverlay();
                    } else {
                        window.location.href = 'student_login.php'; // Redirect to login page
                    }
                });
            });
        }

        if (formClose && careerForm) {
            formClose.addEventListener('click', function() {
                careerForm.style.display = 'none';
                hideOverlay();
            });
        }

        if (careerForm) {
            careerForm.addEventListener('click', function(event) {
                if (event.target === careerForm) {
                    careerForm.style.display = 'none';
                    hideOverlay();
                }
            });
        }

        if (careerFormData) {
            careerFormData.addEventListener('submit', function(event) {
                event.preventDefault();

                const formData = new FormData(careerFormData);

                fetch('process_career_form.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.success); // Display success message in an alert box
                        hideApplicationForm();
                        careerFormData.reset();
                    } else if (data.error) {
                        alert("Error: " + data.error); // Display error message in an alert box
                    } else {
                        alert("An unexpected response occurred."); // Handle unexpected responses
                        console.error("Unexpected response:", data);
                    }
                })
                .catch(error => {
                    alert("An unexpected error occurred: " + error); // Display fetch error in an alert box
                    console.error("Fetch Error:", error);
                });
            });
        }

        function showOverlay() {
            if (pageOverlay && mainContent) {
                pageOverlay.style.display = 'block';
                mainContent.classList.add('blurred');
            }
        }

        function hideOverlay() {
            if (pageOverlay && mainContent) {
                pageOverlay.style.display = 'none';
                mainContent.classList.remove('blurred');
            }
        }

        function hideApplicationForm() {
            const careerForm = document.getElementById('career-form');
            const pageOverlay = document.getElementById('page-overlay');
            const mainContent = document.getElementById('main-content');
            if (careerForm) careerForm.style.display = 'none';
            if (pageOverlay) pageOverlay.style.display = 'none';
            if (mainContent) mainContent.classList.remove('blurred');
        }
    });
</script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>
