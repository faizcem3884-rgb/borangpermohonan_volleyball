<?php
session_start();

$error = $_SESSION['error'] ?? [];
$lama = $_SESSION['lama'] ?? [];

unset($_SESSION['error'], $_SESSION['lama']);

require 'borang.view.php';
