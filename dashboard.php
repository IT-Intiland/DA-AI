<?php
ob_start();
// initialize session
session_start();
if($_SESSION['userid']){
	include "assets/func.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Document Archive</title>
<link rel="icon" type="image/x-icon" href="assets/img/DA_Icon.ico?v=2">
  <link rel="shortcut icon" type="image/x-icon" href="assets/img/DA_Icon.ico?v=2">
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="assets/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="assets/plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="assets/dist/css/adminlte.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="assets/plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="assets/plugins/summernote/summernote-bs4.min.css">
  <!-- select2 -->
  <link rel="stylesheet" href="assets/plugins/select2/select2.min.css">
  <link rel="stylesheet" href="assets/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <style>
  .smallSelect{
	  font-size:10pt;
  }
  #dev_mode {
  --bg1: #0ea5e9;
  --bg2: #22c55e;
  --txt: #ffffff;
  --shadow: rgba(14, 165, 233, 0.35);

  position: relative;
  overflow: hidden;
  border: 0;
  outline: none;
  cursor: pointer;
  border-radius: 999px;
  padding: 8px 16px;
  margin-right: 10px;
  color: var(--txt);
  font-weight: 700;
  font-size: 12px;
  letter-spacing: 0.6px;
  text-transform: uppercase;
  background: linear-gradient(135deg, var(--bg1), var(--bg2));
  box-shadow: 0 8px 20px var(--shadow);
  transform: translateY(0);
  transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
  animation: devPulse 2.2s ease-in-out infinite;
}

#dev_mode .dev-label {
  position: relative;
  z-index: 2;
}

#dev_mode::before {
  content: "";
  position: absolute;
  top: 0;
  left: -130%;
  width: 120%;
  height: 100%;
  background: linear-gradient(
    110deg,
    transparent 20%,
    rgba(255, 255, 255, 0.35) 45%,
    transparent 70%
  );
  transform: skewX(-20deg);
  animation: devShine 2.8s linear infinite;
}

#dev_mode:hover {
  transform: translateY(-2px) scale(1.02);
  box-shadow: 0 12px 24px rgba(14, 165, 233, 0.45);
  filter: brightness(1.05);
}

#dev_mode:active {
  transform: translateY(0) scale(0.98);
}

#dev_mode:focus-visible {
  box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.8), 0 0 0 6px rgba(14, 165, 233, 0.45);
}

@keyframes devPulse {
  0%, 100% { box-shadow: 0 8px 20px rgba(14, 165, 233, 0.35); }
  50%      { box-shadow: 0 10px 26px rgba(34, 197, 94, 0.35); }
}

@keyframes devShine {
  0%   { left: -130%; }
  100% { left: 130%; }
}
  </style>
<style>
  /* Sidebar brand: full logo when expanded, icon only when minimized (and not hover-expanded) */
.brand-link { display:flex; align-items:center; }
  .sidebar-collapse .main-sidebar:not(:hover) .da-brand-logo { display:none !important; }
  .sidebar-collapse .main-sidebar:not(:hover) .da-brand-icon { display:block !important; margin-left:.4rem; }
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed accent-primary">
<div class="wrapper">

  <!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
    <div class="spinner-border text-primary" style="width:3rem;height:3rem;" role="status"><span class="sr-only">Loading...</span></div>
  </div>

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
	
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
	  <!--
      <li class="nav-item d-none d-sm-inline-block">
        <a href="index3.html" class="nav-link">Home</a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link">Contact</a>
      </li>-->
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <!-- Navbar Search -->
	  <!--
      <li class="nav-item">
        <a class="nav-link" data-widget="navbar-search" href="#" role="button">
          <i class="fas fa-search"></i>
        </a>
        <div class="navbar-search-block">
          <form class="form-inline">
            <div class="input-group input-group-sm">
              <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
              <div class="input-group-append">
                <button class="btn btn-navbar" type="submit">
                  <i class="fas fa-search"></i>
                </button>
                <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                  <i class="fas fa-times"></i>
                </button>
              </div>
            </div>
          </form>
        </div>
      </li>-->

      <!-- Messages Dropdown Menu -->
      <!--<li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="far fa-comments"></i>
          <span class="badge badge-danger navbar-badge">3</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <a href="#" class="dropdown-item">
            <!-- Message Start -->
            <!--<div class="media">
              <img src="assets/dist/img/user1-128x128.jpg" alt="User Avatar" class="img-size-50 mr-3 img-circle">
              <div class="media-body">
                <h3 class="dropdown-item-title">
                  Brad Diesel
                  <span class="float-right text-sm text-danger"><i class="fas fa-star"></i></span>
                </h3>
                <p class="text-sm">Call me whenever you can...</p>
                <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
              </div>
            </div>-->
            <!-- Message End -->
          <!--</a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">-->
            <!-- Message Start -->
            <!--<div class="media">
              <img src="assets/dist/img/user8-128x128.jpg" alt="User Avatar" class="img-size-50 img-circle mr-3">
              <div class="media-body">
                <h3 class="dropdown-item-title">
                  John Pierce
                  <span class="float-right text-sm text-muted"><i class="fas fa-star"></i></span>
                </h3>
                <p class="text-sm">I got your message bro</p>
                <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
              </div>
            </div>-->
            <!-- Message End -->
          <!--</a>          
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item dropdown-footer">See All Messages</a>
        </div>
      </li>-->
      <!-- Notifications Dropdown Menu -->
	   <button id="dev_mode" type="button" aria-label="Toggle developer mode"><span class="dev-label">DEV</span></button>
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
            <span>Welcome, <?php echo $_SESSION['userid'];?>&nbsp;</span>
            <i class="fas fa-chevron-down"></i>
        </a>
		<div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="left: inherit; right: 0px;">            
            <a href="logout.php" class="dropdown-item" style="margin:auto; text-align:justify; display:block;">
              Logout&nbsp;&nbsp;&nbsp;
			  <i class="fas fa-sign-out-alt" aria-hidden="true"></i>
            </a>                  
        </div>
      </li>
	  
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-light- elevation-4">
    <!-- Brand Logo -->
    <a href="dashboard.php" class="brand-link">
      <img src="assets/img/DA_Logo.png" alt="Document Archive" class="da-brand-logo" style="max-height:40px;max-width:190px;height:auto;margin-left:.6rem;">
<img src="assets/img/DA_Icon.png" alt="DA" class="da-brand-icon" style="display:none;width:33px;height:33px;">
</a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
	  <!--
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">Alexander Pierce</a>
        </div>
      </div>-->

      <!-- SidebarSearch Form -->
      <!--
	  <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>-->

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
		  <?php	$sql="SELECT * from dbo.BOF_Fn_Get_Data_Menu('".$app_name."','".$_SESSION['userid']."') order by Menu_Seqn";
				$res=runSQL_srv($sql);
				while($row =  $res->fetch( PDO::FETCH_ASSOC )) {
					$sqlev="SELECT * from dbo.BOF_Fn_Get_Data_Event_By_Menu('".$app_name."','".$_SESSION['userid']."','".$row['MenuCd']."')  order by Event_Seqn";				
					$resev=runSQL_srv($sqlev);
		  ?>		
          <li class="nav-item">
            <a href="<?php echo $row['Menu_Url'];?>" class="nav-link">
              <i class="nav-icon <?php echo $row['Menu_Icon'];?>"></i>
			  <p>
                <?php 
				echo $row['Menu_Name'];
				if($row['Menu_Event']=='Y'){
				?>
				<i class="fas fa-angle-left right"></i>
				<?}?>
              </p>
            </a>
			<?php if($row['Menu_Event']=='Y'){ ?>
			<ul class="nav nav-treeview">
			<?php
				if($resev){
				while($rowev =  $resev->fetch( PDO::FETCH_ASSOC )) {
					$sqlcntsubev="SELECT count(*) as jumsubevent from dbo.BOF_Fn_Get_Data_SubEvent_By_Event_N_Menu('".$app_name."','".$_SESSION['userid']."','".$row['MenuCd']."','".$rowev['EventCd']."')";				
					$rescntsubev=runSQL_srv($sqlcntsubev);
					$rowcntsubev =  $rescntsubev->fetch( PDO::FETCH_ASSOC );
					$rowcount = $rowcntsubev['jumsubevent'];
					$sqlsubev="SELECT * from dbo.BOF_Fn_Get_Data_SubEvent_By_Event_N_Menu('".$app_name."','".$_SESSION['userid']."','".$row['MenuCd']."','".$rowev['EventCd']."') order by SubEvent_Seqn";				
					$ressubev=runSQL_srv($sqlsubev);
					//$rowcount=count($ressubev);
					//$rowcount = 0;
					//foreach($ressubev as $row) {$rowcount ++;}
			?>
              <li class="nav-item">
                <a href="index.php<?php echo $rowev['Event_Url'];?>" class="nav-link">
                  <p class="ml-2"><?php echo $rowev['Event_Name'];?></p>
				  <?php if($rowcount>0){?>
				  <i class="right fas fa-angle-left"></i>
				  <?php }?>
                </a>
				 <?php if($rowcount>0){?>
				<ul class="nav nav-treeview">
				  <?php while($rowsubev =  $ressubev->fetch( PDO::FETCH_ASSOC )) {?>
                  <li class="nav-item">
                    <a href="index.php<?php echo $rowsubev['Event_Url'];?>" class="nav-link">
                      <i class="far fa-dot-circle nav-icon"></i>
					  <p><?php echo $rowsubev['SubEvent_Name'];?></p>
                    </a>
                  </li>
				  <?php }?>
                </ul>
				<?php }?>
              </li>
			  <?php }?>
            </ul>
			<?php
				}
			}
			?>
          </li>                 
		  <?php }?>
		  
		  <!--<li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-upload"></i>
			  <p>
                Import Data
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="index.php?pg=appupfiletanah" class="nav-link">
				  <p class="ml-2">Data Tanah</p>
                </a>
              </li>
			  <li class="nav-item">
                <a href="index.php?pg=appupfilepermitbp" class="nav-link">
				  <p class="ml-2">Data Permit/BP</p>
                </a>
              </li>
			  <li class="nav-item">
                <a href="?pg=usertest" class="nav-link">
                  <p class="ml-2">User Test</p>
                </a>
              </li>-->
            </ul>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  
    <?php 
		if(isset($_GET['pg'])){
			$page=explode("/", (string)$_GET['pg']);							
	?>
	<div class="content-wrapper">
	<?php
			if(@$page[1]){
				if(@$page[2]){
					includeWithVariables($page[0].'.php', array('action' => $page[1],'id' => $page[2]));
				}
				else{
					includeWithVariables($page[0].'.php', array('id' => $page[1]));
				}
			}
			else{
				include "$page[0]".".php";
			}
	?>
	<?php
		}
		else{
	?>
		<div class="content-wrapper" style="background-image: url('assets/img/intiland.jpg');background-repeat: no-repeat, no-repeat;background-position: right, left;background-size: cover;">
		</div>
	<?php
		}
	?>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <footer class="main-footer">
    &nbsp;
    <div class="float-right d-none d-sm-inline-block">
      <b>Copyright &copy; 2023 Intiland</b> All rights reserved.
    </div>
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="assets/plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="assets/plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- custom active sidebar menu-->
<script>
$(".nav a").on("click", function() {
  $(".nav-link").find(".active").removeClass("active");
  $(this).parent().addClass("active");
});
</script>
<!-- Bootstrap 4 -->
<script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- ChartJS -->
<script src="assets/plugins/chart.js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="assets/plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<script src="assets/plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="assets/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<!-- jQuery Knob Chart -->
<script src="assets/plugins/jquery-knob/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="assets/plugins/moment/moment.min.js"></script>
<script src="assets/plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="assets/plugins/summernote/summernote-bs4.min.js"></script>
<!-- Select2 -->
<script src="assets/plugins/select2/select2.full.min.js"></script>
<!-- overlayScrollbars -->
<script src="assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- dropzonejs -->
<!--<script src="assets/plugins/dropzone/min/dropzone.min.js"></script>-->
<!-- AdminLTE App -->
<script src="assets/dist/js/adminlte.js"></script>
<!-- DataTables  & Plugins -->
<script src="assets/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="assets/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="assets/plugins/jszip/jszip.min.js"></script>
<script src="assets/plugins/pdfmake/pdfmake.min.js"></script>
<script src="assets/plugins/pdfmake/vfs_fonts.js"></script>
<script src="assets/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="assets/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="assets/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<script>
	/* const d = new Date();
	console.log(d); */
	
	/* var previewNode = document.querySelector("#template");
	previewNode.id = "";
	var previewTemplate = previewNode.parentNode.innerHTML;
	previewNode.parentNode.removeChild(previewNode); */
	
	
	/*var previewNodepmtbp = document.querySelector("#templatepmtbp");
	previewNodepmtbp.id = "";
	var previewTemplatepmtbp = previewNodepmtbp.parentNode.innerHTML;
	previewNodepmtbp.parentNode.removeChild(previewNodepmtbp);*/
	
	const saveBtn = document.querySelector('#savelog');
	let name = 'tmplog';
	saveBtn.addEventListener('click', function(){
	  
	  var tempLink = document.createElement("a");
	  let textArea = document.querySelector("#error-log");
	  var str = textArea.innerHTML;
	  str = str.replace(/<br\s*[\/]?>/gi, "\n");
	  var taBlob = new Blob([str], {type: 'text/plain'});
	  tempLink.setAttribute('href', URL.createObjectURL(taBlob));
	  tempLink.setAttribute('download', `${name.toLowerCase()}.txt`);
	  tempLink.click();
	  
	  URL.revokeObjectURL(tempLink.href);
	  //console.log(textArea.innerHTML);
	});
	
	
	/* var myDropzone = new Dropzone(document.body, { // Make the whole body a dropzone
		url: "upfile.php", // Set the url
		thumbnailWidth: 80,
		thumbnailHeight: 80,
		parallelUploads: 20,
		previewTemplate: previewTemplate,
		acceptedFiles: ".xls,.xlsx",
		autoQueue: false, // Make sure the files aren't queued until manually added
		previewsContainer: "#previews", // Define the container to display the previews
		clickable: ".fileinput-button", // Define the element that should be used as click trigger to select files.
		maxFiles:1,
		init: function() {
			  this.on("maxfilesexceeded", function(file) {
					this.removeAllFiles();
					this.addFile(file);
			  });
			  //startmon();
		}
	}) */
	
	/*var myDropzonepmtbp = new Dropzone(document.body, { // Make the whole body a dropzone
		url: "upfilepermitbp.php", // Set the url
		thumbnailWidth: 80,
		thumbnailHeight: 80,
		parallelUploads: 20,
		previewTemplate: previewTemplatepmtbp,
		acceptedFiles: ".xls,.xlsx",
		autoQueue: false, // Make sure the files aren't queued until manually added
		previewsContainer: "#previewspmtbp", // Define the container to display the previews
		clickable: ".fileinput-button", // Define the element that should be used as click trigger to select files.
		maxFiles:1,
		init: function() {
			  this.on("maxfilesexceeded", function(file) {
					this.removeAllFiles();
					this.addFile(file);
			  });
			  //startmon();
		}
	})*/

	/* myDropzone.on("addedfile", function(file) {
		// Hookup the start button
		//file.previewElement.querySelector(".start").onclick = function() { myDropzone.enqueueFile(file) }
		document.querySelector("#actions .start").onclick = function() {
			myDropzone.enqueueFiles(myDropzone.getFilesWithStatus(Dropzone.ADDED));
			console.log(myDropzone.files[0].upload['filename']);
		}
		document.querySelector("#actions .cancel").onclick = function() {
			myDropzone.removeAllFiles(true)
			document.querySelector("#action .process").setAttribute("disabled", "disabled")
		}
		document.querySelector(".delete").onclick = function() {
			//console.log(myDropzone.files[0].upload['filename']);
			
			const xhttp = new XMLHttpRequest();
			xhttp.onreadystatechange = function() {
				if (this.readyState == 4 && this.status == 200) {
					document.querySelector(".card-footer").innerHTML = this.responseText;
					//console.log(this.responseText);
				}
			}
			xhttp.open("POST", "upfile.php", false);
			xhttp.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
			xhttp.send("action=deletefile&filedelete="+myDropzone.files[0].upload['filename']);
			myDropzone.removeAllFiles(true);
			document.querySelector("#action .process").setAttribute("disabled", "disabled");
			document.querySelector(".card-footer").innerHTML="";
		}
	}) */
	
	/* myDropzonepmtbp.on("addedfile", function(file) {
		// Hookup the start button
		//file.previewElement.querySelector(".start").onclick = function() { myDropzone.enqueueFile(file) }
		document.querySelector("#actionspmtbp .start").onclick = function() {
			myDropzonepmtbp.enqueueFiles(myDropzonepmtbp.getFilesWithStatus(Dropzone.ADDED));
			console.log(myDropzonepmtbp.files[0].upload['filename']);
		}
		document.querySelector("#actionspmtbp .cancel").onclick = function() {
			myDropzonepmtbp.removeAllFiles(true)
			document.querySelector("#actionpmtbp .process").setAttribute("disabled", "disabled")
		}
		document.querySelector(".delete").onclick = function() {
			//console.log(myDropzone.files[0].upload['filename']);
			
			const xhttp = new XMLHttpRequest();
			xhttp.onreadystatechange = function() {
				if (this.readyState == 4 && this.status == 200) {
					document.querySelector(".card-footer").innerHTML = this.responseText;
					//console.log(this.responseText);
				}
			}
			xhttp.open("POST", "upfilepermitbp.php", false);
			xhttp.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
			xhttp.send("action=deletefile&filedelete="+myDropzonepmtbp.files[0].upload['filename']);
			myDropzonepmtbp.removeAllFiles(true);
			document.querySelector("#actionpmtbp .process").setAttribute("disabled", "disabled");
			document.querySelector(".card-footer").innerHTML="";
		}
	}) */

	// Update the total progress bar
	/* myDropzone.on("totaluploadprogress", function(progress) {
		document.querySelector("#total-progress .progress-bar").style.width = progress + "%"
	}) */
	
	/* myDropzonepmtbp.on("totaluploadprogress", function(progress) {
		document.querySelector("#total-progress .progress-bar").style.width = progress + "%"
	}) */

	/* myDropzone.on("sending", function(file) {
		// Show the total progress bar when upload starts
		document.querySelector("#total-progress").style.opacity = "1"
		// And disable the start button
		//file.previewElement.querySelector(".start").setAttribute("disabled", "disabled")
		
	}) */
	
	/* myDropzonepmtbp.on("sending", function(file) {
		// Show the total progress bar when upload starts
		document.querySelector("#total-progress").style.opacity = "1"
		// And disable the start button
		//file.previewElement.querySelector(".start").setAttribute("disabled", "disabled")
		
	}) */
	

	// Hide the total progress bar when nothing's uploading anymore
	/* myDropzone.on("queuecomplete", function(progress) {
		document.querySelector("#total-progress").style.opacity = "0"
		document.querySelector("#action .process").removeAttribute("disabled")
	}) */
	
	/* myDropzonepmtbp.on("queuecomplete", function(progress) {
		document.querySelector("#total-progress").style.opacity = "0"
		document.querySelector("#action .process").removeAttribute("disabled")
	}) */

	// Setup the buttons for all transfers
	// The "add files" button doesn't need to be setup because the config
	// `clickable` has already been specified.
	/* document.querySelector("#actions .start").onclick = function() {
		myDropzone.enqueueFiles(myDropzone.getFilesWithStatus(Dropzone.ADDED))
	}
	document.querySelector("#action .process").onclick = function() {
		startmon();
		processdoc();		
	}
	document.querySelector("#actions .cancel").onclick = function() {
		myDropzone.removeAllFiles(true)
		document.querySelector("#action .process").setAttribute("disabled", "disabled")
	} */
	
	/* document.querySelector("#actionspmtbp .start").onclick = function() {
		myDropzonepmtbp.enqueueFiles(myDropzonepmtbp.getFilesWithStatus(Dropzone.ADDED))
	}
	document.querySelector("#actionpmtbp .process").onclick = function() {
		startmon();
		processdocpmtbp();		
	}
	document.querySelector("#actionspmtbp .cancel").onclick = function() {
		myDropzonepmtbp.removeAllFiles(true)
		document.querySelector("#action .process").setAttribute("disabled", "disabled")
	} */
	
	function processdoc(){
		var filename=myDropzone.files[0].upload['filename'];
		/*
		const xhttp = new XMLHttpRequest();
		xhttp.onreadystatechange = function() {
			if (this.readyState == 4 && this.status == 200) {
				//document.querySelector(".card-footer").innerHTML = this.responseText;
				//console.log(this.responseText);
			}
		}
		xhttp.open("POST", "upfile.php", false);		
		xhttp.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
		xhttp.send("filename="+filename);*/
		$("#error-log").html('');
		$.ajax({
			url: "upfiletanah.php",
			type: 'post',
			async: true,
			contentType: 'application/x-www-form-urlencoded',
			data: {filename: filename},
			success:function(response){ 
				console.log(response);
				//$("#error-log").val(response);
				$("#error-log").html(response);
			}
		})
	}
	
	function processdocpmtbp(){
		var filename=myDropzonepmtbp.files[0].upload['filename'];
		/*
		const xhttp = new XMLHttpRequest();
		xhttp.onreadystatechange = function() {
			if (this.readyState == 4 && this.status == 200) {
				//document.querySelector(".card-footer").innerHTML = this.responseText;
				//console.log(this.responseText);
			}
		}
		xhttp.open("POST", "upfile.php", false);		
		xhttp.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
		xhttp.send("filename="+filename);*/
		$("#error-log").html('');
		$.ajax({
			url: "upfilepermitbp.php",
			type: 'post',
			async: true,
			contentType: 'application/x-www-form-urlencoded',
			data: {filename: filename},
			success:function(response){ 
				console.log(response);
				//$("#error-log").val(response);
				$("#error-log").html(response);
			}
		})
	}
	
	function msToTime(duration) {
		var milliseconds = parseInt((duration%1000))
			, seconds = parseInt((duration/1000)%60)
			, minutes = parseInt((duration/(1000*60))%60)
			, hours = parseInt((duration/(1000*60*60))%24);

		hours = (hours < 10) ? "0" + hours : hours;
		minutes = (minutes < 10) ? "0" + minutes : minutes;
		seconds = (seconds < 10) ? "0" + seconds : seconds;

		return hours + ":" + minutes + ":" + seconds + "." + milliseconds;
	}
	
	function startmon(){
		//console.log("calling startmon");
		starttime = performance.now();
		timer = window.setInterval(refreshProgress, 100);
	}
	
	function completed() {
      endtime = performance.now();
	  duration = endtime-starttime;
	  duration = msToTime(duration);
	  $("#message").append(". Completed in : "+duration+" seconds.");
      window.clearInterval(timer);
    }
	
	function refreshProgress() {
      // We use Ajax again to check the progress by calling the checker script.
      // Also pass the session id to read the file because the file which storing the progress is placed in a file per session.
      // If the call was success, display the progress bar.
	  
      //$("#message").html(Date());
	  
	  $.ajax({
        url: "progdaemon.php?file=<?php echo session_id() ?>",
        success:function(data){
          $("#moving-progress").html('<div class="progress-bar progress-bar-success" style="width:' + data.percent + '%;"></div>');
          $("#message").html(data.message);
          // If the process is completed, we should stop the checking process.
          if (data.percent == 100) {
            window.clearInterval(timer);
            timer = window.setInterval(completed, 100);
          }
        }
      });
    }
	
</script>
<script>	
  $(document).ready(function() {
    /*
	var apptable = $('#apptable').DataTable({
      "responsive": true, 
	  "autoWidth": false,
	  "dom": 'Bfrtip',
      "buttons": ["excel", "pdf"]
    }).buttons().container().appendTo('#apptable_wrapper .col-md-6:eq(0)');*/
	
	
	
	
	/* var appgrouptable= $('#appgrouptable').DataTable({
		"paging": true,
		"lengthChange": false,
		"searching": false,
		"ordering": true,
		"info": true,
		"autoWidth": false,
		"responsive": true,
	});
	
	$('#appgrouptable').on('click', 'td', function () {
		var name = $('td', this).eq(0).text();
		var data = appgrouptable.row($(this).parents('tr')).data();		
		//$('#appgroup-tab-home').html(data[0]);
		$('#detailAppGroupModal').modal('show');
	});
	
	$('#detailAppGroupModal').on("shown.bs.modal", function () {
		$('#appgroup-tab-home').addClass('active show');
		$('#appgroup-tab-home-tab').addClass('active');
		$('#appgroup-tab-home').attr('aria-selected', true);
	}); */
	
	var doctanahlisttable= $('#doctanahlisttable').DataTable({
		"paging": true,
		"lengthChange": true,
		"searching": true,
		"ordering": true,
		"info": true,
		"autoWidth": true,
		"responsive": false,
		"scrollX":true
	});	
	
	
	$('#doctanahlisttable').on('click', 'td', function () {
		var data = doctanahlisttable.row($(this).parents('tr')).data();
		//var name = $('td', this).eq(0).text();   
		var win = window.open('?pg=datatanahdetail/view/'+data[0], '_blank');
		if (win) {
			//Browser has allowed it to be opened
			win.focus();
		} else {
			//Browser has blocked it
			alert('Please allow popups for this website');
		}		
	});
	
	var docpermitlisttable= $('#docpermitlisttable').DataTable({
		"paging": true,
		"lengthChange": true,
		"searching": true,
		"ordering": true,
		"info": true,
		"autoWidth": true,
		"responsive": false,
		"scrollX":true
	});	
	
	
	$('#docpermitlisttable').on('click', 'td', function () {
		var data = docpermitlisttable.row($(this).parents('tr')).data();
		//var name = $('td', this).eq(0).text();   
		var win = window.open('?pg=datapermitbpdetail/view/'+data[0], '_blank');
		if (win) {
			//Browser has allowed it to be opened
			win.focus();
		} else {
			//Browser has blocked it
			alert('Please allow popups for this website');
		}		
	});
	
	var tableselectcomp= $('#tabselectcomp').DataTable(
	{
		columns: [{ width: '15%' }, { width: '70%' }, { width: '15%' },],
		"pageLength": 5,
		"lengthChange": false,
		paging: true,
		info: false
	});
	
	$('#searchCompanyModal').on("shown.bs.modal", function () {
		$('#tabselectcomp').on('click', 'td', function () {
			var data = tableselectcomp.row($(this).parents('tr')).data();
			$('#searchCompany').val(data[0]);
			$('#searchCompanyText').val(data[1]);
			$('#searchCompanyModal').modal('hide'); 
		});
	});
	
	var tableselectfolder= $('#tabselectfolder').DataTable(
	{
		columns: [{ width: '20%' }, { width: '65%' }, { width: '15%' },],
		"pageLength": 5,
		"lengthChange": false,
		paging: true,
		info: false
	});
	
	$('#searchIDModal').on("shown.bs.modal", function () {
		$('#tabselectfolder').on('click', 'td', function () {
			var data = tableselectfolder.row($(this).parents('tr')).data();
			$('#searchIDFolder').val(data[0]);
			$('#searchIDModal').modal('hide'); 
		});
	});
	
	/* $('#detailAppListModal').on("shown.bs.modal", function () {
		$('#app-tab-home').addClass('active show');
		$('#app-tab-home-tab').addClass('active');
		$('#app-tab-home').attr('aria-selected', true);
		$('#app-tab-config').removeClass('active show');
		$('#app-tab-config-tab').removeClass('active');
		$('#app-tab-config').attr('aria-selected', false);
	});
	$('#detailAppListModal').on("hidden.bs.modal", function () {
		$('#app-tab-home').addClass('active show');
		$('#app-tab-home-tab').addClass('active');
		$('#app-tab-home').attr('aria-selected', true);
		$('#app-tab-config').removeClass('active show');
		$('#app-tab-config-tab').removeClass('active');
		$('#app-tab-config').attr('aria-selected', false);
	}); */
	
	$("#example1").DataTable({
      "responsive": true, "lengthChange": true, "autoWidth": false,
	  dom:'lBfrtip',
      "buttons": ["excel", "pdf"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
	
	//Initialize Select2 Elements
    //$('.select2').select2();

    //Initialize Select2 Elements
    $('#province').select2({
      theme: 'bootstrap4',
	  dropdownCssClass: 'smallSelect',
	  ajax: {
		url: 'core.php',
		type: 'get',
		dataType: 'json',
		data: function (params) {
		  var query = {
			endpoint:"getprovince",
			province_q: params.term
		  }		  
		  return query;
		},
		processResults: function (data) {
		  //console.log(data);
		  // Transforms the top-level key of the response object from 'items' to 'results'
		   return {
			results: $.map(data.items, function (item) {
                return {
                    text: item.name,
                    id: item.id
                }
            })
		  };
		}
	  }
    });
	
	$('#citykab').select2({
      theme: 'bootstrap4',
	  dropdownCssClass: 'smallSelect',
	  tags: true
    });
		
	$('#citykabname').select2({
      theme: 'bootstrap4',	  
	  dropdownCssClass: 'smallSelect',
	  ajax: {
		url: 'core.php',
		type: 'get',
		dataType: 'json',
		data: function (params) {
		  var province = $('#province').find(":selected").text();
		  var citykab = $('#citykab').find(":selected").text();
		  var query = {
			endpoint:"getcitykabname",
			province_q: province,
			citykab: citykab,
			citykabname:params.term
		  }		  
		  return query;
		},
		processResults: function (data) {
		  //console.log(data);
		  // Transforms the top-level key of the response object from 'items' to 'results'
		   return {
			//results: data.items
			results: $.map(data.items, function (item) {
                return {
                    text: item.name,
                    id: item.id
                }
            })
		  };
		}
	  }
	  
    });
	
	$('#kecname').select2({
      theme: 'bootstrap4',
	  dropdownCssClass: 'smallSelect',	  
	  ajax: {
		url: 'core.php',
		type: 'get',
		dataType: 'json',
		data: function (params) {
		  var province = $('#province').find(":selected").text();
		  var citykab = $('#citykab').find(":selected").text();
		  var citykabname = $('#citykabname').find(":selected").text();
		  var query = {
			endpoint:"getkecname",
			province_q: province,
			citykab: citykab,
			citykabname:citykabname,
			kecname:params.term
		  }		  
		  return query;
		},
		processResults: function (data) {
		  //console.log(data);
		  // Transforms the top-level key of the response object from 'items' to 'results'
		   return {
			//results: data.items
			results: $.map(data.items, function (item) {
                return {
                    text: item.name,
                    id: item.id
                }
            })
		  };
		}
	  }
	  
    });
	
	$('#kelname').select2({
      theme: 'bootstrap4',	  
	  dropdownCssClass: 'smallSelect',
	  ajax: {
		url: 'core.php',
		type: 'get',
		dataType: 'json',
		data: function (params) {
		  var province = $('#province').find(":selected").text();
		  var citykab = $('#citykab').find(":selected").text();
		  var citykabname = $('#citykabname').find(":selected").text();
		  var kecname = $('#kecname').find(":selected").text();
		  var query = {
			endpoint:"getkelname",
			province_q: province,
			citykab: citykab,
			citykabname:citykabname,
			kecname:kecname,
			kelname:params.term
		  }		  
		  return query;
		},
		processResults: function (data) {
		  //console.log(data);
		  // Transforms the top-level key of the response object from 'items' to 'results'
		   return {
			//results: data.items
			results: $.map(data.items, function (item) {
                return {
                    text: item.name,
                    id: item.id
                }
            })
		  };
		}
	  }
	  
    });
  });
</script>
</body>
</html>
<?php
}
else{
	session_destroy(); //destroy the session
	header("location:login.php"); 
	exit();
}
?>

