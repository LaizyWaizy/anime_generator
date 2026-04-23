<?php
require 'db.php';

$stmt = $pdo->query("SELECT id FROM anime ORDER BY RAND() LIMIT 1");
$anime = $stmt->fetch();

if ($anime) {
    header("Location: view.php?id=" . $anime['id']);
    exit;
} else {
    echo "No anime found.";
}