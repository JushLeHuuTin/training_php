<?php
// Start the session
session_start();
$_SESSION['id'] = 'tin';
header('location: 2.php');
?>