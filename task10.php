<?php
//Belal Mamdouh
// task 10 - sorting an array

$tests=array(6,4,9,3,12,8,7);
  $num=count($tests);

for($i=0;$i<$num-1;$i++){
for($j=0;$j<$num-$i-1;$j++){
if($tests[$j]>$tests[$j+1]){
  $temp=$tests[$j];
$tests[$j]=$tests[$j+1];
   $tests[$j+1]=$temp;
}
   }
}

foreach($tests as $val){
echo $val." ";
}
?>
