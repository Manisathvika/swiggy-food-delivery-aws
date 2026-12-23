<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: restaurants.php");
    exit;
}

header("Location: login.php");
exit;
?>