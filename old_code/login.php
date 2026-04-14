<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>StudentPreloved | Login</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    background:linear-gradient(135deg,#6B8E7A,#587564);
    overflow:hidden;
    position:relative;
}

/* FLOATING SHAPES */
body::before, body::after{
    content:"";
    position:absolute;
    border-radius:50%;
    opacity:0.15;
    z-index:0;
}

body::before{
    width:300px;
    height:300px;
    background:radial-gradient(circle, #ffffff 0%, #ffffff00 70%);
    top:10%;
    left:5%;
}

body::after{
    width:400px;
    height:400px;
    background:radial-gradient(circle, #ffffff 0%, #ffffff00 70%);
    bottom:10%;
    right:10%;
}

/* MAIN CONTAINER */
.container{
    position:relative;
    width:900px;
    height:520px;
    background:white;
    border-radius:20px;
    box-shadow:0 30px 60px rgba(0,0,0,0.2);
    overflow:hidden;
    z-index:1;
}

/* FORM AREA */
.form-container{
    position:absolute;
    top:0;
    height:100%;
    width:50%;
    padding:60px;
    transition:all .6s ease;
}

.login-container{
    left:0;
    z-index:2;
}

.register-container{
    left:0;
    top:0;
    opacity:0;
    z-index:1;
    position:absolute;
    width:50%;
    height:100%;
    transition:all .6s ease;
}

/* WHEN ACTIVE */
.container.active .login-container{
    transform:translateX(100%);
    opacity:0;
}
.container.active .register-container{
    transform:translateX(100%);
    opacity:1;
    z-index:5;
}

/* FORM */
form{
    display:flex;
    flex-direction:column;
}

form h2{
    margin-bottom:25px;
    color:#6B8E7A;
    font-size:28px;
}

input{
    padding:13px;
    margin:7px 0;
    border-radius:10px;
    border:1px solid #e5e7eb;
    outline:none;
    transition:0.3s;
}

input:focus{
    border-color:#6B8E7A;
    box-shadow:0 0 0 2px rgba(107,142,122,0.2);
}

button{
    margin-top:15px;
    padding:13px;
    border:none;
    border-radius:30px;
    background:#6B8E7A;
    color:white;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    background:#587564;
    transform:translateY(-2px);
}

/* ERROR TEXT */
small{
    font-size:12px;
    margin-top:-5px;
    margin-bottom:5px;
}

/* OVERLAY */
.overlay-container{
    position:absolute;
    top:0;
    left:50%;
    width:50%;
    height:100%;
    background:linear-gradient(135deg,#6B8E7A,#587564);
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    padding:40px;
    transition:0.6s ease;
    z-index:10;
}

.container.active .overlay-container{
    transform:translateX(-100%);
}

.overlay h2{
    margin-bottom:15px;
    font-size:30px;
}

.overlay p{
    margin-bottom:25px;
    line-height:1.5;
}

.overlay button{
    background:white;
    color:#6B8E7A;
    padding:12px 25px;
    border-radius:25px;
    font-weight:600;
}

.overlay button:hover{
    background:#f3f4f6;
}

/* RESPONSIVE */
@media(max-width:768px){
    .container{
        width:95%;
        height:auto;
    }

    .form-container{
        width:100%;
        position:relative;
    }

    .overlay-container{
        display:none;
    }
}

/* TOAST NOTIFICATION */
#toast{
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 15px 25px;
    border-radius: 8px;
    color: white;
    font-family: 'Inter', sans-serif;
    font-weight: 500;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    opacity: 0;
    pointer-events: none;
    transform: translateY(-20px);
    transition: opacity 0.5s, transform 0.5s;
    z-index: 9999;
}
</style>
</head>
<body>

<div class="container" id="container">

<!-- LOGIN -->
<div class="form-container login-container">
<form action="auth/login_process.php" method="POST" onsubmit="return validateLoginEmail()">
<h2>LOGIN 🔐</h2>
<input type="email" name="email" id="loginEmail" placeholder="Student Email" required>
<small id="loginEmailError" style="color:red; display:none;">
Email must end with @siswa.upsi.edu.my or @upsi.edu.my
</small>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
</form>
</div>

<!-- REGISTER -->
<div class="form-container register-container">
<form action="auth/register_process.php" method="POST" onsubmit="return validateRegister()">
<h2>Create Account</h2>
<input type="text" name="name" placeholder="Full Name" required>
<input type="email" name="registerEmail" id="registerEmail" placeholder="Student Email" required>
<small id="registerEmailError" style="color:red; display:none;">
Email must end with @siswa.upsi.edu.my
</small>
<input type="text" name="matric" placeholder="Matric Number" required>
<input type="text" name="phone" placeholder="Phone Number (WhatsApp)" required>
<input type="password" id="password" name="password" placeholder="Password" required>
<input type="password" id="confirmPassword" placeholder="Confirm Password" required>
<small id="passwordError" style="color:red; display:none;">
Passwords do not match
</small>
<button type="submit">Register</button>
</form>
</div>

<!-- OVERLAY -->
<div class="overlay-container">
<div class="overlay">
<h2>Hello Student 🎓</h2>
<p>
Login to buy preloved items from campus students  
or register to start selling your items.
</p>
<button id="toggle">Switch to Register</button>
</div>
</div>

</div>

<!-- TOAST -->
<div id="toast"></div>

<script>
const container = document.getElementById("container");
const toggle = document.getElementById("toggle");

toggle.addEventListener("click", () => {
    container.classList.toggle("active");
    toggle.innerText = container.classList.contains("active") ? "Switch to Login" : "Switch to Register";
});

/* AUTO SWITCH TO REGISTER IF ?form=register */
window.onload = function() {
    const urlParams = new URLSearchParams(window.location.search);
    const form = urlParams.get("form");

    if(form === "register"){
        container.classList.add("active");
        toggle.innerText = "Switch to Login";
    }
};

/* LOGIN EMAIL VALIDATION */
function validateLoginEmail(){
    const email=document.getElementById("loginEmail").value;
    const error=document.getElementById("loginEmailError");
    if(!email.endsWith("@siswa.upsi.edu.my") && !email.endsWith("@upsi.edu.my")){
        error.style.display="block";
        return false;
    }
    error.style.display="none";
    return true;
}

/* REGISTER VALIDATION */
function validateRegister(){
    const email=document.getElementById("registerEmail").value;
    const password=document.getElementById("password").value;
    const confirm=document.getElementById("confirmPassword").value;

    const emailError=document.getElementById("registerEmailError");
    const passError=document.getElementById("passwordError");

    if(!email.endsWith("@siswa.upsi.edu.my")){
        emailError.style.display="block";
        return false;
    }
    emailError.style.display="none";

    if(password!==confirm){
        passError.style.display="block";
        return false;
    }
    passError.style.display="none";
    return true;
}

/* TOAST FUNCTION */
function showToast(message, type="success"){
    const toast = document.getElementById("toast");
    toast.innerText = message;

    if(type === "success") toast.style.background = "#4BB543"; // green
    else if(type === "error") toast.style.background = "#FF4C4C"; // red

    toast.style.opacity = 1;
    toast.style.transform = "translateY(0)";
    toast.style.pointerEvents = "auto";

    setTimeout(() => {
        toast.style.opacity = 0;
        toast.style.transform = "translateY(-20px)";
        toast.style.pointerEvents = "none";
    }, 3000);
}

/* SHOW LOGIN/REGISTER TOAST BASED ON URL */
<?php if(isset($_GET['error'])): ?>
<?php if($_GET['error'] == "password"): ?>
showToast("Wrong password!", "error");
<?php elseif($_GET['error'] == "email"): ?>
showToast("Invalid Email!", "error");
<?php endif; ?>
<?php elseif(isset($_GET['register'])): ?>
showToast("Account registered successfully!", "success");
<?php endif; ?>
</script>

</body>
</html>