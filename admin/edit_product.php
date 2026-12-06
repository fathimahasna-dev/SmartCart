<?php
session_start();
include "../customer/db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$message = "";

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

if (!$product) {
    die("Product not found!");
}

if (isset($_POST["update_product"])) {

    $name = trim($_POST["name"]);
    $price = $_POST["price"];
    $description = trim($_POST["description"]);
    $category = trim($_POST["category"]);
    $stock = $_POST["stock"];

    $imageName = $product["image"];
    $newImageUploaded = false;
    $newImagePath = "";

    if ($name !== "" && is_numeric($price) &&
        $price > 0 && $category !== "" &&
        filter_var($stock, FILTER_VALIDATE_INT) !== false &&
        $stock >= 0) {

        if (isset($_FILES["image"]) &&
            $_FILES["image"]["error"] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES["image"]["error"] === UPLOAD_ERR_OK) {

                $image = $_FILES["image"];
                $imageInfo = getimagesize($image["tmp_name"]);

                $allowed = [
                    "image/jpeg" => "jpg",
                    "image/png" => "png",
                    "image/webp" => "webp"
                ];

                if ($imageInfo !== false &&
                    isset($allowed[$imageInfo["mime"]]) &&
                    $image["size"] <= 2 * 1024 * 1024) {

                    $extension = $allowed[$imageInfo["mime"]];
                    $imageName = uniqid("product_", true) . "." . $extension;

                    $uploadFolder = __DIR__ . "/../uploads/";
                    $newImagePath = $uploadFolder . $imageName;

                    if (move_uploaded_file(
                        $image["tmp_name"],
                        $newImagePath
                    )) {
                        $newImageUploaded = true;
                    } else {
                        $message = "Image upload failed!";
                    }

                } else {
                    $message = "Upload JPG, PNG or WEBP image (maximum 2MB).";
                }

            } else {
                $message = "Image upload error!";
            }
        }

        if ($message === "") {

            $stmt = $conn->prepare(
                "UPDATE products
                 SET name = ?, price = ?, description = ?,
                     category = ?, stock = ?, image = ?
                 WHERE id = ?"
            );

            $stmt->bind_param(
                "sdssisi",
                $name,
                $price,
                $description,
                $category,
                $stock,
                $imageName,
                $id
            );

            if ($stmt->execute()) {

                if ($newImageUploaded && !empty($product["image"])) {
                    $oldImagePath = __DIR__ . "/../uploads/" .
                                    basename($product["image"]);

                    if (is_file($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }

                $stmt->close();

                header("Location: manage_products.php");
                exit();

            } else {

                if ($newImageUploaded && is_file($newImagePath)) {
                    unlink($newImagePath);
                }

                $message = "Product update failed!";
                $stmt->close();
            }
        }

    } else {
        $message = "Enter valid product details and stock quantity!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product - SmartCart</title>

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

        .current-image {
            width: 100%;
            height: 180px;
            object-fit: contain;
            margin: 10px 0;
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
            color: red;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="box">

    <h2>Edit Product</h2>

    <p class="message">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <form method="POST" enctype="multipart/form-data">

        <label>Product Name:</label>
        <input type="text" name="name"
            value="<?php echo htmlspecialchars($product["name"]); ?>"
            required>

        <label>Price:</label>
        <input type="number" name="price"
            step="0.01" min="0.01"
            value="<?php echo htmlspecialchars($product["price"]); ?>"
            required>

        <label>Description:</label>
        <textarea name="description" required><?php
            echo htmlspecialchars($product["description"]);
        ?></textarea>

        <label>Product Category:</label>
        <select name="category" required>
            <option value="">Select Category</option>
            <?php
            $categories = [
                "Electronics",
                "Fashion",
                "Home & Kitchen",
                "Books",
                "Others"
            ];

            foreach ($categories as $cat) {
                $selected = ($product["category"] === $cat)
                    ? "selected" : "";

                echo '<option value="' . htmlspecialchars($cat) .
                     '" ' . $selected . '>' .
                     htmlspecialchars($cat) . '</option>';
            }
            ?>
        </select>

        <label>Stock Quantity:</label>
        <input type="number" name="stock"
            min="0" step="1"
            value="<?php echo (int)$product["stock"]; ?>"
            required>

        <label>Current Product Image:</label>

        <?php if (!empty($product["image"])) { ?>
            <img class="current-image"
                src="../uploads/<?php echo rawurlencode($product["image"]); ?>"
                alt="Current Product Image">
        <?php } else { ?>
            <p>No image available.</p>
        <?php } ?>

        <label>Choose New Image:</label>
        <input type="file" name="image"
            accept="image/jpeg,image/png,image/webp">

        <button type="submit" name="update_product">
            Update Product
        </button>

    </form>

</div>

</body>
</html>