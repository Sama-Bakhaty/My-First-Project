<?php 

// this line to connect to database
//                    hostname    user   passwd  databasename
$conn=mysqli_connect("localhost","root","","phpcourse");

// to verfiy the connection between apache and database
if(!$conn){
  // this function displays the error type
  echo 'ERROR'.mysqli_connect_error();
}





?>