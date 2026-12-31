<?php
session_start();
include("dbc.php");

$id = $_GET["id"];
$sql="select * from products where id=".$id;
$res=$conn->query($sql);
if($res->num_rows>0){
    while($row=mysqli_fetch_assoc($res)){
        $name=$row["name"];
        $image=$row["image"];
        $price=$row["price"];
        $user=$_SESSION["username"];
        $sql="insert into tmp_table(name,price,status,user,image) values('".$name."','".$price."', 0 ,'".$user."','".$image."')";
        $res=$conn->query($sql);
        if($res){
            header("location:index.php");
        }
   }
    
}



?>
