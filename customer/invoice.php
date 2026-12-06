<?php
session_start();
include "db.php";

if (!isset($_SESSION["customer_id"])) {
    header("Location: login.php");
    exit();
}

$customer_id = $_SESSION["customer_id"];

if (!isset($_GET["order_id"]) || !filter_var($_GET["order_id"], FILTER_VALIDATE_INT)) {
    die("Invalid Order ID");
}

$order_id = (int) $_GET["order_id"];

// Get order details belonging to this customer
$stmt = $conn->prepare(
    "SELECT * FROM orders WHERE id = ? AND customer_id = ?"
);

$stmt->bind_param("ii", $order_id, $customer_id);
$stmt->execute();

$order_result = $stmt->get_result();

if ($order_result->num_rows == 0) {
    die("Order not found.");
}

$order = $order_result->fetch_assoc();
$stmt->close();

// Get ordered products
$items_stmt = $conn->prepare(
    "SELECT product_name, price, quantity, subtotal
     FROM order_items WHERE order_id = ?"
);

$items_stmt->bind_param("i", $order_id);
$items_stmt->execute();

$items_result = $items_stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>SmartCart - Invoice</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5fb;
            padding: 30px;
        }

        .invoice {
            background: white;
            max-width: 750px;
            margin: auto;
            padding: 35px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 20px;
        }

        .header h1 {
            color: #2563eb;
        }

        .details {
            margin: 25px 0;
            line-height: 1.8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #e8efff;
        }

        .total {
            text-align: right;
            font-size: 20px;
            font-weight: bold;
            margin-top: 25px;
        }

        .buttons {
            text-align: center;
            margin-top: 25px;
        }

        button, a {
            display: inline-block;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            cursor: pointer;
            margin: 5px;
            font-size: 15px;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .invoice {
                box-shadow: none;
                max-width: 100%;
                padding: 15px;
            }

            .buttons {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="invoice">

    <div class="header">
        <h1>SmartCart</h1>
        <h2>Order Invoice</h2>
        <p>Thank you for shopping with us!</p>
    </div>

    <div class="details">

        <h3>Invoice Details</h3>

        <p>
            <strong>Order ID:</strong>
            #<?php echo $order["id"]; ?>
        </p>

        <p>
            <strong>Customer Name:</strong>
            <?php echo htmlspecialchars($order["fullname"]); ?>
        </p>

        <p>
            <strong>Phone:</strong>
            <?php echo htmlspecialchars($order["phone"]); ?>
        </p>

        <p>
            <strong>Delivery Address:</strong>
            <?php echo nl2br(htmlspecialchars($order["address"])); ?>
        </p>

        <p>
            <strong>Order Date:</strong>
            <?php echo htmlspecialchars($order["created_at"]); ?>
        </p>

        <p>
            <strong>Order Status:</strong>
            <?php echo htmlspecialchars($order["status"]); ?>
        </p>

    </div>

    <h3>Purchased Products</h3>

    <table>
        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
        </tr>

        <?php while ($item = $items_result->fetch_assoc()) { ?>

            <tr>
                <td>
                    <?php echo htmlspecialchars($item["product_name"]); ?>
                </td>

                <td>
                    Rs. <?php echo number_format($item["price"], 2); ?>
                </td>

                <td>
                    <?php echo (int)$item["quantity"]; ?>
                </td>

                <td>
                    Rs. <?php echo number_format($item["subtotal"], 2); ?>
                </td>
            </tr>

        <?php } ?>

    </table>

    <div class="total">
        Total Amount: Rs.
        <?php echo number_format($order["total_amount"], 2); ?>
    </div>

    <div class="buttons">

        <button onclick="window.print()">
            Download / Save as PDF
        </button>

        <a href="my_orders.php">
            Back to My Orders
        </a>

    </div>

</div>

</body>
</html>

<?php
$items_stmt->close();
?>