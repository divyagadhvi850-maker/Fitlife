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

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>FitLife | Nutrition</title>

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

<li>

<a href="index.php">

Home

</a>

</li>

<li>

<a href="workout.php">

Workout

</a>

</li>

<li>

<a href="nutrition.php"
class="current_page_link">

Nutrition

</a>

</li>

<li>

<a href="bmi.php">

BMI

</a>

</li>

<li>

<a href="contact.php">

Contact

</a>

</li>

</ul>

<div class="navigation_button_area">

<?php if($isUserLoggedIn){ ?>

<span class="logged_in_user">

Welcome,

<strong>

<?php echo htmlspecialchars($userName); ?>

</strong>

</span>

<a href="dashboard.php"
class="dashboard_button">

Dashboard

</a>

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

<!-- =====================================
            NUTRITION HERO
===================================== -->

<section
id="nutrition_hero_section"
class="nutrition_hero_section">

<div class="nutrition_hero_content">

<h1 class="nutrition_hero_heading">

Smart Nutrition For Better Health

</h1>

<p class="nutrition_hero_description">

Learn what your body needs to stay fit.

Eat healthy, stay active, and transform your lifestyle with FitLife.

</p>

</div>

</section>

<!-- =====================================
        NUTRITION INFORMATION
===================================== -->

<section
id="nutrition_information_section"
class="nutrition_information_section">

<!-- Protein -->

<div class="nutrition_information_card">

<img
class="nutrition_card_image"
src="images/protein.jpg"
alt="Protein">

<h3 class="nutrition_card_heading">

Proteins

</h3>

<p class="nutrition_card_description">

Helps in muscle growth and repair.

<br><br>

Examples:

Eggs, Paneer, Dal, Nuts

</p>

</div>

<!-- Carbohydrates -->

<div class="nutrition_information_card">

<img
class="nutrition_card_image"
src="images/carbohydrates.jpg"
alt="Carbohydrates">

<h3 class="nutrition_card_heading">

Carbohydrates

</h3>

<p class="nutrition_card_description">

Provides energy for daily activities.

<br><br>

Examples:

Rice, Roti, Fruits

</p>

</div>

<!-- Healthy Fats -->

<div class="nutrition_information_card">

<img
class="nutrition_card_image"
src="images/healthy-fats.jpg"
alt="Healthy Fats">

<h3 class="nutrition_card_heading">

Healthy Fats

</h3>

<p class="nutrition_card_description">

Supports hormones and body functions.

<br><br>

Examples:

Seeds, Dry Fruits, Olive Oil

</p>

</div>

<!-- =====================================
        END NUTRITION INFORMATION
===================================== -->

</section>

<!-- =====================================
        HEALTHY EATING TIPS
===================================== -->

<section
id="healthy_eating_tips_section"
class="healthy_eating_tips_section">

<div class="section_heading_container">

<h2 class="section_main_heading">

Healthy Eating Tips

</h2>

<p class="section_sub_heading">

Simple habits that can improve your health every day.

</p>

</div>

<div class="healthy_tips_container">

<div class="healthy_tip_card">

<i class="fa-solid fa-glass-water"></i>

<h3 class="healthy_tip_heading">

Stay Hydrated

</h3>

<p class="healthy_tip_description">

Drink at least 2–3 litres of water every day
to keep your body hydrated.

</p>

</div>

<div class="healthy_tip_card">

<i class="fa-solid fa-apple-whole"></i>

<h3 class="healthy_tip_heading">

Eat Fresh Foods

</h3>

<p class="healthy_tip_description">

Include fruits and vegetables in your daily
diet for essential vitamins and minerals.

</p>

</div>

<div class="healthy_tip_card">

<i class="fa-solid fa-bowl-food"></i>

<h3 class="healthy_tip_heading">

Balanced Diet

</h3>

<p class="healthy_tip_description">

Maintain a balance of proteins,
carbohydrates and healthy fats in every meal.

</p>

</div>

</div>

</section>

<!-- =====================================
        CALL TO ACTION
===================================== -->

<section
id="nutrition_cta_section"
class="nutrition_cta_section">

<div class="nutrition_cta_container">

<h2 class="nutrition_cta_heading">

Ready To Eat Healthy?

</h2>

<p class="nutrition_cta_description">

Start your healthy lifestyle today with
FitLife's nutrition guidance.

</p>

<a href="register.php"
class="nutrition_cta_button">

Join Now

</a>

</div>

</section>

<!-- =====================================
        WEBSITE FOOTER
===================================== -->

<footer class="website_footer">

<div class="footer_content_container">

<div class="footer_information">

<h2 class="footer_logo">

<i class="fa-solid fa-dumbbell"></i>

FitLife

</h2>

<p class="footer_description">

Healthy food, smart nutrition and a better
lifestyle with FitLife.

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

© <?php echo date("Y"); ?> FitLife. All Rights Reserved.

</p>

</div>

</footer>

</body>

</html>