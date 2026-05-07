<?php
include 'db.php';
$sql = "SELECT * FROM awareness_articles ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Carbon Awareness</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
     <nav>
        <div class="container">
            <h1>🏭 CarbonIntensiveIndustries</h1>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="intensive.php">Industries</a></li>
                <li><a href="industries.php">Listings</a></li>
                <li><a href="awareness.php">Awareness</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    <div class="container">
        <h2>Carbon Awareness & Education</h2>
        <div class="awareness-grid">
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="article-card">
                    <h3><?php echo $row['title']; ?></h3>
                    <p><?php echo $row['content']; ?></p>
                    <small>Posted: <?php echo $row['created_at']; ?></small>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>