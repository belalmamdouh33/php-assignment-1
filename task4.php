<?php
//Belal Mamdouh
// task 4 - search for a film in the array

  $films=array("Fast","Predestination","Persuit","Prestige");
$keyword="avatar";
   $result="no";

foreach($films as $film){
if($film==$keyword){
    $result="yes";
break;
  }
}

  echo $result;
?>
