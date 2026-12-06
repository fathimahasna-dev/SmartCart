<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

include "../customer/db.php";

// Date Filter
$period = $_GET["period"] ?? "all";
$startDate = $_GET["start_date"] ?? "";
$endDate = $_GET["end_date"] ?? "";

$dateCondition = "";

function validDate($date) {
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        return false;
    }

    $parts = explode("-", $date);

    return checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0]);
}

if ($period == "today") {
    $dateCondition = " AND DATE(created_at) = CURDATE()";
}
elseif ($period == "month") {
    $dateCondition = " AND MONTH(created_at) = MONTH(CURDATE())
                       AND YEAR(created_at) = YEAR(CURDATE())";
}
elseif ($period == "custom") {
    if (
        validDate($startDate) &&
        validDate($endDate) &&
        $startDate <= $endDate
    ) {
        $dateCondition = " AND DATE(created_at) BETWEEN '$startDate' AND '$endDate'";
    }
}

// Total Sales
$salesQuery = $conn->query("
    SELECT COALESCE(SUM(total_amount), 0) AS total_sales
    FROM orders
    WHERE status != 'Cancelled' $dateCondition
");
$sales = $salesQuery->fetch_assoc()["total_sales"];

// Total Orders
$orderQuery = $conn->query("
    SELECT COUNT(*) AS total_orders
    FROM orders
    WHERE 1=1 $dateCondition
");
$totalOrders = $orderQuery->fetch_assoc()["total_orders"];

// Delivered Orders
$completedQuery = $conn->query("
    SELECT COUNT(*) AS completed_orders
    FROM orders
    WHERE status = 'Delivered' $dateCondition
");
$completedOrders = $completedQuery->fetch_assoc()["completed_orders"];

// Monthly Sales Chart Data
$monthlySales = $conn->query("
    SELECT
        DATE_FORMAT(created_at, '%Y-%m') AS month,
        SUM(total_amount) AS total
    FROM orders
    WHERE status != 'Cancelled'
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY month ASC
");

$chartLabels = [];
$chartValues = [];

while ($row = $monthlySales->fetch_assoc()) {
    $chartLabels[] = date("M Y", strtotime($row["month"] . "-01"));
    $chartValues[] = (float)$row["total"];
}

// Recent Sales
$recentSales = $conn->query("
    SELECT id, fullname, total_amount, status, created_at
    FROM orders
    WHERE 1=1 $dateCondition
    ORDER BY id DESC
    LIMIT 10
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>SmartCart - Sales Reports</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        h1 {
            color: #222;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 25px;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: white;
            background: #26364a;
            padding: 10px 18px;
            border-radius: 6px;
        }

        .filter-box {
            background: white;
            padding: 20px;
            margin-bottom: 25px;
            border-radius: 10px;
        }

        .filter-box label {
            display: inline-block;
            margin: 8px 5px 8px 0;
        }

        .filter-box select,
        .filter-box input {
            padding: 10px;
            margin: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        button {
            background: #3478f6;
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 5px;
            cursor: pointer;
        }

        .clear {
            margin-left: 10px;
            color: #3478f6;
            text-decoration: none;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.07);
        }

        .card h3 {
            color: #777;
            font-size: 15px;
            margin-bottom: 12px;
        }

        .card h2 {
            color: #222;
            font-size: 26px;
        }

        .table-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.07);
            margin-bottom: 25px;
            overflow-x: auto;
        }

        .table-box h2 {
            margin-bottom: 20px;
        }

        .chart-container {
            position: relative;
            width: 100%;
            height: 350px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f1f3f5;
        }

        .status {
            background: #e8f0ff;
            color: #2455a4;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
        }

        @media(max-width: 700px) {
            body {
                padding: 15px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .chart-container {
                height: 280px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="dashboard.php" class="back">← Back to Dashboard</a>

    <h1>Sales Reports</h1>
    <p class="subtitle">SmartCart Sales Overview</p>

    <!-- Date Filter -->
    <form method="GET" class="filter-box">

        <label>Select Period:</label>

        <select name="period">
            <option value="all" <?php if ($period == "all") echo "selected"; ?>>
                All Time
            </option>

            <option value="today" <?php if ($period == "today") echo "selected"; ?>>
                Today
            </option>

            <option value="month" <?php if ($period == "month") echo "selected"; ?>>
                This Month
            </option>

            <option value="custom" <?php if ($period == "custom") echo "selected"; ?>>
                Custom Date
            </option>
        </select>

        <br><br>

        <label>Start Date:</label>
        <input type="date" name="start_date"
               value="<?php echo htmlspecialchars($startDate); ?>">

        <label>End Date:</label>
        <input type="date" name="end_date"
               value="<?php echo htmlspecialchars($endDate); ?>">

        <button type="submit">Apply Filter</button>

        <a href="sales_reports.php" class="clear">Clear</a>

    </form>

    <!-- Summary Cards -->
    <div class="cards">

        <div class="card">
            <h3>Total Sales</h3>
            <h2>Rs. <?php echo number_format((float)$sales, 2); ?></h2>
        </div>

        <div class="card">
            <h3>Total Orders</h3>
            <h2><?php echo $totalOrders; ?></h2>
        </div>

        <div class="card">
            <h3>Delivered Orders</h3>
            <h2><?php echo $completedOrders; ?></h2>
        </div>

    </div>

    <!-- Monthly Sales Chart -->
    <div class="table-box">

        <h2>Monthly Sales Chart</h2>

        <div class="chart-container">
            <canvas id="salesChart"></canvas>
        </div>

    </div>

    <!-- Recent Orders -->
    <div class="table-box">

        <h2>Recent 10 Orders</h2>

        <table>

            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Date</th>
            </tr>

            <?php if ($recentSales && $recentSales->num_rows > 0): ?>

                <?php while ($row = $recentSales->fetch_assoc()): ?>

                    <tr>
                        <td>#<?php echo $row["id"]; ?></td>

                        <td>
                            <?php echo htmlspecialchars($row["fullname"]); ?>
                        </td>

                        <td>
                            Rs. <?php echo number_format((float)$row["total_amount"], 2); ?>
                        </td>

                        <td>
                            <span class="status">
                                <?php echo htmlspecialchars($row["status"]); ?>
                            </span>
                        </td>

                        <td>
                            <?php echo date("d-m-Y", strtotime($row["created_at"])); ?>
                        </td>
                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="5">No orders found.</td>
                </tr>

            <?php endif; ?>

        </table>

    </div>

</div>

<!-- Chart JavaScript -->
<script>

const labels = <?php echo json_encode($chartLabels); ?>;
const values = <?php echo json_encode($chartValues); ?>;

const chartCanvas = document.getElementById("salesChart");

new Chart(chartCanvas, {
    type: "bar",

    data: {
        labels: labels,

        datasets: [{
            label: "Monthly Sales (Rs.)",
            data: values,
            backgroundColor: "#3478f6",
            borderRadius: 6
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        plugins: {
            legend: {
                display: true
            }
        },

        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

</script>

</body>
</html>