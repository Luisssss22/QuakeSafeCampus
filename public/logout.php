<?php
/**
 * Logout Handler
 */

session_start();

require_once __DIR__ . '/../app/controllers/auth.php';

logout();
