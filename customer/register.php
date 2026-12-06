<?php
include "db.php";

$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST["fullname"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = $_POST["password"];

    if ($fullname == "" || $email == "" || $password == "") {
        $message = "Please fill all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Enter a valid email address.";
    } elseif (strlen($password) < 8) {
        $message = "Password must contain at least 8 characters.";
    } else {

        $check = $conn->prepare(
            "SELECT id FROM customers WHERE email = ?"
        );
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "Email already registered!";
        } else {

            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $conn->prepare(
                "INSERT INTO customers
                (fullname, email, phone, password)
                VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "ssss",
                $fullname,
                $email,
                $phone,
                $hashedPassword
            );

            if ($stmt->execute()) {
                $message = "Registration Successful! You can login now.";
                $success = true;
            } else {
                $message = "Registration failed. Please try again.";
            }

            $stmt->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SmartCart - Register</title>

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
    padding: 35px 15px;
}

.register-box {
    background: white;
    width: 100%;
    max-width: 460px;
    padding: 35px;
    border-radius: 15px;
    box-shadow: 0 8px 30px #0000000c;
}

.register-box h2 {
    text-align: center;
    color: #172033;
    margin-bottom: 10px;
    font-size: 27px;
}

.subtitle {
    text-align: center;
    color: #64748b;
    font-size: 14px;
    margin-bottom: 25px;
}

.form-group {
    margin-bottom: 17px;
}

label {
    display: block;
    font-size: 14px;
    font-weight: bold;
    margin-bottom: 8px;
    color: #334155;
}

input {
    width: 100%;
    padding: 13px;
    border: 1px solid #dbe2ed;
    border-radius: 8px;
    font-size: 14px;
    outline: none;
}

input:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px #2563eb15;
}

.register-btn {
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

.register-btn:hover {
    background: #1749b5;
}

.message {
    padding: 12px;
    margin-bottom: 18px;
    border-radius: 7px;
    background: #eff6ff;
    color: #1d4ed8;
    font-size: 13px;
    text-align: center;
}

.login-link {
    text-align: center;
    margin-top: 22px;
    font-size: 14px;
    color: #64748b;
}

.login-link a {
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

    .register-box {
        padding: 25px 20px;
    }

    .register-box h2 {
        font-size: 23px;
    }
}
</style>
</head>

<body>

<header>
    <div class="logo">Smart<span>Cart.</span></div>
</header>

<div class="container">

    <div class="register-box">

        <h2>Create Account</h2>

        <p class="subtitle">
            Join SmartCart and start shopping smart!
        </p>

        <?php if ($message != "") { ?>
            <div class="message">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php } ?>

        <form method="POST" action="">

            <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="fullname"
                placeholder="Enter your full name"
                maxlength="100" required>
            </div>

            <div class="form-group">
                <label>Email Address *</label>
                <input type="email" name="email"
                placeholder="Enter your email"
                maxlength="100" required>
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" name="phone"
                placeholder="Enter your phone number"
                maxlength="15">
            </div>

            <div class="form-group">
                <label>Password *</label>
                <input type="password" name="password"
                placeholder="Minimum 8 characters"
                minlength="8" required>
            </div>

            <button type="submit" class="register-btn">
                Create Account
            </button>

        </form>

        <div class="login-link">
            Already have an account?
            <a href="login.php">Login</a>
        </div>

    </div>

</div>

<footer>
    © 2026 SmartCart. All Rights Reserved.
</footer>

</body>
</html>