<?php
require_once __DIR__ . '/includes/auth.php';
$user = current_user();
redirect($user ? role_home($user['role']) : 'login.php');
