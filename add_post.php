<?php include 'db.php'; ?>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $title = $_POST['title'];
  $author = $_POST['author'];
  $content = $_POST['content'];

  $sql = "INSERT INTO posts (title, author, content) VALUES ('$title', '$author', '$content')";
  if ($conn->query($sql)) {
    header("Location: admin.php");
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Post | DreamBlog</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="form-bg">
  <div class="form-container glass">
    <h2>Add New Post</h2>
    <form method="POST">
      <input type="text" name="title" placeholder="Enter post title" required>
      <input type="text" name="author" placeholder="Author name" required>
      <textarea name="content" rows="10" placeholder="Write your post content..." required></textarea>
      <button type="submit" class="submit-btn">Publish</button>
    </form>
  </div>
</body>
</html>
