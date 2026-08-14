<header class="website-header">

<div class="website-container">

<a href="index.php" class="website-logo">
FitLife
</a>

<nav class="main-navigation">

<ul class="navigation-menu">

<li><a href="index.php">Home</a></li>

<li><a href="workout.php">Workout</a></li>

<li><a href="nutrition.php">Nutrition</a></li>

<li><a href="bmi.php">BMI</a></li>

<li><a href="contact.php">Contact</a></li>

</ul>

</nav>

<div class="navigation-buttons">

<?php if(isset($_SESSION['username'])): ?>

<a href="dashboard.php" class="login-button">
Dashboard
</a>

<a href="logout.php" class="join-button">
Logout
</a>

<?php else: ?>

<a href="login.php" class="login-button">
Login
</a>

<a href="register.php" class="join-button">
Join Now
</a>

<?php endif; ?>

</div>

</div>

</header>