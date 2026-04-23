<?php
require 'db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "No anime selected.";
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM anime WHERE id = ?");
$stmt->execute([$id]);
$anime = $stmt->fetch();

if (!$anime) {
    echo "Anime not found.";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($anime['title']); ?></title>
</head>
<body>

<h1><?php echo htmlspecialchars($anime['title']); ?></h1>

<p><strong>Description:</strong> <?php echo htmlspecialchars($anime['description']); ?></p>

<p><strong>Genre:</strong> <?php echo htmlspecialchars($anime['genre']); ?></p>

<a href="index.php">Back</a>

</body>
</html>