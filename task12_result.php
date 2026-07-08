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
    <title>Result</title>
</head>
<body>


<?php if(isset($_SESSION['total'])){ ?>

  <div class="w-75 m-auto mt-4">
    <p>total price before discount: <?php echo $_SESSION['total']; ?></p>
    <p>total price after discount: <?php echo $_SESSION['totalAfterDiscount']; ?></p>
  </div>

<?php
unset($_SESSION['total']);
unset($_SESSION['totalAfterDiscount']);
}
?>

<a href="task12_form.php" class="btn btn-primary w-75 m-auto mt-4">Back</a>

</body>
</html>
