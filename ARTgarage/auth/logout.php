<?php
require_once '../includes/functions.php';
startSession();
session_destroy();
setcookie('artgarage_email', '', time() - 3600, '/');
header('Location: ' . BASE_URL . '/auth/login.php');
exit();
