<?php
session_start();

$host = 'localhost'; // always localhost on shared hosting
$port = '4306';
$dbname = 'aura_ent';
$username = 'root'; // replace with your actual MySQL user
$password = ''; // replace with your MySQL user password

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
