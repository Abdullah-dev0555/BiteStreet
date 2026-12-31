<?php
include("../dbc.php");
$id=$_POST["id"];
$price=$_POST["price"];
$discounted_price=$_POST["discounted_price"];
$name=$_POST["name"];
$category=$_POST["category"];
$tag=$_POST["tags"];
$desc=$_POST["desc"];
$sql="update products set price=".$price." ,name='".$name."' ,category='".$category."' ,discounted_price=".$discounted_price." ,tags='".$tag."' ,detail='".$desc."' where id =".$id;
$res=$conn->query($sql);
if($res){
	header("location:veiwmaterial.php");
}

?>