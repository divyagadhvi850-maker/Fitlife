<?php

session_start();

/* Check if user is logged in */

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();

}

/* Get user name */

$user_name = $_SESSION['user_name'] ?? "User";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - FitLife</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <!-- HEADER -->

    <header class="dashboard-header">

        <div class="logo">
            FitLife
        </div>

        <a href="logout.php" class="logout-button">
            Logout
        </a>

    </header>


    <!-- DASHBOARD -->

    <main class="dashboard">

        <div class="welcome">

            <h1>
                Welcome, <?php echo htmlspecialchars($user_name); ?>!
            </h1>

            <p>
                Start your fitness journey and stay healthy with FitLife.
            </p>

        </div>


        <!-- DASHBOARD CARDS -->

        <div class="dashboard-cards">


            <!-- WORKOUT -->

            <div class="dashboard-card">

                <div class="card-icon">
                    🏋️
                </div>

                <h2>Workout</h2>

                <p>
                    Explore workout plans and exercises
                    designed for your fitness goals.
                </p>

                <a href="workout.php">
                    View Workout
                </a>

            </div>


            <!-- NUTRITION -->

            <div class="dashboard-card">

                <div class="card-icon">
                    🥗
                </div>

                <h2>Nutrition</h2>

                <p>
                    Learn about healthy food and
                    nutrition for a better lifestyle.
                </p>

                <a href="nutrition.php">
                    View Nutrition
                </a>

            </div>


            <!-- BMI -->

            <div class="dashboard-card">

                <div class="card-icon">
                    ⚖️
                </div>

                <h2>BMI Calculator</h2>

                <p>
                    Calculate your BMI and understand
                    your current weight category.
                </p>

                <a href="bmi.php">
                    Calculate BMI
                </a>

            </div>


            <!-- DIET -->

            <div class="dashboard-card">

                <div class="card-icon">
                    🍎
                </div>

                <h2>Diet Plans</h2>

                <p>
                    Discover simple diet plans and
                    healthy eating tips.
                </p>

                <a href="diet.php">
                    View Diet
                </a>

            </div>


        </div>

    </main>

</body>

</html>