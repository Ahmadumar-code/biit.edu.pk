<?php
session_start();

// Saare session variables remove
$_SESSION = array();

// Session destroy
session_destroy();

// Login page par redirect
header("Location: job_fair_main_page.php");
exit();
?>
