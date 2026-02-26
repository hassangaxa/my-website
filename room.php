<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>الغرف | Nova Hotel</title>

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

.page-title{
background:linear-gradient(rgba(0,0,0,.6),rgba(0,0,0,.6)),
url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1600&q=80');
background-size:cover;
background-position:center;
color:white;
text-align:center;
padding:120px 20px;
}
.page-title h1{font-size:3rem;}

.rooms{
background:var(--light);
padding:60px 8%;
display:grid;
grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
gap:30px;
}
.room-card{
background:white;
border-radius:25px;
box-shadow:0 15px 40px rgba(0,0,0,.15);
overflow:hidden;
transition:.4s;
}
.room-card:hover{transform:translateY(-8px);}
.room-card img{width:100%;height:200px;object-fit:cover;}
.room-info{padding:20px;}
.room-info h3{color:var(--dark-blue);margin-bottom:10px;}
.price{color:var(--gold);font-size:1.2rem;font-weight:bold;margin-bottom:10px;}
.rating{color:#f5b50a;margin-bottom:10px;}
.room-info p{font-size:.95rem;color:#555;margin-bottom:15px;}
.btn-book{display:block;text-align:center;background:var(--gold);color:var(--dark-blue);padding:12px;border-radius:30px;font-weight:bold;text-decoration:none;transition:.3s;}
.btn-book:hover{background:var(--dark-blue);color:white;}

.btn-confirm{
    display:inline-block;
    background:#d4af37;
    color:#0c1b33;
    padding:12px 25px;
    border-radius:30px;
    font-weight:bold;
    text-decoration:none;
    transition:0.3s ease;
}

.btn-confirm:hover{
    background:#0c1b33;
    color:#ffffff;
}


.nav-right{
    display:flex;
    align-items:center;
}

.menu-container{
    position:relative;
}

.menu-icon{
    font-size:28px;
    cursor:pointer;
    color:white;
    transition:.3s ease;
}

.menu-icon:hover{
    color:#d4af37;
}

.dropdown-menu{
    position:absolute;
    top:50px;
    left:0;
    background:white;
    border-radius:15px;
    box-shadow:0 15px 40px rgba(0,0,0,.2);
    display:none;
    flex-direction:column;
    min-width:220px;
    overflow:hidden;
    animation:fadeIn .2s ease;
}

.dropdown-menu a{
    padding:14px 18px;
    text-decoration:none;
    color:#0c1b33;
    font-weight:bold;
    transition:.3s;
}

.dropdown-menu a:hover{
    background:#f5f5f5;
}

.user-name{
    padding:14px 18px;
    background:#f8f9fa;
    font-weight:bold;
    border-bottom:1px solid #eee;
}

@keyframes fadeIn{
    from{opacity:0;transform:translateY(-5px);}
    to{opacity:1;transform:translateY(0);}
}

/* Responsive */
@media(max-width:768px){
    .menu-icon{
        font-size:24px;
    }
}


.rooms-container{
    display:grid;
    grid-template-columns: repeat(3, 1fr);
    gap:30px;
    padding:50px 60px;
}

@media(max-width:1024px){
    .rooms-container{
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width:768px){
    .rooms-container{
        grid-template-columns: 1fr;
    }
}

.room-card{
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
    transition:.4s ease;
}

.room-card:hover{
    transform:translateY(-8px);
    box-shadow:0 25px 60px rgba(0,0,0,.15);
}

.room-image{
    overflow:hidden;
}

.room-image img{
    width:100%;
    height:190px;
    object-fit:cover;
    transition:.5s ease;
}

.room-card:hover .room-image img{
    transform:scale(1.08);
}

.room-body{
    padding:18px;
    text-align:center;
}

.room-title{
    font-size:19px;
    font-weight:bold;
    margin-bottom:10px;
    color:#0c1b33;
}

.room-price{
    font-size:17px;
    font-weight:bold;
    color:#d4af37;
    margin-bottom:15px;
}

.room-description{
    font-size:13px;
    color:#666;
    margin-bottom:18px;
    min-height:38px;
}

.btn-details{
    display:inline-block;
    background:#d4af37;
    color:#0c1b33;
    padding:9px 22px;
    border-radius:30px;
    text-decoration:none;
    font-weight:bold;
    font-size:14px;
    transition:.3s;
}

.btn-details:hover{
    background:#0c1b33;
    color:white;
}


.rooms-container{
    display:grid;
    grid-template-columns: repeat(3, 1fr);
    gap:30px;
    padding:50px 60px;
}

@media(max-width:1024px){
    .rooms-container{
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width:768px){
    .rooms-container{
        grid-template-columns: 1fr;
    }
}

.room-card{
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
    transition:.4s ease;
}

.room-card:hover{
    transform:translateY(-8px);
    box-shadow:0 25px 60px rgba(0,0,0,.15);
}

.room-image{
    overflow:hidden;
}

.room-image img{
    width:100%;
    height:190px;
    object-fit:cover;
    transition:.5s ease;
}

.room-card:hover .room-image img{
    transform:scale(1.08);
}

.room-body{
    padding:18px;
    text-align:center;
}

.room-title{
    font-size:19px;
    font-weight:bold;
    margin-bottom:10px;
    color:#0c1b33;
}

.room-price{
    font-size:17px;
    font-weight:bold;
    color:#d4af37;
    margin-bottom:15px;
}

.room-description{
    font-size:13px;
    color:#666;
    margin-bottom:18px;
    min-height:38px;
}

.btn-details{
    display:inline-block;
    background:#d4af37;
    color:#0c1b33;
    padding:9px 22px;
    border-radius:30px;
    text-decoration:none;
    font-weight:bold;
    font-size:14px;
    transition:.3s;
}

.btn-details:hover{
    background:#0c1b33;
    color:white;
}

</style>
</head>
<body>
<header>
<a href="room.php" class="logo"><img src="logo.png">Nova Hotel</a>


<div class="nav-right">
    <div class="menu-container">
        <div class="menu-icon" onclick="toggleMenu()">☰</div>
        <div class="dropdown-menu" id="dropdownMenu">
            <div class="user-name">
                مرحباً، <?php echo $_SESSION['user_name']; ?>
            </div>
            <a href="my-bookings.php">📋 حجوزاتي</a>
            <a href="index.php">🚪 تسجيل خروج</a>
        </div>
    </div>
</div>

</header>
<section class="page-title">
<h1>غرف الفندق</h1>
<p>اختر الغرفة المناسبة واستمتع بإقامة فاخرة</p>
</section>


<section class="rooms-container">

<?php
include 'config.php';
$result = $conn->query("SELECT * FROM rooms");
while($row = $result->fetch_assoc()){
?>


<div class="room-card">

    <div class="room-image">
        <img src="<?php echo $row['image']; ?>" alt="room">
    </div>

    <div class="room-body">

        <h3 class="room-title">
            <?php echo $row['room_name']; ?>
        </h3>

        <div class="room-price"><?php echo number_format($row['price']); ?> جنيه سوداني / لليوم الواحد</div>

        <p class="room-description">
            <?php echo $row['description']; ?>
        </p>

        <a href="room-details.php?id=<?php echo $row['id']; ?>" 
           class="btn-details">
            عرض التفاصيل
        </a>

    </div>

</div>


<?php } ?>

</section>


<section class="rooms-container">













</section>

<script>
function toggleMenu(){
    const menu = document.getElementById("dropdownMenu");
    menu.style.display =
        menu.style.display === "flex" ? "none" : "flex";
}

// Close when clicking outside
window.addEventListener('click', function(e){
    if(!e.target.closest('.menu-container')){
        document.getElementById("dropdownMenu").style.display = "none";
    }
});
</script>

</body>
</html>