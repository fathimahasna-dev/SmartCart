<?php
include "db.php";

$message = "";
$token = $_GET['token'] ?? '';

if (empty($token)) {
    die("Invalid reset link!");
}

// Check token and expiry
$stmt = $conn->prepare(
    "SELECT customer_id FROM password_resets
     WHERE token = ? AND expires_at > NOW()"
);
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Reset link is invalid or expired!");
}

$reset = $result->fetch_assoc();
$customer_id = $reset['customer_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (strlen($password) < 8) {
        $message = "Password must contain at least 8 characters.";
    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match!";
    } else {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $update = $conn->prepare(
            "UPDATE customers SET password = ? WHERE id = ?"
        );
        $update->bind_param("si", $hashed_password, $customer_id);

        if ($update->execute()) {

            $delete = $conn->prepare(
                "DELETE FROM password_resets WHERE customer_id = ?"
            );
            $delete->bind_param("i", $customer_id);
            $delete->execute();
            $delete->close();

            $message = "Password changed successfully! You can now login.";

        } else {
            $message = "Password update failed!";
        }

        $update->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password - SmartCart</title>
</head>
<body>

<h2>Reset Your Password</h2>

<form method="POST">

    <label>New Password:</label><br>
    <input type="password" name="password" required minlength="8">
    <br><br>

    <label>Confirm Password:</label><br>
    <input type="password" name="confirm_password" required>
    <br><br>

    <button type="submit">Update Password</button>

</form>

<p><?php echo htmlspecialchars($message); ?></p>

<a href="login.php">Go to Login</a>

</body>
</html>