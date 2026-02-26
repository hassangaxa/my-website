<?php
session_start();
include '../config.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: admin-login.php");
    exit();
}

$admin_name = $_SESSION['admin_name'] ?? "Admin";

/* إحصائيات */
$totalBookings = $conn->query("SELECT COUNT(*) as total FROM bookings")->fetch_assoc()['total'];
$pending = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status='قيد المراجعة'")->fetch_assoc()['total'];
$confirmed = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status='مؤكد'")->fetch_assoc()['total'];
$rejected = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status='مرفوض'")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>لوحة تحكم الأدمن | Nova Hotel</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
:root{
    --gold:#d4af37;
    --dark:#0c1b33;
    --light:#f4f6f9;
}

*{box-sizing:border-box}

body{
    margin:0;
    font-family:'Cairo',sans-serif;
    background:var(--light);
}

/* ===== Header ===== */
.header{
    background:var(--dark);
    padding:15px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    color:white;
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
    font-weight:bold;
    font-size:20px;
}

.admin-info{
    display:flex;
    align-items:center;
    gap:20px;
}

.logout{
    background:var(--gold);
    color:var(--dark);
    padding:8px 18px;
    border-radius:25px;
    text-decoration:none;
    font-weight:bold;
    transition:.3s;
}

.logout:hover{
    background:white;
}

/* Layout */
.container{
    display:flex;
}

/* Sidebar */
.sidebar{
    width:230px;
    background:var(--dark);
    color:white;
    min-height:calc(100vh - 70px);
    padding:30px 20px;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:12px;
    color:white;
    text-decoration:none;
    margin-bottom:25px;
    font-weight:bold;
    transition:.3s;
}

.sidebar a:hover{
    color:var(--gold);
}

/* Main */
.main{
    flex:1;
    padding:50px;
}

.welcome{
    background:linear-gradient(135deg,var(--dark),#162447);
    color:white;
    padding:30px;
    border-radius:20px;
    margin-bottom:40px;
    box-shadow:0 15px 40px rgba(0,0,0,.2);
}

.welcome h2{
    margin:0;
    font-size:24px;
}

.welcome p{
    margin-top:10px;
    color:#ddd;
}

/* Cards */
.cards{
    display:grid;
    grid-template-columns: repeat(auto-fit,minmax(250px,1fr));
    gap:30px;
}

.card{
    background:white;
    padding:35px;
    border-radius:25px;
    box-shadow:0 20px 50px rgba(0,0,0,.08);
    display:flex;
    justify-content:space-between;
    align-items:center;
    transition:.3s;
    position:relative;
}

.card:hover{
    transform:translateY(-7px);
}

.card::after{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:6px;
    height:100%;
    background:var(--gold);
    border-radius:25px 0 0 25px;
}

.card i{
    font-size:38px;
    color:var(--gold);
}

.card-info h3{
    margin:0;
    color:#777;
    font-size:14px;
}

.card-info span{
    font-size:30px;
    font-weight:bold;
    color:var(--dark);
}
</style>
</head>

<body>

<!-- Header -->
<div class="header">

    <div class="logo">
        <span>Nova Hotel</span>
        <img src="../images/logo.png" alt="logo">
    </div>

    <div class="admin-info">
        <span>👤 <?php echo $admin_name; ?></span>
        <a href="admin-logout.php" class="logout">تسجيل خروج</a>
    </div>

</div>

<div class="container">

<!-- Sidebar -->
<div class="sidebar">
    <a href="admin-dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
    <a href="admin-bookings.php"><i class="fa-solid fa-calendar-check"></i> الحجوزات</a>
</div>

<!-- Main -->
<div class="main">
<?php
if(isset($_GET['msg'])){

    $message = "";
    $color = "#d4edda";
    $textColor = "#155724";

    if($_GET['msg'] == "approved"){
        $message = "✔ تم تأكيد الحجز بنجاح";
    }

    if($_GET['msg'] == "rejected"){
        $message = "✖ تم رفض الحجز";
        $color = "#f8d7da";
        $textColor = "#721c24";
    }

    if($_GET['msg'] == "deleted"){
        $message = "🗑 تم حذف الحجز";
        $color = "#fff3cd";
        $textColor = "#856404";
    }

    echo "<div style='background:$color;
                        color:$textColor;
                        padding:15px;
                        border-radius:15px;
                        margin-bottom:25px;
                        text-align:center;
                        font-weight:bold;
                        box-shadow:0 10px 30px rgba(0,0,0,.1);'>
            $message
          </div>";

    echo "<script>
            setTimeout(function(){
                window.location.href = 'admin-dashboard.php';
            },2000);
          </script>";
}
?>

<div class="welcome">
    <h2>مرحباً <?php echo $admin_name; ?> 👋</h2>
    <p>هنا يمكنك متابعة الحجوزات وإدارة النظام بسهولة.</p>
</div>

<div class="cards">

<div class="card">
    <div class="card-info">
        <h3>إجمالي الحجوزات</h3>
        <span><?php echo $totalBookings; ?></span>
    </div>
    <i class="fa-solid fa-layer-group"></i>
</div>

<div class="card">
    <div class="card-info">
        <h3>قيد المراجعة</h3>
        <span><?php echo $pending; ?></span>
    </div>
    <i class="fa-solid fa-clock"></i>
</div>

<div class="card">
    <div class="card-info">
        <h3>المؤكد</h3>
        <span><?php echo $confirmed; ?></span>
    </div>
    <i class="fa-solid fa-check-circle"></i>
</div>

<div class="card">
    <div class="card-info">
        <h3>المرفوض</h3>
        <span><?php echo $rejected; ?></span>
    </div>
    <i class="fa-solid fa-xmark-circle"></i>
</div>

</div>

</div>

</div>

</body>
</html>
