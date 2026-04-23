<?php
session_start();
require 'db.php';


if (!isset($_SESSION['userID'])) {
    header("Location: login.php");
    exit;
}


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_id'])) {
    if (!isset($_SESSION['userID'])) {
        header("Location: login.php");
        exit;
    }
    $deleteId = (int) $_POST['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM anime WHERE id = ?");
    $stmt->execute([$deleteId]);
    header("Location: view_ideas.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM anime");
$animes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>View All Anime</title>
</head>
<body>
    <h1>View All Anime</h1>

    <p>Logged in as: <?php echo htmlspecialchars($_SESSION['username']); ?> | <a href="logout.php">Logout</a></p>

    <a href="index.php">Home</a> <br><br>

    <?php foreach ($animes as $anime): ?>
        <p>
            <?php echo htmlspecialchars($anime['title']); ?>
            - <a href="view.php?id=<?php echo $anime['id']; ?>">View</a>
            &nbsp;
            <form method="post" style="display:inline" onsubmit="return confirm('Delete this anime?')">
                <input type="hidden" name="delete_id" value="<?php echo $anime['id']; ?>">
                <input type="submit" value="Delete">
            </form>
        </p>
    <?php endforeach; ?>
</body>
</html>
