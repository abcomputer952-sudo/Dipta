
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


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    body{
        height: 100vh;
        width: 100%;
        background-color: palevioletred;
    }
    form{
        height: 45vh;
        width: 20%;
        background-color: lightblue;
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin: 150px;
            padding: 50px;


    }
    input{
        height: 40px;
        width: 250px;
        gap: 10px;
        border-radius: 20px;
    }
    #button{
         height: 40px;
        width: 250px;
        gap: 10px;
        border-radius:20px;
    }

 


 

</style>
<body>


    
<form action="" method="GET">
    <input type="text" name="NAME" id="" value="">
    <input type="email" name="Gmail" id="" value="">
    <input type="number" name="CONTACT" value="">
    <button id="button">Update</button>
</form>
</body>
</html>



<?php




    $SN = $_GET["SN"];
    $NAME = $_GET["Name"];
    $Gmail = $_GET["Gmail"];

    $CONTACT = $_GET["Contact"];



$SN = $_GET["SN"];

$sql = "UPDATE student SET NAME = '$NAME','$Gmail','$CONTACT' WHERE SN = $SN ";
if ($conn->query($sql) === TRUE) {
    echo"data update sucessfully";
    # code...
}
else{
    echo"update failed";
}


?>
