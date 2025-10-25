<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>DreamBlog | Home</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="hero">
    <div class="overlay">
      <h1>DreamBlog</h1>
      <p>Inspiring thoughts, stories, and ideas — all in one place</p>
      <a href="admin.php" class="hero-btn">Go to Admin Panel</a>
    </div>
  </header>

  <div class="container">
    <h2 class="section-title">Latest Posts</h2>
    <div class="posts-grid">
      <?php
      $sql = "SELECT * FROM posts ORDER BY created_at DESC";
      $result = $conn->query($sql);
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo "
            <div class='post-card'>
              <h3>{$row['title']}</h3>
              <p class='meta'>By {$row['author']} • {$row['created_at']}</p>
              <p>" . substr($row['content'], 0, 120) . "...</p>
              <a href='post.php?id={$row['id']}' class='read-btn'>Read More</a>
            </div>
          ";
        }
      } else {
        echo "<p>No posts yet. Stay tuned!</p>";
      }
      ?>
    </div>
  </div>

  <footer>
    <p>© <?= date('Y') ?> DreamBlog. All rights reserved.</p>
  </footer>
</body>
</html>
