<?php
session_start();
include 'db.php';

if(!isset($_SESSION['email']))
{
    header("Location: login.php");
}

if(isset($_POST['submit']))
{
    $title=$_POST['title'];
    $content=$_POST['content'];

    $sql="INSERT INTO posts(title,content) VALUES('$title','$content')";

    if(mysqli_query($conn,$sql))
    {
        echo "<script>alert('Post Added Successfully');</script>";
    }
    else
    {
        echo "<script>alert('Failed');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Post</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>Add New Post</h2>

<form method="POST">

<input type="text" name="title" placeholder="Enter Title" required>

<br><br>

<textarea name="content" rows="6" placeholder="Write your content..." required></textarea>

<br><br>

<input type="submit" name="submit" value="Add Post" class="btn">

</form>

<br>

<a href="dashboard.php">⬅ Back to Dashboard</a>

</div>

</body>
</html>