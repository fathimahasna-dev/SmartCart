<?php
session_start();
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare(
        "SELECT id, fullname, password FROM customers WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $customer = $result->fetch_assoc();

        if (password_verify($password, $customer["password"])) {

            session_regenerate_id(true);

            $_SESSION["customer_id"] = $customer["id"];
            $_SESSION["customer_name"] = $customer["fullname"];

            header("Location: dashboard.php");
            exit();

        } else {
            $message = "Incorrect email or password!";
        }

    } else {
        $message = "Incorrect email or password!";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SmartCart - Login</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f1f5fb;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

header {
    background: white;
    padding: 20px 7%;
    box-shadow: 0 2px 10px #0000000d;
}

.logo {
    color: #2563eb;
    font-size: 27px;
    font-weight: bold;
}

.logo span {
    color: #172033;
}

.container {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 30px 15px;
}

.login-box {
    width: 100%;
    max-width: 430px;
    background: white;
    padding: 38px;
    border-radius: 15px;
    box-shadow: 0 8px 30px #0000000c;
}

.login-box h2 {
    text-align: center;
    font-size: 27px;
    color: #172033;
    margin-bottom: 10px;
}

.subtitle {
    text-align: center;
    color: #64748b;
    font-size: 14px;
    margin-bottom: 28px;
}

.form-group {
    margin-bottom: 20px;
}

label {
    display: block;
    font-weight: bold;
    color: #334155;
    font-size: 14px;
    margin-bottom: 9px;
}

input {
    width: 100%;
    padding: 14px;
    border: 1px solid #dbe2ed;
    border-radius: 8px;
    font-size: 14px;
    outline: none;
}

input:focus {
    border-color: #2563eb;
}

.login-btn {
    width: 100%;
    padding: 14px;
    background: #2563eb;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

.login-btn:hover {
    background: #1749b5;
}

.message {
    background: #eff6ff;
    color: #1d4ed8;
    padding: 12px;
    text-align: center;
    border-radius: 7px;
    margin-bottom: 18px;
    font-size: 13px;
}

.register-link {
    text-align: center;
    margin-top: 23px;
    color: #64748b;
    font-size: 14px;
}

.register-link a {
    color: #2563eb;
    font-weight: bold;
    text-decoration: none;
}

footer {
    background: #14213d;
    color: white;
    padding: 18px;
    text-align: center;
    font-size: 13px;
}

@media(max-width: 500px) {
    header {
        padding: 17px 20px;
    }

    .login-box {
        padding: 25px 20px;
    }
}
</style>
</head>

<body>

<header>
    <div class="logo">Smart<span>Cart.</span></div>
</header>

<div class="container">

    <div class="login-box">

        <h2>Welcome Back!</h2>

        <p class="subtitle">
            Login to your SmartCart account
        </p>

        <?php if ($message != "") { ?>
            <div class="message">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php } ?>

        <form method="POST">

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email"
                placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password"
                placeholder="Enter your password" required>
            </div>

            <button type="submit" class="login-btn">
                Login
            </button>

        </form>

        <div class="register-link">
            Don't have an account?
            <a href="register.php">Register Now</a>
        </div>

    </div>

</div>

<footer>
    © 2026 SmartCart. All Rights Reserved.
</footer>

</body>
</html>