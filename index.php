<?php include("auth.php"); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Welcome Home</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="form">
    <h1>Welcome <?php echo $_SESSION['username']; ?></h1>

    <p>This is secure area.</p>

    <p><a href="dashboard.php">Dashboard</a></p>
    <p><a href="logout.php">Logout</a></p>
</div>

</body>
</html>