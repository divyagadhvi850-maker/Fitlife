<?php

session_start();

include("db.php");

/* =====================================
        USER LOGIN STATUS
===================================== */

$isUserLoggedIn = isset($_SESSION['user_id']);

$userName = "";

if($isUserLoggedIn)
{
    $userName = $_SESSION['user_name'];
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>FitLife | Workout Plans</title>

<link rel="stylesheet" href="style.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>

<body>

<!-- =====================================
            WEBSITE HEADER
===================================== -->

<header class="website_header">

<nav class="main_navigation">

<div class="website_logo">

<i class="fa-solid fa-dumbbell"></i>

FitLife

</div>

<ul class="navigation_menu">

<li><a href="index.php">Home</a></li>

<li><a href="workout.php" class="current_page_link">Workout</a></li>

<li><a href="nutrition.php">Nutrition</a></li>

<li><a href="bmi.php">BMI</a></li>

<li><a href="contact.php">Contact</a></li>

</ul>

<div class="navigation_button_area">

<?php if($isUserLoggedIn){ ?>

<span class="logged_in_user">

Welcome,

<strong>

<?php echo htmlspecialchars($userName); ?>

</strong>

</span>

<a href="dashboard.php" class="dashboard_button">

Dashboard

</a>

<a href="logout.php" class="logout_button">

Logout

</a>

<?php } else { ?>

<a href="login.php" class="login_button">

Login

</a>

<a href="register.php" class="join_now_button">

Join Now

</a>

<?php } ?>

</div>

</nav>

</header>

<!-- =====================================
            WORKOUT HERO
===================================== -->

<section
id="workout_hero_section"
class="workout_hero_section">

<div class="workout_hero_content">

<h1 class="workout_hero_heading">

Choose Your Workout Plan

</h1>

<p class="workout_hero_description">

Whether you're a beginner or an advanced athlete,
FitLife has the perfect workout plan for you.

</p>

</div>

</section>

<!-- =====================================
        WORKOUT PLANS
===================================== -->

<section
id="workout_plans_section"
class="workout_plans_section">

<!-- Beginner Workout -->

<div class="workout_plan_card">

<img
class="workout_plan_image"
src="images/beginner.jpg"
alt="Beginner Workout">

<h3 class="workout_plan_title">

Beginner Workout

</h3>

<p class="workout_plan_description">

Perfect for people starting their fitness journey.
Learn proper form and build a strong foundation.

</p>

<button class="workout_start_button">

Start Now

</button>

</div>

<!-- Weight Loss -->

<div class="workout_plan_card">

<img
class="workout_plan_image"
src="images/weightloss.jpg"
alt="Weight Loss">

<h3 class="workout_plan_title">

Weight Loss

</h3>

<p class="workout_plan_description">

Burn calories, improve endurance,
and lose weight with effective routines.

</p>

<button class="workout_start_button">

Start Now

</button>

</div>

<!-- Muscle Gain -->

<div class="workout_plan_card">

<img
class="workout_plan_image"
src="images/musclegain.jpg"
alt="Muscle Gain">

<h3 class="workout_plan_title">

Muscle Gain

</h3>

<p class="workout_plan_description">

Build lean muscle using progressive overload
and strength training exercises.

</p>

<button class="workout_start_button">

Start Now

</button>

</div>

<!-- =====================================
        STRENGTH TRAINING
===================================== -->

<div class="workout_plan_card">

    <img
        class="workout_plan_image"
        src="images/strength.jpg"
        alt="Strength Training">

    <h3 class="workout_plan_title">

        Strength Training

    </h3>

    <p class="workout_plan_description">

        Increase your strength with compound lifts
        and power-building workouts.

    </p>

    <button class="workout_start_button">

        Start Now

    </button>

</div>

<!-- =====================================
        CARDIO FITNESS
===================================== -->

<div class="workout_plan_card">

    <img
        class="workout_plan_image"
        src="images/cardio.jpg"
        alt="Cardio Fitness">

    <h3 class="workout_plan_title">

        Cardio Fitness

    </h3>

    <p class="workout_plan_description">

        Improve heart health, stamina,
        and overall endurance with cardio workouts.

    </p>

    <button class="workout_start_button">

        Start Now

    </button>

</div>

<!-- =====================================
        FULL BODY WORKOUT
===================================== -->

<div class="workout_plan_card">

    <img
        class="workout_plan_image"
        src="images/fullbody.jpg"
        alt="Full Body Workout">

    <h3 class="workout_plan_title">

        Full Body Workout

    </h3>

    <p class="workout_plan_description">

        Train your complete body in one session
        using balanced full-body exercises.

    </p>

    <button class="workout_start_button">

        Start Now

    </button>

</div>

</section>

<!-- =====================================
        EXERCISE BENEFITS
===================================== -->

<section
id="exercise_benefits_section"
class="exercise_benefits_section">

    <h2 class="exercise_benefits_heading">

        Benefits of Regular Exercise

    </h2>

    <div class="exercise_benefits_container">

        <!-- Benefit 1 -->

        <div class="exercise_benefit_card">

            <div class="benefit_icon">

                💪

            </div>

            <h3 class="benefit_title">

                Build Strength

            </h3>

            <p class="benefit_description">

                Increase muscle power and endurance.

            </p>

        </div>

        <!-- Benefit 2 -->

        <div class="exercise_benefit_card">

            <div class="benefit_icon">

                ❤️

            </div>

            <h3 class="benefit_title">

                Healthy Heart

            </h3>

            <p class="benefit_description">

                Improve cardiovascular fitness.

            </p>

        </div>

        <!-- Benefit 3 -->

        <div class="exercise_benefit_card">

            <div class="benefit_icon">

                ⚡

            </div>

            <h3 class="benefit_title">

                More Energy

            </h3>

            <p class="benefit_description">

                Stay active and productive every day.

            </p>

        </div>

        <!-- Benefit 4 -->

        <div class="exercise_benefit_card">

            <div class="benefit_icon">

                😊

            </div>

            <h3 class="benefit_title">

                Better Lifestyle

            </h3>

            <p class="benefit_description">

                Reduce stress and improve mental health.

            </p>

        </div>

    </div>

</section>

<!-- =====================================
        WEBSITE FOOTER
===================================== -->

<footer class="website_footer">

    <div class="footer_content_container">

        <!-- Logo & Description -->

        <div class="footer_information">

            <h2 class="footer_logo">

                <i class="fa-solid fa-dumbbell"></i>

                FitLife

            </h2>

            <p class="footer_description">

                FitLife helps you achieve your fitness goals through
                personalized workout plans, healthy nutrition guidance,
                and progress tracking.

            </p>

        </div>

        <!-- Quick Links -->

        <div class="footer_quick_links">

            <h3 class="footer_heading">

                Quick Links

            </h3>

            <div class="footer_navigation_links">

                <a href="index.php">Home</a>

                <a href="workout.php">Workout</a>

                <a href="nutrition.php">Nutrition</a>

                <a href="bmi.php">BMI Calculator</a>

                <a href="contact.php">Contact</a>

            </div>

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

            © <?php echo date("Y"); ?> FitLife. All Rights Reserved.

        </p>

    </div>

</footer>

<script src="script.js"></script>

</body>

</html>