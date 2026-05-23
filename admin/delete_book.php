<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    try {
        $stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        die("Hiba a törlésnél: " . $e->getMessage());
    }
}

header("Location: dashboard.php");
exit;
?>