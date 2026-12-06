<?php
session_start();
include "../customer/db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Products - SmartCart</title>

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

        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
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
            margin: 5px;
            border-radius: 5px;
        }

        .delete-btn {
            background: red;
        }
    </style>
</head>

<body>

<h2>Manage Products</h2>

<a href="add_product.php">Add New Product</a>
<a href="dashboard.php">Back to Dashboard</a>

<table>
    <tr>
        <th>ID</th>
        <th>Product Name</th>
        <th>Price</th>
        <th>Description</th>
        <th>Stock</th>
        <th>Action</th>
    </tr>

    <?php if ($result && $result->num_rows > 0) { ?>

        <?php while ($product = $result->fetch_assoc()) { ?>

        <tr>
            <td><?php echo $product["id"]; ?></td>

            <td>
                <?php echo htmlspecialchars($product["name"]); ?>
            </td>

            <td>
                Rs. <?php echo number_format($product["price"], 2); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($product["description"]); ?>
            </td>

            <td>
                <?php
                if ($product["stock"] == 0) {
    echo "<span style='color:red; font-weight:bold;'>Out of Stock</span>";
} elseif ($product["stock"] < 10) {
    echo "<span style='color:orange; font-weight:bold;'>Low Stock (" . $product["stock"] . ")</span>";
} else {
    echo "<span style='color:green; font-weight:bold;'>In Stock (" . $product["stock"] . ")</span>";
}
                ?>
            </td>

            <td>
                <a href="edit_product.php?id=<?php echo $product['id']; ?>">
                    Edit
                </a>

                <a class="delete-btn"
                   href="delete_product.php?id=<?php echo $product['id']; ?>"
                   onclick="return confirm('Are you sure you want to delete this product?');">
                    Delete
                </a>
            </td>
        </tr>

        <?php } ?>

    <?php } else { ?>

        <tr>
            <td colspan="6">No products found.</td>
        </tr>

    <?php } ?>

</table>

</body>
</html>