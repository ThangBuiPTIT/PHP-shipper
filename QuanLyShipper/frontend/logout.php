<?php
require_once __DIR__ . '/../CONFIG/db.php';
session_destroy();
header('Location: login.php');
exit;
?>
