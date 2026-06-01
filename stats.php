<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit;
}

include "db/config.php";

$user = $_SESSION['user_id'];

/* Total Clothes */
$total = $conn->query(
"SELECT COUNT(*) AS total
 FROM wardrobe
 WHERE user_id=$user"
);

$totalData = $total->fetch_assoc();

/* Total Seasons */
$season = $conn->query(
"SELECT COUNT(DISTINCT season) AS total
 FROM wardrobe
 WHERE user_id=$user"
);

$seasonData = $season->fetch_assoc();

/* Total Occasions */
$occasion = $conn->query(
"SELECT COUNT(DISTINCT occasion) AS total
 FROM wardrobe
 WHERE user_id=$user"
);

$occasionData = $occasion->fetch_assoc();

/* Total Colors */
$color = $conn->query(
"SELECT COUNT(DISTINCT color) AS total
 FROM wardrobe
 WHERE user_id=$user"
);

$colorData = $color->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Wardrobe Statistics</title>
    <link rel="stylesheet" href="css/style.css">

    <style>

    .stats-container{
        width:90%;
        margin:40px auto;
    }

    .stats-grid{
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
        gap:25px;
    }

    .stat-card{
    background:rgba(92,64,51,0.25);
    backdrop-filter:blur(12px);
    -webkit-backdrop-filter:blur(12px);
    border:1px solid rgba(255,255,255,0.15);
    padding:30px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 5px 15px rgba(0,0,0,.2);
    }

    .stat-card h2{
    color:#F5EBDD;
    font-size:40px;
    margin:10px 0;
    }

    .stat-card p{
    color:#E5D5C0;
    font-size:18px;
    }

    </style>
</head>

<body>

<nav>
    <h1>👗 Virtual Closet</h1>

    <div>
        <a href="home.php">Home</a>
        <a href="wardrobe.php">Wardrobe</a>
        <a href="calendar.php">Calendar</a>
        <a href="stats.php">Stats</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<div class="stats-container">

    <h1 style="text-align:center;color:white;">
        📊 Wardrobe Statistics
    </h1>

    <div class="stats-grid">

        <div class="stat-card">
            <p>Total Clothes</p>
            <h2><?= $totalData['total'] ?></h2>
        </div>

        <div class="stat-card">
            <p>Seasons Available</p>
            <h2><?= $seasonData['total'] ?></h2>
        </div>

        <div class="stat-card">
            <p>Occasions Available</p>
            <h2><?= $occasionData['total'] ?></h2>
        </div>

        <div class="stat-card">
            <p>Colors Available</p>
            <h2><?= $colorData['total'] ?></h2>
        </div>

    </div>

</div>

</body>
</html>