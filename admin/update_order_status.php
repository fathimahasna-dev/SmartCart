<?php
session_start();
include "../customer/db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $order_id = (int) $_POST["order_id"];
    $status = $_POST["status"];

    $allowed_statuses = [
        "Pending",
        "Processing",
        "Shipped",
        "Delivered"
    ];

    if (in_array($status, $allowed_statuses, true)) {

        $stmt = $conn->prepare(
            "UPDATE orders SET status = ? WHERE id = ?"
        );

        $stmt->bind_param("si", $status, $order_id);
        $stmt->execute();
        $stmt->close();
    }
}

header("Location: orders.php");
exit();
?>