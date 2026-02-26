<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

if(!isset($_GET['id'])){
    header("Location: room.php");
    exit();
}

$room_id = (int)$_GET['id'];
$result = $conn->query("SELECT * FROM rooms WHERE id=$room_id");
$room = $result->fetch_assoc();

$success = "";
$error = "";

if(isset($_POST['confirm_booking'])){

    $user_id = $_SESSION['user_id'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];

    $receipt = $_FILES['receipt']['name'];
    $temp = $_FILES['receipt']['tmp_name'];

    $upload_path = "uploads/" . $receipt;
    move_uploaded_file($temp, $upload_path);

    // التحقق من وجود حجز متداخل
    $check_sql = "SELECT * FROM bookings 
                  WHERE room_id = $room_id 
                  AND (check_in < '$check_out' AND check_out > '$check_in')";

    $check_result = $conn->query($check_sql);

    if($check_result->num_rows > 0){
        $error = "هذه الغرفة محجوزة بالفعل في هذه الفترة ❌";
    } else {

        $sql = "INSERT INTO bookings (user_id, room_id, check_in, check_out, transfer_receipt)
                VALUES ($user_id, $room_id, '$check_in', '$check_out', '$receipt')";

        if($conn->query($sql)){
            $success = "تم إرسال الحجز بنجاح ✔ سيتم مراجعته بعد التحقق من التحويل.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>حجز الغرفة</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;700&display=swap" rel="stylesheet">

<style>
:root{
    --gold:#d4af37;
    --dark:#0c1b33;
    --light:#f8f9fa;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Cairo',sans-serif;
}

body{
    background:var(--light);
}

.header{
    background:var(--dark);
    color:white;
    padding:20px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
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
    text-decoration:none;
    color:var(--gold);
    font-weight:bold;
    font-size:22px;
}

.header-logo{
    width:45px;
}

.header a{
    color:var(--gold);
    text-decoration:none;
    font-weight:bold;
    font-size:22px;
}

.container{
    max-width:700px;
    margin:50px auto;
}

.booking-card{
    background:white;
    padding:35px;
    border-radius:20px;
    box-shadow:0 15px 40px rgba(0,0,0,.1);
}

.booking-card h2{
    color:var(--dark);
    margin-bottom:15px;
}

.bank-box{
    background:#fff8e1;
    padding:15px;
    border-radius:15px;
    margin-bottom:25px;
    border:1px solid var(--gold);
}

label{
    font-weight:bold;
    margin-bottom:5px;
    display:block;
}

input{
    width:100%;
    padding:12px;
    border-radius:30px;
    border:1px solid #ddd;
    margin-bottom:20px;
    outline:none;
}

input:focus{
    border-color:var(--gold);
    box-shadow:0 0 5px rgba(212,175,55,.4);
}

.btn-confirm{
    background:var(--gold);
    color:var(--dark);
    padding:12px 30px;
    border:none;
    border-radius:30px;
    font-weight:bold;
    cursor:pointer;
    transition:.3s;
    width:100%;
}

.btn-confirm:hover{
    background:var(--dark);
    color:white;
}

.success{
    background:#d4edda;
    color:#155724;
    padding:12px;
    border-radius:12px;
    margin-bottom:20px;
    font-weight:bold;
}
</style>
</head>

<body>

<header>
    <a href="room-details.php" class="logo">
        <img src="logo.png" class="header-logo">
        Nova Hotel
    </a>
</header>


<div class="container">

<div class="booking-card">

<h2>حجز: <?php echo $room['room_name']; ?></h2>
<p style="margin-bottom:20px;font-weight:bold;color:#0c1b33;">
سعر الليلة: <?php echo number_format($room['price']); ?> جنيه سوداني
</p>

<div class="bank-box">
<strong>رقم الحساب البنكي للتحويل:</strong><br>
123456789 - بنك الخرطوم<br>
اسم الحساب: Nova Hotel
</div>

<?php if(!empty($error)){ ?>
<div class="error" style="background:#f8d7da;color:#721c24;padding:12px;border-radius:12px;margin-bottom:20px;font-weight:bold;">
<?php echo $error; ?>
</div>
<?php } ?>

<?php if($success != ""){ ?>
<div class="success"><?php echo $success; ?></div>
<?php } ?>

<form method="POST" enctype="multipart/form-data">

<label>تاريخ الدخول</label>
<input type="date" name="check_in" id="check_in" required>

<label>تاريخ الخروج</label>
<input type="date" name="check_out" id="check_out" required>

<div id="total-box" style="margin-bottom:20px;font-weight:bold;color:#0c1b33;"></div>

<label>إرفاق إشعار التحويل</label>
<input type="file" name="receipt" accept="image/*" required>

<button type="submit" name="confirm_booking" class="btn-confirm">
تأكيد الحجز
</button>

</form>

</div>
</div>


<script>
const pricePerNight = <?php echo $room['price']; ?>;
const checkIn = document.getElementById('check_in');
const checkOut = document.getElementById('check_out');
const totalBox = document.getElementById('total-box');

function calculateTotal(){
    if(checkIn.value && checkOut.value){
        const inDate = new Date(checkIn.value);
        const outDate = new Date(checkOut.value);
        const diffTime = outDate - inDate;
        const diffDays = diffTime / (1000 * 60 * 60 * 24);

        if(diffDays > 0){
            const total = diffDays * pricePerNight;
            totalBox.innerHTML = `
                عدد الأيام: ${diffDays} يوم <br>
                إجمالي المبلغ المطلوب تحويله:
                <span style="color:#d4af37;">
                ${total.toLocaleString()} جنيه سوداني
                </span>
            `;
        } else {
            totalBox.innerHTML = "";
        }
    }
}

checkIn.addEventListener('change', calculateTotal);
checkOut.addEventListener('change', calculateTotal);
</script>

</body>
</html>
