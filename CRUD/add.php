<?php
include 'db_conn.php';
$message = "";

if(isset($_POST['submit'])){
    $emp_code = $_POST['emp_code'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $department = $_POST['department'];
    $position = $_POST['position'];
    $status = $_POST['status'];

    $sql = "INSERT INTO employees (emp_code, name, email, department, position, status)
            VALUES ('$emp_code','$name','$email','$department','$position','$status')";
    if(mysqli_query($conn,$sql)){
        $message = "Employee added successfully!";
    } else {
        $message = "Error: ".mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Employee</title>
<link rel="stylesheet" href="style_.css">
</head>
<body>
   <div class="navbar">
   <a class="logo" href="./admin_dashboard.php" style="text-decoration: none; color:white;" ><img src="../Gemini_Generated_Image_1m0k2f1m0k2f1m0k-removebg-preview.png" alt="EMS Logo" class="logo-img">EMS</a>
    <div class="logout"><a href="../login/login.php">Logout</a></div>
</div>
<div class="container">
    <div class="form-card">
        <h2>Add Employee</h2>
        <?php if($message != "") echo "<p>$message</p>"; ?>
        <form method="POST" action="">
            <label>Employee Code</label>
            <input type="text" name="emp_code" required>

            <label>Name</label>
            <input type="text" name="name" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Department</label>
            <select name="department" required>
                <option value="">Select Department</option>
                <option value="IT">IT</option>
                <option value="HR">HR</option>
                <option value="Finance">Finance</option>
                <option value="Admin">Admin</option>
            </select>

            <label>Position</label>
            <input type="text" name="position" required>

            <label>Status</label>
            <select name="status" required>
                <option value="Active">Active</option>
                <option value="In Leave">In Leave</option>
            </select>

            <button type="submit" name="submit" class="btn btn-primary">Add Employee</button>
        </form>
    </div>
</div>
</body>
</html>
