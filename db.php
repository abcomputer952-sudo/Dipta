<?php


$servername = "localhost";

$username = "root";

$password = "";

$dbname = "diptat";

$conn = mysqli_connect($servername, $username,$password,$dbname);




if (!$conn) {

    echo "Connection Failed" .mysqli_connect_errno();


    # code...
}
else{
    echo "Connection Fullly";
}
?>