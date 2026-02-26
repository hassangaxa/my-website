<?php
session_start();
include 'config.php';

$error_message = "";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = $conn->query("SELECT * FROM users WHERE email='$email'");

    if($sql->num_rows > 0){

        $user = $sql->fetch_assoc();

        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];

            header("Location: room.php");
            exit();
        } else {
            $error_message = "كلمة المرور غير صحيحة";
        }

    } else {
        $error_message = "البريد الإلكتروني غير موجود";
    }
}
?><!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nova Hotel | فندق نوفا</title>

<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root {
    --gold:#d4af37;
    --dark-blue:#0c1b33;
    --white:#fff;
}

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Cairo',sans-serif;
}

header{
position:absolute;
top:0;
width:100%;
padding:20px 50px;
display:flex;
justify-content:space-between;
align-items:center;
background:linear-gradient(to bottom,rgba(0,0,0,.7),transparent);
}

.logo{
display: flex;
align-items: center;
gap: 8px;
flex-direction: row-reverse;
color: var(--gold);
font-size: 22px;
font-weight: bold;
text-decoration: none;
}

.header-logo{
    width: 45px;
    height: auto;
}

nav ul{
display:flex;
list-style:none;
}

nav ul li{
margin-left:30px;
}

nav ul li a{
color:rgb(255, 255, 255);
text-decoration:none;
font-weight:600;
transition:.3s;
}

nav ul li a:hover{
color:var(--gold);
}

.hero{
height:100vh;
background:
linear-gradient(rgba(0,0,0,.6),rgba(0,0,0,.6)),
url("https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1920&q=80");
background-size:cover;
background-position:center;
display:flex;
flex-direction:column;
justify-content:center;
align-items:center;
color:white;
text-align:center;
}

.hero h1{
font-size:4rem;
margin-bottom:10px;
}

.hero p{
font-size:1.4rem;
margin-bottom:35px;
}

/* ===== LOGIN UI ===== */

.login-card{
background:rgba(255,255,255,.95);
padding:10px 20px;
width:500px;
border-radius:30px;
box-shadow:0 25px 60px rgba(0,0,0,.55);
animation:fadeUp 1s ease;
}

.login-card h2{
color:var(--dark-blue);
margin-bottom:25px;
}

.input-group{
position:relative;
margin-bottom:18px;
}

.input-group i{
position:absolute;
top:50%;
right:18px;
transform:translateY(-50%);
color:#999;
}

.input-group input{
width:100%;
padding:12px 45px 12px 15px;
border-radius:30px;
border:1px solid #ddd;
font-size:1rem;
outline:none;
transition:.3s;
}

.input-group input:focus{
border-color:var(--gold);
box-shadow:0 0 8px rgba(212,175,55,.5);
}

.btn-login{
width:100%;
background:var(--gold);
border:none;
padding:13px;
border-radius:30px;
font-size:1.1rem;
font-weight:bold;
cursor:pointer;
transition:.3s;
color:var(--dark-blue);
}

.btn-login:hover{
background:var(--dark-blue);
color:white;
}

.register-link{
margin-top:15px;
font-size:.95rem;
color:#444;
}

.register-link a{
color:var(--gold);
font-weight:bold;
text-decoration:none;
}

.register-link a:hover{
text-decoration:underline;
}

@keyframes fadeUp{
from{opacity:0;transform:translateY(40px);}
to{opacity:1;transform:translateY(0);}
}

.message-error{
background:#f8d7da;
color:#721c24;
padding:14px;
border-radius:12px;
margin-bottom:18px;
font-weight:bold;
text-align:center;
font-size:1rem;
box-shadow:0 4px 10px rgba(0,0,0,.1);
animation:fadeIn .4s ease-in-out;
}

@keyframes fadeIn{
from{opacity:0; transform:translateY(-5px);}
to{opacity:1; transform:translateY(0);}
}

</style>
</head>

<body>

<header>
<a href="#" class="logo">
    <img src="logo.png" class="header-logo" alt="Logo">
    Nova Hotel
</a>

<nav>
<ul>
<li><a href="#">اتصل بنا</a></li>
</ul>
</nav>
</header>

<section class="hero">

<h1>Nova Hotel | فندق نوفا</h1>

<div class="login-card">
  
<?php if($error_message != ""){ ?>
<div class="message-error"><?php echo $error_message; ?></div>
<?php } ?>
<h2>تسجيل الدخول</h2>

<form method="POST">
  <div class="input-group">
    <i class="fa fa-user"></i>
    <input type="email" name="email" placeholder="اسم المستخدم أو البريد" required>
  </div>

  <div class="input-group">
    <i class="fa fa-lock"></i>
    <input type="password" name="password" id="password" placeholder="كلمة السر" required>
  </div>

  <button type="submit" name="login" class="btn-login">دخول</button>

  <p class="register-link">
    ليس لديك حساب؟ <a href="register.php">إنشاء حساب</a>
  </p>
</form>
</div>

</section>

<script>
const form = document.getElementById('loginForm');

form.addEventListener('submit', function(event) {
    event.preventDefault(); // يمنع الإرسال الافتراضي للنموذج

    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value.trim();

    if(username === '' || password === '') {
        alert('يرجى ملء جميع الحقول.');
        return;
    }

    // إذا كانت البيانات موجودة، انتقل إلى الصفحة التالية
    window.location.href = 'room.php';
});
</script>

</body>
</html>
