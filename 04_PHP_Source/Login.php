<?php
session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    include("dbConnection.php");

$db = new DatabaseConnection();
$conn = $db->connect();



    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    $sql = "SELECT * FROM users
            WHERE username = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0)
    {
        $user = $result->fetch_assoc();

        if (
            password_verify(
                $password,
                $user["password"]
            )
        )
        {
$_SESSION["user_id"] =
    $user["user_id"];

$_SESSION["username"] =
    $user["username"];

header("Location: dashboard.php");
exit();
        }
        else
        {
            $message =
                "Invalid Password";
        }
    }
    else
    {
        $message =
            "User Not Found";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <title>
        Student Registration Login
    </title>

    <style>

        body
        {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }

        .container
        {
            width: 400px;
            margin: 100px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow:
                0 0 10px rgba(0,0,0,0.2);
        }

        h2
        {
            text-align: center;
        }

        input
        {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            margin-bottom: 15px;
        }

        button
        {
            width: 100%;
            padding: 10px;
            background-color: #0066cc;
            color: white;
            border: none;
        }

        .message
        {
            text-align: center;
            margin-bottom: 15px;
            color: green;
        }

    </style>

</head>

<body>

<div class="container">

    <h2>
        Login
    </h2>

    <?php
    if (!empty($message))
    {
        echo "<div class='message'>
                $message
              </div>";
    }
    ?>

    <form method="POST">

        <label>
            Username
        </label>

        <input
            type="text"
            name="username"
            required>

        <label>
            Password
        </label>

        <input
            type="password"
            name="password"
            required>

        <button type="submit">
            Login
        </button>

    </form>

    <br>

    <p style="text-align:center;">
        New User?
        <a href="registration.php">
            Register Here
        </a>
    </p>

</div>

</body>
</html>