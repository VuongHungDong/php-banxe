<?php
/**
 * Logout Controller
 * Xử lý đăng xuất
 */

require_once __DIR__ . '/core/auth_model.php';

logoutUser();

header('Location: home.php');
exit;
