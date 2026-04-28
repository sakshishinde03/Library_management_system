<?php
include 'db.php';

if(!isset($_SESSION['username'])){
  header("Location: login.php");
  exit();
}

// Check if 'id' is passed in the URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);  // sanitize input
    $result = $conn->query("SELECT * FROM books WHERE id=$id");

    // Check if record exists
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        echo "<script>alert('Book not found!'); window.location='index.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('Invalid Book ID!'); window.location='index.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Book</title>
</head>
<body>
<h2 align="center">Edit Book Details</h2>

<form method="POST" action="">
  <table align="center">
    <tr>
      <td>Title:</td>
      <td><input type="text" name="title" value="<?php echo htmlspecialchars($row['title']); ?>" required></td>
    </tr>
    <tr>
      <td>Author:</td>
      <td><input type="text" name="author" value="<?php echo htmlspecialchars($row['author']); ?>" required></td>
    </tr>
    <tr>
      <td>Publisher:</td>
      <td><input type="text" name="publisher" value="<?php echo htmlspecialchars($row['publisher']); ?>" required></td>
    </tr>
    <tr>
      <td>Year:</td>
      <td><input type="number" name="year" value="<?php echo htmlspecialchars($row['year']); ?>" required></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="update" value="Update Book">
      </td>
    </tr>
  </table>
</form>

<?php
if(isset($_POST['update'])){
    $title = $_POST['title'];
    $author = $_POST['author'];
    $publisher = $_POST['publisher'];
    $year = $_POST['year'];

    if (!empty($id)) {
        $sql = "UPDATE books SET 
                title='$title', 
                author='$author', 
                publisher='$publisher', 
                year='$year' 
                WHERE id=$id";
                
        if($conn->query($sql)){
            echo "<script>alert('Book updated successfully'); window.location='index.php';</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "<script>alert('Invalid book ID for update');</script>";
    }
}
?>
</body>
</html>
