<?php
// Start the session
session_start();
if(isset($_SESSION['id'])){
    die("ok ".$_SESSION['id']);
}else{
    die('chuaw set');
}
?>