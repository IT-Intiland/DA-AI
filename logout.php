<?php   
session_start(); //to ensure you are using same session
include "assets/func.php";
$outsql="delete from dbo.APP_User_Session where App_User_Id='".$_SESSION['userid']."' and App_Code='".$app_name."'";
runSQL_srv($outsql);
session_destroy(); //destroy the session
header("location:login.php?out=1"); //to redirect back to "index.php" after logging out
exit();
?>