<?php
//Belal Mamdouh
// task 11 - common values between 2 arrays

$arr1=array('a','b','c','d');
  $arr2=array('c','d','e','f');

$common=array();

for($i=0;$i<count($arr1);$i++){
for($j=0;$j<count($arr2);$j++){
if($arr1[$i]==$arr2[$j]){
  $common[]=$arr1[$i];
}
   }
}

echo implode(" - ",$common);
?>
