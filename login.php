<?php
ob_start();
// initialize session
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
//include("include/func.php"); 
include("assets/auth.php");
?>
<script type="text/javascript" src="assets/js/sweetalert2.js"></script>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Document Archive | Log in</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet"
    href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="assets/dist/css/adminlte.min.css">
  <!--<link rel="icon" type="image/x-icon" href="Admin/Front/dist/img/star.ico">-->
  <link rel="icon" type="image/x-icon" href="assets/img/DA_Icon.ico?v=2">
  
  <?php 
	// check to see if user is logging out
	if(isset($_GET['out'])) {
		// destroy session
		session_unset();
		$_SESSION = array();
		unset($_SESSION['userid']);
		unset($_SESSION['usercc']);
		session_destroy();
		//$_GET['out']="";
	}
	
	if(isset($_POST['username'])){
//echo"kesini";die;
//echo"Session: ". $_SESSION['external'];die;
		// run information through authenticator
/*
		if($_SESSION['external']=='Y'){
			header("Location:dashboard.php");
			die();
		}else 
*/
		if(authuser($_POST['username'],$_POST['userpassword'],$_POST['usercc'])){
			// authentication passed
			header("Location:dashboard.php");
			die();
		}
		else{
			$error=1;
			//$_GET['out']="";
		}
	}
	
	if(isset($error)) echo '<center><div class="alert alert-warning" role="alert">Login failed: Incorrect user name, password, or rights <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    <span aria-hidden="true">×</span>
	</button></div></center>';
	// output logout success
	if(isset($_GET['out'])) {
		if($_GET['out']==1){
			echo '<center><div class="alert alert-success" role="alert">Logout success! <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button></div></center>';
		}
		else if($_GET['out']==2){
			echo '<center><div class="alert alert-warning" role="alert">You are not logged in. Please login first! <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button></div></center>';
		}
		$_GET['out']="";
	}
	
  ?>
</head>

<body onload="document.form.username.focus()" class="hold-transition" style="overflow:hidden;background-color:#fff">
  
    <div class="row col-md-12">
      <!--<div class="col-md-6" style="background-image: url('assets/img/star-logo.png'); background-position: 25% 100%;background-repeat: no-repeat;background-size: 220px 210px; height:170px;width:210px;"></div>-->
	  <div class="col-md-6 d-flex align-items-center" style="height:120px;padding-left:calc(8.333333% - 1rem);"><img src="assets/img/DA_Logo.png" alt="Document Archive" style="max-height:80px;max-width:100%;height:auto;"></div>
      <div class="col-md-6" style="background-image: url('assets/img/intiland-logo.png'); background-position: 70% 50%;background-repeat: no-repeat;background-size: 120px 120px; height:120px;width:120px;"></div>
    </div>
    
  

   
  <div class="row">
    <div class="col-md-1"></div>

    <div class="col-md-4">

      <div class="card ml-4" style="background-image: linear-gradient(-225deg, #5D9FFF 0%, #B8DCFF 48%, #6BBBFF 100%);">

      <br>
        <form name="form" action="login.php" method="POST">
          <div class="card-body ml-1 ">
            <div class="row mr-5">
              <div class="col-md-1">
              </div>
              <div class="col-md-8 ml-1">
                <span class="h3 text-light"><b>LOGIN</b></span>
              </div>
              <div class="col-md-2">
              </div>
            </div>

            <br>

            <div class="row mr-5">
              <div class="col-md-1 ml-1">
              </div>
              <div class="col-md-8">
                <span class="h5 text-light">Welcome to</span>
              </div>
              <div class="col-md-2">
              </div>
            </div>

            <div class="row ml-">
              <div class="col-md-1">
              </div>
              <div class="col-md-10">
                <span class="h5 text-light" style="padding-right: 10px;">Document Archive Management System</span>
              </div>
             
            </div>

            <br>

            <div class="row mr-5">
              <div class="col-md-1">
              </div>
              <div class="col-md-10 ml-1">
                <span class="text-light">User Name</span>
              </div>
              
            </div>

            <div class="row mr-4">
              <div class="col-md-1">
              </div>
              <div class="col-md-11 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text mt-2 pl-3" style="color:grey;background-color:white; border-top-left-radius: 15px;border-bottom-left-radius: 15px;"><i class="fas fa-user"></i></span>
                  </div>
                  <input id="username" name="username" type="text" class="form-control mt-2" placeholder="Username" style="border-top-right-radius: 15px;border-bottom-right-radius: 15px;">
                </div>
              </div>
              <div class="col-md-2">
              </div>                       
            </div>

            <div class="row mr-5">
              <div class="col-md-1">
              </div>
              <div class="col-md-8">
                <span class="text-light">Password</span>
              </div>
              <div class="col-md-2">
              </div>
            </div>

            <div class="row mr-4">
              <div class="col-md-1">
              </div>
              <div class="col-md-11 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text mt-2 pl-3" style="color:grey;background-color:white; border-top-left-radius: 15px;border-bottom-left-radius: 15px;"><i class="fas fa-lock"></i></span>
                  </div>
                  <input id="userpassword" name="userpassword" type="password" class="form-control mt-2" placeholder="Password" style="border-top-right-radius: 15px;border-bottom-right-radius: 15px;" onchange="updateUsernameSession();">
                </div>
              </div>
              <div class="col-md-2">
              </div>                       
            </div>               

            <!-- COST CENTER -->
            <div id="result-cc">
              <div class="row mr-5">
                <div class="col-md-1">
                </div>
                <div class="col-md-8">
                  <span class="text-light">Cost Center</span>
                </div>
                <div class="col-md-2">
                </div>
              </div>

              
              <div class="row mr-4" >
                <div class="col-md-1">
                </div>
                <div class="col-md-11 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text mt-2 pl-3" style="color:grey;background-color:whitE9ECEFe; border-top-left-radius: 15px;border-bottom-left-radius: 15px;"><i class="fas fa-users"></i></span>
                    </div>
                    
                    <select id="cost_center" class="form-control mt-2" style="border-top-right-radius: 15px;border-bottom-right-radius: 15px;" disabled>
                      <option>(Select Cost Center)</option>
                    </select>
                    <!-- <input id="userpassword" name="userpassword" type="password" class="form-control mt-2" placeholder="Cost Center" style="border-top-right-radius: 15px;border-bottom-right-radius: 15px;"> -->
                  </div>
                </div>
                <div class="col-md-2">
                </div>                       
              </div>
            </div>
            <!-- COST CENTER -->

            <br>  
            <div class="row mr-2">
              <div class="col-md-4">
              </div>
              <div class="col-md-4">
                <button name="submit" type="submit" class="btn btn-block btn-secondary" style="border:none;border-radius: 25px; background-color:#283248" onclick="return validationLogin();"><span class="h5">Login</span></button>
              </div>
              <div class="col-md-3">
              </div>
            </div>      
            <br>                  
               
        </form>
      </div>      
      
    </div>
   
  </div>
  <!-- <div class="col-md-1"></div> -->
  <div class="col-md-5">
    <img class="img-responsive" src="assets/img/process-02.gif" style="margin-left:170px;height: 500px; width: 650px;">
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
  <!-- jQuery -->
  <script src="assets/plugins/jquery/jquery.min.js"></script>
  <!-- Bootstrap 4 -->
  <script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!-- AdminLTE App -->
  <script src="assets/js/adminlte.min.js"></script>
</body>

</html>
<script type="text/javascript"language="javascript">

  function updateUsernameSession() {
    let username = $('#username').val(); // Get the username value
    let password = $('#userpassword').val(); // Get the username value
    console.log("Sending username:", username); // Debugging: Log the username being sent

    $.ajax({
        type: "POST",
        url: "hasil-select-login.php", // Endpoint to handle the request
        data: { "username": username, "password": password }, // Send the username as POST data
        success: function (response) {
            // console.log("Response received:", response);
            $('#result-cc').html(response);
        },
        error: function (xhr, status, error) {
            console.error("AJAX error:", status, error); // Debugging: Log AJAX errors
        }
    });
  }

  function validationLogin(){
    var cost_center = $('#cost_center').val();
    if(($('#cost_center').is(':disabled'))){
      Swal.fire({
          title: 'Information',
          html: 'Username or Password not found',
          type: 'info',
          allowOutsideClick : false,
          showCancelButton: false,
          confirmButtonColor: 'green',
          confirmButtonText: 'OK',
        })
        return false;
    }else{
      if(cost_center == "" || cost_center == 0){
        Swal.fire({
          title: 'Information',
          html: 'Please select Cost Center',
          type: 'info',
          allowOutsideClick : false,
          showCancelButton: false,
          confirmButtonColor: 'green',
          confirmButtonText: 'OK',
        })
        return false;
      }
    }
    
  }

</script>