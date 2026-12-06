<?php
session_start();
include "../customer/db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>SmartCart - All Orders</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: Arial;
            background: #f1f5fb;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #2563eb;
        }

        .table-container {
            overflow-x: auto;
            background: white;
            padding: 15px;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1200px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #1e293b;
            color: white;
        }

        select {
            padding: 7px;
            border-radius: 5px;
        }

        button {
            padding: 7px 10px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 5px;
        }

        .payment-status {
            font-weight: bold;
            color: #16a34a;
        }

        .pending {
            color: #d97706;
        }

        a {
            display: inline-block;
            margin: 15px 5px;
            color: white;
            background: #2563eb;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<h2>All Customer Orders</h2>

<div class="table-container">

<table>
    <tr>
        <th>Order ID</th>
        <th>Customer ID</th>
        <th>Name</th>
        <th>Phone</th>
        <th>Address</th>
        <th>Total Amount</th>
        <th>Payment Method</th>
        <th>Payment Status</th>
        <th>Order Status</th>
        <th>Order Date</th>
    </tr>

    <?php if ($result && $result->num_rows > 0) { ?>

        <?php while ($order = $result->fetch_assoc()) { ?>

        <tr>
            <td><?php echo (int)$order["id"]; ?></td>

            <td><?php echo (int)$order["customer_id"]; ?></td>

            <td>
                <?php echo htmlspecialchars($order["fullname"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($order["phone"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($order["address"]); ?>
            </td>

            <td>
                Rs. <?php echo number_format($order["total_amount"], 2); ?>
            </td>

            <td>
                <?php
                echo htmlspecialchars(
                    $order["payment_method"] ?? "Cash on Delivery"
                );
                ?>
            </td>

            <td>
                <?php
                $paymentStatus = $order["payment_status"] ?? "Pending";
                ?>

                <span class="payment-status <?php
                    echo ($paymentStatus === "Pending") ? "pending" : "";
                ?>">
                    <?php echo htmlspecialchars($paymentStatus); ?>
                </span>
            </td>

            <td>
                <form method="POST" action="update_order_status.php">

                    <input type="hidden" name="order_id"
                           value="<?php echo (int)$order['id']; ?>">

                    <select name="status">

                        <option value="Pending"
                            <?php if ($order["status"] == "Pending") echo "selected"; ?>>
                            Pending
                        </option>

                        <option value="Processing"
                            <?php if ($order["status"] == "Processing") echo "selected"; ?>>
                            Processing
                        </option>

                        <option value="Shipped"
                            <?php if ($order["status"] == "Shipped") echo "selected"; ?>>
                            Shipped
                        </option>

                        <option value="Delivered"
                            <?php if ($order["status"] == "Delivered") echo "selected"; ?>>
                            Delivered
                        </option>

                    </select>

                    <button type="submit">Update</button>

                </form>
            </td>

            <td>
                <?php echo htmlspecialchars($order["created_at"]); ?>
            </td>
        </tr>

        <?php } ?>

    <?php } else { ?>

        <tr>
            <td colspan="10">No orders found.</td>
        </tr>

    <?php } ?>

</table>

</div>

<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>