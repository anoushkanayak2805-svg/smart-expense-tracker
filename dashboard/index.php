<?php
include("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Total expense
$totalQuery = mysqli_query($conn,
    "SELECT SUM(amount) AS total FROM expenses WHERE user_id = $user_id");
$totalExpense = mysqli_fetch_assoc($totalQuery)['total'] ?? 0;

// This month expense
$monthQuery = mysqli_query($conn,
    "SELECT SUM(amount) AS month_total FROM expenses
     WHERE user_id = $user_id
     AND MONTH(expense_date) = MONTH(CURDATE())
     AND YEAR(expense_date) = YEAR(CURDATE())");
$monthExpense = mysqli_fetch_assoc($monthQuery)['month_total'] ?? 0;

// Category summary
$categoryQuery = mysqli_query($conn,
    "SELECT category, SUM(amount) AS total FROM expenses
     WHERE user_id = $user_id
     GROUP BY category");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="../public/css/style.css">

</head>
<body>
    <div class="container">
        <?php include("../includes/header.php"); ?>


<h2>Welcome, <?php echo $_SESSION['user_name']; ?> 👋</h2>

<div class="cards">
    <div class="card">
        <h3>Total Expense</h3>
        <p>₹<?php echo $totalExpense; ?></p>
    </div>

    <div class="card">
        <h3>This Month</h3>
        <p>₹<?php echo $monthExpense; ?></p>
    </div>
</div>

<hr>

<h3>Category-wise Summary</h3>

<table border="1" cellpadding="8">
    <tr>
        <th>Category</th>
        <th>Total Amount</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($categoryQuery)) { ?>
        <tr>
            <td><?php echo $row['category']; ?></td>
            <td>₹<?php echo $row['total']; ?></td>
        </tr>
    <?php } ?>
</table>

<br>

<a href="../expenses/add.php">➕ Add Expense</a> |
<a href="../expenses/list.php">📋 View Expenses</a> |
<a href="../auth/logout.php">🚪 Logout</a>
</div>

</body>
</html>
