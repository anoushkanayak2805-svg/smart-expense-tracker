<?php
include("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_POST['add_expense'])) {
    $title    = mysqli_real_escape_string($conn, $_POST['title']);
    $amount   = $_POST['amount'];
    $category = $_POST['category'];
    $date     = $_POST['expense_date'];

    $query = "INSERT INTO expenses (user_id, title, amount, category, expense_date)
              VALUES ($user_id, '$title', $amount, '$category', '$date')";

    if (mysqli_query($conn, $query)) {
        header("Location: list.php");
        exit();
    } else {
        $error = "Error adding expense!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Expense</title>
</head>
<body>
<?php include("../includes/header.php"); ?>
<h2>Add Expense</h2>

<?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
    <input type="text" name="title" placeholder="Expense Title" required><br><br>
    <input type="number" name="amount" placeholder="Amount" required><br><br>

    <select name="category" required>
        <option value="">Select Category</option>
        <option>Food</option>
        <option>Travel</option>
        <option>Rent</option>
        <option>Shopping</option>
        <option>Other</option>
    </select><br><br>

    <input type="date" name="expense_date" required><br><br>

    <button type="submit" name="add_expense">Add Expense</button>
</form>

<br>
<a href="../dashboard/index.php">⬅ Back to Dashboard</a>

</body>
</html>
