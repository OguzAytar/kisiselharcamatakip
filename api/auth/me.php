<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$userId = requireAuth();

$user = getUserInfo($conn, $userId);

sendSuccess('Kullanıcı bilgileri', ['user' => $user]);
?>
