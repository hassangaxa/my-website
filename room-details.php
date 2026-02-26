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

$id = (int)$_GET['id'];

$result = $conn->query("SELECT * FROM rooms WHERE id=$id");

if($result->num_rows == 0){
    header("Location: room.php");
    exit();
}

$room = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>تفاصيل الغرفة | Nova Hotel</title>

<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root{
--gold:#d4af37;
--dark-blue:#0c1b33;
--light:#f5f5f5;
}
*{margin:0;padding:0;box-sizing:border-box;font-family:'Cairo',sans-serif;}
header{background:var(--dark-blue);padding:20px 50px;display:flex;justify-content:space-between;align-items:center;}
.logo{color:var(--gold);font-size:22px;font-weight:bold;text-decoration:none;display:flex;align-items:center;gap:8px;}
.logo img{width:45px;}
nav ul{display:flex;list-style:none;}
nav ul li{margin-left:25px;}
nav ul li a{color:white;text-decoration:none;font-weight:600;}
nav ul li a:hover{color:var(--gold);}
.details{background:var(--light);padding:60px 8%;display:grid;grid-template-columns:1fr 1fr;gap:40px;}
.details img{width:100%;border-radius:25px;box-shadow:0 15px 40px rgba(0,0,0,.2);}
.info h1{color:var(--dark-blue);margin-bottom:15px;}
.price{color:var(--gold);font-size:1.4rem;font-weight:bold;margin-bottom:10px;}
.rating{color:#f5b50a;margin-bottom:15px;}
.info p{color:#555;margin-bottom:20px;line-height:1.8;}
.features li{margin-bottom:10px;color:#333;}
.btn-book{display:inline-block;margin-top:20px;background:var(--gold);color:var(--dark-blue);padding:14px 35px;border-radius:30px;font-weight:bold;text-decoration:none;transition:.3s;}
.btn-book:hover{background:var(--dark-blue);color:white;}
@media(max-width:900px){.details{grid-template-columns:1fr;}}
</style>
</head>
<body>
<header>
<a href="room.php" class="logo"><img src="logo.png">Nova Hotel</a>
<nav>
</nav>
</header>
<section class="details">
<img id="room-image" src="<?php echo $room['image']; ?>">
<div class="info">
<h1 id="room-name"><?php echo $room['room_name']; ?></h1>
<div class="price" id="room-price">$<?php echo $room['price']; ?> / الليلة</div>
<div class="rating" id="room-rating"></div>
<p id="room-description"><?php echo $room['description']; ?></p>
<ul class="features" id="room-features"></ul>
<a href="booking.php?id=<?php echo $room['id']; ?>" class="btn-confirm">
    حجز الآن
</a>

</div>
</section>


</body>
</html>