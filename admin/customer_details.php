<?php
session_start();
include "../customer/db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("Invalid Customer ID");
}

$customer_id = (int) $_GET["id"];

$stmt = $conn->prepare("
    SELECT id, fullname, email, phone
    FROM customers
    WHERE id = ?
");
$stmt->bind_param("i", $customer_id);
$stmt->execute();

$customer = $stmt->get_result()->fetch_assoc();

if (!$customer) {
    die("Customer not found.");
}

$order_stmt = $conn->prepare("
    SELECT id, total_amount, status, created_at
    FROM orders
    WHERE customer_id = ?
    ORDER BY id DESC
");
$order_stmt->bind_param("i", $customer_id);
$order_stmt->execute();

$orders = $order_stmt->get_result();

$total_orders = $orders->num_rows;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Details - SmartCart</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: Arial;
            background: #f1f5fb;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 30px auto;
        }

        .box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        h2 {
            color: #2563eb;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #1e293b;
            color: white;
        }

        a {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
        }

        .table-box {
            overflow-x: auto;
        }
    </style>
</head>

<body>

<div class="container">

    <a href="customers.php">Back to Customers</a>

    <div class="box">

        <h2>Customer Details</h2>

        <p><strong>Customer ID:</strong>
            <?php echo $customer["id"]; ?>
        </p>

        <p><strong>Full Name:</strong>
            <?php echo htmlspecialchars($customer["fullname"]); ?>
        </p>

        <p><strong>Email:</strong>
            <?php echo htmlspecialchars($customer["email"]); ?>
        </p>

        <p><strong>Phone:</strong>
            <?php echo htmlspecialchars($customer["phone"] ?? ""); ?>
        </p>

        <h3>Total Orders: <?php echo $total_orders; ?></h3>

    </div>

    <div class="box">

        <h2>Customer Order History</h2>

        <br>

        <div class="table-box">

            <table>

                <tr>
                    <th>Order ID</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>

                <?php if ($total_orders > 0) { ?>

                    <?php while ($order = $orders->fetch_assoc()) { ?>

                        <tr>
                            <td><?php echo $order["id"]; ?></td>

                            <td>
                                Rs. <?php echo number_format($order["total_amount"], 2); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($order["status"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($order["created_at"]); ?>
                            </td>
                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="4">No orders found for this customer.</td>
                    </tr>

                <?php } ?>

            </table>

        </div>

    </div>

</div>

</body>
</html>