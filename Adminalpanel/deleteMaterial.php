<?php 
include("../dbc.php");
$id=$_GET["id"];
$sql="delete from products where id =".$id;
$res=$conn->query($sql);
if($res){
	header("location:veiwmaterial.php");
}


?>