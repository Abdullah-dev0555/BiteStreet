<?php
include("dbc.php");
$name=$_POST["name"];
$email=$_POST["email"];
$password=$_POST["password"];
$adress=$_POST["adress"];


$sql="insert into user(name,email,password,adress) values('".$name."','".$email."','".$password."','".$adress."')";
$res=$conn->query($sql);
if($res){
	session_start();
	$_SESSION["username"]=$name;
	$_SESSION["email"]=$email;
	header("location:index.php");




$to = "sasadsasasadsa0@gmail.com";
$subject = "Welcome to FireBun";
$message = "Thank you for registering with FireBun!";
$headers = "From: alimustafasamo@gmail.com";

if (mail($to, $subject, $message, $headers)) {
    echo "Email sent successfully!";
} else {
    echo "Email could not be sent.";
}

}
?>