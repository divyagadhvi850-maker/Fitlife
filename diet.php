<?php

session_start();

include("db.php");

/* ==============================
        USER LOGIN CHECK
============================== */

$isUserLoggedIn = isset($_SESSION['user_id']);

$userName = "";

if($isUserLoggedIn){
    $userName = $_SESSION['user_name'];
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>FitLife | Diet Plans</title>

<link rel="stylesheet" href="style.css">

<link rel="preconnect" href="https://fonts.googleapis.com">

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

<li><a href="workout.php">Workout</a></li>

<li><a href="nutrition.php">Nutrition</a></li>

<li><a href="diet.php" class="current_page_link">Diet</a></li>

<li><a href="bmi.php">BMI</a></li>

<li><a href="contact.php">Contact</a></li>

</ul>

<div class="navigation_button_area">

<?php if($isUserLoggedIn){ ?>

<span class="logged_in_user">

Welcome,

<strong><?php echo htmlspecialchars($userName); ?></strong>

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
            HERO SECTION
===================================== -->

<section
id="diet_hero_section"
class="diet_hero_section">

<div class="diet_hero_content">

<h1 class="diet_hero_heading">

Eat Healthy.<br>

Stay Strong.

</h1>

<p class="diet_hero_description">

Healthy food is the first step toward a healthier,
stronger and happier life.

</p>

<a href="#diet_plan_section"
class="diet_explore_button">

Explore Diet Plans

</a>

</div>

</section>

<!-- =====================================
        DIET PLANS
===================================== -->

<section
id="diet_plan_section"
class="diet_plan_section">

<div class="section_heading_container">

<h2 class="section_main_heading">

Popular Diet Plans

</h2>

<p class="section_sub_heading">

Choose the perfect meal plan according to your goal.

</p>

</div>

<div class="diet_cards_container">

<!-- CARD 1 -->

<div class="diet_plan_card">

<img

class="diet_plan_image"

src="https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=900"

alt="Weight Loss">

<h3 class="diet_plan_title">

Weight Loss Diet

</h3>

<p class="diet_plan_description">

Balanced meals with fewer calories to
burn fat naturally.

</p>

<a href="#" class="diet_plan_button">

View Plan

</a>

</div>

<!-- CARD 2 -->

<div class="diet_plan_card">

<img

class="diet_plan_image"

src="https://images.unsplash.com/photo-1532550907401-a500c9a57435?w=900"

alt="Muscle Gain">

<h3 class="diet_plan_title">

Muscle Gain Diet

</h3>

<p class="diet_plan_description">

High-protein meals that help
build lean muscles faster.

</p>

<a href="#" class="diet_plan_button">

View Plan

</a>

</div>

<!-- CARD 3 -->

<div class="diet_plan_card">

<img

class="diet_plan_image"

src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=900"

alt="Healthy Lifestyle">

<h3 class="diet_plan_title">

Healthy Lifestyle

</h3>

<p class="diet_plan_description">

Maintain a balanced diet for
long-term health and fitness.

</p>

<a href="#" class="diet_plan_button">

View Plan

</a>

</div>
        <!-- CARD 4 -->

        <div class="diet_plan_card">

            <img
            class="diet_plan_image"
            src="https://images.unsplash.com/photo-1482049016688-2d3e1b311543?w=900"
            alt="Vegetarian Diet">

            <h3 class="diet_plan_title">

                Vegetarian Diet

            </h3>

            <p class="diet_plan_description">

                Rich in vegetables, fruits, legumes and dairy
                to keep your body healthy and energetic.

            </p>

            <a href="#" class="diet_plan_button">

                View Plan

            </a>

        </div>

        <!-- CARD 5 -->

        <div class="diet_plan_card">

            <img
            class="diet_plan_image"
            src="https://images.unsplash.com/photo-1498837167922-ddd27525d352?w=900"
            alt="High Protein Diet">

            <h3 class="diet_plan_title">

                High Protein Diet

            </h3>

            <p class="diet_plan_description">

                Chicken, eggs, paneer and beans help build
                muscles and speed up recovery.

            </p>

            <a href="#" class="diet_plan_button">

                View Plan

            </a>

        </div>

        <!-- CARD 6 -->

        <div class="diet_plan_card">

            <img
            class="diet_plan_image"
            src="https://images.unsplash.com/photo-1511690743698-d9d85f2fbf38?w=900"
            alt="Balanced Diet">

            <h3 class="diet_plan_title">

                Balanced Diet

            </h3>

            <p class="diet_plan_description">

                A perfect mix of carbohydrates, proteins,
                healthy fats, vitamins and minerals.

            </p>

            <a href="#" class="diet_plan_button">

                View Plan

            </a>

        </div>

    </div>

</section>

<!-- =====================================
        HEALTHY FOOD TIPS
===================================== -->

<section class="healthy_food_tips_section">

    <div class="section_heading_container">

        <h2 class="section_main_heading">

            Daily Healthy Food Tips

        </h2>

        <p class="section_sub_heading">

            Simple habits that make a big difference.

        </p>

    </div>

    <div class="healthy_food_tip_container">

        <div class="healthy_food_tip_card">

            <i class="fa-solid fa-apple-whole"></i>

            <h3>Eat Fresh Fruits</h3>

            <p>

                Include seasonal fruits every day
                for vitamins and antioxidants.

            </p>

        </div>

        <div class="healthy_food_tip_card">

            <i class="fa-solid fa-carrot"></i>

            <h3>Green Vegetables</h3>

            <p>

                Vegetables provide fibre,
                minerals and essential nutrients.

            </p>

        </div>

        <div class="healthy_food_tip_card">

            <i class="fa-solid fa-glass-water"></i>

            <h3>Drink Water</h3>

            <p>

                Drink at least 2–3 litres of water
                every day.

            </p>

        </div>

        <div class="healthy_food_tip_card">

            <i class="fa-solid fa-seedling"></i>

            <h3>Healthy Snacks</h3>

            <p>

                Replace junk food with nuts,
                seeds and fresh fruits.

            </p>

        </div>

    </div>

</section>

<!-- =====================================
        WATER SECTION
===================================== -->

<!-- =====================================
        NUTRITION STATISTICS
===================================== -->

<section class="nutrition_statistics_section">

    <div class="statistics_card">

        <h2 class="statistics_number">150+</h2>

        <p class="statistics_title">
            Healthy Recipes
        </p>

    </div>

    <div class="statistics_card">

        <h2 class="statistics_number">50+</h2>

        <p class="statistics_title">
            Diet Plans
        </p>

    </div>

    <div class="statistics_card">

        <h2 class="statistics_number">25K+</h2>

        <p class="statistics_title">
            Happy Members
        </p>

    </div>

    <div class="statistics_card">

        <h2 class="statistics_number">98%</h2>

        <p class="statistics_title">
            Success Rate
        </p>

    </div>

</section>


<!-- =====================================
        MEMBER TESTIMONIAL
===================================== -->

<section class="diet_testimonial_section">

    <div class="section_heading_container">

        <h2 class="section_main_heading">

            Success Story

        </h2>

        <p class="section_sub_heading">

            Our members love their healthy lifestyle.

        </p>

    </div>

    <div class="member_testimonial_card">

        <div class="member_rating">

            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>

        </div>

        <p class="testimonial_message">

            "Following the FitLife diet plan completely
            changed my eating habits. I lost 10 kg
            naturally and now I feel healthier,
            stronger and more energetic than ever."

        </p>

        <h3 class="member_name">

            — Priya Sharma

        </h3>

    </div>

</section>


<!-- =====================================
        CALL TO ACTION
===================================== -->

<section class="diet_join_section">

    <div class="diet_join_container">

        <h2 class="diet_join_heading">

            Start Your Healthy Journey Today

        </h2>

        <p class="diet_join_description">

            Choose a healthy diet, stay active,
            and transform your life with FitLife.

        </p>

        <?php if(!$isUserLoggedIn){ ?>

            <a href="register.php"
            class="join_now_button">

                Join Now

            </a>

        <?php }else{ ?>

            <a href="dashboard.php"
            class="dashboard_button">

                Go To Dashboard

            </a>

        <?php } ?>

    </div>

</section>


<!-- =====================================
        WEBSITE FOOTER
===================================== -->

<footer class="website_footer">

    <div class="footer_content_container">

        <div>

            <h2 class="footer_logo">

                <i class="fa-solid fa-dumbbell"></i>

                FitLife

            </h2>

            <p class="footer_description">

                Helping people build a healthier,
                stronger and happier lifestyle through
                proper nutrition and fitness.

            </p>

        </div>

        <div>

            <h3 class="footer_heading">

                Quick Links

            </h3>

            <div class="footer_navigation_links">

                <a href="index.php">Home</a>

                <a href="workout.php">Workout</a>

                <a href="nutrition.php">Nutrition</a>

                <a href="diet.php">Diet</a>

                <a href="bmi.php">BMI</a>

                <a href="contact.php">Contact</a>

            </div>

        </div>

        <div>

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

            © 2026 FitLife Fitness. All Rights Reserved.

        </p>

    </div>

</footer>

</body>
</html>