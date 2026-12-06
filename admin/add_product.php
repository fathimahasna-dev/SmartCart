<?php
session_start();
include "../customer/db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

$message = "";

if (isset($_POST["add_product"])) {

    $name = trim($_POST["name"]);
    $price = $_POST["price"];
    $description = trim($_POST["description"]);
    $category = trim($_POST["category"]);
    $stock = $_POST["stock"];

    if ($name !== "" &&
        is_numeric($price) && $price > 0 &&
        $category !== "" &&
        filter_var($stock, FILTER_VALIDATE_INT) !== false &&
        $stock >= 0) {

        if (isset($_FILES["image"]) &&
            $_FILES["image"]["error"] === UPLOAD_ERR_OK) {

            $image = $_FILES["image"];

            $allowed = [
                "image/jpeg" => "jpg",
                "image/png" => "png",
                "image/webp" => "webp"
            ];

            $imageInfo = getimagesize($image["tmp_name"]);

            if ($imageInfo !== false &&
                isset($allowed[$imageInfo["mime"]]) &&
                $image["size"] <= 2 * 1024 * 1024) {

                $extension = $allowed[$imageInfo["mime"]];
                $filename = uniqid("product_", true) . "." . $extension;

                $uploadFolder = __DIR__ . "/../uploads/";
                $imagePath = $uploadFolder . $filename;

                if (move_uploaded_file($image["tmp_name"], $imagePath)) {

                    $stmt = $conn->prepare(
                        "INSERT INTO products
                        (name, price, description, category, stock, image)
                        VALUES (?, ?, ?, ?, ?, ?)"
                    );

                    $stmt->bind_param(
                        "sdssis",
                        $name,
                        $price,
                        $description,
                        $category,
                        $stock,
                        $filename
                    );

                    if ($stmt->execute()) {
                        $message = "Product added successfully!";
                    } else {
                        unlink($imagePath);
                        $message = "Unable to add product.";
                    }

                    $stmt->close();

                } else {
                    $message = "Image upload failed.";
                }

            } else {
                $message = "Upload JPG, PNG or WEBP image (maximum 2MB).";
            }

        } else {
            $message = "Please select a product image.";
        }

    } else {
        $message = "Enter valid product details and stock quantity.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product - SmartCart</title>

    <style>
        body {
            font-family: Arial;
            background: #f1f5fb;
            padding: 30px;
        }

        .box {
            background: white;
            max-width: 400px;
            margin: auto;
            padding: 25px;
            border-radius: 12px;
        }

        h2 {
            text-align: center;
            color: #2563eb;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #2563eb;
            color: white;
            border: none;
            cursor: pointer;
        }

        .message {
            text-align: center;
            color: green;
        }
    </style>
</head>

<body>

<div class="box">

    <h2>Add New Product</h2>

    <p class="message">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <form method="POST" enctype="multipart/form-data">

        <label>Product Name:</label>
        <input type="text" name="name" required>

        <label>Product Price (Rs.):</label>
        <input type="number" name="price" step="0.01" min="0.01" required>

        <label>Description:</label>
        <textarea name="description" required></textarea>

        <label>Product Category:</label>
        <select name="category" required>
            <option value="">Select Category</option>
            <option value="Electronics">Electronics</option>
            <option value="Fashion">Fashion</option>
            <option value="Home & Kitchen">Home & Kitchen</option>
            <option value="Books">Books</option>
            <option value="Others">Others</option>
        </select>

        <label>Stock Quantity:</label>
        <input type="number" name="stock" min="0" step="1" required>

        <label>Product Image:</label>
        <input type="file" name="image"
               accept="image/jpeg,image/png,image/webp" required>

        <button type="submit" name="add_product">
            Add Product
        </button>

    </form>

</div>

</body>
</html>