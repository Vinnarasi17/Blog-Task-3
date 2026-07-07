<?php
session_start();
include 'db.php';

if(!isset($_SESSION['username']))
{
    die("Please login first!");
}

if(isset($_POST['submit']))
{
    $title = $_POST['title'];
    $content = $_POST['content'];

    $sql = "INSERT INTO posts(title, content) VALUES('$title','$content')";

    if($conn->query($sql))
    {
        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Add Post</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>


<body class="bg-light">


<nav class="navbar navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand" href="index.php">
My Blog
</a>

<a href="logout.php" class="btn btn-danger">
Logout
</a>

</div>

</nav>




<div class="container mt-5">


<div class="card shadow p-4 mx-auto" style="max-width:600px;">


<h2 class="text-center mb-4">
Add New Post ✍️
</h2>



<form method="POST">


<div class="mb-3">

<label class="form-label">
Title
</label>

<input 
type="text" 
name="title"
class="form-control"
placeholder="Enter post title"
required>

</div>




<div class="mb-3">

<label class="form-label">
Content
</label>

<textarea 
name="content"
class="form-control"
rows="5"
placeholder="Write your post..."
required></textarea>

</div>




<button type="submit" name="submit" class="btn btn-success w-100">

Add Post

</button>



<a href="index.php" class="btn btn-secondary w-100 mt-2">

Back

</a>



</form>


</div>


</div>



</body>

</html>