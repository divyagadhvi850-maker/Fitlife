<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitLife - Register</title>
<style>
    *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#0b1d3a;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .info_container{
            width:450px;
            background:#162b4d;
            padding:30px;
            border-radius:15px;
            box-shadow:0 0 20px rgba(0,0,0,0.5);
        }

        h2{
            text-align:center;
            color:white;
            margin-bottom:25px;
        }

        input,select{
            width:100%;
            padding:12px;
            margin-bottom:15px;
            border:none;
            border-radius:8px;
            font-size:16px;
        }

        button{
            width:100%;
            padding:14px;
            background:#ff9800;
            color:white;
            border:none;
            border-radius:8px;
            font-size:18px;
            cursor:pointer;
            transition:.3s;
        }

        button:hover{
            background:#ff7b00;
        }

        p{
            text-align:center;
            margin-top:15px;
            color:white;
        }

        a{
            color:#ff9800;
            text-decoration:none;
            font-weight:bold;
        }
</style>
</head>
<body>

<div class="info_container">

<h2>Join FitLife</h2>

<form action="save_user.php" method="POST">

<input type="text" name="fullname" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email Address" required>

<input type="text" name="phone" placeholder="Phone Number" required>

<input type="number" name="age" placeholder="Age" required>

<select name="gender" required>
    <option value="">Select Gender</option>
    <option value="Male">Male</option>
    <option value="Female">Female</option>
    <option value="Other">Other</option>
</select>

<input type="number" step="0.1" name="height" placeholder="Height (cm)" required>

<input type="number" step="0.1" name="weight" placeholder="Weight (kg)" required>

<input type="password" name="password" placeholder="Create Password" required>

<button type="submit">Create Account</button>

</form>

<p>
Already have an account?
<a href="login.php">Login</a>
</p>

</div>

</body>
</html>