<?php
session_start();

$dsn = "mysql:host=172.31.22.43;dbname=Adam100142217;charset=utf8mb4";
$user = "Adam100142217";
$pass = "AArOpsPfhZ";

$pdo = new PDO($dsn, $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

function require_login() {
    if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
    }
}