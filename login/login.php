<?php
include "db.php";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->prepare("SELECT password FROM users WHERE email=?");
    $result->bind_param("s", $email);
    $result->execute();
    $result->bind_result($hash);
    $result->fetch();
 $adminEmail = "admin@gmail.com";
    $adminPass  = "admin@123";
    if($email === $adminEmail && $password === $adminPass){
        // Login successful
        $_SESSION['user'] = 'admin';
        header("Location: ../CRUD/admin_dashboard.php");
        exit;
    } 
    if (password_verify($password, $hash)) {

        echo "<script>alert('Login Successful');</script>";
          header("Location: ../CRUD/employee_dashboard.php");
            exit();
    } else {
        echo "<script>alert('Invalid Credentials');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
<link rel="stylesheet" href="./style.css">
</head>
<body>

<div class="container">
   

    <form method="POST">
        <h2>Login</h2>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" class="password" placeholder="Password" required>
        <button name="login">Login</button>
        <p>No account? <a href="./signup.php">Sign Up</a></p>
    </form>
</div>


</body>
</html>
