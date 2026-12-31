<?php 
include("dbc.php");
if(isset($_POST["res_btn"])){
    echo $name=$_POST["name"];
    echo $number=$_POST["phone"];
    echo $email=$_POST["email"];
    echo $person=$_POST["people"];
    echo $date=$_POST["date"];
    echo $time=$_POST["time"];
    echo $detail=$_POST["detail"];
     
    $sql="insert into reservation(name,number,email,person,date,time,detail) values('".$name."','".$number."','".$email."','".$person."','".$date."','".$time."','".$detail."')";
    $res=$conn->query($sql);
    if($res){
        header("location:index.php");
    }
    
}

?>