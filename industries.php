<?php
include 'db.php';
$sql = "SELECT * FROM carbon_industries";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Industries</title>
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
        <h2>Industrial Sectors Directory</h2>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Industry</th>
                    <th>Emission Level</th>
                    <th>Description</th>
                    <th>Solutions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['industry_name']; ?></td>
                    <td><?php echo $row['carbon_emission_level']; ?></td>
                    <td><?php echo $row['description']; ?></td>
                    <td><?php echo $row['mitigation_strategies']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>