<?php

session_start();
include("dbConnection.php");

$db = new DatabaseConnection();
$conn = $db->connect();
$user_id =
$_SESSION["user_id"];

$sql =
"
SELECT
r.registration_id,
c.course_code,
c.course_name,
c.instructor,
c.credits

FROM registrations r

JOIN courses c
ON r.course_id = c.course_id

WHERE r.user_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i",$user_id);
$stmt->execute();

$result =
$stmt->get_result();

?>

<!DOCTYPE html>
<html>
<head>
<title>My Schedule</title>
</head>
<body>

<h2>My Schedule</h2>

<table border="1">

<tr>
<th>Course</th>
<th>Name</th>
<th>Instructor</th>
<th>Credits</th>
<th>Action</th>
</tr>

<?php
while($row =
mysqli_fetch_assoc($result))
{
?>

<tr>

<td>
<?php echo $row["course_code"]; ?>
</td>

<td>
<?php echo $row["course_name"]; ?>
</td>

<td>
<?php echo $row["instructor"]; ?>
</td>

<td>
<?php echo $row["credits"]; ?>
</td>

<td>

<a href="delete_course.php?id=<?php
echo $row["registration_id"];
?>">
Delete
</a>

</td>

</tr>

<?php
}
?>

</table>

</body>
</html>