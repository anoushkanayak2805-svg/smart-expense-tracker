<?php
include("../config/db.php");

// Auth protection
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Default query
$sql = "SELECT * FROM expenses WHERE user_id = $user_id";

// Filters
$category = $_GET['category'] ?? '';
$fromDate = $_GET['from_date'] ?? '';
$toDate   = $_GET['to_date'] ?? '';

// Apply category filter
if (!empty($category)) {
    $category = mysqli_real_escape_string($conn, $category);
    $sql .= " AND category = '$category'";
}

// Apply date filter
if (!empty($fromDate) && !empty($toDate)) {
    $sql .= " AND expense_date BETWEEN '$fromDate' AND '$toDate'";
}

$sql .= " ORDER BY expense_date DESC";

$query = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Expenses</title>
</head>
<body>
    <?php include("../includes/header.php"); ?>

<h2>My Expenses</h2>



<!-- FILTER FORM -->
<form method="GET" style="margin-bottom:20px;">
    <label>Category:</label>
    <select name="category">
        <option value="">All</option>
        <option value="Food" <?php if($category=="Food") echo "selected"; ?>>Food</option>
        <option value="Travel" <?php if($category=="Travel") echo "selected"; ?>>Travel</option>
        <option value="Rent" <?php if($category=="Rent") echo "selected"; ?>>Rent</option>
        <option value="Shopping" <?php if($category=="Shopping") echo "selected"; ?>>Shopping</option>
        <option value="Other" <?php if($category=="Other") echo "selected"; ?>>Other</option>
    </select>

    &nbsp;&nbsp;

    <label>From:</label>
    <input type="date" name="from_date" value="<?php echo $fromDate; ?>">

    <label>To:</label>
    <input type="date" name="to_date" value="<?php echo $toDate; ?>">

    <button type="submit">Filter</button>
    <a href="list.php">Reset</a>
</form>

<!-- EXPENSE TABLE -->
<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Title</th>
        <th>Amount (₹)</th>
        <th>Category</th>
        <th>Date</th>
        <th>Actions</th>
    </tr>

    <?php if (mysqli_num_rows($query) > 0) { ?>
        <?php while ($row = mysqli_fetch_assoc($query)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['title']); ?></td>
                <td><?php echo $row['amount']; ?></td>
                <td><?php echo $row['category']; ?></td>
                <td><?php echo $row['expense_date']; ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $row['id']; ?>">✏️ Edit</a> |
                    <a href="delete.php?id=<?php echo $row['id']; ?>"
                       onclick="return confirm('Delete this expense?');">
                       🗑️ Delete
                    </a>
                </td>
            </tr>
        <?php } ?>
    <?php } else { ?>
        <tr>
            <td colspan="5">No expenses found.</td>
        </tr>
    <?php } ?>
</table>

<br>

<a href="add.php">➕ Add Expense</a> |
<a href="../dashboard/index.php">🏠 Dashboard</a> |
<a href="../auth/logout.php">🚪 Logout</a>

</body>
</html>
