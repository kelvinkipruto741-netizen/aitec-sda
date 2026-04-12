<?php
session_start();
session_destroy(); // Clears all user data
header("Location: login.php"); // Send them back to login
exit();
?>