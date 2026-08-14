<?php
include("connection.php");
?>

<!DOCTYPE html>
<html>

<head>

<title>FitLife - BMI Calculator</title>

<link rel="stylesheet" href="style.css">

</head>


<body>


<header class="bmi-header">

<h1>FitLife</h1>


<nav class="bmi-menu">

<a href="index.php">Home</a>
<a href="workout.php">Workout</a>
<a href="diet.php">Diet</a>
<a href="nutrition.php">Nutrition</a>
<a href="bmi.php">BMI</a>
<a href="contact.php">Contact</a>

</nav>

</header>



<section class="bmi-section">


<div class="bmi-box">


<h2>BMI Calculator</h2>


<input 
id="weight"
type="number"
placeholder="Weight (kg)"
>


<input 
id="height"
type="number"
placeholder="Height (cm)"
>


<button onclick="calculateBMI()">
Calculate BMI
</button>



<h3 id="bmi-result"></h3>


</div>


</section>



<script>

function calculateBMI(){

let weight=document.getElementById("weight").value;

let height=document.getElementById("height").value/100;


let bmi=weight/(height*height);


document.getElementById("bmi-result").innerHTML =
"Your BMI is: " + bmi.toFixed(2);

}

</script>



</body>

</html>