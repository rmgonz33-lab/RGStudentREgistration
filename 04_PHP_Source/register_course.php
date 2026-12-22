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

$user_id = $_SESSION["user_id"];

if(isset($_POST["course_id"]))
{
    $course_id = $_POST["course_id"];

    $sql =
    "INSERT INTO registrations
    (user_id, course_id)
    VALUES
    (?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ii",
        $user_id,
        $course_id
    );
    $stmt->execute();
}

$courses =
mysqli_query(
    $conn,
    "SELECT * FROM courses"
);

?>
<!DOCTYPE html>
<html>
<head>
<title>Register Classes</title>
</head>
<body>

<h2>Register for Classes</h2>

<form method="POST">

<select name="course_id">

<?php
while($row =
mysqli_fetch_assoc($courses))
{
?>

<option value="<?php
echo $row["course_id"];
?>">

<?php
echo $row["course_code"] .
" - " .
$row["course_name"];
?>

</option>

<?php
}
?>

</select>

<button type="submit">
Add Class
</button>

</form>

<br>

<a href="view_schedule.php">
View Schedule
</a>

</body>
</html>