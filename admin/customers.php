<?php
session_start();
include "../customer/db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

$search = "";

if (isset($_GET["search"])) {
    $search = trim($_GET["search"]);
}

$stmt = $conn->prepare("
    SELECT id, fullname, email, phone
    FROM customers
    WHERE fullname LIKE ? OR email LIKE ?
    ORDER BY id DESC
");

$searchTerm = "%" . $search . "%";
$stmt->bind_param("ss", $searchTerm, $searchTerm);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Management - SmartCart</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5fb;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #2563eb;
        }

        .container {
            max-width: 1000px;
            margin: 30px auto;
        }

        .table-box {
            background: white;
            padding: 20px;
            border-radius: 12px;
            overflow-x: auto;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 13px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #1e293b;
            color: white;
        }

        tr:nth-child(even) {
            background: #f8fafc;
        }

        a {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 11px 18px;
            margin: 5px;
            border-radius: 6px;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Customer Management</h2>

    <br>

    <a href="dashboard.php">Back to Dashboard</a>

    <div class="table-box">

        <h3>Registered Customers</h3>
        <form method="GET" action="">
    <input
        type="text"
        name="search"
        placeholder="Search by name or email"
        value="<?php echo htmlspecialchars($search); ?>"
        style="padding:10px; width:250px; border:1px solid #ccc; border-radius:5px;"
    >

    <button type="submit"
        style="padding:10px 15px; background:#2563eb; color:white; border:none; border-radius:5px; cursor:pointer;">
        Search
    </button>

    <a href="customers.php">Clear</a>
</form>

<br>


        <br>

        <table>

            <tr>
                <th>Customer ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Action</th>

            </tr>

            <?php if ($result && $result->num_rows > 0) { ?>

                <?php while ($customer = $result->fetch_assoc()) { ?>

                    <tr>
                        <td><?php echo $customer["id"]; ?></td>

                        <td>
                            <?php echo htmlspecialchars($customer["fullname"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($customer["email"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($customer["phone"] ?? ""); ?>
                        </td>
                        <td>
    <a href="customer_details.php?id=<?php echo $customer['id']; ?>">
        View Details
    </a>
</td>
                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="5">No customers found.</td>
                </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>