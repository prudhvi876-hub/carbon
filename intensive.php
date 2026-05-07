<?php
include 'db.php';
$sql = "SELECT * FROM carbon_industries";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Carbon-Intensive Industries</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Carbon-Intensive Industries</h2>
        <div class="industries-list">
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="industry-card">
                    <h3><?php echo $row['industry_name']; ?></h3>
                    <p><strong>Emission Level:</strong> <?php echo $row['carbon_emission_level']; ?></p>
                    <p><?php echo $row['description']; ?></p>
                    <p><strong>Mitigation:</strong> <?php echo $row['mitigation_strategies']; ?></p>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>