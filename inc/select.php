<?php



$sql= 'SELECT * FROM users ORDER BY RAND() LIMIT 1';

$result=mysqli_query($conn,$sql);

//fetch the data from $result in shape of assosiative array
$users = mysqli_fetch_all($result , MYSQLI_ASSOC);
   
?>