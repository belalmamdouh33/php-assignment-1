<?php
//Belal Mamdouh
// task 8 - random password generator

function RouteRandomPass($length){
 $chars="abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
$pass="";

for($i=0;$i<$length;$i++){
$pass.=$chars[rand(0,strlen($chars)-1)];
}

  return $pass;
}

echo RouteRandomPass(8);
?>
