<?php
$email = $_GET['email'];
?>

<html>
<head>
<title>Your Coupon</title>

<link rel="stylesheet" href="loading.css">

<style>

body{
font-family:Arial;
text-align:center;
background:#f4f4f4;
}
#coupon{
    font-size:30px;
    font-weight:bold;
    color:green;
    margin-top:20px;
    opacity:0;
    transform:scale(0.5);
    transition:all 0.6s ease;
}

#coupon.show{
    opacity:1;
    transform:scale(1.2);
    animation:pop 0.6s ease;
}

@keyframes pop{
    0%{transform:scale(0.5);}
    50%{transform:scale(1.3);}
    100%{transform:scale(1);}
}

.backbtn{
display:inline-block;
margin-top:20px;
padding:10px 25px;
background:#555;
color:white;
text-decoration:none;
border-radius:6px;
font-size:16px;
transition:0.3s;
}

.backbtn:hover{
background:#333;
transform:scale(1.05);
}

.box{
background:white;
width:400px;
margin:auto;
padding:40px;
margin-top:100px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,0.2);
}


button{
padding:12px 25px;
background:#ff6600;
border:none;
color:white;
font-size:18px;
border-radius:6px;
cursor:pointer;
}

button:hover{
background:#e65c00;
}

</style>

</head>

<body>

<div class="box">

<h2>🎉 Registration Successful</h2>

<p>Click below to generate your coupon</p>

<button id="couponBtn" onclick="generateCoupon()">Get Coupon</button>

<div id="loading" style="display:none;">
    <div class="spinner"></div>
    <p>sending your coupon...</p>
</div>


<button id="saveBtn" onclick="saveCoupon()" style="display:none;margin-top:15px;">
Save & Get Coupon
</button>


<a href="home1.php" class="backbtn">Back</a>
<div id="coupon"></div>

<script>

var generatedCode="";

function generateCoupon(){

var chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
var code = "S26";

for(var i=0;i<4;i++){
code += chars.charAt(Math.floor(Math.random()*chars.length));
}

generatedCode = code;

var couponBox = document.getElementById("coupon");
couponBox.innerHTML = "🎁 " + code;
couponBox.classList.add("show");

/* show save button */
document.getElementById("saveBtn").style.display="inline-block";
}

function saveCoupon(){

document.getElementById("saveBtn").disabled = true;
    document.getElementById("saveBtn").innerText = "Please wait...";

    document.getElementById("loading").style.display = "block";

    fetch("save_coupon.php?code="+generatedCode+"&email=<?php echo $email; ?>")
    .then(res=>res.text())
    .then(data=>{

        document.getElementById("loading").style.display = "none";

        alert(data);

        document.getElementById("saveBtn").disabled = false;
        document.getElementById("saveBtn").innerText = "Save Code";

    });

}
</script>

</body>
</html>