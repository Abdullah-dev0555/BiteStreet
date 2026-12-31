<?php
session_start();
$_SESSION=[];

session_destroy();
echo"you have loged out";
header("location:index.php");



?>