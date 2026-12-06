<?php
session_start();
include "db.php";

if (!isset($_SESSION["customer_id"])) {
    header("Location: login.php");
    exit();
}

$customer_id = $_SESSION["customer_id"];

$stmt = $conn->prepare(
    "SELECT * FROM orders WHERE customer_id = ? ORDER BY created_at DESC"
);

$stmt->bind_param("i", $customer_id);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders - SmartCart</title>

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

        .order {
            background: white;
            padding: 20px;
            margin: 20px auto;
            max-width: 650px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .status {
            color: #2563eb;
            font-weight: bold;
        }

        a {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 10px;
        }

        .invoice-btn {
            background: #16a34a;
        }

        table {
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background: #e8efff;
        }
    </style>
</head>

<body>

<h2>My Orders</h2>

<?php if ($result->num_rows > 0) { ?>

    <?php while ($order = $result->fetch_assoc()) { ?>

        <div class="order">

            <h3>Order #<?php echo $order["id"]; ?></h3>

            <p>
                Total Amount:
                Rs. <?php echo number_format($order["total_amount"], 2); ?>
            </p>

            <p>
                Order Date:
                <?php echo htmlspecialchars($order["created_at"]); ?>
            </p>

            <p>
                Delivery Address:
                <?php echo htmlspecialchars($order["address"]); ?>
            </p>

            <p>
                Order Status:
                <span class="status">
                    <?php echo htmlspecialchars($order["status"]); ?>
                </span>
            </p>

            <h3>Ordered Products</h3>

            <?php
            $items_stmt = $conn->prepare(
                "SELECT product_name, price, quantity, subtotal
                 FROM order_items WHERE order_id = ?"
            );

            $items_stmt->bind_param("i", $order["id"]);
            $items_stmt->execute();

            $items_result = $items_stmt->get_result();
            ?>

            <table border="1" cellpadding="10" cellspacing="0" width="100%">
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>

                <?php while ($item = $items_result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item["product_name"]); ?></td>
                        <td>Rs. <?php echo number_format($item["price"], 2); ?></td>
                        <td><?php echo $item["quantity"]; ?></td>
                        <td>Rs. <?php echo number_format($item["subtotal"], 2); ?></td>
                    </tr>
                <?php } ?>
            </table>

            <?php $items_stmt->close(); ?>

            <a class="invoice-btn"
               href="invoice.php?order_id=<?php echo (int)$order['id']; ?>">
                Download Invoice
            </a>

        </div>

    <?php } ?>

<?php } else { ?>

    <p style="text-align:center;">You have no orders yet.</p>

<?php } ?>

<div style="text-align:center;">
    <a href="dashboard.php">Back to Dashboard</a>
</div>

</body>
</html>