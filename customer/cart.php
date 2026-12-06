<?php
session_start();
include "db.php";

if (!isset($_SESSION["customer_id"])) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

$result = $conn->query("SELECT * FROM products");
$products = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[$row["id"]] = $row;
    }
}

// Remove product
if (isset($_GET["remove"])) {
    $id = (int)$_GET["remove"];
    unset($_SESSION["cart"][$id]);

    header("Location: cart.php");
    exit();
}

$total = 0;
$validCart = [];
$cartWarnings = [];

foreach ($_SESSION["cart"] as $id => $quantity) {
    $id = (int)$id;
    $quantity = (int)$quantity;

    if (!isset($products[$id]) || $quantity <= 0) {
        continue;
    }

    $stock = (int)$products[$id]["stock"];

    if ($stock <= 0) {
        $cartWarnings[] = $products[$id]["name"] . " is out of stock.";
        continue;
    }

    if ($quantity > $stock) {
        $quantity = $stock;
        $cartWarnings[] = $products[$id]["name"] .
            " quantity was reduced to available stock.";
    }

    $validCart[$id] = $quantity;
}

$_SESSION["cart"] = $validCart;
?>

<!DOCTYPE html>
<html>
<head>
<title>SmartCart - My Cart</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body {
    font-family: Arial, sans-serif;
    background: #f1f5fb;
    margin: 0;
}

header {
    background: white;
    padding: 20px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

header a {
    text-decoration: none;
    color: #2563eb;
    margin-left: 15px;
}

.container {
    max-width: 850px;
    margin: 40px auto;
    padding: 20px;
}

.cart-box {
    background: white;
    padding: 25px;
    border-radius: 12px;
}

.item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 0;
    border-bottom: 1px solid #ddd;
    gap: 10px;
}

button {
    background: #dc2626;
    color: white;
    border: none;
    padding: 9px 15px;
    border-radius: 5px;
    cursor: pointer;
}

.total {
    text-align: right;
    font-size: 22px;
    font-weight: bold;
    color: #2563eb;
    margin-top: 25px;
}

.checkout-btn {
    background: #2563eb;
    padding: 12px 20px;
}

.stock {
    color: #15803d;
    font-weight: bold;
}

.warning {
    color: #dc2626;
    background: #fee2e2;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 15px;
}

@media(max-width: 500px) {
    .item {
        flex-wrap: wrap;
    }
}
</style>
</head>

<body>

<header>
    <h2>SmartCart.</h2>

    <nav>
        <a href="dashboard.php">Home</a>
        <a href="products.php">Products</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">
<div class="cart-box">

<h2>My Shopping Cart</h2>

<?php foreach ($cartWarnings as $warning) { ?>
    <p class="warning">
        <?php echo htmlspecialchars($warning); ?>
    </p>
<?php } ?>

<?php if (empty($_SESSION["cart"])) { ?>

    <p>Your cart is empty!</p>
    <a href="products.php">Continue Shopping</a>

<?php } else { ?>

    <?php foreach ($_SESSION["cart"] as $id => $quantity) {

        $product = $products[$id];
        $subtotal = $product["price"] * $quantity;
        $total += $subtotal;
    ?>

    <div class="item">

        <div>
            <h3><?php echo htmlspecialchars($product["name"]); ?></h3>

            <p>Price: Rs. <?php echo number_format($product["price"], 2); ?></p>

            <p>Quantity: <?php echo $quantity; ?></p>

            <p class="stock">
                Available Stock: <?php echo (int)$product["stock"]; ?>
            </p>

            <p>Subtotal: Rs. <?php echo number_format($subtotal, 2); ?></p>
        </div>

        <a href="cart.php?remove=<?php echo $id; ?>">
            <button type="button">Remove</button>
        </a>

    </div>

    <?php } ?>

    <div class="total">
        Total: Rs. <?php echo number_format($total, 2); ?>
    </div>

    <br><br>

    <a href="checkout.php">
        <button type="button" class="checkout-btn">
            Proceed to Checkout
        </button>
    </a>

<?php } ?>

</div>
</div>

</body>
</html>