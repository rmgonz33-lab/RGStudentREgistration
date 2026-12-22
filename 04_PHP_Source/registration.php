<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>User Registration</title>

    <style>

        body
        {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
        }

        .container
        {
            width: 450px;
            margin: 50px auto;
            padding: 25px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0px 0px 10px gray;
        }

        h2
        {
            text-align: center;
            color: #333;
        }

        label
        {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }

        input
        {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 10px;
            box-sizing: border-box;
        }

        button
        {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover
        {
            background-color: #0056b3;
        }

        .login-link
        {
            text-align: center;
            margin-top: 15px;
        }

    </style>

</head>

<body>

<div class="container">

    <h2>Student Registration</h2>

    <form action="saveUser.php" method="POST">

        <label for="first_name">
            First Name
        </label>

        <input type="text"
               name="first_name"
               id="first_name"
               required>

        <label for="last_name">
            Last Name
        </label>

        <input type="text"
               name="last_name"
               id="last_name"
               required>

        <label for="email">
            Email Address
        </label>

        <input type="email"
               name="email"
               id="email"
               required>

        <label for="username">
            Username
        </label>

        <input type="text"
               name="username"
               id="username"
               required>

        <label for="password">
            Password
        </label>

        <input type="password"
               name="password"
               id="password"
               required>

        <label for="confirm_password">
            Confirm Password
        </label>

        <input type="password"
               name="confirm_password"
               id="confirm_password"
               required>

        <button type="submit">
            Register
        </button>

    </form>

    <div class="login-link">

        Already Registered?

        <a href="login.php">
            Login Here
        </a>

    </div>

</div>

</body>
</html>