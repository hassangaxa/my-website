<?php
session_start();
include '../config.php';

if(isset($_SESSION['admin_id'])){
    header("Location: admin-dashboard.php");
    exit();
}

$error = "";

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users 
            WHERE email='$email' 
            AND role='admin' 
            LIMIT 1";

    $result = $conn->query($sql);

    if($result->num_rows > 0){

        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password'])){

            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_name'] = $user['full_name'];

            header("Location: admin-dashboard.php");
            exit();

        } else {
            $error = "كلمة المرور غير صحيحة";
        }

    } else {
        $error = "لا توجد صلاحية أدمن لهذا الحساب";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>لوحة الإدارة | Nova Hotel</title>

<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
:root{
    --gold:#d4af37;
    --dark:#0c1b33;
}

*{box-sizing:border-box}

body{
    margin:0;
    font-family:'Cairo',sans-serif;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:
    linear-gradient(135deg,#081226,#0c1b33);
    overflow:hidden;
}

/* ===== Pattern Overlay ===== */
body::before{
    content:"";
    position:absolute;
    width:100%;
    height:100%;
    background-image:
        linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
    background-size:40px 40px;
    z-index:0;
}

/* ===== Header ===== */
.header{
    position:absolute;
    top:0;
    width:100%;
    background:var(--dark);
    padding:18px 50px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:3px solid var(--gold);
    z-index:10;
}

.logo{
    display:flex;
    align-items:center;
    gap:10px;
}

.logo img{
    height:35px;
}

.logo span{
    color:var(--gold);
    font-size:20px;
    font-weight:bold;
}

.admin-badge{
    color:white;
    display:flex;
    align-items:center;
    gap:8px;
    font-weight:bold;
}

.admin-badge i{
    color:var(--gold);
}

/* ===== Login Box ===== */
.login-box{
    position:relative;
    z-index:5;
    background:white;
    width:400px;
    padding:45px;
    border-radius:25px;
    box-shadow:0 30px 80px rgba(0,0,0,.4);
    text-align:center;
}

.login-box::before{
    content:"";
    position:absolute;
    width:200px;
    height:200px;
    background:radial-gradient(circle,var(--gold),transparent);
    top:-80px;
    left:-80px;
    opacity:0.2;
}

.login-box h2{
    margin-bottom:30px;
    color:var(--dark);
}

.login-box h2 i{
    color:var(--gold);
    margin-left:8px;
}

input{
    width:100%;
    padding:14px;
    margin-bottom:18px;
    border-radius:30px;
    border:1px solid #ddd;
    font-family:'Cairo';
    transition:.3s;
}

input:focus{
    border-color:var(--gold);
    box-shadow:0 0 10px rgba(212,175,55,.4);
    outline:none;
}

button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:30px;
    background:var(--gold);
    color:var(--dark);
    font-weight:bold;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    background:var(--dark);
    color:white;
}

.error{
    color:#dc3545;
    margin-bottom:15px;
    font-size:14px;
}
</style>
</head>

<body>

<div class="header">

    <div class="logo">
        <span>Nova Hotel</span>
        <img src="../images/logo.png" alt="logo">
    </div>

    <div class="admin-badge">
        <i class="fa-solid fa-shield-halved"></i>
        لوحة الإدارة
    </div>

</div>

<div class="login-box">

<h2><i class="fa-solid fa-lock"></i> دخول الأدمن</h2>

<?php if($error != ""){ ?>
<div class="error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">

<input type="email" name="email" placeholder="البريد الإلكتروني" required>

<input type="password" name="password" placeholder="كلمة المرور" required>

<button type="submit" name="login">تسجيل الدخول</button>

</form>

</div>

</body>
</html>
