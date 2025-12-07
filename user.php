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

</style>❤🤣💕😘😢
<body>
    <form action="">
        <input type="text" name="" id="" placeholder="ENTER YOUR NAME">
         <input type="password" name="" id="" placeholder="ENTER YOUR PASSWORD">
          <input type="contact" name="" id="" placeholder="ENTER YOUR CONTACT">
           <input type="gmail" name="" id="" placeholder="ENTER YOUR GMAIL">
           <button>sign up</button>
    </form>
</body>
</html>