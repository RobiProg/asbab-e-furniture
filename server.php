<?php
$con = new mysqli("localhost","root","","asbabdb");
if(!$con->connect_error)
{
   
}
else{
     die("error".$con->connect_error);
}
?>