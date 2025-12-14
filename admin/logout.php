<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/Auth.php';

Auth::logout();
header('Location: /bir-simulator/login.php');
exit();

