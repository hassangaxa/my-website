<?php
session_start();
include '../config.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: admin-login.php");
    exit();
}

$admin_name = $_SESSION['admin_name'] ?? "Admin";

/* تغيير الحالة */
if(isset($_GET['approve'])){
    $id = (int)$_GET['approve'];
    $conn->query("UPDATE bookings SET status='مؤكد' WHERE id=$id");
    header("Location: admin-dashboard.php?msg=approved");
    exit();
}

if(isset($_GET['reject'])){
    $id = (int)$_GET['reject'];
    $conn->query("UPDATE bookings SET status='مرفوض' WHERE id=$id");
    header("Location: admin-dashboard.php?msg=rejected");
    exit();
}

if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM bookings WHERE id=$id");
    header("Location: admin-dashboard.php?msg=deleted");
    exit();
}


/* جلب البيانات */
$sql = "SELECT bookings.*, users.full_name, rooms.room_name
        FROM bookings
        JOIN users ON bookings.user_id = users.id
        JOIN rooms ON bookings.room_id = rooms.id
        ORDER BY bookings.id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>إدارة الحجوزات | Nova Hotel</title>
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
}

.welcome p{
    margin-top:10px;
    color:#ddd;
}

/* Table */
.table-box{
    background:white;
    padding:30px;
    border-radius:25px;
    box-shadow:0 20px 50px rgba(0,0,0,.08);
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:var(--dark);
    color:white;
    padding:15px;
}

td{
    padding:15px;
    text-align:center;
}

tr:nth-child(even){
    background:#f9f9f9;
}

.status{
    font-weight:bold;
}

.btn{
    padding:6px 14px;
    border-radius:20px;
    text-decoration:none;
    font-size:13px;
    font-weight:bold;
    margin:2px;
}

.approve{
    background:#28a745;
    color:white;
}

.reject{
    background:#dc3545;
    color:white;
}

.delete{
    background:#333;
    color:white;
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

<div class="welcome">
    <h2>إدارة الحجوزات</h2>
    <p>يمكنك تأكيد أو رفض أو حذف أي حجز من هنا.</p>
</div>

<div class="table-box">

<table>
<tr>
    <th>العميل</th>
    <th>الغرفة</th>
    <th>الفترة</th>
    <th>الحالة</th>
    <th>الإشعار</th>
    <th>الإجراءات</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>

<td><?php echo $row['full_name']; ?></td>

<td><?php echo $row['room_name']; ?></td>

<td><?php echo $row['check_in']; ?> → <?php echo $row['check_out']; ?></td>

<td class="status"><?php echo $row['status']; ?></td>

<td>
<a href="../uploads/<?php echo $row['transfer_receipt']; ?>" target="_blank">
عرض
</a>
</td>

<td>

<a href="?approve=<?php echo $row['id']; ?>" class="btn approve">✔</a>
<a href="?reject=<?php echo $row['id']; ?>" class="btn reject">✖</a>
<a href="?delete=<?php echo $row['id']; ?>" 
   onclick="return confirm('حذف الحجز؟')" 
   class="btn delete">🗑</a>

</td>

</tr>
<?php } ?>

</table>

</div>

</div>

</div>

</body>
</html>
