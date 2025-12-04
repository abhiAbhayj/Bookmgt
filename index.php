<?php
include 'db.php';
session_start(); // Start the session

// Handle book creation
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if the form was already submitted (prevent duplicate submissions)
    if (!isset($_SESSION['last_insert_time']) || 
        (time() - $_SESSION['last_insert_time']) > 5) {
        
        $accession_number = $_POST['accession_number'];
        $title = $_POST['title'];
        $authors = $_POST['authors'];
        $edition = $_POST['edition'];
        $publisher = $_POST['publisher'];

        // Check if accession number already exists
        $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM books WHERE accession_number = ?");
        $check_stmt->execute([$accession_number]);
        $exists = $check_stmt->fetchColumn();

        if ($exists) {
            $_SESSION['error'] = "A book with this accession number already exists!";
        } else {
            // Insert the new book
            $stmt = $pdo->prepare("INSERT INTO books (accession_number, title, authors, edition, publisher) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$accession_number, $title, $authors, $edition, $publisher]);
            $_SESSION['success'] = "Book added successfully!";
            $_SESSION['last_insert_time'] = time();
        }
    }
    // Redirect to prevent form resubmission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Fetch all books
$stmt = $pdo->query("SELECT * FROM books ORDER BY id ASC");
$books = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Management</title>
    <link rel="stylesheet" type="text/css" href="desgin.css">
</head>
<body>
    <h2>Book List</h2>
    
    <?php
    // Display messages
    if (isset($_SESSION['error'])) {
        echo '<div class="error">' . $_SESSION['error'] . '</div>';
        unset($_SESSION['error']);
    }
    if (isset($_SESSION['success'])) {
        echo '<div class="success">' . $_SESSION['success'] . '</div>';
        unset($_SESSION['success']);
    }
    ?>
    
    <!-- Form to add a new book -->
    <h3>Add New Book</h3>
    <form method="POST" onsubmit="return confirm('Are you sure you want to add this book?');">
        Accession Number: <input type="text" name="accession_number" required><br>
        Title: <input type="text" name="title" required><br>
        Authors: <input type="text" name="authors" required><br>
        Edition: <input type="text" name="edition"><br>
        Publisher: <input type="text" name="publisher"><br>
        <input type="submit" value="Add Book">
    </form>
    
    <h3>Current Books</h3>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Accession Number</th>
            <th>Title</th>
            <th>Authors</th>
            <th>Edition</th>
            <th>Publisher</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($books as $book): ?>
        <tr>
            <td><?php echo htmlspecialchars($book['id']); ?></td>
            <td><?php echo htmlspecialchars($book['accession_number']); ?></td>
            <td><?php echo htmlspecialchars($book['title']); ?></td>
            <td><?php echo htmlspecialchars($book['authors']); ?></td>
            <td><?php echo htmlspecialchars($book['edition']); ?></td>
            <td><?php echo htmlspecialchars($book['publisher']); ?></td>
            <td>
               <button><a href="edit.php?id=<?php echo $book['id']; ?>"onclick="return confirm('Are you sure you want to edit this book?');">Edit</a></button>
               <button><a href="delete.php?id=<?php echo $book['id']; ?>" onclick="return confirm('Are you sure you want to delete this book?');">Delete</a></button>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>