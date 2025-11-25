<?php
session_start();

require_once('includes/config.php');
$cn = new config();
$conn = $cn->connectDB();

if (!empty($_SESSION['log_id'])) {
    $logout_time = date("Y-m-d H:i:s");
    $log_id = $_SESSION['log_id'];

    $stmt = $conn->prepare("UPDATE login_history_tbl SET logout_time = ? WHERE log_id = ?");
    $stmt->bind_param("si", $logout_time, $log_id);
    $stmt->execute();
}

session_unset();
session_destroy();

header("Location:login.php");
?>