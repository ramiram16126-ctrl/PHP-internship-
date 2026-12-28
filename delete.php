<?php
require_once __DIR__ . "/db.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid Notice ID");
}

$id = (int) $_GET['id'];

$sql = "DELETE FROM notices WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id' => $id
]);

header("Location: index.php");
exit;
?>