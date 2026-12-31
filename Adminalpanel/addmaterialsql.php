<?php
include("../dbc.php");
$name=$_POST["name"];
$category=$_POST["category"];
$image=$_POST["image"];
$price=$_POST["price"];
$discounted_price=$_POST["discounted-price"];
$tag=$_POST["tag"];
$desc=$_POST["desc"];
$prep_time=$_POST["prep_time"];
$kcal=$_POST["kcal"];

$sql="insert into products(name,image,detail,category,price,discounted_price,kcal,time_prep,tags) 
values('".$name."','".$image."','".$desc."','".$category."',".$price.",".$discounted_price.",'".$kcal."','".$prep_time."','".$tag."')";
$res=$conn->query($sql);
if($res){
	header("location:veiwmaterail.php");
}



?>