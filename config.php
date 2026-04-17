<?php
session_start();

$dsn = "mysql:host=localhost;dbname=gallery;charset=utf8mb4";
$user = "root";
$pass = "";

$pdo = new PDO($dsn, $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

function require_login() {
    if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
    }
}