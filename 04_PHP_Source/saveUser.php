<?php

include "dbConnection.php";

$db = new DatabaseConnection();
$conn = $db->connect();

$firstName = $_POST['first_name'];
$lastName = $_POST['last_name'];
$email = $_POST['email'];
$username = $_POST['username'];
$password = $_POST['password'];
$confirmPassword = $_POST['confirm_password'];

if ($password != $confirmPassword)
{
    die("Passwords do not match.");
}

$hashedPassword =
    password_hash(
        $password,
        PASSWORD_DEFAULT
    );

$sql =
"INSERT INTO users
(first_name, last_name, email,
 username, password)
VALUES
(?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "sssss",
    $firstName,
    $lastName,
    $email,
    $username,
    $hashedPassword
);

if($stmt->execute())
{
    header("Location: login.php");
    exit();
}
else
{
    echo "Error: " .
         $stmt->error;
}

$stmt->close();
$conn->close();

?>