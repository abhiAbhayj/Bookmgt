<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
    $stmt->execute([$id]);
    $book = $stmt->fetch();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $accession_number = $_POST['accession_number'];
    $title = $_POST['title'];
    $authors = $_POST['authors'];
    $edition = $_POST['edition'];
    $publisher = $_POST['publisher'];

    $stmt = $pdo->prepare("UPDATE books SET accession_number = ?, title = ?, authors = ?, edition = ?, publisher = ? WHERE id = ?");
    $stmt->execute([$accession_number, $title, $authors, $edition, $publisher, $id]);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
    <link rel="stylesheet" type="text/css" href="desgin.css">
</head>
<body>
    <h2>Edit Book</h2>
    <form method="POST">
        Accession Number: <input type="text" name="accession_number" value="<?php echo $book['accession_number']; ?>" required><br>
        Title: <input type="text" name="title" value="<?php echo $book['title']; ?>" required><br>
        Authors: <input type="text" name="authors" value="<?php echo $book['authors']; ?>" required><br>
        Edition: <input type="text" name="edition" value="<?php echo $book['edition']; ?>"><br>
        Publisher: <input type="text" name="publisher" value="<?php echo $book['publisher']; ?>"><br>
        <input type="submit" value="Update Book">
    </form>
</body>
</html>