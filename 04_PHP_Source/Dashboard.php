<?php
session_start();

include("dbConnection.php");

$db = new DatabaseConnection();
$conn = $db->connect();

if(!isset($_SESSION["user_id"]))
{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>
    Welcome <?php echo $_SESSION["username"]; ?>
</h2>

<p>
    <a href="register_course.php">
        Register For Classes
    </a>
</p>

<p>
    <a href="view_schedule.php">
        View My Schedule
    </a>
</p>

<p>
    <a href="logout.php">
        Logout
    </a>
</p>

</body>
</html>