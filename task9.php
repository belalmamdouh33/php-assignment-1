<?php
//Belal Mamdouh
// task 9 - check which values are boolean, once with for and once with while

  $tests=array(1,"tariq",1.5,true,7,'s',false);

echo "using for loop: <br>";
for($i=0;$i<count($tests);$i++){
if(gettype($tests[$i])=="boolean"){
  echo "Yes <br>";
}
else{
echo "No <br>";
   }
}

echo "<br>using while loop: <br>";
  $i=0;
while($i<count($tests)){
if(gettype($tests[$i])=="boolean"){
echo "Yes <br>";
}
else{
  echo "No <br>";
}
$i++;
}
?>
