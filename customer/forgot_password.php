<?php
include "db.php";

$message = "";
$resetLink = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);

    $stmt = $conn->prepare("SELECT id FROM customers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $customer = $result->fetch_assoc();
        $customer_id = $customer['id'];

        // Generate secure reset token
        $token = bin2hex(random_bytes(32));

        

        // Remove previous reset tokens
        $delete = $conn->prepare(
            "DELETE FROM password_resets WHERE customer_id = ?"
        );
        $delete->bind_param("i", $customer_id);
        $delete->execute();
        $delete->close();

        // Save new reset token
       $insert = $conn->prepare(
    "INSERT INTO password_resets (customer_id, token, expires_at)
     VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 30 MINUTE))"
);

$insert->bind_param("is", $customer_id, $token);
        if ($insert->execute()) {

            $resetLink = "http://localhost:801/smartcart/customer/reset_password.php?token=" . $token;

            $message = "Password reset link generated successfully!";
        } else {
            $message = "Something went wrong. Please try again.";
        }

        $insert->close();

    } else {
        $message = "Email address not found!";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password - SmartCart</title>
</head>
<body>

<h2>Forgot Password</h2>

<form method="POST">
    <label>Enter your Email:</label><br><br>

    <input type="email" name="email" required>
    <br><br>

    <button type="submit">Generate Reset Link</button>
</form>

<p><?php echo htmlspecialchars($message); ?></p>

<?php if ($resetLink != ""): ?>
    <p>Your Demo Reset Link:</p>
    <a href="<?php echo htmlspecialchars($resetLink); ?>">
        Reset Your Password
    </a>
<?php endif; ?>

</body>
</html>