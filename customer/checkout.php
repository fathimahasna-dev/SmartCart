<?php
session_start();
include "db.php";

if (!isset($_SESSION["customer_id"])) {
    header("Location: login.php");
    exit();
}

if (empty($_SESSION["cart"])) {
    header("Location: cart.php");
    exit();
}

$message = "";

if (isset($_POST["place_order"])) {

    $fullname = trim($_POST["fullname"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $payment_method = $_POST["payment_method"] ?? "Cash on Delivery";

    if (
        $fullname === "" ||
        $phone === "" ||
        $address === "" ||
        !in_array($payment_method, ["Cash on Delivery", "Demo Card"], true)
    ) {
        $message = "Please fill all details and select a valid payment method.";
    } else {

        $customer_id = (int)$_SESSION["customer_id"];
        $total = 0;
        $cartItems = [];

        try {

            $conn->begin_transaction();

            // Check current stock and lock products
            $checkStmt = $conn->prepare(
                "SELECT id, name, price, stock
                 FROM products
                 WHERE id = ?
                 FOR UPDATE"
            );

            foreach ($_SESSION["cart"] as $id => $quantity) {

                $id = (int)$id;
                $quantity = (int)$quantity;

                if ($quantity <= 0) {
                    throw new Exception("Invalid product quantity.");
                }

                $checkStmt->bind_param("i", $id);
                $checkStmt->execute();

                $productResult = $checkStmt->get_result();

                if ($productResult->num_rows === 0) {
                    throw new Exception("A product is no longer available.");
                }

                $product = $productResult->fetch_assoc();
                $stock = (int)$product["stock"];

                if ($quantity > $stock) {
                    throw new Exception(
                        "Insufficient stock for " . $product["name"] .
                        ". Available stock: " . $stock
                    );
                }

                $subtotal = $product["price"] * $quantity;
                $total += $subtotal;

                $cartItems[] = [
                    "id" => $id,
                    "name" => $product["name"],
                    "price" => $product["price"],
                    "quantity" => $quantity,
                    "subtotal" => $subtotal
                ];
            }

            $checkStmt->close();

            if (empty($cartItems)) {
                throw new Exception("Your cart is empty.");
            }

            // Payment status for demo payment
            $payment_status = ($payment_method === "Demo Card")
                ? "Paid (Demo)"
                : "Pending";

            // Insert order
            $stmt = $conn->prepare(
                "INSERT INTO orders
                (customer_id, fullname, phone, address, total_amount,
                 payment_method, payment_status)
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "isssdss",
                $customer_id,
                $fullname,
                $phone,
                $address,
                $total,
                $payment_method,
                $payment_status
            );

            $stmt->execute();
            $order_id = $conn->insert_id;
            $stmt->close();

            // Insert order items
            $itemStmt = $conn->prepare(
                "INSERT INTO order_items
                (order_id, product_id, product_name, price, quantity, subtotal)
                VALUES (?, ?, ?, ?, ?, ?)"
            );

            // Reduce product stock
            $stockStmt = $conn->prepare(
                "UPDATE products
                 SET stock = stock - ?
                 WHERE id = ? AND stock >= ?"
            );

            foreach ($cartItems as $item) {

                $itemId = $item["id"];
                $itemQuantity = $item["quantity"];
                $itemPrice = $item["price"];
                $itemName = $item["name"];
                $itemSubtotal = $item["subtotal"];

                $itemStmt->bind_param(
                    "iisdid",
                    $order_id,
                    $itemId,
                    $itemName,
                    $itemPrice,
                    $itemQuantity,
                    $itemSubtotal
                );

                $itemStmt->execute();

                $stockStmt->bind_param(
                    "iii",
                    $itemQuantity,
                    $itemId,
                    $itemQuantity
                );

                $stockStmt->execute();

                if ($stockStmt->affected_rows !== 1) {
                    throw new Exception("Stock update failed. Please try again.");
                }
            }

            $itemStmt->close();
            $stockStmt->close();

            // Complete transaction
            $conn->commit();

            $_SESSION["order"] = [
                "order_id" => $order_id,
                "fullname" => $fullname,
                "phone" => $phone,
                "address" => $address,
                "payment_method" => $payment_method,
                "payment_status" => $payment_status
            ];

            $_SESSION["cart"] = [];

            header("Location: order_success.php");
            exit();

        } catch (Throwable $e) {

            $conn->rollback();

            $message = $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>SmartCart - Checkout</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: Arial;
            background: #f1f5fb;
            padding: 20px;
        }

        .checkout-box {
            max-width: 500px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        h1 {
            text-align: center;
            color: #2563eb;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            margin: 10px 0 20px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 13px;
            background: #2563eb;
            color: white;
            border: none;
            cursor: pointer;
        }

        .error {
            color: #dc2626;
            background: #fee2e2;
            padding: 10px;
            border-radius: 6px;
        }

        .demo-note {
            color: #b45309;
            background: #fef3c7;
            padding: 10px;
            border-radius: 6px;
        }
    </style>
</head>

<body>

<div class="checkout-box">

    <h1>SmartCart Checkout</h1>

    <h2>Delivery Details</h2>

    <?php if ($message != "") { ?>
        <p class="error">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <form method="POST">

        <label>Full Name:</label>
        <input type="text" name="fullname" required>

        <label>Phone Number:</label>
        <input type="tel" name="phone" required>

        <label>Delivery Address:</label>
        <textarea name="address" required></textarea>

        <label>Payment Method:</label>
        <select name="payment_method" required>
            <option value="Cash on Delivery">Cash on Delivery</option>
            <option value="Demo Card">Card Payment (Demo Only)</option>
        </select>

        <p class="demo-note">
            Demo card payment is simulated. No real payment will be processed.
        </p>

        <button type="submit" name="place_order">
            Place Order
        </button>

    </form>

    <p><a href="cart.php">Back to Cart</a></p>

</div>

</body>
</html>