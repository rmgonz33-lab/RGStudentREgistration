<?php

session_start();
include("dbConnection.php");

$db = new DatabaseConnection();
$conn = $db->connect();

$id = $_GET["id"];

$sql =
"DELETE FROM registrations
 WHERE registration_id=?";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "i",
    $id
);

$stmt->execute();

header(
    "Location:view_schedule.php"
);
exit();

?>