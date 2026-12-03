<?php
session_start();
session_unset();
session_destroy();

session_start();
$_SESSION['msg'] = "You have been logged out.";
$_SESSION['msg_type'] = "info";
header("Location: login.php");
exit;
?>
