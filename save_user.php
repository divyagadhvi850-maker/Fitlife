<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("db.php");

$full_name = $_POST['fullname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$height = $_POST['height'];
$weight = $_POST['weight'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$role = "user";
$profile_image = "default.png";
$fitness_goal = "";

$sql = "INSERT INTO users
(full_name,email,phone,age,gender,password,role,profile_image,fitness_goal,height,weight)
VALUES
('$full_name','$email','$phone','$age','$gender','$password','$role','$profile_image','$fitness_goal','$height','$weight')";

if(mysqli_query($conn,$sql))
{
    echo "<script>
    alert('Registration Successful');
    window.location='login.php';
    </script>";
}
else
{
    echo "Database Error : ".mysqli_error($conn);
}

mysqli_close($conn);
?>