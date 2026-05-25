<?php
require('db.php');
include("auth.php");

$id = $_REQUEST['id'];
$query = "SELECT * FROM new_record WHERE id='$id'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);

$status = "";

if (isset($_POST['new']) && $_POST['new'] == 1) {
    $id = $_REQUEST['id'];
    $trn_date = date("Y-m-d H:i:s");
    $name = mysqli_real_escape_string($con, $_REQUEST['name']);
    $age = mysqli_real_escape_string($con, $_REQUEST['age']);
    $submittedby = $_SESSION["username"];

    $update = "UPDATE new_record SET
               trn_date='$trn_date',
               name='$name',
               age='$age',
               submittedby='$submittedby'
               WHERE id='$id'";

    mysqli_query($con, $update);

    $status = "Record Updated Successfully.";
    $query = "SELECT * FROM new_record WHERE id='$id'";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Record</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="form">
    <p>
        <a href="dashboard.php">Dashboard</a> |
        <a href="view.php">View Records</a> |
        <a href="logout.php">Logout</a>
    </p>

    <h1>Update Record</h1>

    <form method="post">
        <input type="hidden" name="new" value="1">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        <input type="text" name="name" value="<?php echo $row['name']; ?>" required>
        <input type="number" name="age" value="<?php echo $row['age']; ?>" required>
        <input type="submit" value="Update">
    </form>

    <p class="success"><?php echo $status; ?></p>
</div>

</body>
</html>