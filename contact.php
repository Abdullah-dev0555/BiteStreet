<?php 
include("dbc.php");
if(isset($_POST["submit_contact"])){
   echo $name=$_POST["name"];
   echo $email=$_POST["email"];
   echo $number=$_POST["number"];
   echo $subject=$_POST["subject"];
   echo $detail=$_POST["detail"];
   $sql="insert into contact(name,email,phone,subject,message)values('".$name."','".$email."','".$number."','".$subject."','".$detail."')";
   $res=$conn->query($sql);
   if($res){
    header("location:index.php");
   }
   
}

?>