<?php
require_once 'config.php';
if (isLoggedIn()) {
    if (isAdmin()) {
        redirect('admin.php');
    } else {
        redirect('dashboard.php');
    }
} else {
    redirect('login.php');
}