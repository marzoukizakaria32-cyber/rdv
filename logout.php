<?php
require_once __DIR__ . '/includes/config.php';
startSession();
$_SESSION = [];
session_destroy();
header('Location: ' . url('login.php'));
exit;
