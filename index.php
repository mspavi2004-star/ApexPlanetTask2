<?php
include 'db.php';

$result = mysqli_query($conn,"SELECT * FROM posts ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Blog Posts</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>📝 Blog Posts</h1>

<a href="add_post.php" class="btn">+ Add New Post</a>

<br><br>

<table border="1" width="100%" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Content</th>
    <th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)) { ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['content']; ?></td>

<td>
<a href="edit_post.php?id=<?php echo $row['id']; ?>">Edit</a> |
<a href="delete_post.php?id=<?php echo $row['id']; ?>">Delete</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>