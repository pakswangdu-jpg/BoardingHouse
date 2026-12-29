<?php
require 'db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode([]);
    exit;
}

$stmt = $pdo->query('
    SELECT r.name, r.email, r.room, r.checkin, r.checkout, u.username AS user
    FROM reservations r
    JOIN users u ON r.user_id = u.id
    ORDER BY r.checkin DESC
');
$reservations = $stmt->fetchAll();

echo json_encode($reservations);
?>
