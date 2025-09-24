<?php
ini_set('session.save_handler', 'redis');
ini_set('session.save_path', 'tcp://127.0.0.1:6379');
session_start();
$_SESSION = [];
session_destroy();
setcookie("PHPSESSID", "", time() - 3600, "/");

// Xóa session key trực tiếp trên Redis
$redis = new Redis();
$redis->connect('127.0.0.1', 6379);
$redis->del("PHPREDIS_SESSION:$sess_id");

// Xóa session_id phía client (localStorage)
echo "<script>
    localStorage.removeItem('session_id');
    window.location.href = 'login.php';
</script>";

?>