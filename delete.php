<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sushila";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed");
} else {
    echo "Connection successfully<br>";
}

// Get SN safely
$SN = intval($_GET["SN"]); // prevents SQL injection

// Correct delete query
$sql = "DELETE FROM student WHERE SN = $SN";

if (mysqli_query($conn, $sql)) {
    echo "Data deleted successfully";
} else {
    echo "Data delete failed: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
