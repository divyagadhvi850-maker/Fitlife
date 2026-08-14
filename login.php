
<?php
session_start();
include("db.php");

// Login Process
if(isset($_POST['login']))
{
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1)
    {
        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password']))
        {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];

            echo "<script>
                    alert('Login Successful');
                    window.location='index.php';
                  </script>";
            exit();
        }
        else
        {
            echo "<script>alert('Incorrect Password');</script>";
        }
    }
    else
    {
        echo "<script>alert('Email not registered');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FitLife | Login</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="login-page">

    <div class="login-box">

        <div class="logo">
            🏆 <span>FitLife</span>
        </div>

        <h2>Welcome Back</h2>

        <form action="" method="POST">

            <input
                type="email"
                name="email"
                placeholder="Enter Email"
                required
            >
                <br><br>
            <input
                type="password"
                name="password"
                placeholder="Enter Password"
                required
            >
            <br><br>
            <button
                type="submit"
                name="login"
                class="btn"
            >
                Login
            </button>

        </form>

        <p>
            Don't have an account?
            <a href="register.php">Register</a>
        </p>

    </div>

</div>

</body>
</html>

 