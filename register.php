<html>
<head>
<title>Register Form</title>

<style>

body{
font-family: Arial;
background:#f4f4f4;
text-align:center;
}

form{
background:white;
padding:30px;
width:350px;
margin:auto;
border-radius:8px;
box-shadow:0 0 10px rgba(0,0,0,0.2);
}

input{
width:90%;
padding:10px;
margin:8px;
}

.backbtn{
display:inline-block;
padding:10px 20px;
background:#555;
color:white;
text-decoration:none;
border-radius:5px;
margin:10px;
}

.backbtn:hover{
background:#333;
}
button{
padding:10px 20px;
margin:10px;
border:none;
background:#ff6600;
color:white;
cursor:pointer;
border-radius:5px;
}

button:hover{
background:#e65c00;
}

.back{
background:#555;
}

.back:hover{
background:#333;
}

</style>

</head>

<body>

<h1>SHREE JAGADGURU MOBILES</h1>

<form method="post">

NAME:<br>
<input type="text" name="name" required pattern="[A-Za-z ]{3,}" title="Enter valid name"><br>

EMAIL:<br>
<input type="email" name="email" required><br>

PHONE:<br>
<input type="tel" name="phone" required pattern="[0-9]{10}" title="Enter 10 digit phone number"><br>

CITY:<br>
<input type="text" name="city" required><br><br>

<button type="submit" name="sb">Submit</button>

<button type="reset">Reset</button>

<a href="home1.php" class="backbtn">Back</a>
</form>

<?php

$con = mysqli_connect('localhost:3306','root','root','giveaway');

if(isset($_POST['sb']))
{
$n = $_POST['name'];
$e = $_POST['email'];
$p = $_POST['phone'];
$c = $_POST['city'];

$result = "INSERT INTO users(name,email,phone,city)
VALUES('$n','$e','$p','$c')";

$run = mysqli_query($con,$result);

if($run){

header("Location: coupon.php?email=$e");
exit();

}

}

?>

</body>
</html>