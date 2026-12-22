<?php

class DatabaseConnection
{
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "rgstudentregistration";

    public function connect()
    {
        $conn = new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->database
        );

        if ($conn->connect_error)
        {
            die(
                "Connection Failed: " .
                $conn->connect_error
            );
        }

        return $conn;
    }
}

?>