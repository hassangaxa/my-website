<?php
include 'config.php';

$success_message = "";
$error_message = "";

if(isset($_POST['register'])){

    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if($password != $confirm){
        $error_message = "كلمتا السر غير متطابقتين";
    } else {

        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $check = $conn->query("SELECT * FROM users WHERE email='$email'");

        if($check->num_rows > 0){
            $error_message = "البريد مستخدم مسبقاً";
        } else {

            $sql = "INSERT INTO users (full_name, email, password)
                    VALUES ('$name', '$email', '$hashed')";

            if($conn->query($sql)){
                $success_message = "تم إنشاء الحساب بنجاح، سيتم تحويلك لصفحة تسجيل الدخول...";
                echo "<script>
                    setTimeout(function(){
                        window.location.href='index.php';
                    },2000);
                </script>";
            } else {
                $error_message = "حدث خطأ أثناء إنشاء الحساب";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>إنشاء حساب | Nova Hotel</title>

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
display:flex;
align-items:center;
gap:8px;
flex-direction:row-reverse;
color:var(--gold);
font-size:22px;
font-weight:bold;
text-decoration:none;
}

.header-logo{width:45px;}

nav ul{display:flex;list-style:none;}
nav ul li{margin-left:30px;}
nav ul li a{
color:#fff;
text-decoration:none;
font-weight:600;
transition:.3s;
}
nav ul li a:hover{color:var(--gold);}

.hero{
height:100vh;
background:
linear-gradient(rgba(0,0,0,.6),rgba(0,0,0,.6)),
url("https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1920&q=80");
background-size:cover;
background-position:center;
display:flex;
justify-content:center;
align-items:center;
}

.register-card{
background:rgba(255,255,255,.95);
padding:30px;
width:520px;
border-radius:30px;
box-shadow:0 25px 60px rgba(0,0,0,.55);
animation:fadeUp 1s ease;
text-align:center;
}

.register-card h2{
color:var(--dark-blue);
margin-bottom:15px;
}

.message-success{
background:#d4edda;
color:#155724;
padding:12px;
border-radius:10px;
margin-bottom:15px;
font-weight:bold;
}

.message-error{
background:#f8d7da;
color:#721c24;
padding:12px;
border-radius:10px;
margin-bottom:15px;
font-weight:bold;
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

.btn-register{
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

.btn-register:hover{
background:var(--dark-blue);
color:white;
}

@keyframes fadeUp{
from{opacity:0;transform:translateY(40px);} 
to{opacity:1;transform:translateY(0);} 
}
</style>
</head>

<body>

<header>
<a href="index.php" class="logo">
<img src="logo.png" class="header-logo">
Nova Hotel
</a>
<nav>
<ul>
<li><a href="#">اتصل بنا</a></li>
</ul>
</nav>
</header>

<section class="hero">
<div class="register-card">
<h2>إنشاء حساب جديد</h2>

<?php if($success_message != ""){ ?>
<div class="message-success"><?php echo $success_message; ?></div>
<?php } ?>

<?php if($error_message != ""){ ?>
<div class="message-error"><?php echo $error_message; ?></div>
<?php } ?>

<form method="POST">

<div class="input-group">
<i class="fa fa-user"></i>
<input type="text" name="full_name" placeholder="الاسم الكامل" required>
</div>

<div class="input-group">
<i class="fa fa-envelope"></i>
<input type="email" name="email" placeholder="البريد الإلكتروني" required>
</div>

<div class="input-group">
<i class="fa fa-lock"></i>
<input type="password" name="password" placeholder="كلمة السر" required>
</div>

<div class="input-group">
<i class="fa fa-lock"></i>
<input type="password" name="confirm_password" placeholder="تأكيد كلمة السر" required>
</div>

<button type="submit" name="register" class="btn-register">إنشاء الحساب</button>

</form>
</div>
</section>

</body>
</html>
