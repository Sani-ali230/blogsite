<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>DreamBlog | Post</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="post-page">
  <div class="container single-post-container">
  <?php
  if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM posts WHERE id=$id";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
      $row = $result->fetch_assoc();
      echo "
        <div class='single-post'>
          <h1>{$row['title']}</h1>
          <p class='meta'>By {$row['author']} • {$row['created_at']}</p>
          <p>{$row['content']}</p>
        </div>
      ";
    } else {
      echo "<p>Post not found.</p>";
    }
  }
  ?>
  <a href='index.php' class='back-btn'>← Back to Home</a>
  </div>
</body>
</html>
