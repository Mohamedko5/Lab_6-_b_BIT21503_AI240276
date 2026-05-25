<!DOCTYPE html>
<html>
<head>
    <title>Registration</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php
require('db.php');

if (isset($_REQUEST['username'])) {
    $username = mysqli_real_escape_string($con, stripslashes($_REQUEST['username']));
    $email = mysqli_real_escape_string($con, stripslashes($_REQUEST['email']));
    $password = mysqli_real_escape_string($con, stripslashes($_REQUEST['password']));
    $trn_date = date("Y-m-d H:i:s");

    $query = "INSERT INTO users (username, password, email, trn_date)
              VALUES ('$username', '".md5($password)."', '$email', '$trn_date')";

    $result = mysqli_query($con, $query);

    if ($result) {
        echo "<div class='form'>
                <h3>You are registered successfully.</h3>
                <p><a href='login.php'>Login here</a></p>
              </div>";
    }
} else {
?>

<div class="form">
    <h1>Registration</h1>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" value="Register">
    </form>
    <p>Already registered? <a href="login.php">Login</a></p>
</div>

<?php } ?>

</body>
</html>