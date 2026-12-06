<?php
session_start();
include "db.php";

if (!isset($_SESSION["customer_id"])) {
    header("Location: login.php");
    exit();
}

$message = "";
$id = $_SESSION["customer_id"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST["fullname"]);

    if ($fullname != "") {

        $stmt = $conn->prepare(
            "UPDATE customers SET fullname = ? WHERE id = ?"
        );

        $stmt->bind_param("si", $fullname, $id);
        $stmt->execute();
        $stmt->close();

        $_SESSION["customer_name"] = $fullname;

        $message = "Profile updated successfully!";
    }
}

$stmt = $conn->prepare(
    "SELECT fullname, email FROM customers WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$customer = $result->fetch_assoc();

$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
<title>My Profile - SmartCart</title>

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
    padding: 30px;
    border-radius: 12px;
}

h2 {
    text-align: center;
    color: #2563eb;
}

label {
    display: block;
    margin-top: 15px;
}

input {
    width: 100%;
    padding: 12px;
    margin-top: 8px;
    box-sizing: border-box;
}

button {
    width: 100%;
    padding: 12px;
    margin-top: 20px;
    background: #2563eb;
    color: white;
    border: none;
    cursor: pointer;
}

.message {
    color: green;
    text-align: center;
}

</style>
</head>

<body>

<div class="box">

<h2>My Profile</h2>

<p class="message">
<?php echo htmlspecialchars($message); ?>
</p>

<form method="POST">

<label>Full Name</label>

<input type="text" name="fullname"
value="<?php echo htmlspecialchars($customer['fullname']); ?>"
required>

<label>Email Address</label>

<input type="email"
value="<?php echo htmlspecialchars($customer['email']); ?>"
readonly>

<button type="submit">Update Profile</button>

</form>

<br>

<a href="dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>