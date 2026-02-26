<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// إلغاء الحجز (فقط إذا قيد المراجعة)
if(isset($_GET['cancel'])){
    $booking_id = (int)$_GET['cancel'];

    $conn->query("
        DELETE FROM bookings 
        WHERE id = $booking_id 
        AND user_id = $user_id 
        AND status = 'قيد المراجعة'
    ");

    header("Location: my-bookings.php");
    exit();
}


$sql = "SELECT bookings.*, rooms.room_name, rooms.price 
        FROM bookings
        JOIN rooms ON bookings.room_id = rooms.id
        WHERE bookings.user_id = $user_id
        ORDER BY bookings.id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>حجوزاتي</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;700&display=swap" rel="stylesheet">

<style>
:root{
    --gold:#d4af37;
    --dark:#0c1b33;
    --light:#f5f5f5;
}

body{
    font-family:'Cairo',sans-serif;
    background:var(--light);
    margin:0;
}

header{
    background:var(--dark);
    padding:20px 40px;
    display:flex;
    align-items:center;
}

.logo{
    display:flex;
    align-items:center;
    gap:10px;
    color:var(--gold);
    text-decoration:none;
    font-weight:bold;
    font-size:22px;
}

.header-logo{
    width:45px;
}

.container{
    max-width:1000px;
    margin:40px auto;
    padding:20px;
}

h2{
    color:var(--dark);
    margin-bottom:30px;
}

.booking-card{
    background:white;
    padding:25px;
    border-radius:20px;
    margin-bottom:25px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
    transition:.3s;
}

.booking-card:hover{
    transform:translateY(-3px);
}

.status{
    padding:5px 12px;
    border-radius:20px;
    font-size:14px;
    font-weight:bold;
}

.status-قيد{
    background:#fff3cd;
    color:#856404;
}

.status-مؤكد{
    background:#d4edda;
    color:#155724;
}

.status-مرفوض{
    background:#f8d7da;
    color:#721c24;
}

.btn-view{
    background:var(--gold);
    color:var(--dark);
    padding:8px 18px;
    border-radius:25px;
    text-decoration:none;
    font-weight:bold;
    transition:.3s;
}

.btn-view:hover{
    background:var(--dark);
    color:white;
}
</style>
</head>

<body>

<header>
    <a href="room.php" class="logo">
        <span>Nova Hotel</span>
        <img src="logo.png" class="header-logo">
    </a>
</header>

<div class="container">

<h2>حجوزاتي</h2>

<?php
$total_bookings = $result->num_rows;
$pending = 0;
$confirmed = 0;

$result->data_seek(0);
while($r = $result->fetch_assoc()){
    if($r['status'] == 'قيد المراجعة') $pending++;
    if($r['status'] == 'مؤكد') $confirmed++;
}
$result->data_seek(0);
?>
<div style="margin-bottom:25px;background:white;padding:20px;border-radius:15px;box-shadow:0 5px 20px rgba(0,0,0,.05);">
<strong>إجمالي الحجوزات:</strong> <?php echo $total_bookings; ?> |
<strong>قيد المراجعة:</strong> <?php echo $pending; ?> |
<strong>المؤكد:</strong> <?php echo $confirmed; ?>
</div>


<?php if($result->num_rows > 0){ ?>

<?php while($row = $result->fetch_assoc()){ 

$days = (strtotime($row['check_out']) - strtotime($row['check_in'])) / (60*60*24);
$total = $days * $row['price'];

$status_class = "status-قيد";

if($row['status'] == "مؤكد"){
    $status_class = "status-مؤكد";
}elseif($row['status'] == "مرفوض"){
    $status_class = "status-مرفوض";
}
?>

<div class="booking-card">

<p><strong>الغرفة:</strong> <?php echo $row['room_name']; ?></p>

<p><strong>الفترة:</strong> 
<?php echo $row['check_in']; ?> → <?php echo $row['check_out']; ?>
</p>

<p><strong>عدد الأيام:</strong> <?php echo $days; ?> يوم</p>

<p><strong>المبلغ الكلي:</strong> 
<?php echo number_format($total); ?> جنيه سوداني
</p>

<p>
<strong>الحالة:</strong> 
<span class="status <?php echo $status_class; ?>">
<?php echo $row['status']; ?>
</span>
</p>

<p>
<a href="uploads/<?php echo $row['transfer_receipt']; ?>" 
   class="btn-view" target="_blank">
عرض إشعار التحويل
</a>
</p>


<?php if($row['status'] == "قيد المراجعة"){ ?>
<a href="my-bookings.php?cancel=<?php echo $row['id']; ?>" 
   class="btn-view" 
   style="background:#dc3545;color:white;margin-right:10px;"
   onclick="return confirm('هل أنت متأكد من إلغاء الحجز؟');">
إلغاء الحجز
</a>
<?php } ?>

</div>

<?php } ?>

<?php } else { ?>

<p>لا توجد حجوزات حتى الآن.</p>

<?php } ?>

</div>

</body>
</html>
