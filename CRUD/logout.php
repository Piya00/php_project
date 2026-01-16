<?php
session_start();
session_destroy();
header("Location: localhost:8080\login_avatar\index.html");
?>
