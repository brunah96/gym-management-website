<?php
session_start();

$_SESSION = array();

session_destroy();

header("Location: ../pages/login.php?success=Logged+out+successfully");
exit();
?>