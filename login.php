<?php
session_start();
require('db.php');

$error = "";

if(isset($_POST['submit'])){

    $username = mysqli_real_escape_string($con,$_POST['username']);

    $password = md5($_POST['password']);

    $query = "SELECT * FROM users
              WHERE username='$username'
              AND password='$password'";

    $result = mysqli_query($con,$query);

    if(mysqli_num_rows($result) == 1){

        $_SESSION['username'] = $username;

        header("Location: index.php");
        exit();

    }else{

        $error = "Wrong Username or Password";

    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="form">

    <h1>Login</h1>

    <p style="color:red;">
        <?php echo $error; ?>
    </p>

    <form method="post">

        <input type="text"
               name="username"
               placeholder="Username"
               required>

        <input type="password"
               name="password"
               placeholder="Password"
               required>

        <input type="submit"
               name="submit"
               value="Login">

    </form>

</div>

</body>
</html>