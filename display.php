<?php
$servername="localhost";
$username="root";
$password="";
$dbname="sushila";
$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    echo "connection failed";
    # code...
} else {
    echo "connection sucessfully";
}
$sql="SELECT * FROM student";


$result = mysqli_query($conn, $sql);


if ($result->num_rows>0) {

    echo" <table border = '1'>
    <tr>
    <th> SN</th>
    <th>NAME</th>
    <th>Gmail</th>
    <th>CONTACT</th>
    <th>Edit</th>

    
    </tr>";
    

    while ($rows = mysqli_fetch_assoc($result)) {
        echo "<tr>";


        echo "<td>" .$rows['SN']; echo"</td>";
        echo "<td>" .$rows['NAME']; echo"</td>";
        echo "<td>" .$rows["Gmail"]; echo "</td>";
        echo "<td>" .$rows["CONTACT"]; echo "</td>";
        echo " <td> <a href = 'dipta.php'> Edit</a> </td>";
        echo " <td> <a href = 'delete.php'> Delete</a> </td>";




        echo "</tr>";

      
        # code...
    }

    echo "</table>";

}
else {
    echo "not data found";
}


mysqli_close($conn);

?>