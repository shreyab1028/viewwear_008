<?php
session_start();
unset($_SESSION['admin']); // remove only admin session
session_destroy();
header("Location: login.php");
exit();
?>
