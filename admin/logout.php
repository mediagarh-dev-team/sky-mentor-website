<?php
/**
 * Sign out and return to the login screen.
 */
require_once __DIR__ . '/inc/auth.php';
admin_logout();
redirect('/admin/login.php');
