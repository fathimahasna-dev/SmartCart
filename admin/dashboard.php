<?php
session_start();
include "../customer/db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

$product_result = $conn->query("SELECT COUNT(*) AS total FROM products");
$product_count = $product_result->fetch_assoc()["total"];

$order_result = $conn->query("SELECT COUNT(*) AS total FROM orders");
$order_count = $order_result->fetch_assoc()["total"];

$customer_result = $conn->query("SELECT COUNT(*) AS total FROM customers");
$customer_count = $customer_result->fetch_assoc()["total"];

$recent_orders = $conn->query("
    SELECT id, fullname, total_amount, status, created_at
    FROM orders
    ORDER BY id DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SmartCart Admin Dashboard</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #172033;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 15px;
            color: white;
        }

        .logo {
            font-size: 26px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 40px;
        }

        .logo span {
            color: #60a5fa;
        }

        .sidebar h4 {
            color: #94a3b8;
            font-size: 12px;
            margin: 20px 12px 10px;
            text-transform: uppercase;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 13px 15px;
            margin: 5px 0;
            border-radius: 8px;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .sidebar .logout {
            background: #dc2626;
            color: white;
            margin-top: 35px;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            background: white;
            padding: 22px 25px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }

        .topbar h2 {
            font-size: 23px;
        }

        .admin-name {
            color: #2563eb;
            font-weight: bold;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h2 {
            margin-bottom: 8px;
        }

        .welcome p {
            color: #64748b;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            border-left: 5px solid #2563eb;
        }

        .stat-card:nth-child(2) {
            border-left-color: #16a34a;
        }

        .stat-card:nth-child(3) {
            border-left-color: #f59e0b;
        }

        .stat-card p {
            color: #64748b;
            font-size: 14px;
            font-weight: bold;
        }

        .stat-card h2 {
            font-size: 32px;
            margin-top: 12px;
        }

        .recent-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            overflow-x: auto;
        }

        .recent-box h2 {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #172033;
            color: white;
        }

        tr:hover {
            background: #f8fafc;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: bold;
        }

        .view-all {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 10px 16px;
            border-radius: 7px;
            text-decoration: none;
            margin-top: 20px;
        }

        @media (max-width: 900px) {
            .stats {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .logo {
                margin-bottom: 20px;
            }

            .sidebar h4 {
                display: none;
            }

            .sidebar a {
                display: inline-block;
                padding: 10px;
                font-size: 13px;
            }

            .sidebar .logout {
                margin-top: 5px;
            }

            .main {
                margin-left: 0;
                padding: 15px;
            }

            .topbar {
                padding: 18px;
                gap: 10px;
                flex-wrap: wrap;
            }

            .topbar h2 {
                font-size: 19px;
            }
        }
    </style>
</head>

<body>

<!-- Sidebar -->

<div class="sidebar">

    <div class="logo">
        Smart<span>Cart.</span>
    </div>

    <h4>Main Menu</h4>

    <a href="dashboard.php" class="active">Dashboard</a>

    <a href="manage_products.php">Manage Products</a>

    <a href="add_product.php">Add Product</a>

    <a href="orders.php">Manage Orders</a>

    <a href="sales_reports.php">Sales Reports</a>

    <h4>Customers</h4>

    <a href="customers.php">Customer Management</a>

    <a href="logout.php" class="logout">Logout</a>

</div>

<!-- Main Content -->

<div class="main">

    <div class="topbar">

        <h2>Admin Dashboard</h2>

        <p>
            Admin:
            <span class="admin-name">
                <?php echo htmlspecialchars($_SESSION["admin_username"]); ?>
            </span>
        </p>

    </div>

    <div class="welcome">

        <h2>Welcome Back, Admin! 👋</h2>

        <p>Here is your SmartCart store overview.</p>

    </div>

    <!-- Statistics Cards -->

    <div class="stats">

        <div class="stat-card">
            <p>Total Products</p>
            <h2><?php echo $product_count; ?></h2>
        </div>

        <div class="stat-card">
            <p>Total Orders</p>
            <h2><?php echo $order_count; ?></h2>
        </div>

        <div class="stat-card">
            <p>Total Customers</p>
            <h2><?php echo $customer_count; ?></h2>
        </div>

    </div>

    <!-- Recent Orders -->

    <div class="recent-box">

        <h2>Recent 5 Orders</h2>

        <table>

            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Date</th>
            </tr>

            <?php if ($recent_orders && $recent_orders->num_rows > 0) { ?>

                <?php while ($order = $recent_orders->fetch_assoc()) { ?>

                    <tr>

                        <td>
                            #<?php echo $order["id"]; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($order["fullname"]); ?>
                        </td>

                        <td>
                            Rs. <?php echo number_format($order["total_amount"], 2); ?>
                        </td>

                        <td>
                            <span class="status">
                                <?php echo htmlspecialchars($order["status"]); ?>
                            </span>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($order["created_at"]); ?>
                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="5">No orders found.</td>
                </tr>

            <?php } ?>

        </table>

        <a href="orders.php" class="view-all">View All Orders</a>

    </div>

</div>

</body>
</html>