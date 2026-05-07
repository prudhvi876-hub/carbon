<?php
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carbon Intensive Industries - Home</title>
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

    <div class="hero">
        <div class="container">
            <h2>Understanding Carbon-Intensive Industries</h2>
            <p>Working together to reduce industrial carbon emissions and build a sustainable future</p>
            <?php if(!isset($_SESSION['user_id'])): ?>
                <a href="register.php" class="btn">Get Started</a>
            <?php else: ?>
                <a href="dashboard.php" class="btn">Go to Dashboard</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="container">
        <div class="stats">
            <div class="stat-card">
                <h3>51 Billion Tons</h3>
                <p>Global CO2 emissions annually</p>
            </div>
            <div class="stat-card">
                <h3>25%</h3>
                <p>From industry sector</p>
            </div>
            <div class="stat-card">
                <h3>2050</h3>
                <p>Net-zero target year</p>
            </div>
        </div>

        <div class="features">
            <h2>Key Industrial Sectors</h2>
            <div class="feature-grid">
                <div class="feature">
                    <h3>Steel & Iron</h3>
                    <p>7-9% of global CO2 emissions</p>
                </div>
                <div class="feature">
                    <h3>Cement</h3>
                    <p>8% of global CO2 emissions</p>
                </div>
                <div class="feature">
                    <h3>Chemicals</h3>
                    <p>5-6% of global CO2 emissions</p>
                </div>
                <div class="feature">
                    <h3>Power Generation</h3>
                    <p>25% of global CO2 emissions</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 