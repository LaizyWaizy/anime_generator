<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title       = trim($_POST['title']);
    $genre       = trim($_POST['genre']);
    $description = trim($_POST['description']);
    $year        = $_POST['year'];
    $mal_rating  = $_POST['mal_rating'];

    if (empty($title) || empty($genre) || empty($description) || empty($year)) {
        echo "All required fields must be filled";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM anime WHERE title = ?");
        $stmt->execute([$title]);

        if ($stmt->fetch()) {
            echo "Anime already exists. Please update the row or double check your spelling";
        } else {
            $userID = $_SESSION['userID'] ?? null;
            $malVal = ($mal_rating !== '') ? (float)$mal_rating : null;

            $stmt = $pdo->prepare("INSERT INTO anime (title, genre, description, year, mal_rating, userID) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $genre, $description, $year, $malVal, $userID]);
            echo "Anime added successfully";
        }
    }
}
?>

<!DOCTYPE html>
<html>
    <head>
        <Title>Add Anime</Title>
</head> 
<body> 
    <h1>Add Anime</h1>
    <form method="post">
        <input type = "text" name = "title" placeholder = "enter anime name" required> <br> <br>
        <input type = "text" name = "genre" placeholder = "enter anime genre" required> <br> <br>
        <textarea name = "description" placeholder = "enter anime discription" required></textarea> <br> <br>
        <input type = "number" name = "year" placeholder = "enter anime released year" required> <br> <br>
        <input type = "number" name = "mal_rating" step="0.01" min="0" max="10" placeholder = "mal_rating"> <br> <br>
        <input type = "submit" name = "submit_button" value = "submit"> <br> <br>

  </form>
</body>
</html>
