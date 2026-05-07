<?php
include 'db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get user's footprint data
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM user_carbon_footprint WHERE user_id = ? ORDER BY recorded_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$footprints = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Carbon Industries</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <div class="container">
            <h1>Welcome, <?php echo $_SESSION['username']; ?></h1>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="awareness.php">Awareness</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <h2>Your Carbon Footprint Records</h2>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Industry Type</th>
                    <th>Energy Usage (MWh)</th>
                    <th>Carbon Output (tons)</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $footprints->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['industry_type']; ?></td>
                    <td><?php echo $row['energy_usage']; ?></td>
                    <td><?php echo $row['carbon_output']; ?></td>
                    <td><?php echo $row['recorded_date']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>