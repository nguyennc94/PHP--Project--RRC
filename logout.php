<?php
// Initialize the session
session_start();
 
 
// Destroy the session.
$_SESSION = []; 
$_SESSION["username"] =='';
$_SESSION["role"] =='';
 
// Redirect to login page
header("location: homepage.php");
exit;
?>