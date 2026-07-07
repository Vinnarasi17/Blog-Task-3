<?php
session_start();
include 'db.php';

$message = "";

if(isset($_POST['login']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];


    $sql = "SELECT * FROM users WHERE username='$username'";

    $result = $conn->query($sql);


    if($result->num_rows > 0)
    {
        $user = $result->fetch_assoc();


        if(password_verify($password, $user['password']))
        {
            $_SESSION['username'] = $user['username'];

            header("Location: index.php");
            exit();
        }

        else
        {
            $message = "Invalid Password";
        }

    }

    else
    {
        $message = "User not found";
    }

}

?>


<!DOCTYPE html>
<html>

<head>

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>


<body class="bg-light">



<div class="container mt-5">


<div class="card shadow p-4 mx-auto" style="max-width:400px;">


<h2 class="text-center mb-4">
Login 🔐
</h2>



<?php

if($message != "")
{
    echo "<div class='alert alert-danger'>$message</div>";
}

?>



<form method="POST">


<div class="mb-3">

<label class="form-label">
Username
</label>


<input 
type="text"
name="username"
class="form-control"
placeholder="Enter username"
required>


</div>




<div class="mb-3">

<label class="form-label">
Password
</label>


<input 
type="password"
name="password"
class="form-control"
placeholder="Enter password"
required>


</div>




<button type="submit" name="login" class="btn btn-primary w-100">

Login

</button>



<a href="register.php" class="btn btn-link w-100 mt-2">

Create New Account

</a>



</form>


</div>


</div>



</body>

</html>