<?php
include "customer/db.php";

// Get latest products from database
$products = $conn->query(
    "SELECT id, name, price, description, image, category, stock
     FROM products
     ORDER BY id DESC
     LIMIT 4"
);

$productEmojis = [
    "Electronics" => "📱",
    "Fashion" => "👗",
    "Home & Kitchen" => "🏠",
    "Books" => "📚",
    "Others" => "🛍️"
];

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SmartCart - Smart Shopping Platform</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body {
    font-family: Arial, sans-serif;
    background: #f7f9fc;
    color: #172033;
    overflow-x: hidden;
}

a {
    text-decoration: none;
}

/* TOP BAR */

.topbar {
    background: #142b52;
    color: white;
    text-align: center;
    padding: 10px;
    font-size: 13px;
}

/* NAVBAR */

.navbar {
    background: white;
    padding: 18px 6%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 22px;
    box-shadow: 0 3px 15px #00000008;
    position: sticky;
    top: 0;
    z-index: 100;
}

.logo {
    font-size: 27px;
    font-weight: bold;
    color: #2563eb;
    white-space: nowrap;
}

.logo span {
    color: #172033;
}

.search {
    display: flex;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    border-radius: 9px;
    overflow: hidden;
    width: 38%;
}

.search input {
    border: none;
    outline: none;
    background: transparent;
    padding: 13px;
    flex: 1;
    min-width: 0;
}

.search button {
    background: #2563eb;
    color: white;
    border: none;
    padding: 0 20px;
    cursor: pointer;
}

.actions {
    display: flex;
    align-items: center;
    gap: 17px;
}

.actions a {
    color: #172033;
    font-size: 14px;
    font-weight: bold;
}

.actions a:hover {
    color: #2563eb;
}

.cart {
    font-size: 24px !important;
}

/* MENU */

.menu {
    background: white;
    padding: 15px 6%;
    display: flex;
    justify-content: center;
    gap: 38px;
    border-top: 1px solid #f1f5f9;
    flex-wrap: wrap;
}

.menu a {
    color: #475569;
    font-size: 14px;
    font-weight: bold;
}

.menu a:hover {
    color: #2563eb;
}

/* HERO */

.hero {
    margin: 28px 6%;
    min-height: 400px;
    border-radius: 20px;
    padding: 65px 7%;
    background: linear-gradient(120deg, #102c59, #2563eb);
    color: white;
    display: flex;
    align-items: center;
    overflow: hidden;
    position: relative;
}

.hero-content {
    max-width: 560px;
    position: relative;
    z-index: 2;
}

.hero-label {
    background: #ffffff25;
    padding: 10px 16px;
    border-radius: 30px;
    font-size: 12px;
    display: inline-block;
    margin-bottom: 22px;
}

.hero h1 {
    font-size: 46px;
    line-height: 1.2;
    margin-bottom: 18px;
}

.hero p {
    font-size: 16px;
    line-height: 1.8;
    color: #e2eaff;
    margin-bottom: 28px;
}

.hero-btn {
    display: inline-block;
    background: white;
    color: #2054bd;
    padding: 15px 28px;
    border-radius: 8px;
    font-size: 15px;
    font-weight: bold;
    transition: 0.3s;
}

.hero-btn:hover {
    background: #dbeafe;
    transform: translateY(-3px);
}

.hero-art {
    position: absolute;
    right: 10%;
    top: 50%;
    transform: translateY(-50%);
    font-size: 140px;
    background: #ffffff18;
    width: 240px;
    height: 240px;
    display: grid;
    place-items: center;
    border-radius: 50%;
}

/* GENERAL SECTIONS */

.section {
    padding: 40px 6%;
}

.section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 27px;
    gap: 12px;
}

.section-heading h2 {
    font-size: 26px;
}

.section-heading a {
    color: #2563eb;
    font-weight: bold;
    font-size: 14px;
}

/* CATEGORIES */

.categories {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

.category {
    background: white;
    text-align: center;
    padding: 30px 12px;
    border-radius: 14px;
    box-shadow: 0 3px 15px #00000007;
    transition: 0.3s;
    color: #172033;
}

.category:hover {
    transform: translateY(-6px);
    box-shadow: 0 9px 25px #00000012;
}

.category-icon {
    font-size: 45px;
    margin-bottom: 14px;
}

.category h3 {
    font-size: 16px;
}

/* PRODUCTS */

.products {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 22px;
}

.product {
    background: white;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 3px 15px #00000008;
    transition: 0.3s;
}

.product:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 25px #00000012;
}

.product-img {
    height: 195px;
    background: #edf3ff;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.product-img img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 12px;
    transition: 0.3s;
}

.product:hover .product-img img {
    transform: scale(1.06);
}

.product-emoji {
    font-size: 75px;
}

.product-info {
    padding: 19px;
}

.product-info h3 {
    font-size: 16px;
    margin-bottom: 10px;
}

.category-label {
    display: inline-block;
    background: #eff6ff;
    color: #2563eb;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 11px;
    margin-bottom: 12px;
}

.price {
    color: #2563eb;
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 10px;
}

.stock {
    font-size: 12px;
    color: #16a34a;
    margin-bottom: 13px;
}

.out-stock {
    color: #dc2626;
}

.add-btn {
    display: block;
    background: #2563eb;
    color: white;
    text-align: center;
    width: 100%;
    padding: 12px;
    border-radius: 7px;
    font-size: 13px;
    font-weight: bold;
    transition: 0.3s;
}

.add-btn:hover {
    background: #1749b5;
}

.empty-products {
    background: white;
    padding: 35px;
    border-radius: 12px;
    text-align: center;
    color: #64748b;
    grid-column: 1 / -1;
}

/* FEATURES */

.features {
    margin: 35px 6%;
    background: white;
    border-radius: 16px;
    padding: 32px;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    text-align: center;
}

.feature {
    padding: 18px;
}

.feature-icon {
    font-size: 35px;
    margin-bottom: 13px;
}

.feature h3 {
    font-size: 16px;
    margin-bottom: 9px;
}

.feature p {
    color: #64748b;
    font-size: 13px;
    line-height: 1.7;
}

/* FOOTER */

footer {
    background: #14213d;
    color: white;
    text-align: center;
    padding: 40px 20px;
    line-height: 2;
}

footer h2 {
    color: white;
    font-size: 27px;
}

footer p {
    color: #cbd5e1;
    font-size: 13px;
}

/* TABLET */

@media screen and (max-width: 900px) {

    .navbar {
        padding: 15px 4%;
        flex-wrap: wrap;
    }

    .search {
        width: 100%;
        order: 3;
    }

    .categories,
    .products {
        grid-template-columns: repeat(2, 1fr);
    }

    .hero h1 {
        font-size: 38px;
    }

    .hero-art {
        right: 3%;
        opacity: 0.7;
    }
}

/* MOBILE */

@media screen and (max-width: 600px) {

    .topbar {
        font-size: 11px;
    }

    .navbar {
        padding: 15px;
        gap: 14px;
    }

    .logo {
        font-size: 24px;
    }

    .actions {
        gap: 12px;
    }

    .actions a {
        font-size: 13px;
    }

    .menu {
        gap: 15px;
        padding: 14px 8px;
    }

    .menu a {
        font-size: 12px;
    }

    .hero {
        margin: 15px;
        padding: 42px 23px;
        min-height: 340px;
    }

    .hero h1 {
        font-size: 32px;
    }

    .hero p {
        font-size: 14px;
    }

    .hero-art {
        right: -35px;
        opacity: 0.18;
        font-size: 110px;
    }

    .section {
        padding: 28px 15px;
    }

    .section-heading h2 {
        font-size: 20px;
    }

    .categories {
        gap: 12px;
    }

    .category {
        padding: 22px 8px;
    }

    .products {
        gap: 12px;
    }

    .product-img {
        height: 135px;
    }

    .product-info {
        padding: 12px;
    }

    .product-info h3 {
        font-size: 14px;
    }

    .price {
        font-size: 17px;
    }

    .features {
        margin: 20px 15px;
        padding: 15px;
        grid-template-columns: 1fr;
    }

    footer {
        padding: 28px 15px;
    }
}

@media screen and (max-width: 360px) {
    .hero h1 {
        font-size: 27px;
    }

    .products {
        grid-template-columns: 1fr;
    }
}
</style>

</head>

<body>

<div class="topbar">
    🎉 Welcome to SmartCart! | Smart Shopping for Everyone
</div>

<!-- NAVIGATION -->

<header class="navbar">

    <a href="index.php" class="logo">
        Smart<span>Cart.</span>
    </a>

    <form class="search" method="GET" action="customer/products.php">
        <input
            type="text"
            name="search"
            placeholder="Search for products..."
        >
        <button type="submit">🔍</button>
    </form>

    <div class="actions">

        <a href="customer/login.php">Login</a>

        <a href="customer/register.php">Register</a>

        <a href="customer/cart.php" class="cart">🛒</a>

    </div>

</header>

<!-- MENU -->

<nav class="menu">

    <a href="index.php">Home</a>

    <a href="#categories">Categories</a>

    <a href="#products">Products</a>

    <a href="#features">Why SmartCart</a>

    <a href="#footer">Contact</a>

</nav>

<!-- HERO -->

<section class="hero">

    <div class="hero-content">

        <span class="hero-label">
            ✨ YOUR SMART SHOPPING DESTINATION
        </span>

        <h1>
            Shop Smart.<br>
            Live Better.
        </h1>

        <p>
            Discover amazing products at affordable prices.
            Shop from trusted local sellers across Sri Lanka
            with confidence and convenience.
        </p>

        <a href="customer/products.php" class="hero-btn">
            Explore Products →
        </a>

    </div>

    <div class="hero-art">🛍️</div>

</section>

<!-- CATEGORIES -->

<section class="section" id="categories">

    <div class="section-heading">
        <h2>Shop by Category</h2>
        <a href="customer/products.php">View All →</a>
    </div>

    <div class="categories">

        <a href="customer/products.php?category=Fashion" class="category">
            <div class="category-icon">👗</div>
            <h3>Fashion</h3>
        </a>

        <a href="customer/products.php?category=Electronics" class="category">
            <div class="category-icon">📱</div>
            <h3>Electronics</h3>
        </a>

        <a href="customer/products.php?category=Home%20%26%20Kitchen" class="category">
            <div class="category-icon">🏠</div>
            <h3>Home & Kitchen</h3>
        </a>

        <a href="customer/products.php?category=Books" class="category">
            <div class="category-icon">📚</div>
            <h3>Books</h3>
        </a>

    </div>

</section>

<!-- FEATURED PRODUCTS -->

<section class="section" id="products">

    <div class="section-heading">
        <h2>Featured Products</h2>
        <a href="customer/products.php">Explore All →</a>
    </div>

    <div class="products">

        <?php if ($products && $products->num_rows > 0) { ?>

            <?php while ($product = $products->fetch_assoc()) { ?>

                <div class="product">

                    <div class="product-img">

                        <?php if (!empty($product["image"])) { ?>

                            <img
                                src="uploads/<?php echo rawurlencode(basename($product["image"])); ?>"
                                alt="<?php echo e($product["name"]); ?>"
                            >

                        <?php } else { ?>

                            <span class="product-emoji">
                                <?php
                                echo $productEmojis[$product["category"]]
                                    ?? "🛍️";
                                ?>
                            </span>

                        <?php } ?>

                    </div>

                    <div class="product-info">

                        <span class="category-label">
                            <?php echo e($product["category"] ?? "Others"); ?>
                        </span>

                        <h3><?php echo e($product["name"]); ?></h3>

                        <div class="price">
                            Rs. <?php echo number_format((float)$product["price"], 2); ?>
                        </div>

                        <?php if ((int)$product["stock"] > 0) { ?>

                            <p class="stock">
                                ✓ In Stock: <?php echo (int)$product["stock"]; ?>
                            </p>

                        <?php } else { ?>

                            <p class="stock out-stock">
                                Out of Stock
                            </p>

                        <?php } ?>

                        <a href="customer/products.php" class="add-btn">
                            View Products →
                        </a>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <div class="empty-products">
                <h3>No Products Available</h3>
                <p>New products will be added soon!</p>
            </div>

        <?php } ?>

    </div>

</section>

<!-- FEATURES -->

<section class="features" id="features">

    <div class="feature">
        <div class="feature-icon">🛡️</div>
        <h3>Trusted Shopping</h3>
        <p>Shop confidently with a simple and secure shopping experience.</p>
    </div>

    <div class="feature">
        <div class="feature-icon">🚚</div>
        <h3>Easy Delivery</h3>
        <p>Enjoy convenient delivery and track your order status.</p>
    </div>

    <div class="feature">
        <div class="feature-icon">💬</div>
        <h3>Customer Support</h3>
        <p>We are here to help with your shopping needs.</p>
    </div>

</section>

<!-- FOOTER -->

<footer id="footer">

    <h2>SmartCart.</h2>

    <p>Smart Shopping for Everyone.</p>

    <p>© 2026 SmartCart. All Rights Reserved.</p>

</footer>

</body>
</html>