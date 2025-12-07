<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dipyat";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    echo "connection failed";
    # code...
} else {
    echo "connection sucessfully";
}

?>