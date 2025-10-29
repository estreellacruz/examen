<?php
require_once 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if (isset($_GET['id'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM alumnos WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        header('Location: index.php?mensaje=eliminado');
    } catch(PDOException $e) {
        header('Location: index.php?error=No se pudo eliminar el registro');
    }
} else {
    header('Location: index.php');
}
exit();