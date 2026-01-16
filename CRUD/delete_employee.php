<?php
include 'db_conn.php';

if(!isset($_GET['emp_id'])) die("Employee ID missing");
$emp_id = $_GET['emp_id'];

mysqli_query($conn,"DELETE FROM employees WHERE emp_id='$emp_id'");
header("Location: admin_dashboard.php");
exit();
?>
