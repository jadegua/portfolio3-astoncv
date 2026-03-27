<?php
    // Sets the database connection details
    $db_host = "localhost";
    $db_user = "dg250094998";
    $db_password = "pyWm13agc1Ppx17Ih3T3p2IDh";
    $db_database = "dg250094998_astoncv";

    // Establishes a connection to the MySQL databse
    $connection = new mysqli($db_host, $db_user, $db_password, $db_database);

    // Checks if the connection failed, if it did then stop the script and display an error
    if (!$connection) {
        die("Connection failed: " . mysqli_connect_error());
    }
?>
