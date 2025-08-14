<?php
include '../../../db.php';
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $pdo = config::getConnexion();
    $stmt = $pdo->prepare("DELETE FROM sarraed WHERE id = ?");
    $stmt->execute([$id]);
}
header("Location: list_sarraed.php");
exit();
