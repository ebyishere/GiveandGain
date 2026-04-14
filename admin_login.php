<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | StudentPreloved</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#6B8E7A,#4f6d5d);
    overflow:hidden;
}

/* BACKGROUND GLOW */
body::before, body::after{
    content:"";
    position:absolute;
    border-radius:50%;
    opacity:0.2;
}

body::before{
    width:400px;
    height:400px;
    background:radial-gradient(circle,#fff,#ffffff00);
    top:-100px;
    left:-100px;
}

body::after{
    width:500px;
    height:500px;
    background:radial-gradient(circle,#fff,#ffffff00);
    bottom:-150px;
    right:-150px;
}

/* GLASS CARD */
.container{
    width:380px;
    padding:40px;
    border-radius:20px;
    backdrop-filter:blur(20px);
    background:rgba(255,255,255,0.15);
    box-shadow:0 20px 50px rgba(0,0,0,0.25);
    border:1px solid rgba(255,255,255,0.2);
    color:white;
    z-index:2;
    animation:fadeIn 1s ease;
}

/* TITLE */
.container h2{
    text-align:center;
    margin-bottom:25px;
    font-weight:600;
}

/* INPUT */
.input-group{
    position:relative;
    margin-bottom:20px;
}

.input-group input{
    width:100%;
    padding:14px 15px;
    border:none;
    border-radius:10px;
    outline:none;
    background:rgba(255,255,255,0.2);
    color:white;
    font-size:14px;
}

.input-group input::placeholder{
    color:#eee;
}

.input-group input:focus{
    background:rgba(255,255,255,0.3);
    box-shadow:0 0 0 2px rgba(255,255,255,0.3);
}

/* BUTTON */
button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:30px;
    background:white;
    color:#6B8E7A;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:translateY(-2px);
    background:#f1f5f9;
}

/* BACK LINK */
.back{
    text-align:center;
    margin-top:15px;
}

.back a{
    color:white;
    text-decoration:none;
    font-size:13px;
    opacity:0.8;
}

.back a:hover{
    opacity:1;
}

/* ERROR */
.error{
    background:#ff4c4c;
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
    text-align:center;
    font-size:13px;
}

/* ANIMATION */
@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(20px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}
</style>
</head>

<body>

<div class="container">

<form action="auth/admin_login_process.php" method="POST">

<h2>Admin Login 🔑</h2>

<!-- ERROR MESSAGE -->
<?php if(isset($_GET['error'])): ?>
<div class="error">
    <?php 
    if($_GET['error']=="password") echo "Wrong password!";
    else echo "Admin not found!";
    ?>
</div>
<?php endif; ?>

<div class="input-group">
<input type="email" name="email" placeholder="Admin Email" required>
</div>

<div class="input-group">
<input type="password" name="password" placeholder="Password" required>
</div>

<button type="submit">Login</button>

<div class="back">
<a href="student_login.php">← Back to Student Login</a>
</div>

</form>

</div>

</body>
</html>