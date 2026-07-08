<?php
//Belal Mamdouh
// task 6 - get max value from array

function getMax($arr){
 $max=$arr[0];
foreach($arr as $val){
if($val>$max){
  $max=$val;
}
   }
return $max;
}

  $tests=array(5,4,9,3,1,7,5,8,6);
echo getMax($tests);
?>
