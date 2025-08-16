<?php

include './inc/db.php';

$firstname = $_POST['firstname'];
$lastname  = $_POST['lastname'];
$email     = $_POST['email'];

$errors=[

'firstNameError' => '',
'lastNameError' => '',
'emailError' => '',


];




// isset() -> returns true if you sumbit 
if(isset($_POST['submit'])){
   



if(empty($firstname)){
  $errors['firstNameError'] ='First Name empty';

}
if(empty($lastname)){
  $errors['lastNameError'] ='Last Name is empty';
}
if(empty($email)){
  $errors['emailError']='Email is empty';

}elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){// to check for email validation 

  $errors['emailError']= 'the email format is not correct';
} 

if(!array_filter($errors)){
  
// to prevent sending scripts
   $firstname =  mysqli_real_escape_string($conn,$_POST['firstname']);
   $lastname =   mysqli_real_escape_string($conn,$_POST['lastname']);
   $email =      mysqli_real_escape_string($conn,$_POST['email']);
   $sql = "INSERT INTO users (firstname,lastname,email) VALUES ('$firstname','$lastname','$email')";  


// to apply the query on the database
if(mysqli_query($conn,$sql)){
  // it referesh or update the page after sending data 
  header('Location:' . $_SERVER['PHP_SELF']);

}else{
  echo 'Error : '. mysqli_error($conn);
}


}



}







?>