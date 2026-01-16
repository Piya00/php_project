<?php
include "db.php";

if (isset($_POST['signup'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "<script>alert('Email already exists');</script>";
    } else {
        $result = $conn->prepare("INSERT INTO users(username,email,password) VALUES(?,?,?)");
        $result->bind_param("sss", $username, $email, $password);
        $result->execute();
        echo "<script>alert('Signup successful'); window.location='login.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Signup</title>
<link rel="stylesheet" href="./style.css">
</head>
<body>

<div class="container">
   

    <form method="POST">
        <h2>Sign Up</h2>
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" class="password" required>
        <button name="signup">Sign Up</button>
        <p>Already have account? <a href="login.php">Login</a></p>
    </form>
</div>


</body>
</html>
