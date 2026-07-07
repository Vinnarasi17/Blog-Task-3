<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    die("Please login first!");
}


// Search Functionality
$search = "";

if (isset($_GET['search'])) {

    $search = $_GET['search'];

    $sql = "SELECT * FROM posts 
            WHERE title LIKE '%$search%' 
            OR content LIKE '%$search%' 
            ORDER BY created_at DESC";

} else {

    $sql = "SELECT * FROM posts 
            ORDER BY created_at DESC";
}


// Pagination
$limit = 5;

$page = isset($_GET['page']) ? $_GET['page'] : 1;

$offset = ($page - 1) * $limit;

$sql .= " LIMIT $limit OFFSET $offset";


$result = $conn->query($sql);


// Total pages calculation
$count_sql = "SELECT COUNT(*) AS total FROM posts";

$count_result = $conn->query($count_sql);

$count_row = $count_result->fetch_assoc();

$total_posts = $count_row['total'];

$total_pages = ceil($total_posts / $limit);

?>


<!DOCTYPE html>
<html>

<head>

<title>My Blog</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>


<body class="bg-light">


<nav class="navbar navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand" href="#">
My Blog
</a>

</div>

</nav>



<div class="container mt-4">


<h2>
Welcome, <?php echo $_SESSION['username']; ?> 👋
</h2>



<div class="mb-3">

<a href="create.php" class="btn btn-success">
+ Add New Post
</a>


<a href="logout.php" class="btn btn-danger">
Logout
</a>

</div>




<!-- Search Box -->

<form method="GET" class="d-flex mb-4">


<input 
type="text" 
name="search"
class="form-control me-2"
placeholder="Search posts..."
value="<?php echo $search; ?>">



<button class="btn btn-primary">
Search
</button>


</form>





<?php

if($result->num_rows > 0)
{


while($row = $result->fetch_assoc())

{

?>


<div class="card mb-3 shadow-sm">


<div class="card-body">


<h3>
<?php echo $row['title']; ?>
</h3>


<p>
<?php echo $row['content']; ?>
</p>



<small class="text-muted">

<?php echo $row['created_at']; ?>

</small>


<br><br>



<a href="edit.php?id=<?php echo $row['id']; ?>" 
class="btn btn-warning btn-sm">

Edit

</a>



<a href="delete.php?id=<?php echo $row['id']; ?>" 
class="btn btn-danger btn-sm">

Delete

</a>



</div>


</div>



<?php

}

}

else

{

echo "<h4>No posts found</h4>";

}

?>





<!-- Pagination -->

<div class="mt-4">


<?php

for($i=1; $i<=$total_pages; $i++)

{

?>


<a href="index.php?page=<?php echo $i; ?>&search=<?php echo $search; ?>" 
class="btn btn-primary me-1">


<?php echo $i; ?>


</a>



<?php

}

?>


</div>



</div>


</body>

</html>