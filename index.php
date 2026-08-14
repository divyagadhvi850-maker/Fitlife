<?php
session_start();
include("db.php");

// Check Login Status
$isUserLoggedIn = isset($_SESSION['user_id']);
$currentUserName = $isUserLoggedIn ? $_SESSION['user_name'] : "";
$currentUserRole = $isUserLoggedIn ? $_SESSION['role'] : "";
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <!-- ===========================
         WEBSITE META INFORMATION
    ============================ -->

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FitLife | Fitness & Wellness</title>

    <meta name="description"
        content="FitLife helps you achieve your fitness goals with workout plans, healthy nutrition, BMI calculator and fitness guidance.">

    <!-- Website CSS -->
    <link rel="stylesheet" href="style.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>

<body>

<!-- ===================================================
                    WEBSITE HEADER
=================================================== -->

<header id="website_header" class="website_header">

    <nav id="main_navigation" class="main_navigation">

        <!-- Website Logo -->

        <a href="index.php" class="website_logo">

            <i class="fa-solid fa-dumbbell"></i>

            <span>FitLife</span>

        </a>

        <!-- Navigation Menu -->

        <ul class="navigation_menu">

            <li><a href="#">Home</a></li>

            <li><a href="workout.php">Workouts</a></li>

            <li><a href="nutrition.php">Nutrition</a></li>

            <li><a href="bmi.php">BMI</a></li>
            <li><a href="diet.php">Diet</a></li>
            <li><a href="contact.php">Contact</a></li>

        </ul>

        <!-- Right Side Buttons -->

        <div class="navigation_button_area">

            <?php if($isUserLoggedIn){ ?>

                <span class="logged_in_user">

                    <i class="fa-solid fa-user"></i>

                    Welcome,
                    <strong>
                        <?php echo htmlspecialchars($currentUserName); ?>
                    </strong>

                </span>

                <?php if($currentUserRole == "admin"){ ?>

                    <a href="admin_dashboard.php"
                       class="dashboard_button">

                        Admin Panel

                    </a>

                <?php } else { ?>

                    <a href="dashboard.php"
                       class="dashboard_button">

                        Dashboard

                    </a>

                <?php } ?>

                <a href="logout.php"
                   class="logout_button">

                    Logout

                </a>

            <?php } else { ?>

                <a href="login.php"
                   class="login_button">

                    Login

                </a>

                <a href="register.php"
                   class="join_now_button">

                    Join Now

                </a>

            <?php } ?>

        </div>

    </nav>

</header>

<!-- ===================================================
                    HERO SECTION
=================================================== -->

<section id="hero_section" class="hero_section">

    <div class="hero_content_container">

        <h1 class="hero_heading">

            Transform Your Body.
            <br>
            Transform Your Life.

        </h1>

        <p class="hero_description">

            Join India's fastest growing fitness platform and
            achieve your dream body with expert trainers.

        </p>

        <div class="hero_button_group">

            <?php if($isUserLoggedIn){ ?>

                <a href="workout.php"
                   class="primary_button">

                    Start Workout

                </a>

            <?php } else { ?>

                <a href="register.php"
                   class="primary_button">

                    Start Today

                </a>

            <?php } ?>

            <a href="workout.php"
               class="secondary_button">

                Explore Workouts

            </a>

        </div>

    </div>

</section>

<!-- ===================================================
        NEXT PART STARTS FROM FEATURES SECTION
=================================================== -->
<!-- ===================================================
                WHY CHOOSE FITLIFE SECTION
=================================================== -->

<section id="why_choose_fitlife_section" class="why_choose_fitlife_section">

    <div class="section_heading_container">

        <h2 class="section_main_heading">
            Why Choose FitLife?
        </h2>

        <p class="section_sub_heading">
            Everything you need to stay fit, healthy and motivated in one place.
        </p>

    </div>

    <div class="fitness_features_container">

        <!-- Workout Plans Card -->

        <div class="fitness_feature_card">

            <div class="feature_icon_box">

                <i class="fa-solid fa-dumbbell"></i>

            </div>

            <h3 class="feature_card_heading">

                Workout Plans

            </h3>

            <p class="feature_card_description">

                Personalized workouts for beginners and professionals.

            </p>

        </div>

        <!-- Healthy Diet Card -->

        <div class="fitness_feature_card">

            <div class="feature_icon_box">

                <i class="fa-solid fa-utensils"></i>

            </div>

            <h3 class="feature_card_heading">

                Healthy Diet

            </h3>

            <p class="feature_card_description">

                Meal plans created by certified nutritionists.

            </p>

        </div>

        <!-- BMI Tracker Card -->

        <div class="fitness_feature_card">

            <div class="feature_icon_box">

                <i class="fa-solid fa-heart-pulse"></i>

            </div>

            <h3 class="feature_card_heading">

                BMI Tracker

            </h3>

            <p class="feature_card_description">

                Track your fitness journey with BMI calculator.

            </p>

        </div>

    </div>

</section>


<!-- ===================================================
                POPULAR PROGRAMS SECTION
=================================================== -->

<section id="fitness_programs_section" class="fitness_programs_section">

    <div class="section_heading_container">

        <h2 class="section_main_heading">

            Popular Programs

        </h2>

        <p class="section_sub_heading">

            Choose a program according to your fitness goal.

        </p>

    </div>

    <div class="fitness_program_cards_container">

        <!-- Weight Loss -->

        <div class="fitness_program_card">

            <div class="program_icon_box">

                <i class="fa-solid fa-fire"></i>

            </div>

            <h3 class="program_card_heading">

                Weight Loss

            </h3>

            <p class="program_card_description">

                Burn calories and lose fat quickly.

            </p>

            <a href="workout.php"
               class="program_read_more_button">

                Explore Program

            </a>

        </div>

        <!-- Muscle Gain -->

        <div class="fitness_program_card">

            <div class="program_icon_box">

                <i class="fa-solid fa-dumbbell"></i>

            </div>

            <h3 class="program_card_heading">

                Muscle Gain

            </h3>

            <p class="program_card_description">

                Build lean muscles effectively.

            </p>

            <a href="workout.php"
               class="program_read_more_button">

                Explore Program

            </a>

        </div>

        <!-- Yoga -->

        <div class="fitness_program_card">

            <div class="program_icon_box">

                <i class="fa-solid fa-child-reaching"></i>

            </div> ̰

            <h3 class="program_card_heading">

                Yoga

            </h3>

            <p class="program_card_description">
    Improve flexibility and reduce stress.
</p>

<a href="workout.php"
   class="program_read_more_button">
    Explore Program
</a>

</div> <!-- End Yoga Card -->

</div> <!-- End fitness_program_cards_container -->

</section> <!-- End fitness_programs_section -->

<!-- MEMBER TESTIMONIAL SECTION -->
<section id="member_testimonial_section" class="member_testimonial_section">    

            <!-- ===================================================
                MEMBER TESTIMONIAL SECTION
=================================================== -->

        <section id="member_testimonial_section" class="member_testimonial_section">

              <div class="section_heading_container">

          <h2 class="section_main_heading">
            What Our Members Say
        </h2>

        <p class="section_sub_heading">
            Real people. Real fitness transformations.
        </p>

    </div>

    <div class="testimonial_card_container">

        <div class="member_testimonial_card">

            <div class="member_rating">

                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>

            </div>

            <p class="testimonial_message">

                "FitLife completely changed my lifestyle.
                I lost 12 kg in 4 months!"

            </p>

            <h4 class="member_name">

                - Rohan Mehta

            </h4>

        </div>

    </div>

</section>

<!-- ===================================================
                CALL TO ACTION SECTION
=================================================== -->

<section id="join_fitlife_section" class="join_fitlife_section">

    <div class="join_fitlife_container">

        <h2 class="join_fitlife_heading">

            Ready To Become Stronger?

        </h2>

        <p class="join_fitlife_description">

            Join FitLife today and start your journey towards
            a healthier and stronger lifestyle.

        </p>

        <?php if($isUserLoggedIn){ ?>

            <a href="dashboard.php"
               class="join_fitlife_button">

                Go To Dashboard

            </a>

        <?php } else { ?>

            <a href="register.php"
               class="join_fitlife_button">

                Join FitLife Today

            </a>

        <?php } ?>

    </div>

</section>

<!-- ===================================================
                WEBSITE FOOTER
=================================================== -->

<footer id="website_footer" class="website_footer">

    <div class="footer_content_container">

        <!-- Logo -->

        <div class="footer_logo_section">

            <h2 class="footer_logo">

                <i class="fa-solid fa-dumbbell"></i>

                FitLife

            </h2>

            <p class="footer_description">

                Your fitness journey starts here.
                Train smarter, eat healthier and live better.

            </p>

        </div>

        <!-- Quick Links -->

        <div class="footer_links_section">

            <h3 class="footer_heading">

                Quick Links

            </h3>

            <ul class="footer_navigation_links">

                <li><a href="index.php">Home</a></li>

                <li><a href="workout.php">Workouts</a></li>

                <li><a href="nutrition.php">Nutrition</a></li>

                <li><a href="bmi.php">BMI Calculator</a></li>

                <li><a href="contact.php">Contact</a></li>

            </ul>

        </div>

        <!-- Social Media -->

        <div class="footer_social_section">

            <h3 class="footer_heading">

                Follow Us

            </h3>

            <div class="social_media_icons">

                <a href="#" class="social_icon">

                    <i class="fab fa-facebook-f"></i>

                </a>

                <a href="#" class="social_icon">

                    <i class="fab fa-instagram"></i>

                </a>

                <a href="#" class="social_icon">

                    <i class="fab fa-linkedin-in"></i>

                </a>

                <a href="#" class="social_icon">

                    <i class="fab fa-youtube"></i>

                </a>

            </div>

        </div>

    </div>

    <hr class="footer_divider">

    <div class="footer_bottom_section">

        <p class="copyright_text">

            © <?php echo date("Y"); ?>
            FitLife Fitness.
            All Rights Reserved.

        </p>

    </div>

</footer>

<!-- ===================================================
                JAVASCRIPT FILE
=================================================== -->

<script src="script.js"></script>

</body>
</html>