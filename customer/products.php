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

$search = trim($_GET["search"] ?? "");
$category = trim($_GET["category"] ?? "");

if (isset($_POST["add"])) {
    $id = (int)$_POST["product_id"];

    $check = $conn->prepare("SELECT stock FROM products WHERE id = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $productResult = $check->get_result();
    
    if ($productResult->num_rows > 0) {
        $productData = $productResult->fetch_assoc();
        $stock = (int)$productData["stock"];
        $cartQty = (int)($_SESSION["cart"][$id] ?? 0);

        if ($stock > $cartQty) {
            $_SESSION["cart"][$id] = $cartQty + 1;
            $_SESSION["cart_message"] = "Product added to cart!";
        } else {
            $_SESSION["cart_message"] = "Sorry! Stock is not available.";
        }
    }

    $check->close();

    header("Location: cart.php");
    exit();
}

$sql = "SELECT * FROM products WHERE 1=1";
$params = [];
$types = "";

if ($search !== "") {
    $sql .= " AND (name LIKE ? OR description LIKE ?)";
    $searchTerm = "%" . $search . "%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= "ss";
}

if ($category !== "") {
    $sql .= " AND category = ?";
    $params[] = $category;
    $types .= "s";
}

$sql .= " ORDER BY id DESC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$products = [];

while ($row = $result->fetch_assoc()) {
    $products[$row["id"]] = $row;
}

$stmt->close();

$categories = [
    "Electronics",
    "Fashion",
    "Home & Kitchen",
    "Books",
    "Others"
];
?>

<!DOCTYPE html>
<html>
<head>
<title>SmartCart - Products</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
* {
    box-sizing: border-box;
}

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

.logo {
    color: #2563eb;
    font-size: 26px;
    font-weight: bold;
}

nav a {
    text-decoration: none;
    color: #2563eb;
    margin-left: 15px;
}

.container {
    padding: 35px 7%;
}

h1 {
    color: #172033;
    text-align: center;
    margin-bottom: 25px;
}

.filter-box {
    max-width: 600px;
    margin: 0 auto 30px;
    display: flex;
    gap: 10px;
}

.filter-box input,
.filter-box select {
    flex: 1;
    min-width: 0;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 7px;
}

.filter-box button {
    padding: 12px 20px;
    background: #2563eb;
    color: white;
    border: none;
    border-radius: 7px;
    cursor: pointer;
}

.clear-link {
    display: block;
    text-align: center;
    margin: -15px 0 25px;
    color: #2563eb;
    text-decoration: none;
}

.products {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 25px;
}

.product {
    background: white;
    padding: 20px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 4px 15px #0000000d;
}

.product img {
    width: 100%;
    height: 180px;
    object-fit: contain;
    border-radius: 8px;
}

.product h3 {
    color: #172033;
}

.category {
    color: #64748b;
    font-size: 14px;
}

.price {
    color: #2563eb;
    font-size: 20px;
    font-weight: bold;
}

.stock {
    color: #15803d;
    font-weight: bold;
}

.out-stock {
    color: #dc2626;
    font-weight: bold;
}

.add-button {
    background: #2563eb;
    color: white;
    border: none;
    padding: 12px 25px;
    border-radius: 7px;
    cursor: pointer;
}

.add-button:hover {
    background: #1749b5;
}

.add-button:disabled {
    background: #9ca3af;
    cursor: not-allowed;
}

.no-products {
    text-align: center;
    grid-column: 1 / -1;
}

footer {
    background: #14213d;
    color: white;
    text-align: center;
    padding: 20px;
    margin-top: 40px;
}

@media(max-width: 600px) {
    header {
        flex-direction: column;
        gap: 15px;
    }

    .filter-box {
        flex-direction: column;
    }
}
</style>
</head>

<body>

<header>
    <div class="logo">SmartCart.</div>

    <nav>
        <a href="dashboard.php">Home</a>
        <a href="profile.php">Profile</a>
        <a href="cart.php">Cart</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">

<h1>Our Products</h1>

<form method="GET" class="filter-box">

    <input
        type="text"
        name="search"
        placeholder="Search products..."
        value="<?php echo htmlspecialchars($search); ?>">

    <select name="category">
        <option value="">All Categories</option>

        <?php foreach ($categories as $cat) { ?>
            <option value="<?php echo htmlspecialchars($cat); ?>"
                <?php echo ($category === $cat) ? "selected" : ""; ?>>
                <?php echo htmlspecialchars($cat); ?>
            </option>
        <?php } ?>
    </select>

    <button type="submit">Apply</button>

</form>

<a class="clear-link" href="products.php">Clear Filters</a>

<div class="products">

    <?php if (!empty($products)) { ?>

        <?php foreach ($products as $product) { ?>

            <div class="product">

                <?php if (!empty($product["image"])) { ?>
                    <img
                        src="../uploads/<?php echo rawurlencode($product["image"]); ?>"
                        alt="<?php echo htmlspecialchars($product["name"]); ?>">
                <?php } ?>

                <h3>
                    <?php echo htmlspecialchars($product["name"]); ?>
                </h3>

                <p class="category">
                    Category:
                    <?php echo htmlspecialchars($product["category"] ?? ""); ?>
                </p>

                <p>
                    <?php echo htmlspecialchars($product["description"] ?? ""); ?>
                </p>

                <p class="price">
                    Rs. <?php echo number_format($product["price"], 2); ?>
                </p>

                <?php if ((int)$product["stock"] > 0) { ?>
                    <p class="stock">
                        Stock: <?php echo (int)$product["stock"]; ?>
                    </p>
                <?php } else { ?>
                    <p class="out-stock">Out of Stock</p>
                <?php } ?>

                <form method="POST">
                    <input type="hidden"
                           name="product_id"
                           value="<?php echo $product["id"]; ?>">

                    <button
                        class="add-button"
                        type="submit"
                        name="add"
                        <?php echo ((int)$product["stock"] <= 0) ? "disabled" : ""; ?>>
                        Add to Cart
                    </button>
                </form>

            </div>

        <?php } ?>

    <?php } else { ?>

        <p class="no-products">No products found.</p>

    <?php } ?>

</div>
</div>

<footer>
    © 2026 SmartCart. All Rights Reserved.
</footer>

</body>
</html>