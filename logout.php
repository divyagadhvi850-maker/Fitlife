<?php

session_start();

/* Logout user */
session_unset();
session_destroy();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Logout - FitLife</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="logout-page">

        <div class="logout-box">

            <div class="logout-icon">
                ✓
            </div>

            <h1>Logged Out</h1>

            <p>
                You have been successfully logged out of FitLife.
            </p>

            <div class="logout-buttons">

                <a href="login.php" class="login-button">
                    Login Again
                </a>

                <a href="index.php" class="home-button">
                    Go to Home
                </a>

            </div>

        </div>

    </div>

</body>

</html>