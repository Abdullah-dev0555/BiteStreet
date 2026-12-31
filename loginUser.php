<?php
session_start();
include("dbc.php");
$name=$_POST["name"];
$password=$_POST["password"];
$sql="select * from user where name='".$name."' ";
$res=$conn->query($sql);
if($res->num_rows>0){
	while($row=mysqli_fetch_assoc($res)){
		if($row["active"]==0){
			header("location:banned.php");
		}
		else if($row["active"]==1){
		if($row["name"]==$name && $row["password"]==$password){
			$_SESSION["username"]=$name;
			$_SESSION["password"]=$pass;		
			header("location:index.php");			
		
		}
		else if($row["name"]==$name && $row["password"]!=$password){
			echo"your password is wrong";
			echo "try again ";
		
		}
		
	}
	}
  
}
if($res->num_rows==0){
	        header("location:register.php");			
    }






?>