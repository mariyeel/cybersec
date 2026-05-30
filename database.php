<?php
// Database credentials
$db_server = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "info_assurance_db";
$conn = "";

try {
    // Attempt to connect to MySQL database
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
} catch (mysqli_sql_exception) {
    // If connection fails, show error message
    echo "Not Connected! <br>";
}
