<?php
session_start();

if (!isset($_SESSION["customer_id"])) {
    header("Location: login.php");
    exit();
}

$name = $_SESSION["customer_name"];
?>

<!DOCTYPE html>
<html>
<head>
<title>SmartCart Dashboard</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f1f5fb;
}

header {
    background: white;
    padding: 20px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 10px #ddd;
}

.logo {
    font-size: 26px;
    font-weight: bold;
    color: #2563eb;
}

.logo span {
    color: #172033;
}

nav a {
    text-decoration: none;
    margin-left: 20px;
    color: #334155;
    font-weight: bold;
}

nav a:hover {
    color: #2563eb;
}

.container {
    padding: 40px 7%;
}

.welcome {
    background: #2563eb;
    color: white;
    padding: 40px;
    border-radius: 15px;
    margin-bottom: 30px;
}

.welcome h1 {
    margin-bottom: 12px;
}

.welcome p {
    font-size: 16px;
}

.section-title {
    margin-bottom: 20px;
    color: #172033;
}

.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}

.card {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px #00000008;
    text-align: center;
}

.card h3 {
    color: #172033;
    margin-bottom: 12px;
}

.card p {
    color: #64748b;
    margin-bottom: 20px;
}

.card a {
    display: inline-block;
    background: #2563eb;
    color: white;
    padding: 11px 22px;
    border-radius: 7px;
    text-decoration: none;
}

.card a:hover {
    background: #1749b5;
}

footer {
    background: #14213d;
    color: white;
    text-align: center;
    padding: 20px;
    margin-top: 50px;
}

@media(max-width: 600px) {
    header {
        flex-direction: column;
        gap: 15px;
    }

    nav a {
        margin: 8px;
        font-size: 13px;
    }

    .welcome {
        padding: 25px;
    }
}
</style>
</head>

<body>

<header>

    <div class="logo">
        Smart<span>Cart.</span>
    </div>

    <nav>
        <a href="dashboard.php">Home</a>
        <a href="profile.php">My Profile</a>
        <a href="logout.php">Logout</a>
    </nav>

</header>

<div class="container">

    <div class="welcome">

        <h1>
            Welcome, <?php echo htmlspecialchars($name); ?>!
        </h1>

        <p>
            Welcome to your SmartCart Customer Dashboard.
        </p>

    </div>

    <h2 class="section-title">My Account</h2>

    <div class="cards">

        <div class="card">
            <h3>My Profile</h3>
            <p>View and update your personal details.</p>
            <a href="profile.php">View Profile</a>
        </div>

        <div class="card">
            <h3>My Orders</h3>
            <p>View your shopping orders.</p>
           <a href="my_orders.php">View Orders</a>
        </div>

        <div class="card">
            <h3>Logout</h3>
            <p>Securely logout from your account.</p>
            <a href="logout.php">Logout</a>
        </div>

    </div>

</div>

<footer>
    © 2026 SmartCart. All Rights Reserved.
</footer>

</body>
</html>