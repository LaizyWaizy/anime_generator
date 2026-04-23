<?php
session_start();
include 'db.php';
?>

<?php
$stmt = $pdo->query("SELECT * FROM anime");
$animes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Anime Generator</title>
</head>
<body>

<h1>Anime Generator</h1>

<?php if (isset($_SESSION['userID'])): ?>
    <p>Logged in as: <?php echo htmlspecialchars($_SESSION['username']); ?> | <a href="logout.php">Logout</a></p>
<?php else: ?>
    <a href="login.php">Login</a> | <a href="register.php">Register</a><br><br>
<?php endif; ?>

<a href="add.php">Add Anime</a><br><br>
<a href="random.php">Random Anime</a><br><br>
<a href="view_ideas.php">View All Anime</a><br><br>

<h2>Anime List</h2>

<?php foreach ($animes as $anime): ?>
    <p>
        <?php echo htmlspecialchars($anime['title']); ?>
        - <a href="view.php?id=<?php echo $anime['id']; ?>">View</a>
    </p>
<?php endforeach; ?>

</body>
</html>