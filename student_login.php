<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>StudentPreloved | Login</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    background: linear-gradient(135deg, #6B8E7A, #587564);
    overflow-y: auto;
    padding: 20px 0;
    position: relative;
}

/* FLOATING SHAPES */
body::before, body::after {
    content: "";
    position: absolute;
    border-radius: 50%;
    opacity: 0.2;
    z-index: 0;
}

body::before {
    width: 350px;
    height: 350px;
    background: radial-gradient(circle, #fff,#ffffff00);
    top: 5%;
    left: 5%;
}

body::after {
    width: 450px;
    height: 450px;
    background: radial-gradient(circle, #fff,#ffffff00);
    bottom: 5%;
    right: 5%;
}

/* MAIN CONTAINER (glass) */
.container {
    position: relative;
    width: 900px;
    max-width: 95%;
    height: 630px;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.25);
    overflow: hidden;
    z-index: 1;
    animation: fadeIn 1s ease;
}

/* FORM AREA */
.form-container {
    position: absolute;
    top: 0;
    height: 100%;
    width: 50%;
    padding: 60px;
    transition: all .6s ease;
}

.login-container {
    left: 0;
    z-index: 2;
}

.register-container {
    left: 50%;
    top: 0;
    opacity: 0;
    z-index: 1;
    position: absolute;
    width: 50%;
    height: 100%;
    transition: all .6s ease;
}

.container.active .login-container {
    opacity: 0;
    z-index: 1;
}

.container.active .register-container {
    left: ;
    opacity: 1;
    z-index: 5;
}

/* FORM */
form {
    display: flex;
    flex-direction: column;
}

form h2 {
    margin-bottom: 25px;
    color: white;
    font-size: 30px;
    font-weight: 700;
    text-shadow: 0 2px 4px rgba(0,0,0,0.3);
}

input {
    padding: 15px;
    margin: 10px 0;
    border-radius: 12px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.2);
    color: white;
    font-size: 14px;
    transition: 0.3s;
}

input::placeholder {
    color: rgba(255,255,255,0.7);
}

input:focus {
    background: rgba(255,255,255,0.3);
    box-shadow: 0 0 0 2px rgba(255,255,255,0.3);
}

button {
    margin-top: 15px;
    padding: 15px;
    border: none;
    border-radius: 30px;
    background: white;
    color: #6B8E7A;
    font-weight: 600;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

button:hover {
    transform: translateY(-3px);
    background: #f1f5f9;
}

/* ERROR TEXT */
small {
    font-size: 12px;
    margin-top: -5px;
    margin-bottom: 5px;
    color: #ff4c4c;
}

/* OVERLAY */
.overlay-container {
    position: absolute;
    top: 0;
    left: 50%;
    width: 50%;
    height: 100%;
    background: linear-gradient(135deg, #6B8E7A, #587564);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 40px;
    transition: 0.6s ease;
    z-index: 10;
}

.container.active .overlay-container {
    transform: translateX(-100%);
}

.overlay h2 {
    margin-bottom: 15px;
    font-size: 32px;
    font-weight: 700;
    text-shadow: 0 2px 5px rgba(0,0,0,0.3);
}

.overlay p {
    margin-bottom: 25px;
    line-height: 1.5;
    font-size: 15px;
}

.overlay button {
    background: white;
    color: #6B8E7A;
    padding: 12px 30px;
    border-radius: 25px;
    font-weight: 600;
    transition: 0.3s;
}

.overlay button:hover {
    background: #f3f4f6;
}

/* TOAST NOTIFICATION */
#toast {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 15px 25px;
    border-radius: 10px;
    color: white;
    font-family: 'Poppins', sans-serif;
    font-weight: 500;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    opacity: 0;
    pointer-events: none;
    transform: translateY(-20px);
    transition: opacity 0.5s, transform 0.5s;
    z-index: 9999;
}

/* RESPONSIVE */
@media(max-width:768px){
    .container {
        width: 400px;
        max-width: 95%;
        height: auto;
        padding: 40px 20px;
    }

    .overlay-container {
        display: none;
    }

    body {
        min-height: 100vh;
        padding: 20px 0;
    }

    /* Mobile toggle: only show active form */
    .form-container {
        display: none;
        position: relative;
        left: 0 !important;
        opacity: 1 !important;
        height: auto;
        width: 100%;
        padding: 0;
    }

    .form-container.active {
        display: block;
    }
}

/* ANIMATION */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
</head>
<body>

<div class="container" id="container">

    <!-- LOGIN -->
    <div class="form-container login-container active">
        <form action="auth/student_login_process.php" method="POST" onsubmit="return validateLoginEmail()">
            <h2>LOGIN 🔐</h2>
            <input type="email" name="email" id="loginEmail" placeholder="Student Email" required>
            <small id="loginEmailError" style="display:none;">Email must end with @siswa.upsi.edu.my</small>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
            <div style="text-align:center; margin-top:10px;">
                <a href="admin_login.php" style="color:white; font-size:14px; opacity:0.8;">Login as Admin</a>
            </div>
            <!-- LINK TO REGISTER -->
            <div style="text-align:center; margin-top:15px;">
                <a href="#" id="toRegister" style="color:white; font-size:14px; opacity:0.8;">Don't have an account? Register here</a>
            </div>
        </form>
    </div>

    <!-- REGISTER -->
    <div class="form-container register-container">
        <form action="auth/register_process.php" method="POST" onsubmit="return validateRegister()">
            <h2>Create Account</h2>
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="registerEmail" id="registerEmail" placeholder="Student Email" required>
            <small id="registerEmailError" style="display:none;">Email must end with @siswa.upsi.edu.my</small>
            <input type="text" name="matric" placeholder="Matric Number" required>
            <input type="text" name="phone" placeholder="Phone Number (WhatsApp)" required>
            <input type="password" id="password" name="password" placeholder="Password" required>
            <input type="password" id="confirmPassword" placeholder="Confirm Password" required>
            <small id="passwordError" style="display:none;">Passwords do not match</small>
            <button type="submit">Register</button>
            <!-- LINK TO LOGIN -->
            <div style="text-align:center; margin-top:15px;">
                <a href="#" id="toLogin" style="color:white; font-size:14px; opacity:0.8;">Already have an account? Login here</a>
            </div>
        </form>
    </div>

    <!-- OVERLAY -->
    <div class="overlay-container">
        <div class="overlay">
            <h2>Hello Student 🎓</h2>
            <p>Login to buy preloved items or register to start selling your items.</p>
            <button id="toggle">Switch to Register</button>
        </div>
    </div>

</div>

<!-- TOAST -->
<div id="toast"></div>

<script>
const container = document.getElementById("container");
const toggle = document.getElementById("toggle");
const loginForm = document.querySelector(".login-container");
const registerForm = document.querySelector(".register-container");
const toRegister = document.getElementById("toRegister");
const toLogin = document.getElementById("toLogin");

function isMobile() {
    return window.innerWidth <= 768;
}

// Toggle overlay button
toggle.addEventListener("click", () => {
    if (isMobile()) {
        if (loginForm.style.display !== "none") {
            loginForm.style.display = "none";
            registerForm.style.display = "block";
            toggle.innerText = "Switch to Login";
        } else {
            loginForm.style.display = "block";
            registerForm.style.display = "none";
            toggle.innerText = "Switch to Register";
        }
    } else {
        container.classList.toggle("active");
        toggle.innerText = container.classList.contains("active") ? "Switch to Login" : "Switch to Register";
    }
});

// Switch via links
toRegister.addEventListener("click", (e) => {
    e.preventDefault();
    if(isMobile()){
        loginForm.style.display = "none";
        registerForm.style.display = "block";
    } else {
        container.classList.add("active");
    }
    toggle.innerText = "Switch to Login";
});

toLogin.addEventListener("click", (e) => {
    e.preventDefault();
    if(isMobile()){
        loginForm.style.display = "block";
        registerForm.style.display = "none";
    } else {
        container.classList.remove("active");
    }
    toggle.innerText = "Switch to Register";
});

// On load: show correct form based on URL
window.onload = function() {
    const urlParams = new URLSearchParams(window.location.search);
    const form = urlParams.get("form");
    if(form === "register"){
        if(isMobile()){
            loginForm.style.display = "none";
            registerForm.style.display = "block";
            toggle.innerText = "Switch to Login";
        } else {
            container.classList.add("active");
            toggle.innerText = "Switch to Login";
        }
    } else {
        if(isMobile()){
            loginForm.style.display = "block";
            registerForm.style.display = "none";
        }
    }
};

// Handle window resize
window.addEventListener("resize", () => {
    if(isMobile()){
        if(!container.classList.contains("active")){
            loginForm.style.display = "block";
            registerForm.style.display = "none";
        }
    } else {
        loginForm.style.display = "";
        registerForm.style.display = "";
    }
});

// Validation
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

// Toast
function showToast(message,type="success"){
    const toast = document.getElementById("toast");
    toast.innerText=message;
    toast.style.background = type==="success"?"#4BB543":"#FF4C4C";
    toast.style.opacity=1;
    toast.style.transform="translateY(0)";
    toast.style.pointerEvents="auto";

    setTimeout(()=>{
        toast.style.opacity=0;
        toast.style.transform="translateY(-20px)";
        toast.style.pointerEvents="none";
    },3000);
}

/* SHOW LOGIN/REGISTER TOAST BASED ON URL */
<?php if(isset($_GET['error'])): ?>
<?php if($_GET['error']=="password"): ?>
showToast("Wrong password!","error");
<?php elseif($_GET['error']=="email"): ?>
showToast("Invalid Email!","error");
<?php endif; ?>
<?php elseif(isset($_GET['register'])): ?>
showToast("Account registered successfully!","success");
<?php endif; ?>
</script>

</body>
</html>