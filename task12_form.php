<?php
//Belal Mamdouh
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
     rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
      crossorigin="anonymous">
    <title>Price Calculator</title>
</head>
<body>


<?php
if(isset($_SESSION['errors'])){

foreach($_SESSION['errors'] as $error){
?>

  <div class="alert alert-danger w-75 m-auto mt-3">
<?php echo $error ; ?>
  </div>

<?php
}
   unset($_SESSION['errors']);
}
?>


<form class="w-75 m-auto mt-4" action="task12_handler.php" method="post">

  <div class="mb-3">
    <label for="price" class="form-label">Product Price</label>
    <input type="text" name="price" class="form-control" id="price">
  </div>

  <div class="mb-3">
    <label for="qty" class="form-label">Quantity</label>
    <input type="text" name="qty" class="form-control" id="qty">
  </div>

  <button type="submit" name="submit" class="btn btn-primary">Calculate</button>
</form>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>
