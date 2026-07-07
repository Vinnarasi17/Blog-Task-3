<?php
include 'db.php';

$message = "";

if(isset($_POST['register']))
{
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);


    $sql = "INSERT INTO users (username, password)
            VALUES ('$username', '$password')";


    if($conn->query($sql))
    {
        $message = "Registration Successful!";
    }

    else
    {
        $message = "Error! Username may already exist.";
    }
}

?>


<!DOCTYPE html>
<html>

<head>

<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>



<body class="bg-light">


<div class="container mt-5">


<div class="card shadow p-4 mx-auto" style="max-width:400px;">


<h2 class="text-center mb-4">
Create Account 📝
</h2>



<?php

if($message != "")
{
    echo "<div class='alert alert-info'>$message</div>";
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




<button type="submit" name="register" class="btn btn-success w-100">

Register

</button>



<a href="login.php" class="btn btn-link w-100 mt-2">

Already have account? Login

</a>



</form>


</div>


</div>


</body>

</html>