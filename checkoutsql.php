<?php
include("dbc.php");
session_start();
echo $user=$_POST["name"];
$total_price=$_POST["price"];
$address=$_POST["address"];
$sql="select * from tmp_table where user='".$user."'";
$res=$conn->query($sql);
if($res->num_rows>0){
    while($row=mysqli_fetch_assoc($res)){
        $name=$row["name"];
        $price=$row["price"];
        $sql="insert into order_now(name,user,price,address) value('".$name."','".$user."','".$price."','".$address."')";
        $result=$conn->query($sql);

    }
}

$sql="delete from tmp_table where user='".$user."'";
$dlt=$conn->query($sql);
if($dlt){
    header("location:index.php");
    
}


?>