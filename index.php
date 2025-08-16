<?php  
// to include files
include './inc/db.php';
include './inc/form.php';
include './inc/db_close.php';



/* 


// it is preformatted text , It keeps spaces and line breaks
echo '<pre>';
print_r($result);

echo '</pre>';

*/




 ?>






<?php include_once './parts/header.php';?>

<div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center bg-light">
    <div class="col-md-5 p-lg-5 mx-auto ">
      <img src="images/pentest.webp">
      <h1 class="display-4 fw-normal">Pentesting</h1>
      <h3 id="countdown"></h3>
      <p class="lead fw-normal">Learn How to  disclose bugs , start your journy with bug hunting</p>
      <a class="btn btn-outline-secondary" href="#">Register Now</a>
  
</div>


   <ul class="list-group list-group-flush">
  <li class="list-group-item">Web penetesting</li>
  <li class="list-group-item">Android pentesting</li>
  <li class="list-group-item">IOS pentesting</li>
  <li class="list-group-item">Network pentesting</li>
  <li class="list-group-item">IOT pentesting</li>
</ul>


</div>
    
  







  <div class="container">



<div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center bg-light">
    <div class="col-md-5 p-lg-5 mx-auto my-5">

<form  action="<?php $_SERVER['PHP_SELF']; ?>" method="POST" >
  <h3>Enter Your Info</h3>

  <div class="mb-3">
    <label for="firstname" class="form-label">First Name</label>
    <input type="text"  name="firstname" class="form-control" id="firstname"  value="<?php echo $firstname ;?>">
    <div class="form-text  error"><?php echo $errors['firstNameError'] ?></div>
  </div>

  


 <div class="mb-3">
    <label for="lastname" class="form-label">Last Name</label>
    <input type="text"  name="lastname" class="form-control" id="lastname" value="<?php echo $lastname; ?>" >
    <div  class="form-text error"><?php echo $errors['lastNameError'] ;?></div>
  </div>





   <div class="mb-3">
    <label for="email" class="form-label">Email address</label>
    <input type="text" name="email" class="form-control" id="email" value="<?php echo $email;?>" >
    <div   class="form-text error"><?php echo $errors['emailError'];?></div>
  </div>

  
  
  <button type="submit"   name="submit" class="btn btn-primary">Submit</button>
  </div>
    
  </div>

</form>




  <!--

<form action="index.php" method="POST">
<input type="text" name="firstname" id="firstname" placeholder="First Name"> 
<input type="text" name="lastname" id="lastname" placeholder="Last Name"> 
<input type="text" name="email" id="email" placeholder="Email">
<input type="submit" name="submit" value="send" >
</form>
-->


<div class="loader-con">

<div id="loader">
	<canvas id="circularLoader" width="200" height="200"></canvas>
</div>
</div>




<!-- Button trigger modal -->
 <div class="d-grid gap-2 col-6 mx-auto my-5  ">
<button type="button" id="winner" class="btn btn-primary" >
Select the winner
  </div>

</button>

<!-- Modal -->
<div class="modal fade" id="Modal" tabindex="-1" aria-labelledby="ModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="ModalLabel">The winner with 100% Discount </h5>

        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <?php foreach ($users as $user): ?>
          <h1  class="dispaly-3 text-center modal-title" id="ModalLabel"><?php echo htmlspecialchars($user['firstname']) . ' ' . htmlspecialchars($user['lastname']); ?></h1>
                <?php endforeach; ?>

      </div>
      
        
      
    </div>
  </div>
</div>


        


<?php include_once './parts/footer.php';?>


