<?php
include 'db_conn.php';

// ---- System Overview ----
$totalEmployees = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM employees"))['total'];
$activeEmployees = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS active FROM employees WHERE status='Active'"))['active'];
$totalDepartments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT department) AS totalDept FROM employees"))['totalDept'];

// ---- All Employees ----
$employees = mysqli_query($conn, "SELECT * FROM employees ORDER BY id DESC");

$employees = null; // initialize
if(isset($_GET['emp_id']) && $_GET['emp_id'] != ""){
    $emp_id = $_GET['emp_id'];
    // Only fetch the searched employee
    $employees = mysqli_query($conn,"SELECT * FROM employees WHERE emp_id LIKE '%$emp_id%' ORDER BY id DESC");
} else {
    // If no search, show all employees
    $employees = mysqli_query($conn, "SELECT * FROM employees ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - EMS</title>
<link rel="stylesheet" href="style_.css">
</head>
<body>
<div class="navbar">
   <a class="logo" href="./admin_dashboard.php" style="text-decoration: none; color:white;" ><img src="../Gemini_Generated_Image_1m0k2f1m0k2f1m0k-removebg-preview.png" alt="EMS Logo" class="logo-img">EMS</a>
    <div class="logout"><a href="../login/login.php">Logout</a></div>
</div>

<div class="container">
    <!-- System Overview -->
    <div class="card overview">
        <h2>System Overview</h2>
        <div class="stats">
            <div class="stat-item"><div class="stat-value"><?php echo $totalEmployees; ?></div><div class="stat-label">Total Employees</div></div>
            <div class="stat-item"><div class="stat-value"><?php echo $activeEmployees; ?></div><div class="stat-label">Active Employees</div></div>
            <div class="stat-item"><div class="stat-value"><?php echo $totalDepartments; ?></div><div class="stat-label">Departments</div></div>
        </div>
    </div>

    <!-- Add Employee -->
    <div class="card actions">
        <a href="./add.php" class="btn btn-primary">Add Employee</a>

 <h2>Search</h2>
<form method="GET" action="">
    <input type="text" name="emp_id" placeholder="Enter Employee ID" value="<?php echo isset($_GET['emp_id']) ? $_GET['emp_id'] : ''; ?>" required>
  <button type="submit" class="btn btn-warning">Search</button>
<a href="admin_dashboard.php" class="btn btn-danger">Reset</a>

  
</form>
    </div>
    <!-- Employee Table -->
    <div class="card">
        <h2>Employee Records</h2>
        <table>
            <thead>
                <tr>
                    <th>Sn</th><th>Emp ID</th><th>Name</th><th>Email</th>
                    <th>Department</th><th>Position</th><th>Status</th><th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sn=1;
                while($row=mysqli_fetch_assoc($employees)){
                    echo "<tr>
                        <td>$sn</td>
                        <td>{$row['emp_id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['department']}</td>
                        <td>{$row['position']}</td>
                        <td>{$row['status']}</td>
                        <td>
                            <a href='edit_employee.php?emp_id={$row['emp_id']}' class='btn btn-warning'>Edit</a>
                            <a href='delete_employee.php?emp_id={$row['emp_id']}' class='btn btn-danger' onclick=\"return confirm('Are you sure?');\">Delete</a>
                        </td>
                    </tr>";
                    $sn++;
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
