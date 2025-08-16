<?php 

 include './inc/select.php';



// it  frees up the memory that was being used to store the result
mysqli_free_result($result);

//it closes the database connection manually.
mysqli_close($conn);
?>