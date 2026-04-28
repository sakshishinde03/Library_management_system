<?php
include 'db.php';
if(!isset($_SESSION['username'])){
  header("Location: login.php");
  exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Library Management System</title>
  <style>
    body { font-family: Arial; background-color: #f4f4f4; }
    table { width: 70%; margin: 40px auto; border-collapse: collapse; background: white; }
    th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
    a { text-decoration: none; color: blue; }
    .add-btn { margin-left: 15%; display: inline-block; padding: 10px; background: #4CAF50; color: white; border-radius: 5px; }
    .logout-btn { float: right; margin-right: 15%; background: #f44336; color: white; padding: 10px; border-radius: 5px; }
    .header { width: 70%; margin: auto; display: flex; justify-content: space-between; align-items: center; }
  </style>
</head>
<body>

<div class="header">
  <h2>📚 Library Management System</h2>
  <div>
    <span>Welcome, <?php echo $_SESSION['username']; ?>!</span>
    <a href="logout.php" class="logout-btn">Logout</a>
  </div>
</div>

<a href="add.php" class="add-btn">+ Add New Book</a>

<table>
  <tr>
    <th>ID</th>
    <th>Title</th>
    <th>Author</th>
    <th>Publisher</th>
    <th>Year</th>
    <th>Action</th>
  </tr>

  <?php
  $result = $conn->query("SELECT * FROM books");

  if($result){   
    while($row = $result->fetch_assoc()) {
      echo "<tr>
              <td>{$row['id']}</td>
              <td>{$row['title']}</td>
              <td>{$row['author']}</td>
              <td>{$row['publisher']}</td>
              <td>{$row['year']}</td>
              <td>
                <a href='edit.php?id={$row['id']}'>Edit</a> |
                <a href='delete.php?id={$row['id']}'>Delete</a>
              </td>
            </tr>";
    }
  } else {
    echo "<tr><td colspan='6'>Error loading data</td></tr>";
  }
  ?>
</table>

</body>
</html>