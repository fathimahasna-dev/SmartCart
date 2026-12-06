<?php
session_start();

if (!isset($_SESSION["customer_id"])) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION["order"])) {
    header("Location: products.php");
    exit();
}

$order = $_SESSION["order"];
?>

<!DOCTYPE html>
<html>
<head>
    <title>SmartCart - Order Successful</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5fb;
            text-align: center;
            padding: 30px;
        }

        .success-box {
            max-width: 500px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        h1 {
            color: #16a34a;
        }

        p {
            font-size: 16px;
            line-height: 1.5;
        }

        .payment {
            background: #f1f5f9;
            padding: 12px;
            border-radius: 8px;
            margin-top: 15px;
        }

        .status {
            color: #16a34a;
            font-weight: bold;
        }

        a {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<div class="success-box">

    <h1>✓ Order Successful!</h1>

    <h2>Thank You for Shopping!</h2>

    <p>Your order has been saved successfully.</p>

    <hr>

    <h3>Order Details</h3>

    <p>
        <strong>Order ID:</strong>
        <?php echo htmlspecialchars((string)$order["order_id"]); ?>
    </p>

    <p>
        <strong>Name:</strong>
        <?php echo htmlspecialchars($order["fullname"]); ?>
    </p>

    <p>
        <strong>Phone:</strong>
        <?php echo htmlspecialchars($order["phone"]); ?>
    </p>

    <p>
        <strong>Address:</strong>
        <?php echo htmlspecialchars($order["address"]); ?>
    </p>

    <div class="payment">

        <h3>Payment Details</h3>

        <p>
            <strong>Payment Method:</strong>
            <?php echo htmlspecialchars($order["payment_method"] ?? "Cash on Delivery"); ?>
        </p>

        <p>
            <strong>Payment Status:</strong>
            <span class="status">
                <?php echo htmlspecialchars($order["payment_status"] ?? "Pending"); ?>
            </span>
        </p>

        <p style="font-size:13px; color:#64748b;">
            Demo card payments are simulated. No real payment was processed.
        </p>

    </div>

    <a href="products.php">Continue Shopping</a>

</div>

</body>
</html>