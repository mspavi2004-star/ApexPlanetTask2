<?php
session_start();

if(!isset($_SESSION['email']))
{
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Welcome 🎉</h1>

<p>Login Successful.</p>

<a href="add_post.php" class="btn">Add Post</a>
<a href="logout.php" class="btn">Logout</a>

</div>

</body>
</html>