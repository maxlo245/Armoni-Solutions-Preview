<?php
require_once __DIR__ . '/../includes/bootstrap.php';
secure_session_start();
admin_session_destroy();
header('Location: admin_login.php');
exit;
