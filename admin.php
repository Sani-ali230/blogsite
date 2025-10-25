<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>DreamBlog | Admin</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="admin-bg">
  <div class="admin-panel">
    <h1>Admin Dashboard</h1>
    <a href="add_post.php" class="add-btn">+ Add New Post</a>
    <table class="admin-table">
      <tr>
        <th>ID</th><th>Title</th><th>Author</th><th>Date</th><th>Actions</th>
      </tr>
      <?php
      $result = $conn->query("SELECT * FROM posts ORDER BY id DESC");
      while ($row = $result->fetch_assoc()) {
        echo "
          <tr>
            <td>{$row['id']}</td>
            <td>{$row['title']}</td>
            <td>{$row['author']}</td>
            <td>{$row['created_at']}</td>
            <td>
              <a href='edit_post.php?id={$row['id']}' class='action-btn edit'>Edit</a>
              <a href='delete_post.php?id={$row['id']}' class='action-btn delete' onclick='return confirm(\"Delete this post?\")'>Delete</a>
            </td>
          </tr>
        ";
      }
      ?>
    </table>
  </div>
</body>
</html>
