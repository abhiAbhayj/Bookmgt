<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $accession_number = $_POST['accession_number'];
    $title = $_POST['title'];
    $authors = $_POST['authors'];
    $edition = $_POST['edition'];
    $publisher = $_POST['publisher'];

    $stmt = $pdo->prepare("INSERT INTO books (accession_number, title, authors, edition, publisher) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$accession_number, $title, $authors, $edition, $publisher]);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Book</title>
</head>
<body>
    <h2>Create Book</h2>
    <form method="POST">
        Accession Number: <input type="text" name="accession_number" required><br>
        Title: <input type="text" name="title" required><br>
        Authors: <input type="text" name="authors" required><br>
        Edition: <input type="text" name="edition"><br>
        Publisher: <input type="text" name="publisher"><br>
        <input type="submit" value="Add Book">
    </form>
</body>
</html>