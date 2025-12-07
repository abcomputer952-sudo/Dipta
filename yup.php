

<?php


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sushila";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {

    echo "connect failed";
} else {
    echo "connection sucessfully";
}


//GET DATA FROM FORM

$NAME = $_POST["NAME"];

$Gmail = $_POST["Gmail"];

$CONTACT = $_POST["CONTACT"];



$sql = "INSERT INTO student(NAME,Gmail,CONTACT) VALUES('$NAME', '$Gmail','$CONTACT')";



if ($conn->query($sql) === TRUE) {

    echo "Data Inserted Sucessfully";
    # code...
} else {
    echo "Failed to Load";
}

?>