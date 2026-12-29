<?php
require 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit;
}

$stmt = $pdo->prepare('SELECT room, checkin, checkout FROM reservations WHERE user_id = ? ORDER BY checkin DESC');
$stmt->execute([$_SESSION['user_id']]);
$reservations = $stmt->fetchAll();

echo json_encode($reservations);
?>
