<?php
include("../config/db.php");

// Auth protection
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check expense id
if (!isset($_GET['id'])) {
    header("Location: list.php");
    exit();
}

$expense_id = $_GET['id'];

// Fetch expense with ownership check
$query = mysqli_query(
    $conn,
    "SELECT * FROM expenses WHERE id = $expense_id AND user_id = $user_id"
);

if (mysqli_num_rows($query) !== 1) {
    die("Unauthorized access");
}

$expense = mysqli_fetch_assoc($query);

// Update logic
if (isset($_POST['update_expense'])) {
    $title    = mysqli_real_escape_string($conn, $_POST['title']);
    $amount   = $_POST['amount'];
    $category = $_POST['category'];
    $date     = $_POST['expense_date'];

    $updateQuery = mysqli_query(
        $conn,
        "UPDATE expenses SET
            title = '$title',
            amount = $amount,
            category = '$category',
            expense_date = '$date'
         WHERE id = $expense_id AND user_id = $user_id"
    );

    if ($updateQuery) {
        header("Location: list.php");
        exit();
    } else {
        $error = "Failed to update expense.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Expense</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>

<div class="container">

<?php include("../includes/header.php"); ?>

<h2>Edit Expense</h2>

<?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
    <input
        type="text"
        name="title"
        value="<?php echo htmlspecialchars($expense['title']); ?>"
        required
    ><br><br>

    <input
        type="number"
        name="amount"
        value="<?php echo $expense['amount']; ?>"
        required
    ><br><br>

    <select name="category" required>
        <option value="Food" <?php if ($expense['category'] == "Food") echo "selected"; ?>>Food</option>
        <option value="Travel" <?php if ($expense['category'] == "Travel") echo "selected"; ?>>Travel</option>
        <option value="Rent" <?php if ($expense['category'] == "Rent") echo "selected"; ?>>Rent</option>
        <option value="Shopping" <?php if ($expense['category'] == "Shopping") echo "selected"; ?>>Shopping</option>
        <option value="Other" <?php if ($expense['category'] == "Other") echo "selected"; ?>>Other</option>
    </select><br><br>

    <input
        type="date"
        name="expense_date"
        value="<?php echo $expense['expense_date']; ?>"
        required
    ><br><br>

    <button type="submit" name="update_expense">Update Expense</button>
</form>

<br>
<a href="list.php">⬅ Back to Expenses</a>

</div>

</body>
</html>
