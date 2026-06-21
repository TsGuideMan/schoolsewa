<?php
// Authentication check
require_once dirname(__DIR__) . '/config/database.php';
require_once __DIR__ . '/functions.php';

if (!isLoggedIn()) {
    setFlash('warning', 'Please login to continue.');
    redirect('../login.php');
}
