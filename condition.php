<!DOCTYPE html>
<html>
<head>
<title>Giveaway Conditions</title>

<style>

body{
font-family: Arial;
margin:0;
background:#f4f4f4;

}
a{
color:#E1306C;
text-decoration:none;
font-weight:bold;
}

a:hover{
text-decoration:underline;
}

.header{
background:#ff6600;
color:white;
text-align:center;
padding:18px;
font-size:28px;
font-weight:bold;
}

.banner{
background:black;
color:yellow;
padding:10px;
font-size:18px;
}

.container{
text-align:center;
padding:40px;
}

.phone{
width:230px;
margin:20px 0;
}

.rules{
max-width:500px;
margin:auto;
text-align:left;
font-size:18px;
line-height:35px;
}

.notice{
background:#ffe6e6;
border-left:6px solid red;
padding:15px;
margin-top:20px;
font-weight:bold;
color:#990000;
border-radius:6px;
}

.checkbox{
margin-top:20px;
font-weight:bold;
}

button{
padding:14px 35px;
background:#ff6600;
color:white;
border:none;
border-radius:6px;
font-size:18px;
cursor:pointer;
margin-top:25px;
}

button:hover{
background:#e65c00;
}

.timer{
font-size:22px;
font-weight:bold;
color:red;
margin-top:15px;
}

</style>
</head>

<body>

<div class="header">
SHREE JAGADGURU MOBILES GIVEAWAY
</div>

<marquee class="banner">
🎉 BIG GIVEAWAY 🎉 Win Samsung Galaxy S26 Ultra | Limited Time Offer | Participate Now
</marquee>

<div class="container">

<h2>Win Samsung Galaxy S26 Ultra</h2>

<img src="s26ultra-Photoroom.png" class="phone">




<p>Complete the steps below to participate in the giveaway:</p>

<div class="rules">

<ul>
<li>📷 Follow our Instagram page</li>
<li>❤️ Like and share our latest reel</li>
<li>👥 Tag 3 friends in the comments</li>
</ul>

<li>📷 <a href="https://www.instagram.com/shree_jagadguru_mobiles?igsh=MW41YmlteWhnZ2FsOA==" target="_blank">Follow @shree_jagadguru_mobiles</a></li>
<div class="notice">
⚠ NOTICE: On result day, if you are not following our Instagram page, you will NOT be eligible for the giveaway.
</div>

<div class="checkbox">
<label>
<input type="checkbox" id="agree"> I have completed all the steps
</label>
</div>



<center><button onclick="checkAgreement()">I Agree & Continue</button></center>



<script>

function checkAgreement(){

var checkBox = document.getElementById("agree");

if(checkBox.checked){
window.location.href="register.php";
}

else{
alert("Please agree to the terms and conditions");
}

}

</script>

<div class="timer">
⏳ Giveaway Ends In: <span id="countdown"></span>

<script>

var countDownDate = new Date("october 10, 2026 23:59:59").getTime();

var x = setInterval(function() {

var now = new Date().getTime();
var distance = countDownDate - now;

var days = Math.floor(distance / (1000 * 60 * 60 * 24));
var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
var seconds = Math.floor((distance % (1000 * 60)) / 1000);

document.getElementById("countdown").innerHTML =
days + "d " + hours + "h " + minutes + "m " + seconds + "s ";

}, 1000);

</script>

</body>
</html>