<?php
session_start();
$error = ''; // Variable To Store Error Message

require('../sql.php'); // Includes Login Script


if(isset($_POST ['adminlogin'])) {
  $aname=$_POST['admin_name'];
  $apassword=$_POST['admin_password'];
  //$farmer_password=SHA1($farmer_password);


  $stmt = mysqli_prepare($conn, "SELECT * from `admin` where admin_name=? and admin_password=?");
  mysqli_stmt_bind_param($stmt, "ss", $aname, $apassword);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  $rowcount=mysqli_num_rows($result);
  


  if ($rowcount==true) {
    $_SESSION['admin_login_user']=$aname; // Initializing Session
    
//echo '<script type="text/javascript">alert("'.$_SESSION['admin_login_user'].'");</script>';

   header("location: aprofile.php"); // Redirecting To Other Page
    } 
    else  {
       $error = "Username or Password is invalid";
     }
    
 mysqli_close($conn); // Closing Connection
 
}
?>
