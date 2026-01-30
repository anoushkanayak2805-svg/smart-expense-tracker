<?php
// header.php
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
?>

<div class="navbar">
    <div class="nav-left">
        <strong>Expense Tracker</strong>
    </div>

    <div class="nav-right">
        <a href="../dashboard/index.php">Dashboard</a>
        <a href="../expenses/list.php">Expenses</a>
        <a href="../auth/logout.php" class="logout">Logout</a>
    </div>
</div>
