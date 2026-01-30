<?php
session_start(); // start session for login tracking

$conn = mysqli_connect("localhost", "root", "", "expense_tracker");

if (!$conn) {
    die("Database connection failed");
}
?>
