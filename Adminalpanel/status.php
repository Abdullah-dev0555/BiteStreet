<?php
echo $id=$_GET["id"];
echo $status=$_GET["status"];
include("../dbc.php");

$id = $_GET['id'];
$status = $_GET['status'];

if ($status == 0) {
    $new_status = 1;
} elseif ($status == 1) {
    $new_status = 2;
} 
elseif($status==2){
    $new_status=2;
}

$sql = "UPDATE order_now SET status = '$new_status' WHERE id = '$id'";
$conn->query($sql);

header("Location: order.php");
exit;
?>



