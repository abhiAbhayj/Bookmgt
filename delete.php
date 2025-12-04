<?php
include 'db.php';
session_start();

if (isset($_GET['id'])) {
    try {
        $id = $_GET['id'];
        
        // Check if the book exists before deleting
        $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM books WHERE id = ?");
        $check_stmt->execute([$id]);
        $exists = $check_stmt->fetchColumn();

        if ($exists) {
            // Begin transaction
            $pdo->beginTransaction();
            
            // Delete the book
            $stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
            $stmt->execute([$id]);

            // Commit transaction
            $pdo->commit();
            
            $_SESSION['success'] = "Book deleted successfully!";
        } else {
            $_SESSION['error'] = "Book not found!";
        }
    } catch (PDOException $e) {
        // Rollback transaction on error
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $_SESSION['error'] = "Error deleting book: " . $e->getMessage();
    }
    
    // Redirect back to the index page
    header("Location: index.php");
    exit();
}

// If no ID was provided, redirect back to index
header("Location: index.php");
exit();
?>