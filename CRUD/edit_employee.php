<?php
include 'db_conn.php';
$message = "";

// Get emp_id from URL
if(!isset($_GET['emp_id'])) die("Employee ID not provided");
$emp_id = $_GET['emp_id'];

// Fetch employee data
$result = mysqli_query($conn,"SELECT * FROM employees WHERE emp_id='$emp_id'");
if(mysqli_num_rows($result)==0) die("Employee not found");
$employee = mysqli_fetch_assoc($result);

// Handle form submit
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $department = $_POST['department'];
    $position = $_POST['position'];
    $status = $_POST['status'];

    $sql = "UPDATE employees SET name='$name', email='$email', department='$department', position='$position', status='$status' WHERE emp_id='$emp_id'";
    if(mysqli_query($conn,$sql)){
        $message = "Employee updated successfully!";
        // Refresh data
        $employee = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM employees WHERE emp_id='$emp_id'"));
    } else {
        $message = "Error: ".mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Employee</title>
<link rel="stylesheet" href="style_.css">
</head>
<body>
 <div class="navbar">
   <a class="logo" href="./admin_dashboard.php" style="text-decoration: none; color:white;" ><img src="../Gemini_Generated_Image_1m0k2f1m0k2f1m0k-removebg-preview.png" alt="EMS Logo" class="logo-img">EMS</a>
    <div class="logout"><a href="../login/login.php">Logout</a></div>
</div>
<div class="container">
    <!-- Form Card -->
    <div class="form-card">
        <h2>Edit Employee: <?php echo $emp_id; ?></h2>
        <?php if($message!="") echo "<p>$message</p>"; ?>
        <form method="POST" action="">
            <label>Name</label>
            <input type="text" name="name" value="<?php echo $employee['name']; ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?php echo $employee['email']; ?>" required>

            <label>Department</label>
            <select name="department" required>
                <?php
                $departments = ['IT','HR','Finance','Admin','Others'];
                foreach($departments as $d){
                    $selected = ($employee['department']==$d) ? 'selected' : '';
                    echo "<option value='$d' $selected>$d</option>";
                }
                ?>
            </select>

            <label>Position</label>
            <select name="position" required>
                <?php
                $positions = ['Software Engineer','Manager','Analyst','Intern','Others'];
                foreach($positions as $p){
                    $selected = ($employee['position']==$p) ? 'selected' : '';
                    echo "<option value='$p' $selected>$p</option>";
                }
                ?>
            </select>

            <label>Status</label>
            <select name="status" required>
                <?php
                $statuses = ['Active','In Leave','Inactive'];
                foreach($statuses as $s){
                    $selected = ($employee['status']==$s) ? 'selected' : '';
                    echo "<option value='$s' $selected>$s</option>";
                }
                ?>
            </select>

            <button type="submit" name="submit" class="btn btn-primary">Update Employee</button>
        </form>
    </div>
</div>
</body>
</html>
