 <div id="sidebar-wrapper" data-simplebar="" data-simplebar-auto-hide="true">
     <div class="brand-logo">
      <a href="index.php">
       <img src="assets/images/logo-icon.png" class="logo-icon" alt="logo icon">
       <h5 class="logo-text">Dashtreme Admin</h5>
     </a>
   </div>
   <ul class="sidebar-menu do-nicescrol">  <!--Start sidebar-wrapper-->


<?php
include("../dbc.php");
session_start();
$status=2;
if(isset($_SESSION["username"])){
$sql="select * from user where name='".$_SESSION["username"]."'";
$res=$conn->query($sql);
if($res){
   if($res->num_rows>0){
      while($row=mysqli_fetch_assoc($res)){
         $status=$row["status"];
      }
   }
}
}

if($status==2){
  header("location:../register.php");
}
else if($status==1){  
  
  
  ?>
  
      <li class="sidebar-header">MAIN NAVIGATION</li>
      <li>
        <a href="index.php">
           <span> 1.Dashboard</span>
        </a>
      </li>

      <li>
        <a href="addmaterial.php">
          <span>2.Add Products</span>
        </a>
      </li>

      <li>
        <a href="veiwmaterial.php">
          <span>3.Veiw Material</span>
        </a>
      </li>
	   <li>
        <a href="veiwUsers.php">
          <span>4.Veiw Users</span>
        </a>
      </li>
      <li>
      <li>
        <a href="order.php">
          <span>3.Your Order</span>
        </a>
      </li>
      <li>
        <a href="Profile.php">
           <span> 5.Profile</span>
        </a>
      </li>  
      <li>
        <a href="../index.php">
          <span>6.Back to fireBun</span>
        </a>
      </li>

    
   <!--End sidebar-wrapper-->
<?php 
}
else if($status==0){  ?>
      <li>
        <a href="index.php">
           <span> 1.Dashboard</span>
        </a>
      </li>
       <li>
        <a href="profile.php">
          <span>2.Profile</span>
        </a>
      </li>
      <li>
        <a href="order.php">
          <span>3.Your Order</span>
        </a>
      </li>
      <li>
        <a href="../index.php">
          <span>4. Back to fireBun</span>
        </a>
      </li>
      

      <?php
}
?>

   </div>

