<?php
//Belal Mamdouh
// task 3 - function with array, returns the sum

function sumArray($arr){
 $total=0;
foreach($arr as $num){
$total=$total+$num;
  }
  return $total;
}

  $numbers=array(1,2,3,4,5);
echo sumArray($numbers);
?>
