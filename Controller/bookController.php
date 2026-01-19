<?php
// include __DIR__ . "/../config/db.php";

$db = new Database();
$pdo = $db->getConnection();
$sql = "SELECT * FROM books ";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>