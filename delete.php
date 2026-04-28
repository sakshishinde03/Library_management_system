<?php
include 'db.php';

// Check if user is logged in
if(!isset($_SESSION['username'])){
  header("Location: login.php");
  exit();
}

// Check if 'id' is passed in the URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);  // sanitize input

    // Check if book exists
    $check = $conn->query("SELECT * FROM books WHERE id=$id");
    if ($check && $check->num_rows > 0) {
        // Delete book
        $conn->query("DELETE FROM books WHERE id=$id");
        echo "<script>alert('Book deleted successfully'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Book not found!'); window.location='index.php';</script>";
    }
} else {
    echo "<script>alert('Invalid book ID!'); window.location='index.php';</script>";
}
?>
