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
  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="assets/img/DA_Icon.ico?v=2">
  <link rel="shortcut icon" type="image/x-icon" href="assets/img/DA_Icon.ico?v=2">
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="assets/plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Line Awesome -->
  <link rel= "stylesheet" href= "assets/plugins/line-awesome/1.3.0/css/line-awesome.css" >
  <!-- Tempusdominus Bootstrap 4 -->
  <!-- <link rel="stylesheet" href="assets/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css"> -->
  <!-- DateTimePicker -->
  <link rel="stylesheet" href="assets/plugins/datetimepicker/bootstrap-datetimepicker.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="assets/plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="assets/dist/css/adminlte.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker
  <link rel="stylesheet" href="assets/plugins/daterangepicker/daterangepicker.css"> -->
  <!-- summernote -->
  <link rel="stylesheet" href="assets/plugins/summernote/summernote-bs4.min.css">
  <!-- select2 -->
  <link rel="stylesheet" href="assets/plugins/select2/select2.min.css">
  <link rel="stylesheet" href="assets/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
    <link rel="stylesheet" href="assets/plugins/sweetalert2/sweetalert2.min.css">
  <style>
  .smallSelect{
	  font-size:10pt;
  }
  .select2-results__option {
	  font-size:10pt;
  }
  .select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered {
	  font-size:10pt;
  }
  [data-notify] { z-index: 9999 !important; }
	
  #tablemasteraccess {
	table-layout: fixed;
	width: 100% !important;
	}

	#tablemasteraccess td, #tablemasteraccess th {
	overflow: hidden;
	text-overflow: ellipsis;
	white-space: nowrap;
	}

	#tablemasteraccess td.text-truncate-cell {
	max-width: 0;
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
<body class="hold-transition sidebar-mini sidebar-collapse layout-fixed accent-primary">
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
	  <!-- <button id="dev_mode" type="button" aria-label="Auto-fill this form with test data (no PDF required)" title="Auto-fill this form with test data (no PDF required)"><span class="dev-label">DEV</span></button> -->
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
            <span>Welcome, <?php  echo $_SESSION['userid'];?>&nbsp;</span>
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
    <a href="#" class="brand-link">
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
		  <?php 	$sql="SELECT * from dbo.BOF_Fn_Get_Data_Menu('".$app_name."','".$_SESSION['userid']."') order by Menu_Seqn";
				$res=runSQL_srv($sql);
				while($row =  $res->fetch( PDO::FETCH_ASSOC )) {
					$sqlev="SELECT * from dbo.BOF_Fn_Get_Data_Event_By_Menu('".$app_name."','".$_SESSION['userid']."','".$row['MenuCd']."')  order by Event_Seqn";				
					$resev=runSQL_srv($sqlev);
		  ?>		
          <li class="nav-item">
            <a href="<?php  echo $row['Menu_Url'];?>" class="nav-link">
              <i class="nav-icon <?php  echo $row['Menu_Icon'];?>"></i>
			  <p>
                <?php  
				echo $row['Menu_Name'];
				if($row['Menu_Event']=='Y'){
				?>
				<i class="fas fa-angle-left right"></i>
				<?php }?>
              </p>
            </a>
			<?php  if($row['Menu_Event']=='Y'){ ?>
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
                <a href="<?php  echo $rowev['Event_Url'];?>" class="nav-link">
                  <p class="ml-2"><?php  echo $rowev['Event_Name'];?></p>
				  <?php  if($rowcount>0){?>
				  <i class="right fas fa-angle-left"></i>
				  <?php  }?>
                </a>
				 <?php  if($rowcount>0){?>
				<ul class="nav nav-treeview">
				  <?php  while($rowsubev =  $ressubev->fetch( PDO::FETCH_ASSOC )) {?>
                  <li class="nav-item">
                    <a href="index.php<?php  echo $rowsubev['Event_Url'];?>" class="nav-link">
                      <i class="far fa-dot-circle nav-icon"></i>
					  <p><?php  echo $rowsubev['SubEvent_Name'];?></p>
                    </a>
                  </li>
				  <?php  }?>
                </ul>
				<?php  }?>
              </li>
			  <?php  }?>
            </ul>
			<?php 
				}
			}
			?>
          </li>                 
		  <?php  }?>
            </ul>
          </li>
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
		if (isset($_GET['pg']) && $_GET['pg'] !== '') {
			$page = explode("/", $_GET['pg']);

			// allow only safe page names
			$mainPage = preg_replace('/[^A-Za-z0-9_-]/', '', $page[0]);
			$targetFile = __DIR__ . "/" . $mainPage . ".php";
	?>
	<div class="content-wrapper">
			<?php
			if ($mainPage === '' || !is_file($targetFile)) {
				http_response_code(404);
				include "url_not_found.php";
			} else {
				if (!empty($page[1])) {
					if (!empty($page[2])) {
						includeWithVariables($mainPage . '.php', array('action' => $page[1], 'id' => $page[2]));
					} else {
						includeWithVariables($mainPage . '.php', array('id' => $page[1]));
				}
				} else {
					include $mainPage . ".php";
				}
			}
	?>
			</div>
			<?php
		} else {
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
<!-- Bootstrap Notify -->
<script src="assets/plugins/bootstrap-notify/bootstrap-notify.min.js"></script>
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
<!-- Tempusdominus Bootstrap 4
<script src="assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script> -->
<!-- DateTimePicker -->
<script src="assets/plugins/datetimepicker/bootstrap-datetimepicker.min.js"></script>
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
<!-- Bootbox Alert -->
<script src="assets/js/bootbox.js"></script>
<!-- SweetAlert2 -->
<script src="assets/plugins/sweetalert2/sweetalert2.min.js"></script>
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
	if(document.querySelector("#savelog")){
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
	}
	
	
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
	
	/* function processdoc(){
		var filename=myDropzone.files[0].upload['filename'];
		
		$("#error-log").html('');
		$.ajax({
			url: "upfiletanah.php",
			//url: "upfiletanahval.php",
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
	} */
	
	/* function processdocpmtbp(){
		var filename=myDropzonepmtbp.files[0].upload['filename'];
		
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
				//$("#message").append("Finished");
				$("#error-log").html(response);
			}
		})
	} */
	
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
	
	/* function startmon(){
		//console.log("calling startmon");
		starttime = performance.now();
		timer = window.setInterval(refreshProgress, 100);
	}
	
	function completed() {
      endtime = performance.now();
	  duration = endtime-starttime;
	  duration = msToTime(duration);
	  $("#message").append("<br>Completed in : "+duration+" seconds.");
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
    } */
	
</script>
<script>	
  var viewflag;
//   $(document).on('focus',"#tglterbit", function(){
// 		$(this).datetimepicker({
// 				format: 'DD-MM-YYYY',
// 				icons: {
// 					time: "la la-clock-o",
// 					date: "la la-calendar",
// 					up: "la la-arrow-up",
// 					down: "la la-arrow-down",
// 					previous: "la la-chevron-left",
// 					next: "la la-chevron-right",
// 					today: "la la-calendar-check-o",
// 					clear: "la la-trash-o"
// 				},
// 		})
//   });
  
  $(document).on('focus',"#tglmsber", function(){
		$(this).datetimepicker({
				format: 'DD-MM-YYYY',
				icons: {
					time: "la la-clock-o",
					date: "la la-calendar",
					up: "la la-arrow-up",
					down: "la la-arrow-down",
					previous: "la la-chevron-left",
					next: "la la-chevron-right",
					today: "la la-calendar-check-o",
					clear: "la la-trash-o"
				},
		})
  });
  
  $(document).on('focus',"#Tmp_Col_Datetime1", function(){
		$(this).datetimepicker({
				format: 'DD-MM-YYYY',
				icons: {
					time: "la la-clock-o",
					date: "la la-calendar",
					up: "la la-arrow-up",
					down: "la la-arrow-down",
					previous: "la la-chevron-left",
					next: "la la-chevron-right",
					today: "la la-calendar-check-o",
					clear: "la la-trash-o"
				},
		})
  });
  
  $(document).on('focus',"#Tmp_Col_Datetime2", function(){
		$(this).datetimepicker({
				format: 'DD-MM-YYYY',
				icons: {
					time: "la la-clock-o",
					date: "la la-calendar",
					up: "la la-arrow-up",
					down: "la la-arrow-down",
					previous: "la la-chevron-left",
					next: "la la-chevron-right",
					today: "la la-calendar-check-o",
					clear: "la la-trash-o"
				},
		})
  });
  
  $(document).on('focus',"#Tmp_Col_Datetime1_edit", function(){
		$(this).datetimepicker({
				format: 'DD-MM-YYYY',
				icons: {
					time: "la la-clock-o",
					date: "la la-calendar",
					up: "la la-arrow-up",
					down: "la la-arrow-down",
					previous: "la la-chevron-left",
					next: "la la-chevron-right",
					today: "la la-calendar-check-o",
					clear: "la la-trash-o"
				},
		})
  });
  
  $(document).on('focus',"#Tmp_Col_Datetime2_edit", function(){
		$(this).datetimepicker({
				format: 'DD-MM-YYYY',
				icons: {
					time: "la la-clock-o",
					date: "la la-calendar",
					up: "la la-arrow-up",
					down: "la la-arrow-down",
					previous: "la la-chevron-left",
					next: "la la-chevron-right",
					today: "la la-calendar-check-o",
					clear: "la la-trash-o"
				},
		})
  });
  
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
	
	// AUDIT TRAIL TABLE
	var audittrail= 
	$('#audittrail').DataTable({
		createdRow: function(row, data, dataIndex) {
        	$(row).css('cursor', 'pointer');
    	},
        processing: true,
        serverSide: true,
		order: [[0, 'asc']],
        ajax: {
            url: 'API/api_audittrail.php', // Replace with the path to your server-side script
            type: 'POST',
			data: function(d) {
				d.AT_User = $('#username_audit').val();
				d.Doc_Code = $('#folder_audit').val();
				d.datefrom = $('#datefrom_audit').val(); 
				d.dateto = $('#dateto_audit').val();
        }
        },
    columns: [
        {
            data: null,
            title: 'No',
            orderable: false,
            searchable: false,
			className: 'dt-center',
            render: function (data, type, row, meta) {
                // Calculate the row number based on page and index
                return meta.row + meta.settings._iDisplayStart + 1;
            }
        },
        { data: 'Doc_Code' },
        { data: 'AT_User' },
        { data: 'AT_DB_Name', className: 'dt-center' }, 
        { data: 'AT_Table_Name' },
        { data: 'AT_Host' },
        { data: 'AT_Date', className: 'dt-center' }, 
        { data: 'AT_Action', className: 'dt-center' }
    ]
    });
	// AUDIT TRAIL TABLE
	
	// UPDATED BY NABIL
		var doctanahlisttable= 
	$('#doctanahlisttable').DataTable({
		createdRow: function(row, data, dataIndex) {
        	$(row).css('cursor', 'pointer');
    	},
        processing: true,
        serverSide: true,
		order: [[0, 'asc']],
        ajax: {
            url: 'API/server_processing_v2.php', // Replace with the path to your server-side script
            type: 'POST',
			data: function(d) {
            d.company = $('#ecnametanahlist').val(); // <-- pass selected company
			d.project = $('#project').val();
			d.kecamatan = $('#kecamatantanahlist').val();
			d.project = $('#pcnametanahlist').val();
			d.kotakab = $('#kotakablist').val();
			d.namakotakab = $('#namakotakablist').val();
			d.loklist = $('#loklist').val();
			d.tipedokumenlist = $('#tipedokumenlist').val();
        }
        },
        columns: [
            { data: 'Land_Folder' },
            // { data: 'Peta_Bidang' },
            { data: 'Land_SLI' },
            { data: 'Land_Doc_No_DKM' },
            { data: 'Owner_Name' },
            { data: 'Land_City_Kab_Name' },
            { data: 'Land_Kec' },
            { data: 'Land_EC_Loc_Name' },
            { data: 'Land_PC_Loc_Name' },
                   { 
            data: 'Land_Area',
            render: function(data, type, row) {
                // Format Land_Area with comma style like Excel (e.g. 1234567.89 -> 1,234,567.89)
                var num = typeof data === 'string' ? parseFloat(data.replace(/[,.]/g, function(m){return m === ',' ? '.' : '';})) : data;
                if (!isNaN(num)) {
                    return num.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                }
                return data;
            },
            className: 'dt-right'
        },
            { data: 'Land_Loc_Doc' },
            { data: 'Land_Cancel_Remarks' },
            { data: 'actions', orderable: false, searchable: false }
        ]
    });

		var docpermitlisttable= 
		$('#docpermitlisttable').DataTable({
			createdRow: function(row, data, dataIndex) {
				$(row).css('cursor', 'pointer');
			},
			processing: true,
			serverSide: true,
			order: [[0, 'asc']],
        ajax: {
            url: 'API/server_processing_v3.php', // Replace with the path to your server-side script
            type: 'POST',
			data: function(d) {
            d.company = $('#ecnametanahlist').val(); // <-- pass selected company
			d.project = $('#project').val();
			d.kecamatan = $('#kecamatantanahlist').val();
			d.project = $('#pcnametanahlist').val();
			d.kotakab = $('#kotakablist').val();
			d.namakotakab = $('#namakotakablist').val();
			d.loklist = $('#loklist').val();
			d.tipedokumenlist = $('#tipedokumenlist').val();
        }
        },
        columns: [
            { data: 'Land_Folder' , className: 'text-center align-middle' },
            { data: 'Land_SLI', className: 'text-center align-middle' },
            { data: 'Land_EC_Loc_Name', className: 'align-middle'},
            { data: 'Land_PC_Loc_Name', className: 'align-middle'},
            { data: 'Land_Doc_Group_Name', className: 'align-middle'},
            { data: 'DocName', className: 'align-middle'},
            { data: 'DocNo', className: 'align-middle'},
            { data: 'Land_Loc_Doc', className: 'text-center align-middle' },
            { data: 'Land_Doc_Auth', className: 'text-center align-middle' },
            { data: 'actions', orderable: false, searchable: false, className: 'text-center align-middle' }
        ]
		});


	// TABLE PARTIAL
		var lendcreatetable= 
			$('#lendcreatetable').DataTable({
				createdRow: function(row, data, dataIndex) {
					$(row).css('cursor', 'pointer');
				},
				processing: true,
				serverSide: true,
				order: [[0, 'asc']],
				ajax: {
					url: 'API/server_processing_lend_create.php', // Replace with the path to your server-side script
					type: 'POST',
					data: function(d) {
					d.company = $('#ecnametanahlist').val(); // <-- pass selected company
					d.project = $('#project').val();
					d.kecamatan = $('#kecamatantanahlist').val();
					d.project = $('#pcnametanahlist').val();
					d.kotakab = $('#kotakablist').val();
					d.namakotakab = $('#namakotakablist').val();
					d.loklist = $('#loklist').val();
					d.tipedokumenlist = $('#tipedokumenlist').val();
				}
				},
				columns: [
					{ data: 'Land_Folder', className: 'text-center align-middle' },
					// { data: 'Peta_Bidang' },
					{ data: 'Land_SLI', className: 'text-center align-middle' },
					{ data: 'Land_Doc_No_DKM', className: 'text-center align-middle' },
					{ data: 'Owner_Name' , className: 'align-middle'},
					{ data: 'Land_City_Kab_Name' , className: 'align-middle'},
					{ data: 'Land_Kec' , className: 'align-middle'},
					{ data: 'Land_EC_Loc_Name' , className: 'align-middle'},
					{ data: 'Land_PC_Loc_Name' , className: 'align-middle'},
						{ 
					data: 'Land_Area',
					render: function(data, type, row) {
						// Format Land_Area with comma style like Excel (e.g. 1234567.89 -> 1,234,567.89)
						var num = typeof data === 'string' ? parseFloat(data.replace(/[,.]/g, function(m){return m === ',' ? '.' : '';})) : data;
						if (!isNaN(num)) {
							return num.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
						}
						return data;
					},
					className: 'dt-right align-middle'
				},
					{ data: 'Land_Loc_Doc' , className: 'align-middle'},
					{ data: 'Land_Cancel_Remarks' , className: 'align-middle'},
					{ data: 'actions', orderable: false, searchable: false ,  className: 'text-center align-middle'}
				]
		});

		$(document).on('click', '#get_partial', function() {
			// Get the folder value from the row
			var rowData = $(this).closest('tr').find('td').map(function() {
				return $(this).text();
			}).get();
			var folder = rowData[0]; // Adjust index if needed

			// Fetch partial list via AJAX
			$.ajax({
				url: 'API/get_partial.php',
				type: 'POST',
				data: { folder: folder },
				success: function(response) {
					$('#partialModalLabel').text('Partial List (' + $.trim(folder) + ')');
					$('#partialModal .modal-body').html(response);

					if ($.fn.DataTable.isDataTable('#partial_table')) {
						$('#partial_table').DataTable().destroy();
					}

					$('#partial_table').DataTable({
						paging: false,
						lengthChange: true,
						searching: true,
						ordering: true,
						info: false,
						autoWidth: true,
						responsive: false
					});

					$('#partialModal').modal('show');
				}
			});
		});

		// Place this in get_partial.php, after the table is rendered
		$('#insert_checked_summary').on('click', function() {
			var checkedRows = [];
			$('input.get_summary:checked').each(function() {
				var $tr = $(this).closest('tr');
				checkedRows.push({
					Land_Folder: $tr.find('.Land_Folder').text(),
					Jenis: $tr.find('.Jenis').text(),
					Detail: $tr.find('.Detail').text(),
					Document_Number: $tr.find('.Document_Number').text(),
					Keterangan: $tr.find('.Keterangan').text(),
					Tanggal_Terbit: $tr.find('.Tanggal_Terbit').text(),
					Tanggal_Expired: $tr.find('.Tanggal_Expired').text(),
					Luasan: $tr.find('.Luasan').text(),
					Attachment: $tr.find('.Attachment').html()
				});
			});
			// Call parent function to insert rows
			window.parent.insertPartialToSummary(checkedRows);
			// Optionally close modal
			window.parent.$('#partialModal').modal('hide');
		});

		$(document).off('partialSummarySelected.indexMain').on('partialSummarySelected.indexMain', function(e, row) {
    if (!row) return;

    function getRowKeyFromSummaryRow($tr) {
        var key = $.trim($tr.find('.row_key_partial').val() || '');
        if (key) return key;

        return [
            $.trim($tr.find('td').eq(1).text()),
            $.trim($tr.find('td').eq(2).text()),
            $.trim($tr.find('td').eq(3).text()),
            $.trim($tr.find('td').eq(4).text()),
            $.trim($tr.find('td').eq(6).text())
        ].join('|');
    }

function getIncomingRowKey(row) {
    if (row.rowKey) return row.rowKey;   // ← add this line
    return [
        $.trim(row.Land_Folder || ''),
        $.trim(row.Jenis || ''),
        $.trim(row.Detail || ''),
        $.trim(row.Document_Number || ''),
        $.trim(row.Tanggal_Terbit || '')
    ].join('|');
}

    function buildActionCell(row) {
        return `
            <input type="hidden" class="row_key_partial" value="${getIncomingRowKey(row)}">
            <input type="hidden" class="DP_Group_Code_partial" value="${row.DP_Group_Code_partial || ''}">
            <input type="hidden" class="Col_Name1_partial" value="${row.Col_Name1_partial || ''}">
            <input type="hidden" class="DP_Detail_Code_partial" value="${row.DP_Detail_Code_partial || ''}">
            <input type="hidden" class="Detail_Seqn_partial" value="${row.Detail_Seqn_partial || ''}">
            <button class="btn btn-danger btn-sm delete-summary-row" type="button"><i class="fas fa-trash"></i></button>
        `;
    }

    function renumberSummaryRows() {
        if ($.fn.DataTable.isDataTable('#lend_create_summary')) {
            var table = $('#lend_create_summary').DataTable();

            table.rows().every(function(index) {
                var data = this.data();
                data[0] = index + 1;
                this.data(data);
            });

            table.draw(false);
            return;
        }

        $('#lend_create_summary tbody tr').each(function(index) {
            $(this).find('td').eq(0).text(index + 1);
        });
    }

    var rowKey = getIncomingRowKey(row);
    var isDt = $.fn.DataTable.isDataTable('#lend_create_summary');

    if (isDt) {
        var table = $('#lend_create_summary').DataTable();

        if (row.checked) {
            var exists = false;

            table.rows().every(function() {
                var $tr = $(this.node());
                if (getRowKeyFromSummaryRow($tr) === rowKey) {
                    exists = true;
                    return false;
                }
            });

            if (!exists) {
                table.row.add([
                    table.rows().count() + 1,
                    row.Land_Folder || '',
                    row.Jenis || '',
                    row.Detail || '',
                    row.Document_Number || '',
                    row.Keterangan || '',
                    row.Tanggal_Terbit || '',
                    row.Tanggal_Expired || '',
                    row.Luasan || '',
                    row.Attachment || '',
                    buildActionCell(row)
                ]).draw(false);

                renumberSummaryRows();
            }
        } else {
            table.rows().every(function() {
                var $tr = $(this.node());
                if (getRowKeyFromSummaryRow($tr) === rowKey) {
                    this.remove();
                }
            });

            table.draw(false);
            renumberSummaryRows();
        }

        return;
    }

    var $tbody = $('#lend_create_summary tbody');

    if (row.checked) {
        var exists = false;

        $tbody.find('tr').each(function() {
            if (getRowKeyFromSummaryRow($(this)) === rowKey) {
                exists = true;
                return false;
            }
        });

        if (!exists) {
            var rowNo = $tbody.find('tr').length + 1;
            var $tr = $('<tr>');
            $tr.append('<td class="text-center">' + rowNo + '</td>');
            $tr.append('<td class="text-center">' + (row.Land_Folder || '') + '</td>');
            $tr.append('<td>' + (row.Jenis || '') + '</td>');
            $tr.append('<td>' + (row.Detail || '') + '</td>');
            $tr.append('<td>' + (row.Document_Number || '') + '</td>');
            $tr.append('<td>' + (row.Keterangan || '') + '</td>');
            $tr.append('<td class="text-center">' + (row.Tanggal_Terbit || '') + '</td>');
            $tr.append('<td class="text-center">' + (row.Tanggal_Expired || '') + '</td>');
            $tr.append('<td>' + (row.Luasan || '') + '</td>');
            $tr.append('<td>' + (row.Attachment || '') + '</td>');
            $tr.append('<td class="text-center">' + buildActionCell(row) + '</td>');
            $tbody.append($tr);

            renumberSummaryRows();
        }
    } else {
        $tbody.find('tr').each(function() {
            if (getRowKeyFromSummaryRow($(this)) === rowKey) {
                $(this).remove();
            }
        });

        renumberSummaryRows();
    }
});
	// This will work for both plain tables and DataTables
$(document).off('click.deleteSummary.indexMain').on('click.deleteSummary.indexMain', '.delete-summary-row', function() {
    var $tr = $(this).closest('tr');
    var rowKey = $.trim($tr.find('.row_key_partial').val() || '');

    if (!rowKey && $.fn.DataTable.isDataTable('#lend_create_summary')) {
        var table = $('#lend_create_summary').DataTable();
        var rowData = table.row($tr).data() || [];
        var actionHtml = rowData[10] || '';
        var $tmp = $('<div>').html(actionHtml);
        rowKey = $.trim($tmp.find('.row_key_partial').val() || '');
    }

    if (rowKey) {
        var checkedRows = JSON.parse(localStorage.getItem('checkedRows') || '{}');
        delete checkedRows[rowKey];
        localStorage.setItem('checkedRows', JSON.stringify(checkedRows));

        $('.get_summary').each(function() {
            var $row = $(this).closest('tr');
            var currentKey = $.trim($row.find('.partial_row_uid').val() || '');
            if (currentKey === rowKey) {
                $(this).prop('checked', false);
                return false;
            }
        });
    }

    if ($.fn.DataTable.isDataTable('#lend_create_summary')) {
        var table = $('#lend_create_summary').DataTable();
        table.row($tr).remove().draw(false);

        table.rows().every(function(index) {
            var data = this.data();
            data[0] = index + 1;
            this.data(data);
        });
        table.draw(false);
    } else {
        $tr.remove();
        $('#lend_create_summary tbody tr').each(function(index) {
            $(this).find('td').eq(0).text(index + 1);
        });
    }

    var total = $('.get_summary').length;
    var checked = $('.get_summary:checked').length;

    $('#selectAllFile')
        .prop('checked', total > 0 && checked === total)
        .prop('indeterminate', checked > 0 && checked < total);
});

$(document).off('click.deleteAllSummary').on('click.deleteAllSummary', '#delete-all-summary', function() {
    localStorage.removeItem('checkedRows');

    // Uncheck all partial checkboxes in the modal (if open)
    $('.get_summary').prop('checked', false);
    $('#selectAllFile').prop('checked', false).prop('indeterminate', false);

    // Clear DataTables internal state if initialized
    if ($.fn.DataTable && $.fn.DataTable.isDataTable('#lend_create_summary')) {
        $('#lend_create_summary').DataTable().clear().draw(false);
    }
    // Always wipe the DOM too (rows added via plain append won't be in DT's state)
    $('#lend_create_summary tbody').empty();
});
	// TABLE PARTIAL
			
// INI CONTOH EXPORT PDF AND EXCEL
if (
    typeof audittrail !== 'undefined' &&
    $.fn.DataTable.isDataTable('#audittrail')
) {
    if (!audittrail.buttons || !audittrail.buttons().count()) {
        new $.fn.dataTable.Buttons(audittrail, {
            buttons: [
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fas fa-file-pdf"></i> Export PDF',
                    className: 'btn btn-danger btn-sm',
                    orientation: 'landscape',
                    pageSize: 'A4',
                    exportOptions: {
                        columns: ':visible:not(:last-child)'
                    }
                },
                {
                    extend: 'excelHtml5',
                    text: '<i class="fas fa-file-excel"></i> Export Excel',
                    className: 'btn btn-success btn-sm',
                    exportOptions: {
                        columns: ':visible:not(:last-child)'
                    },
                    // Set excel export language to English
                    customize: function (xlsx) {
                        var sheet = xlsx.xl.worksheets['sheet1.xml'];
                        // Set the language code for the sheet (en-US)
                        $(sheet).find('worksheet').attr('xmlns:lang', 'en-US');
                    }
                }
            ]
        });
    }
    if (audittrail.buttons && audittrail.buttons().count()) {
        audittrail
            .buttons(0, null)
            .container()
            .appendTo('#audittrail_wrapper .col-md-6:eq(0)');
    }
    $('#audittrail_length').remove();

    // Add custom "Show entries" dropdown with 'ALL' option
	
    $('#audittrail_wrapper .dataTables_filter').before(
        `<div id="custom_audittrail_length" class="dataTables_length" style="margin-left:-640px;margin-top:0px;position: absolute;">
            <label>Show 
                <select id="custom_audittrail_entries" class="custom-select custom-select-sm form-control form-control-sm" style="width:auto;display:inline-block;">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="-1">ALL</option>
                </select> entries
            </label>
        </div>`
    );

    // Set initial value to current page length
	$('#audittrail_wrapper .dataTables_filter').css('float', 'right').css('display', 'flex').css('align-items', 'center');
$('#custom_audittrail_length').css({
    'position': 'static',
    'margin-left': '10px',
    'margin-top': '0',
    'display': 'inline-block'
});
$('#custom_audittrail_length').appendTo('#audittrail_wrapper .dataTables_filter');
    $('#custom_audittrail_entries').val(audittrail.page.len());

    // On change, update DataTable page length
    $('#custom_audittrail_entries').on('change', function () {
        var val = parseInt($(this).val(), 10);
        audittrail.page.len(val).draw();
    });
	
}
if (
    typeof doctanahlisttable !== 'undefined' &&
    $.fn.DataTable.isDataTable('#doctanahlisttable')
) {
$('#doctanahlisttable_length').remove();
	// EXPORT EXCEL BY ENTRIES
    if (!doctanahlisttable.buttons || !doctanahlisttable.buttons().count()) {
        new $.fn.dataTable.Buttons(doctanahlisttable, {
            buttons: [
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fas fa-file-pdf"></i> Export PDF',
                    className: 'btn btn-danger btn-sm',
                    orientation: 'landscape',
                    pageSize: 'A4',
                    exportOptions: {
                        columns: ':visible:not(:last-child)'
                    }
                },
                {
                    extend: 'excelHtml5',
                    text: '<i class="fas fa-file-excel"></i> Export Excel',
                    className: 'btn btn-success btn-sm',
                    action: function (e, dt, button, config) {
                        // Get current filters/search (including search, filter, etc)
                        var params = doctanahlisttable.ajax.params();
                        // Open export in new tab with all filtered data (not just current page)
                        window.open('API/datatanahlist_export.php?' + $.param(params), '_blank');
                    },
                    exportOptions: {
                        columns: ':visible:not(:last-child)'
                    },
                    customize: function (xlsx) {
                        var sheet = xlsx.xl.worksheets['sheet1.xml'];
                        $(sheet).find('worksheet').attr('xmlns:lang', 'en-US');
                    }
                }
            ]
        });
    }
	    if (doctanahlisttable.buttons && doctanahlisttable.buttons().count()) {
        doctanahlisttable
            .buttons(0, null)
            .container()
            .appendTo('#doctanahlisttable_wrapper .col-md-6:eq(0)');
    }
	// $('<button type="button" class="btn btn-sm btn-success mb-2" id="exportAllExcel"><i class="fas fa-file-excel"></i> Export</button>')
    // .prependTo('#doctanahlisttable_wrapper .col-md-6:eq(0)');


// EXPORT ALL EXCEL
// if ($('#exportExcelLoading').length === 0) {
//     $('body').append('<div id="exportExcelLoading" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;z-index:9999;background:rgba(255,255,255,0.7);text-align:center;"><div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);font-size:1.5em;"><span class="spinner-border text-success"></span><br>Processing export, please wait...</div></div>');
// }


$('#exportAllExcel').on('click', function () {
    $('#exportExcelLoading').show();
    var params = doctanahlisttable.ajax.params();
    // Create a hidden iframe to trigger download without leaving the page
    var $iframe = $('<iframe>', { style: 'display:none;' }).appendTo('body');
    $iframe.on('load', function () {
        // Hide loading after some delay (download should have started)
        setTimeout(function () {
            $('#exportExcelLoading').hide();
            $iframe.remove();
        }, 2000);
    });
    $iframe.attr('src', 'API/datatanahlist_export.php?' + $.param(params));
});
// On click, export all filtered data (not just shown entries)
$('#exportAllExcel').on('click', function () {
    var params = doctanahlisttable.ajax.params(); // get current filters/search
    window.open('API/datatanahlist_export.php?' + $.param(params), '_blank');
});
    if (doctanahlisttable.buttons && doctanahlisttable.buttons().count()) {
        doctanahlisttable
            .buttons(0, null)
            .container()
            .appendTo('#doctanahlisttable_wrapper .col-md-6:eq(0)');
    }

    // Add custom "Show entries" dropdown with 'ALL' option
	// SHOW ENTRIES
    $('#doctanahlisttable_wrapper .dataTables_filter').before(
        `<div id="custom_doctanahlisttable_length" class="dataTables_length" style="margin-left:-640px;margin-top:0px;position: absolute;">
            <label>Show 
                <select id="custom_doctanahlisttable_entries" class="custom-select custom-select-sm form-control form-control-sm" style="width:auto;display:inline-block;">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="-1">ALL</option>
                </select> entries
            </label>
        </div>`
    );

    // // Set initial value to current page length
    $('#custom_doctanahlisttable_entries').val(doctanahlisttable.page.len());

    // On change, update DataTable page length
    $('#custom_doctanahlisttable_entries').on('change', function () {
        var val = parseInt($(this).val(), 10);
        doctanahlisttable.page.len(val).draw();
    });
}
// INI CONTOH EXPORT PDF AND EXCEL


	$('#ecnametanahlist, #kotakablist, #kecamatantanahlist, #pcnametanahlist, #namakotakablist, #loklist, #tipedokumenlist').on('change', function() {
        doctanahlisttable.ajax.reload();
    });

	$('#username_audit, #folder_audit, #datefrom_audit, #dateto_audit').on('change', function() {
        audittrail.ajax.reload();
    });

		$("#doctanahlisttable tbody").on("click", "tr", function (e) {
		// Prevent action if clicking on a button inside the row
		if (!$(e.target).hasClass('btn')) {
			var data = doctanahlisttable.row(this).data();
			var res = data.Land_Folder;
			var id = data.ID || data['ID'] || data[0];
			//var name = $('td', this).eq(0).text();   
			var win = window.open('?pg=datatanahdetail/view/'+res, '_blank');
			if (win) {
				//Browser has allowed it to be opened
				win.focus();
			} else {
				//Browser has blocked it
				// alert('Please allow popups for this website');
			}
		}
	});

		// $('#ecnametanahlist').on('change', function(){
		// 	doctanahlisttable.ajax.reload();
		// });

		// $('#kecamatantanahlist').on('change', function(){
		// 	doctanahlisttable.ajax.reload();
		// });

		// $('#kotakablist').on('change', function(){
		// 	doctanahlisttable.ajax.reload();
		// });

		// $('#namakotakablist').on('change', function(){
		// 	doctanahlisttable.ajax.reload();
		// });

		// $('#tipedokumenlist').on('change', function(){
		// 	doctanahlisttable.ajax.reload();
		// });

		// $('#loklist').on('change', function(){
		// 	doctanahlisttable.ajax.reload();
		// });

		$('#ecnametanahlist').select2({
      theme: 'bootstrap4',
	  dropdownCssClass: 'smallSelect',	  
	  ajax: {
		url: 'core.php',
		type: 'get',
		dataType: 'json',
		data: function (params) {
		  var query = {
			endpoint:"geteclist",
			ecname:params.term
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

	// AUDIT TRAIL
	$('#username_audit').select2({
      theme: 'bootstrap4',
	  dropdownCssClass: 'smallSelect',	  
	  ajax: {
		url: 'core.php',
		type: 'get',
		dataType: 'json',
		data: function (params) {
		  var query = {
			endpoint:"getusernameaudit",
			username_audit:params.term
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

	$('#folder_audit').select2({
      theme: 'bootstrap4',
	  dropdownCssClass: 'smallSelect',	  
	  ajax: {
		url: 'core.php',
		type: 'get',
		dataType: 'json',
		data: function (params) {
		  var query = {
			endpoint:"getfolderaudit",
			folder:params.term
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
	// AUDIT TRAIL

	$('#loklist').select2({
      theme: 'bootstrap4',
	  dropdownCssClass: 'smallSelect',	  
	  ajax: {
		url: 'core.php',
		type: 'get',
		dataType: 'json',
		data: function (params) {
		  var query = {
			endpoint:"getloklist",
			loklist:params.term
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

	$('#namakotakablist').select2({
      theme: 'bootstrap4',
	  dropdownCssClass: 'smallSelect',	  
	  ajax: {
		url: 'core.php',
		type: 'get',
		dataType: 'json',
		data: function (params) {
		  var query = {
			endpoint:"getnamakotakab",
			namakotakab:params.term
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

	$('#tipedokumenlist').select2({
      theme: 'bootstrap4',
	  dropdownCssClass: 'smallSelect',	  
	  ajax: {
		url: 'core.php',
		type: 'get',
		dataType: 'json',
		data: function (params) {
		  var query = {
			endpoint:"getdokumenlist",
			tipedokumenlist:params.term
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

	$('#kotakablist').select2({
      theme: 'bootstrap4',
	  dropdownCssClass: 'smallSelect',	  
	  ajax: {
		url: 'core.php',
		type: 'get',
		dataType: 'json',
		data: function (params) {
		  var query = {
			endpoint:"getkotakablist",
			kotakab:params.term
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

	$('#kecamatantanahlist').select2({
      theme: 'bootstrap4',
	  dropdownCssClass: 'smallSelect',	  
	  ajax: {
		url: 'core.php',
		type: 'get',
		dataType: 'json',
		data: function (params) {
		  //var ecname = $('#ecnametanahlist').find(":selected").val();
		  var query = {
			endpoint:"getkecamatantanahlist",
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
	// UPDATED BY NABIL
	
	$("#doctanahlisttable tbody").on("click", ".deltanah", function (e) {
		var data = doctanahlisttable.row($(this).parents('tr')).data();
		bootbox.confirm({
			title: "Peringatan!",
			message: "Hapus data ini? ",
			buttons: {
				confirm: {
					label: 'Ya',
					className: 'btn-success'
				},
				cancel: {
					label: 'Tidak',
					className: 'btn-danger'
				}
			},
			callback: function (result) {
				if(result==true){
					//console.log('Data akan dihapus!');
					// OLD ONE
					// var param=data[0];
					// OLD ONE
					var param = data.Land_Folder;
					$.ajax({
						url: 'core.php',
						type: 'get',
						data: {savedata:'delheadertanah', param:param},
						//dataType : 'json',
						success: function(response){
							bootbox.alert({
								title: "Informasi",
								message: response,
								callback: function () {
									location.reload();
								}
							});
						}
					});
				}
				else{
					//console.log('Data tidak jadi dihapus!');
				}
			}
		});
	});
	
	//$("#docsupportlisttable tbody").on("click", ".deldptanah", function (e) {
	$(".deldptanah").on("click", function (e) {
		//var data = docsupportlisttable.row($(this).parents('tr')).data();
		var param=$(this).data("id")		
		bootbox.confirm({
			title: "Peringatan!",
			message: "Hapus data ini? ",
			buttons: {
				confirm: {
					label: 'Ya',
					className: 'btn-success'
				},
				cancel: {
					label: 'Tidak',
					className: 'btn-danger'
				}
			},
			callback: function (result) {
				if(result==true){
					//console.log('Data akan dihapus!');
					$.ajax({
						url: 'core.php',
						type: 'get',
						data: {savedata:'deldptanah', param:param},
						//dataType : 'json',
						success: function(response){
							bootbox.alert({
								title: "Informasi",
								message: response,
								callback: function () {
									location.reload();
								}
							});
						}
					});
				}
				else{
					//console.log('Data tidak jadi dihapus!');
				}
			}
		});
	});
	
	$("#docpermitlisttable tbody").on("click", ".delpermitbp", function (e) {
		var data = docpermitlisttable.row($(this).parents('tr')).data();
		bootbox.confirm({
			title: "Peringatan!",
			message: "Hapus data ini? ",
			buttons: {
				confirm: {
					label: 'Ya',
					className: 'btn-success'
				},
				cancel: {
					label: 'Tidak',
					className: 'btn-danger'
				}
			},
			callback: function (result) {
				if(result==true){
					//console.log('Data akan dihapus!');
					var param=data[0];					
					$.ajax({
						url: 'core.php',
						type: 'get',
						data: {savedata:'delpermitbp', param:param},
						//dataType : 'json',
						success: function(response){
							bootbox.alert({
								title: "Informasi",
								message: response,
								callback: function () {
									location.reload();
								}
							});
						}
					});
				}
				else{
					//console.log('Data tidak jadi dihapus!');
				}
			}
		});
	});
	
	$('.edittanah').click(function(event) { 
        event.stopPropagation(); 
    });
	
	$('.viewdoclist').click(function(event) { 
        var param=$(this).attr('data-id');
		$.ajax({
			url: 'core.php',
			type: 'get',
			data: {savedata:'getdocattachlist', param:param},
			//dataType : 'json',
			success: function(response){ 
				$('#modalbodydoclist').html(response);
				$('#docpendukunglist').modal('show');
			}
		});
		//$('#modalbodydoclist').html($(this).attr('data-id'));
		//$('#docpendukunglist').modal('show');
		//console.log($(this).attr('data-id'));
    });
	
	$("#docpermitlisttable tbody").on("click", "tr", function (e) {
		// Prevent action if clicking on a button inside the row
		if (!$(e.target).hasClass('btn')) {
			var data = docpermitlisttable.row(this).data();
			var res = data.Land_Folder;
			var id = data.ID || data['ID'] || data[0];
			//var name = $('td', this).eq(0).text();   
			var win = window.open('?pg=datapermitbpdetail/view/'+res, '_blank');
			if (win) {
				//Browser has allowed it to be opened
				win.focus();
			} else {
				//Browser has blocked it
				// alert('Please allow popups for this website');
			}
		}
	});	
	
	
	// $("#docpermitlisttable tbody").on("click", ".disp", function (e) {
	// 	if(!$(e.target).hasClass('btn') ){
	// 		var data = docpermitlisttable.row($(this).parents('tr')).data();
	// 		//var name = $('td', this).eq(0).text();   
	// 		var win = window.open('?pg=datapermitbpdetail/view/'+data[0], '_blank');
	// 		if (win) {
	// 			//Browser has allowed it to be opened
	// 			win.focus();
	// 		} else {
	// 			//Browser has blocked it
	// 			alert('Please allow popups for this website');
	// 		}
	// 	}
	// });	
	
	$('.editpermitbp').click(function(event) { 
        event.stopPropagation(); 
    });
	
	$('.viewtanahfile').click(function() { 
        var param=$(this).attr('data-id');
		console.log(param);
		//event.stopPropagation();
		// AJAX request
		$.ajax({
			url: 'core.php',
			type: 'get',
			data: {savedata: "getattachedfile",param:param},
			//dataType : 'json',
			success: function(response){ 
				//$('.modal-body').html(response);
				var now = new Date().getTime(); // cache buster
				var embedcnt = '<input type="hidden" id="fileid" name="fileid" value="'+param+'"><embed type="application/pdf" src="'+response+'?v='+now+'" frameborder="0" zoom="" width="100%" height="600px">';
				$('#modalbodytanahdoc').html(embedcnt);
			}
		});
		$('#docview').modal('show');
		//console.log(param);
		//event.stopPropagation();
    });

	// function getrefdoc(callback) {
	// 	var param=$('.viewrefdoc').attr('data-id');
	// 	$.ajax({
	// 		url: 'core.php',
	// 		type: 'get',
	// 		data: {savedata: "getrefdoc",param:param},
	// 		dataType: 'json',
	// 		success: function(response) {
	// 			callback(response);
	// 		}
	// 	});
	// }

	// function getrefdoc(param, callback) {
	// 	$.ajax({
	// 		url: 'core.php',
	// 		data: { savedata: "getrefdoc", id: param },
	// 		dataType: 'json',
	// 		success: function(data) {
	// 			callback(data);
	// 		}
	// 	});
	// }

	// $('.viewrefdoc').on('click', function() {
	// 	var param = $(this).data('id');
	// 	getrefdoc(param, function(response) {
	// 		// build and show modal here using response
	// 	});
	// });

	$('.viewrefdoc').click(function() { 
		$('#refdocview').modal('show');
	});
	// $('.viewrefdoc').click(function() { 
	// 	$('#refdocview').modal('show');
	// 	var param = $(this).data('id'); // or .attr('data-id')
	// 	var response = getrefdoc(param); // Should return an array of objects

	// 	// If response is not an array, try to parse it
	// 	if (typeof response === 'string') {
	// 		try { response = JSON.parse(response); } catch (e) {}
	// 	}

	// 	var html = '<table class="table table-bordered table-sm"><thead><tr>';
	// 	// Get table headers from the first object
	// 	if (response.length > 0 && typeof response[0] === 'object') {
	// 		for (var key in response[0]) {
	// 			html += '<th>' + key + '</th>';
	// 		}
	// 		html += '</tr></thead><tbody>';
	// 		// Loop through each object and print its values
	// 		for (var i = 0; i < response.length; i++) {
	// 			html += '<tr>';
	// 			for (var key in response[i]) {
	// 				html += '<td>' + response[i][key] + '</td>';
	// 			}
	// 			html += '</tr>';
	// 		}
	// 	} else {
	// 		// Fallback for simple arrays
	// 		html += '<tr><th>Value</th></tr></thead><tbody>';
	// 		for (var i = 0; i < response.length; i++) {
	// 			html += '<tr><td>' + response[i] + '</td></tr>';
	// 		}
	// 	}
	// 	html += '</tbody></table>';
	// 	$('#modalbodyrefdoc').html(html);
	// });
	// // MODAL REFDOC
		// $('.viewrefdoc').click(function() { 
		// 	var param = $(this).data('id'); // or .attr('data-id')
		// 	$.ajax({
		// 		url: 'core.php',
		// 		type: 'GET',
		// 		data: { id: param },
		// 		dataType: 'json',
		// 		success: function(response) {
		// 			// var html = '<table class="table table-bordered table-sm"><tbody>';
		// 			// for (var i = 0; i < response.length; i++) {
		// 			// 	html += '<tr><td>' + response[i] + '</td></tr>';
		// 			// }
		// 			// html += '</tbody></table>';
		// 			// // $('#modalbodyrefdoc').html(html);
		// 			$('#refdocview').modal('show');
		// 		}
		// 	});
		// });
	// MODAL REFDOC
	
	$('.viewpermitfile').click(function() { 
        var param=$(this).attr('data-id');
		// AJAX request
		$.ajax({
			url: 'core.php',
			type: 'get',
			data: {savedata: "getattachedfile",param:param},
			//dataType : 'json',
			success: function(response){ 
				//$('.modal-body').html(response);
				console.log(response);
				var embedcnt='<input type="hidden" id="fileid" name="fileid" value="'+param+'"><embed type="application/pdf" src="'+response+'" frameborder="0" zoom="" width="100%" height="600px">';
				$('#modalbodypermitdoc').html(embedcnt);
			}
		});
		
		//var embedcnt='<embed type="application/pdf" src="'+response+'" frameborder="0" zoom="" width="100%" height="600px">';
		//$('#modalbodypermitdoc').html(embedcnt);
		$('#docview').modal('show');
		//console.log(param);
		//event.stopPropagation(); 
    });
	
	$('#docview').on("hidden.bs.modal", function () {
		var param=$('#fileid').val();
		$.ajax({
			url: 'core.php',
			type: 'get',
			data: {savedata: "deltempfile",param:param},
			//dataType : 'json',
			success: function(response){ 
				//$('.modal-body').html(response);
				console.log(response);
				var embedcnt='<embed type="application/pdf" src="'+response+'" frameborder="0" zoom="" width="100%" height="600px">';
				$('#modalbodypermitdoc').html(embedcnt);
			}
		});
	});
	
	//$('#revModal').on("shown.bs.modal", function () {
		//var fileurl=$('.viewpermitfile').attr('data-id');
		//console.log(fileurl);
		//<embed type="application/pdf" src="" frameborder="0" zoom="" width="100%" height="600px" onerror="this.onerror=null; this.src='../dist/img/file-not-found.jpg'">
		//$('#modalbodypermitdoc').html(fullpath);
	//});
	
	var docsupportlisttable= $('#docsupportlisttable').DataTable({
		"paging": true,
		"lengthChange": true,
		"searching": true,
		"ordering": true,
		"order":[],
		"info": true,
		"autoWidth": true,
		"responsive": false,
		"scrollX":true,
		"columnDefs": [
		{"className": "dt-center", "targets": "_all"},
		{
			"targets": [ 0 ],
			"visible": false
		},
		{
			"targets": [ 2 ],
			"visible": false
		},
		{
			"targets": [ 3 ],
			"visible": false
		}
		]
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
			if($('#searchCompany').length){
				$('#searchCompany').val(data[0]);
				$('#searchCompanyText').val(data[1]);
				doctanahlisttable.columns(6).search(data[1]).draw();
			}
			else{
				$('#searchCompanyPBP').val(data[0]);
				$('#searchCompanyTextPBP').val(data[1]);
				docpermitlisttable.columns(2).search(data[1]).draw();
			}
			$('#searchCompanyModal').modal('hide'); 
		});
	});
	
	var tableselectfolder= $('#tabselectfolder').DataTable(
	{
		"pageLength": 5,
		"lengthChange": false,
		paging: true,
		info: false
	});
	
	$('#searchIDModal').on("shown.bs.modal", function () {
		$('#tabselectfolder').on('click', 'td', function () {
			var data = tableselectfolder.row($(this).parents('tr')).data();
			if($('#searchIDFolder').length){
				$('#searchIDFolder').val(data[0]);
				doctanahlisttable.columns(0).search(data[0]).draw(); 
			}
			else{
				$('#searchIDFolderPBP').val(data[0]);
				docpermitlisttable.columns(0).search(data[0]).draw();
			}
			$('#searchIDModal').modal('hide'); 
		});
	});
	
	$('#searchCompanyText').on('change', function(){
		console.log(this.value);
		doctanahlisttable.columns(6).search(this.value).draw();   
	});
	
	$('#searchCompanyTextPBP').on('change', function(){
		console.log(this.value);
		docpermitlisttable.columns(2).search(this.value).draw();   
	})
	
	$('#searchIDFolder').on('change', function(){
		console.log(this.value);
		doctanahlisttable.columns(0).search(this.value).draw();   
	});
	
	$('#searchIDFolderPBP').on('change', function(){
		console.log(this.value);
		docpermitlisttable.columns(0).search(this.value).draw();   
	});
	
	$('#searchDocGroup').on('change', function(){
		console.log(this.value);
		docsupportlisttable.columns(0).search(this.value).draw();   
	});
	
	$('#searchDocDetail').on('change', function(){
		console.log(this.value);
		docsupportlisttable.columns(1).search(this.value).draw();   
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
	
	$('#province').on('select2:select', function (e) {
      $('#citykabname').val('').trigger('change.select2');
	  if( $('#citykabnametext').length ) {
		  $('#citykabnametext').val('');
	  }
	  if( $('#kecnametext').length ) {
		  $('#kecnametext').val('');
	  }
	  if( $('#kelnametext').length ) {
		  $('#kelnametext').val('');
	  }
	  if( $('#kecname').length ) {
		  $('#kecname').val('').trigger('change.select2');
	  }
	  if( $('#kelname').length ) {
		  $('#kelname').val('').trigger('change.select2');
	  }
		if($('#formdatatanahadd').length){
			var coledit = $('#formdatatanahadd').find(':input[type="text"],:input[type="number"],select').filter('[required]');
		}
		else if($('#formdatatanahedit').length){
			var coledit = $('#formdatatanahedit').find(':input[type="text"],:input[type="number"],select').filter('[required]');
		}
		var errorfield=0;
		if(coledit!== undefined){
			coledit.each(function(index, element) {
				inputtype = $(this).prop('tagName');
				attrname = $(this).attr('name');
				coledit.each(function(index, element) {
					var isReq = $(element).is(':required');
					if (isReq) {
						if(($(element).val()=='')||($(element).val()==null)){
							errorfield++;
							$('#'+($(element).attr('id'))+'_help').html('(*)');
							//$("#adddpbt").prop('disabled', true);
						}
						else{
							//errorfielddp=0;
							$('#'+($(element).attr('id'))+'_help').html('');
							//$("#adddpbt").prop('disabled', false);
						}
					}
				});	
				
				if(errorfield>0) {
					if($("#savetanahadd").length){
						$("#savetanahadd").prop('disabled', true);
					}
					else if($("#savetanahheaderedit").length){
						$("#savetanahheaderedit").prop('disabled', true);
					}
					//console.log("save disabled");
				}
				else{
					if($("#savetanahadd").length){
						$("#savetanahadd").prop('disabled', false);
					}
					else if($("#savetanahheaderedit").length){
						$("#savetanahheaderedit").prop('disabled', false);
					}
					//console.log("save enabled" + ";"+errorfield);
				}
			});
		}
    });
	
	$('#citykab').select2({
      theme: 'bootstrap4',
	  dropdownCssClass: 'smallSelect',
	  tags: true
    });
	
	$('#citykab').on('select2:select', function (e) {
      $('#citykabname').val('').trigger('change.select2');
	  if( $('#citykabnametext').length ) {
		  $('#citykabnametext').val('');
	  }
	  if( $('#kecnametext').length ) {
		  $('#kecnametext').val('');
	  }
	  if( $('#kelnametext').length ) {
		  $('#kelnametext').val('');
	  }
	  if( $('#kecname').length ) {
		  $('#kecname').val('').trigger('change.select2');
	  }
	  if( $('#kelname').length ) {
		  $('#kelname').val('').trigger('change.select2');
	  }
    });
		
	$('#citykabname').select2({
      theme: 'bootstrap4',	  
	  dropdownCssClass: 'smallSelect',
	  ajax: {
		url: 'core.php',
		type: 'get',
		dataType: 'json',
		data: function (params) {
		  if( $('#provincetext').length ) {
			var province = $('#provincetext').val();
			if($('#province').find(":selected").text()){
				province = $('#province').find(":selected").text();
			}
		  }
		  else{
			var province = $('#province').find(":selected").text();
		  }
		  if( $('#citykabtext').length ) {
			var citykab = $('#citykabtext').val();
			if($('#citykab').find(":selected").text()){
				citykab = $('#citykab').find(":selected").text();
			}
		  }
		  else{
			var citykab = $('#citykab').find(":selected").text();
		  }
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
	
	$('#citykabname').on('select2:select', function (e) {
	  if( $('#kecnametext').length ) {
		  $('#kecnametext').val('');
	  }
	  if( $('#kelnametext').length ) {
		  $('#kelnametext').val('');
	  }
	  if( $('#kecname').length ) {
		  $('#kecname').val('').trigger('change.select2');
	  }
	  if( $('#kelname').length ) {
		  $('#kelname').val('').trigger('change.select2');
	  }
		if($('#formdatatanahadd').length){
			var coledit = $('#formdatatanahadd').find(':input[type="text"],:input[type="number"],select').filter('[required]');
		}
		else if($('#formdatatanahedit').length){
			var coledit = $('#formdatatanahedit').find(':input[type="text"],:input[type="number"],select').filter('[required]');
		}
		var errorfield=0;
		if(coledit!== undefined){
			coledit.each(function(index, element) {
				inputtype = $(this).prop('tagName');
				attrname = $(this).attr('name');
				coledit.each(function(index, element) {
					var isReq = $(element).is(':required');
					if (isReq) {
						if(($(element).val()=='')||($(element).val()==null)){
							errorfield++;
						$('#'+($(this).attr('id'))+'_help').html('(*)');
							//$("#adddpbt").prop('disabled', true);
						}
						else{
							//errorfielddp=0;
							$('#'+($(element).attr('id'))+'_help').html('');
							//$("#adddpbt").prop('disabled', false);
						}
					}
				});	
				
				if(errorfield>0) {
					if($("#savetanahadd").length){
						$("#savetanahadd").prop('disabled', true);
					}
					else if($("#savetanahheaderedit").length){
						$("#savetanahheaderedit").prop('disabled', true);
					}
					//console.log("save disabled");
				}
				else{
					if($("#savetanahadd").length){
						$("#savetanahadd").prop('disabled', false);
					}
					else if($("#savetanahheaderedit").length){
						$("#savetanahheaderedit").prop('disabled', false);
					}
					//console.log("save enabled" + ";"+errorfield);
				}
			});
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
		  if( $('#provincetext').length ) {
			var province = $('#provincetext').val();
			if($('#province').find(":selected").text()){
				province = $('#province').find(":selected").text();
			}
		  }
		  else{
			var province = $('#province').find(":selected").text();
		  }
		  if( $('#citykabtext').length ) {
			var citykab = $('#citykabtext').val();
			if($('#citykab').find(":selected").text()){
				citykab = $('#citykab').find(":selected").text();
			}
		  }
		  else{
			var citykab = $('#citykab').find(":selected").text();
		  }
		  if( $('#citykabnametext').length ) {
			var citykabname = $('#citykabnametext').val();
			if($('#citykabname').find(":selected").text()){
				citykabname = $('#citykabname').find(":selected").text();
			}
		  }
		  else{
			var citykabname = $('#citykabname').find(":selected").text();
		  }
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
	
	$('#kecname').on('select2:select', function (e) {
	  if( $('#kelnametext').length ) {
		  $('#kelnametext').val('');
	  }
	  if( $('#kelname').length ) {
		  $('#kelname').val('').trigger('change.select2');
	  }
		if($('#formdatatanahadd').length){
			var coledit = $('#formdatatanahadd').find(':input[type="text"],:input[type="number"],select').filter('[required]');
		}
		else if($('#formdatatanahedit').length){
			var coledit = $('#formdatatanahedit').find(':input[type="text"],:input[type="number"],select').filter('[required]');
		}
		var errorfield=0;
		coledit.each(function(index, element) {
			inputtype = $(this).prop('tagName');
			attrname = $(this).attr('name');
			coledit.each(function(index, element) {
				var isReq = $(element).is(':required');
				if (isReq) {
					if(($(element).val()=='')||($(element).val()==null)){
						errorfield++;
						$('#'+($(this).attr('id'))+'_help').html('(*)');
						//$("#adddpbt").prop('disabled', true);
					}
					else{
						//errorfielddp=0;
						$('#'+($(this).attr('id'))+'_help').html('');
						//$("#adddpbt").prop('disabled', false);
					}
				}
			});	
			
			if(errorfield>0) {
				if($("#savetanahadd").length){
					$("#savetanahadd").prop('disabled', true);
				}
				else if($("#savetanahheaderedit").length){
					$("#savetanahheaderedit").prop('disabled', true);
				}
				//console.log("save disabled");
			}
			else{
				if($("#savetanahadd").length){
					$("#savetanahadd").prop('disabled', false);
				}
				else if($("#savetanahheaderedit").length){
					$("#savetanahheaderedit").prop('disabled', false);
				}
				//console.log("save enabled" + ";"+errorfield);
			}
		});
    });
	
	$('#kelname').select2({
      theme: 'bootstrap4',	  
	  dropdownCssClass: 'smallSelect',
	  ajax: {
		url: 'core.php',
		type: 'get',
		dataType: 'json',
		data: function (params) {
		  if( $('#provincetext').length ) {
			var province = $('#provincetext').val();
			if($('#province').find(":selected").text()){
				province = $('#province').find(":selected").text();
			}
		  }
		  else{
			var province = $('#province').find(":selected").text();
		  }
		  if( $('#citykabtext').length ) {
			var citykab = $('#citykabtext').val();
			if($('#citykab').find(":selected").text()){
				citykab = $('#citykab').find(":selected").text();
			}
		  }
		  else{
			var citykab = $('#citykab').find(":selected").text();
		  }
		  if( $('#citykabnametext').length ) {
			var citykabname = $('#citykabnametext').val();
			if($('#citykabname').find(":selected").text()){
				citykabname = $('#citykabname').find(":selected").text();
			}
		  }
		  else{
			var citykabname = $('#citykabname').find(":selected").text();
		  }
		  if( $('#kecnametext').length ) {
			var kecname = $('#kecnametext').val();
			if($('#kecname').find(":selected").text()){
				kecname = $('#kecname').find(":selected").text();
			}
		  }
		  else{
			var kecname = $('#kecname').find(":selected").text();
		  }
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
	
	$('#kelname').on('select2:select', function (e) {
		if($('#formdatatanahadd').length){
			var coledit = $('#formdatatanahadd').find(':input[type="text"],:input[type="number"],select').filter('[required]');
		}
		else if($('#formdatatanahedit').length){
			var coledit = $('#formdatatanahedit').find(':input[type="text"],:input[type="number"],select').filter('[required]');
		}
		var errorfield=0;
		coledit.each(function(index, element) {
			inputtype = $(this).prop('tagName');
			attrname = $(this).attr('name');
			coledit.each(function(index, element) {
				var isReq = $(element).is(':required');
				if (isReq) {
					if(($(element).val()=='')||($(element).val()==null)){
						errorfield++;
						$('#'+($(this).attr('id'))+'_help').html('(*)');
						//$("#adddpbt").prop('disabled', true);
					}
					else{
						//errorfielddp=0;
						$('#'+($(this).attr('id'))+'_help').html('');
						//$("#adddpbt").prop('disabled', false);
					}
				}
			});	
			
			if(errorfield>0) {
				if($("#savetanahadd").length){
					$("#savetanahadd").prop('disabled', true);
				}
				else if($("#savetanahheaderedit").length){
					$("#savetanahheaderedit").prop('disabled', true);
				}
				//console.log("save disabled");
			}
			else{
				if($("#savetanahadd").length){
					$("#savetanahadd").prop('disabled', false);
				}
				else if($("#savetanahheaderedit").length){
					$("#savetanahheaderedit").prop('disabled', false);
				}
				//console.log("save enabled" + ";"+errorfield);
			}
		});
	});
	
	
	$('#ecname').select2({
      theme: 'bootstrap4',
	  dropdownCssClass: 'smallSelect',	  
	  ajax: {
		url: 'core.php',
		type: 'get',
		dataType: 'json',
		data: function (params) {
		  var query = {
			endpoint:"geteclist",
			ecname:params.term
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
		
	$('#ecnametanahlist').select2({
      theme: 'bootstrap4',
	  dropdownCssClass: 'smallSelect',	  
	  ajax: {
		url: 'core.php',
		type: 'get',
		dataType: 'json',
		data: function (params) {
		  var query = {
			endpoint:"geteclist",
			ecname:params.term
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
	
		
	$('#ecnametanahlist').on('change', function(){
		var q = $('#ecnametanahlist').find(':selected').text();
		if(q=='All'){
			q="";
		}
		console.log(q);
		doctanahlisttable.columns(6).search(q).draw();   
	});

	
	$('#foldertanahlist').select2({
      theme: 'bootstrap4',
	  dropdownCssClass: 'smallSelect',	  
	  ajax: {
		url: 'core.php',
		type: 'get',
		dataType: 'json',
		data: function (params) {
		  var query = {
			endpoint:"getfolderlist",
			doctype:"TNH",
			idfolder:params.term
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
	
		
	$('#foldertanahlist').on('change', function(){
		var q = $('#foldertanahlist').find(':selected').text();
		if(q=='All'){
			q="";
		}
		//console.log(q);
		doctanahlisttable.columns(0).search(q).draw();   
	});
	
	$('#ecnamepermitlist').select2({
      theme: 'bootstrap4',
	  dropdownCssClass: 'smallSelect',	  
	  ajax: {
		url: 'core.php',
		type: 'get',
		dataType: 'json',
		data: function (params) {
		  var query = {
			endpoint:"geteclist",
			ecname:params.term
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
	
		
	$('#ecnamepermitlist').on('change', function(){
		var q = $('#ecnamepermitlist').find(':selected').text();
		if(q=='All'){
			q="";
		}
		//console.log(q);
		docpermitlisttable.columns(2).search(q).draw();   
	});
	
	$('#folderpermitlist').select2({
      theme: 'bootstrap4',
	  dropdownCssClass: 'smallSelect',	  
	  ajax: {
		url: 'core.php',
		type: 'get',
		dataType: 'json',
		data: function (params) {
		  var query = {
			endpoint:"getfolderlist",
			doctype:"PRB",
			idfolder:params.term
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
	
		
	$('#folderpermitlist').on('change', function(){
		var q = $('#folderpermitlist').find(':selected').text();
		if(q=='All'){
			q="";
		}
		//console.log(q);
		docpermitlisttable.columns(0).search(q).draw();   
	});
	
	$('#searchDocGroup').select2({
      theme: 'bootstrap4',
	  dropdownCssClass: 'smallSelect'	  	  
    });
	
	$('#searchDocDetail').select2({
      theme: 'bootstrap4',
	  dropdownCssClass: 'smallSelect'	  	  
    });	
	
	$('#pcname').select2({
      theme: 'bootstrap4',
	  dropdownCssClass: 'smallSelect',	  
	  ajax: {
		url: 'core.php',
		type: 'get',
		dataType: 'json',
		data: function (params) {
		  var ecname = $('#ecname').find(":selected").val();
		  var query = {
			endpoint:"getpclist",
			ecname:ecname,
			pcname:params.term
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
	
	$('#pcnametanahlist').select2({
      theme: 'bootstrap4',
	  dropdownCssClass: 'smallSelect',	  
	  ajax: {
		url: 'core.php',
		type: 'get',
		dataType: 'json',
		data: function (params) {
		  //var ecname = $('#ecnametanahlist').find(":selected").val();
		  var query = {
			endpoint:"getpclistwoecname",
			pcname:params.term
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
	
	$('#pcnametanahlist').on('change', function(){
		var q = $('#pcnametanahlist').find(':selected').text();
		if(q=='All'){
			q="";
		}
		//console.log(q);
		doctanahlisttable.columns(7).search(q).draw();   
	});
	
	$('#pcnamepermitlist').select2({
      theme: 'bootstrap4',
	  dropdownCssClass: 'smallSelect',	  
	  ajax: {
		url: 'core.php',
		type: 'get',
		dataType: 'json',
		data: function (params) {
		  //var ecname = $('#ecnametanahlist').find(":selected").val();
		  var query = {
			endpoint:"getpclistwoecname",
			pcname:params.term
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
	
	$('#pcnamepermitlist').on('change', function(){
		var q = $('#pcnamepermitlist').find(':selected').text();
		if(q=='All'){
			q="";
		}
		//console.log(q);
		docpermitlisttable.columns(3).search(q).draw();   
	});
	
	if(viewflag!='add'){
		//$('#province').next(".select2-container").hide();
		//$('#citykab').next(".select2-container").hide();
		//$('#citykabname').next(".select2-container").hide();
		//$('#kecname').next(".select2-container").hide();
		//$('#kelname').next(".select2-container").hide();
		//$('#ecname').next(".select2-container").hide();
		//$('#pcname').next(".select2-container").hide();
	}
	/* $('#provincetext').on('click', function () {
		if(viewflag=='edit'){			
			//var prov = $('#provincetext').val();
			//$('#province').val('DKI Jakarta').trigger('change');
			//console.log(prov);
			$('#province').next(".select2-container").toggle();
			$('#provincetext').toggle();			
		}
	}); */
	
	/* $('#citykabtext').on('click', function () {
		if(viewflag=='edit'){
			$('#citykab').next(".select2-container").toggle();
			$('#citykabtext').toggle();
		}
	}); */
	
	/* $('#citykabnametext').on('click', function () {
		if(viewflag=='edit'){
			$('#citykabname').next(".select2-container").toggle();
			$('#citykabnametext').toggle();
		}
	}); */
	
	/* $('#kecnametext').on('click', function () {
		if(viewflag=='edit'){
			$('#kecname').next(".select2-container").toggle();
			$('#kecnametext').toggle();
		}
	}); */
	
	/* $('#kelnametext').on('click', function () {
		if(viewflag=='edit'){
			$('#kelname').next(".select2-container").toggle();
			$('#kelnametext').toggle();
		}
	}); */
	
	/* $('#ecnametext').on('click', function () {
		if(viewflag=='edit'){
			$('#ecname').next(".select2-container").toggle();
			$('#ecnametext').toggle();
		}
	});
	
	$('#pcnametext').on('click', function () {
		if(viewflag=='edit'){
			$('#pcname').next(".select2-container").toggle();
			$('#pcnametext').toggle();
		}
	}); */
	
	$('#dp_detail').select2({
      theme: 'bootstrap4',
	  dropdownCssClass: 'smallSelect',
	  ajax: {
		url: 'core.php',
		type: 'get',
		dataType: 'json',
		data: function (params) {
		  var query = {
			endpoint:"getpermitdoctype",
			dp_detail: params.term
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
	
	var docsupportaddtable= $('#docsupportaddtable').DataTable({
		"paging": true,
		"lengthChange": false,
		"searching": true,
		"ordering": false,
		"info": true,
		"autoWidth": true,
		"responsive": false,
		"scrollX":true,
		"order": [],
		"columnDefs": [
		{"className": "dt-center", "targets": "_all"},
		{
			"targets": [ 0 ],
			"visible": false
		},
		{
			"targets": [ 2 ],
			"visible": false
		},
		{
			"targets": [ 11 ],
			"visible": true
		}
		]
	});
	
	$('#savetanahheaderadd').on("click", function (event) {
		var formdata = $('#formdatatanahadd').serialize();
		var resp='';

		// AJAX request
		$.ajax({
			url: 'core.php',
			type: 'post',
			data: formdata,
			//dataType : 'json',
			success: function(response){ 
				//$('.modal-body').html(response);
				//console.log(response);
				resp=response;
				/* var content = {};
				response = response.split(';');
				content.message = response[0];
				content.title = 'Success!';
				content.icon = 'la la-check-circle';				
				content.url = '#';
				content.target = '_blank';

				$.notify(content,{
					type: "success",
					placement: {
						from: "top",
						align: "center"
					},
					time: 500,
				});
				if(response[2]){
					location.href = '?pg=datatanahdetail/edit/'+response[2];
				}
				else{
					location.reload();
				} */
			}
		}).done(function() {
			resp = resp.split(';');
			var content = {};
			content.message = 'Data tersimpan!';
			content.title = 'Success!';
			content.icon = 'la la-check-circle';				
			content.url = '#';
			content.target = '_blank';

			$.notify(content,{
				type: "success",
				placement: {
					from: "top",
					align: "center"
				}
			});
			setTimeout(function() { 
				if(resp[2]){
					location.href = '?pg=datatanahdetail/edit/'+resp[2];
				}
				else{
					location.reload();
				}
			}, 2500);		  
		});			
	});
	
	//var kolomnya = $('#formdatatanah' + ' :input[type="text"],input[type="number"],select' );
	/* var coladd = $('#formdatatanahadd').find(':input[type="text"],:input[type="number"],select');
	coladd.each(function(index, element) {
		var isRequired = $(element).is(':required');
		if (isRequired) {
			//console.log($(this).attr('name'));
			//console.log($(this).prop('tagName'));
			inputtype = $(this).prop('tagName');
			attrname = $(this).attr('name');
			if(inputtype=='INPUT'){
				if($(this).val()==''){
					errorfield++;
					$('#'+($(this).attr('id'))+'_help').html('(*)');
				}
				else{
					$('#'+($(this).attr('id'))+'_help').html('');
				}				
				$(element).on('input',function(e){
					errorfield=0;
					if($(this).val()==''){
						errorfield++;
						$('#'+($(this).attr('id'))+'_help').html('(*)');
					}
					else{
						$('#'+($(this).attr('id'))+'_help').html('');
					}
					if(errorfield>0) {
						//$("#savetanahadd").prop('disabled', true);
						$("#savetanahadd").prop('disabled', true);
					}
					else{
						if(docsupportaddtable.rows().count()<=0){
							$("#savetanahadd").prop('disabled', true);
						}
						else{
							$("#savetanahadd").prop('disabled', false);
						}
					}
				});
				$(element).on('change',function(e){
					errorfield=0;
					if($(this).val()==''){
						errorfield++;
						$('#'+($(this).attr('id'))+'_help').html('(*)');
					}
					else{
						$('#'+($(this).attr('id'))+'_help').html('');
					}
					if(errorfield>0) {
						//$("#savetanahadd").prop('disabled', true);
						$("#savetanahadd").prop('disabled', true);
					}
					else{
						if(docsupportaddtable.rows().count()<=0){
							$("#savetanahadd").prop('disabled', true);
						}
						else{
							$("#savetanahadd").prop('disabled', false);
						}
					}
				});
				if (/tgl/i.test(attrname)){
					$(element).on('dp.change',function(e){
						
						//console.log($(element).val());
						errorfield=0;
						coladd.each(function(index, element) {
							var isReq = $(element).is(':required');
							if (isReq) {
								if(($(this).val()==null)||($(this).val()=='')){
									errorfield++;
									$('#'+($(this).attr('id'))+'_help').html('(*)');
									//$("#adddpbt").prop('disabled', true);
								}
								else{
									//errorfielddp=0;
									$('#'+($(this).attr('id'))+'_help').html('');
									//$("#adddpbt").prop('disabled', false);
								}
							}
						});
						if(errorfield>0) {
							//$("#savetanahadd").prop('disabled', true);
							$("#savetanahadd").prop('disabled', true);
							//console.log("save disabled");
						}
						else{
							if(docsupportaddtable.rows().count()<=0){
								$("#savetanahadd").prop('disabled', true);
							}
							else{
								$("#savetanahadd").prop('disabled', false);
							}
						}
					});
				}
				if(errorfield>0) {
					//$("#savetanahadd").prop('disabled', true);
					$("#savetanahadd").prop('disabled', true);
				}
				else{
					if(docsupportaddtable.rows().count()<=0){
						$("#savetanahadd").prop('disabled', true);
					}
					else{
						$("#savetanahadd").prop('disabled', false);
					}
				}
			}
			else if(inputtype=='SELECT'){
				if(($(this).val()==null)||($(this).val()=='')){
					errorfield++;
					$('#'+($(this).attr('id'))+'_help').html('(*)');
				}
				else{
					$('#'+($(this).attr('id'))+'_help').html('');
				}
				$(element).on('change',function(e){
					errorfield=0;
					if(($(this).val()==null)||($(this).val()=='')){
						errorfield++;
						$('#'+($(this).attr('id'))+'_help').html('(*)');
					}
					else{
						//errorfielddp=0;
						$('#'+($(this).attr('id'))+'_help').html('');
					}
					if(errorfield>0) {
						//$("#savetanahadd").prop('disabled', true);
						$("#savetanahadd").prop('disabled', true);
					}
					else{
						if(docsupportaddtable.rows().count()<=0){
							$("#savetanahadd").prop('disabled', true);
						}
						else{
							$("#savetanahadd").prop('disabled', false);
						}
					}
				});
				if(errorfield>0) {
					//$("#savetanahadd").prop('disabled', true);
					$("#savetanahadd").prop('disabled', true);
				}
				else{
					if(docsupportaddtable.rows().count()<=0){
						$("#savetanahadd").prop('disabled', true);
					}
					else{
						$("#savetanahadd").prop('disabled', false);
					}
				}
			}
		}		
	}); */
	
	var coladd = $('#formdatatanahadd').find(':input[type="text"],:input[type="number"],select').filter('[required]');
	var errorfield=0;
	coladd.each(function(index, element) {
		var isRequired = $(element).is(':required');
		if (isRequired) {
			//console.log($(this).attr('name'));
			//console.log($(this).prop('tagName'));
			inputtype = $(element).prop('tagName');
			attrname = $(element).attr('name');
			
			if(inputtype=='INPUT'){
				coladd.each(function(index, element) {
					var isReq = $(element).is(':required');
					if (isReq) {
						if(($(element).val()=='')||($(element).val()==null)){
							errorfield++;
							$('#'+($(element).attr('id'))+'_help').html('(*)');
							//$("#adddpbt").prop('disabled', true);
						}
						else{
							//errorfielddp=0;
							$('#'+($(element).attr('id'))+'_help').html('');
							//$("#adddpbt").prop('disabled', false);
						}
					}
				});
				$(element).on('input',function(e){
					errorfield=0;
					coladd.each(function(index, element) {
						var isReq = $(element).is(':required');
						if (isReq) {
							if(($(element).val()=='')||($(element).val()==null)){
								errorfield++;
								$('#'+($(this).attr('id'))+'_help').html('(*)');
								//$("#adddpbt").prop('disabled', true);
							}
							else{
								//errorfielddp=0;
								$('#'+($(this).attr('id'))+'_help').html('');
								//$("#adddpbt").prop('disabled', false);
							}
						}
					});
					if(errorfield>0) {
						//$("#savetanahadd").prop('disabled', true);
						$("#savetanahadd").prop('disabled', true);
					}
					else{
						if(docsupportaddtable.rows().count()<=0){
							$("#savetanahadd").prop('disabled', true);
						}
						else{
							$("#savetanahadd").prop('disabled', false);
						}
					}
				});
				$(element).on('change',function(e){
					errorfield=0;
					coladd.each(function(index, element) {
						var isReq = $(element).is(':required');
						if (isReq) {
							if(($(element).val()=='')||($(element).val()==null)){
								errorfield++;
								$('#'+($(this).attr('id'))+'_help').html('(*)');
								//$("#adddpbt").prop('disabled', true);
							}
							else{
								//errorfielddp=0;
								$('#'+($(this).attr('id'))+'_help').html('');
								//$("#adddpbt").prop('disabled', false);
							}
						}
					});
					if(errorfield>0) {
						//$("#savetanahadd").prop('disabled', true);
						$("#savetanahadd").prop('disabled', true);
					}
					else{
						if(docsupportaddtable.rows().count()<=0){
							$("#savetanahadd").prop('disabled', true);
						}
						else{
							$("#savetanahadd").prop('disabled', false);
						}
					}
				});
				if (/tgl/i.test(attrname)){
					$(element).on('dp.change',function(e){
						/* if($(this).val()==''){
							errorfielddp=1;
							$('#'+($(this).attr('id'))+'_help').html('(*)');
							$("#adddpbt").prop('disabled', true);
						}
						else{
							errorfielddp=0;
							$('#'+($(this).attr('id'))+'_help').html('');
							$("#adddpbt").prop('disabled', false);
						} */
						//console.log($(element).val());
						errorfielddp=0;
						coladd.each(function(index, element) {
							var isReq = $(element).is(':required');
							if (isReq) {
								if(($(element).val()=='')||($(element).val()=='')){
									errorfielddp++;
									$('#'+($(this).attr('id'))+'_help').html('(*)');
									//$("#adddpbt").prop('disabled', true);
								}
								else{
									//errorfielddp=0;
									$('#'+($(this).attr('id'))+'_help').html('');
									//$("#adddpbt").prop('disabled', false);
								}
							}
						});
						if(errorfielddp>0) {
							//$("#savetanahadd").prop('disabled', true);
							$("#savetanahadd").prop('disabled', true);
						}
						else{
							if(docsupportaddtable.rows().count()<=0){
								$("#savetanahadd").prop('disabled', true);
							}
							else{
								$("#savetanahadd").prop('disabled', false);
							}
						}
					});
				}
			}
			else if(inputtype=='SELECT'){
				coladd.each(function(index, element) {
					var isReq = $(element).is(':required');
					if (isReq) {
						if(($(element).val()=='')||($(element).val()==null)){
							errorfield++;
							$('#'+($(this).attr('id'))+'_help').html('(*)');
							//$("#adddpbt").prop('disabled', true);
						}
						else{
							//errorfielddp=0;
							$('#'+($(this).attr('id'))+'_help').html('');
							//$("#adddpbt").prop('disabled', false);
						}
					}
				});
				$(element).on('change',function(e){
					errorfield=0;
					coladd.each(function(index, element) {
						var isReq = $(element).is(':required');
						if (isReq) {
							if(($(element).val()=='')||($(element).val()==null)){
								errorfield++;
								$('#'+($(this).attr('id'))+'_help').html('(*)');
								//$("#adddpbt").prop('disabled', true);
							}
							else{
								//errorfielddp=0;
								$('#'+($(this).attr('id'))+'_help').html('');
								//$("#adddpbt").prop('disabled', false);
							}
						}
					});
					if(errorfield>0) {
						//$("#savetanahadd").prop('disabled', true);
						$("#savetanahadd").prop('disabled', true);
					}
					else{
						if(docsupportaddtable.rows().count()<=0){
							$("#savetanahadd").prop('disabled', true);
						}
						else{
							$("#savetanahadd").prop('disabled', false);
						}
					}
				});
				//console.log(errorfield);
			}
			if(errorfield>0) {
				$("#savetanahadd").prop('disabled', true);
			}
			else{
				if(docsupportaddtable.rows().count()<=0){
					$("#savetanahadd").prop('disabled', true);
				}
				else{
					$("#savetanahadd").prop('disabled', false);
				}
			}			
		}
		
	});
	
	var coledit = $('#formdatatanahedit').find(':input[type="text"],:input[type="number"],select').filter('[required]');
	var errorfield=0;
	coledit.each(function(index, element) {
		var isRequired = $(element).is(':required');
		if (isRequired) {
			//console.log($(this).attr('name'));
			//console.log($(this).prop('tagName'));
			inputtype = $(element).prop('tagName');
			attrname = $(element).attr('name');
			
			if(inputtype=='INPUT'){
				coledit.each(function(index, element) {
					var isReq = $(element).is(':required');
					if (isReq) {
						if(($(element).val()=='')||($(element).val()==null)){
							errorfield++;
							$('#'+($(element).attr('id'))+'_help').html('(*)');
							//$("#adddpbt").prop('disabled', true);
						}
						else{
							//errorfielddp=0;
							$('#'+($(element).attr('id'))+'_help').html('');
							//$("#adddpbt").prop('disabled', false);
						}
					}
				});
				$(element).on('input',function(e){
					errorfield=0;
					coledit.each(function(index, element) {
						var isReq = $(element).is(':required');
						if (isReq) {
							if(($(element).val()=='')||($(element).val()==null)){
								errorfield++;
								$('#'+($(this).attr('id'))+'_help').html('(*)');
								//$("#adddpbt").prop('disabled', true);
							}
							else{
								//errorfielddp=0;
								$('#'+($(this).attr('id'))+'_help').html('');
								//$("#adddpbt").prop('disabled', false);
							}
						}
					});
					if(errorfield>0) {
						//$("#savetanahadd").prop('disabled', true);
						$("#savetanahheaderedit").prop('disabled', true);
						//console.log("save disabled");
					}
					else{
						$("#savetanahheaderedit").prop('disabled', false);
						//console.log("save enabled" + ";"+errorfield);
					}
				});
				$(element).on('change',function(e){
					errorfield=0;
					coledit.each(function(index, element) {
						var isReq = $(element).is(':required');
						if (isReq) {
							if(($(element).val()=='')||($(element).val()==null)){
								errorfield++;
								$('#'+($(this).attr('id'))+'_help').html('(*)');
								//$("#adddpbt").prop('disabled', true);
							}
							else{
								//errorfielddp=0;
								$('#'+($(this).attr('id'))+'_help').html('');
								//$("#adddpbt").prop('disabled', false);
							}
						}
					});
					if(errorfield>0) {
						//$("#savetanahadd").prop('disabled', true);
						$("#savetanahheaderedit").prop('disabled', true);
						//console.log("save disabled");
					}
					else{
						$("#savetanahheaderedit").prop('disabled', false);
						//console.log("save enabled" + ";"+errorfield);
					}
				});
				if (/tgl/i.test(attrname)){
					$(element).on('dp.change',function(e){
						/* if($(this).val()==''){
							errorfielddp=1;
							$('#'+($(this).attr('id'))+'_help').html('(*)');
							$("#adddpbt").prop('disabled', true);
						}
						else{
							errorfielddp=0;
							$('#'+($(this).attr('id'))+'_help').html('');
							$("#adddpbt").prop('disabled', false);
						} */
						//console.log($(element).val());
						errorfielddp=0;
						coledit.each(function(index, element) {
							var isReq = $(element).is(':required');
							if (isReq) {
								if(($(element).val()=='')||($(element).val()=='')){
									errorfielddp++;
									$('#'+($(this).attr('id'))+'_help').html('(*)');
									//$("#adddpbt").prop('disabled', true);
								}
								else{
									//errorfielddp=0;
									$('#'+($(this).attr('id'))+'_help').html('');
									//$("#adddpbt").prop('disabled', false);
								}
							}
						});
						if(errorfielddp>0) {
							//$("#savetanahadd").prop('disabled', true);
							$("#savetanahheaderedit").prop('disabled', true);
						}
						else{
							if(docsupportaddtable.rows().count()<=0){
								$("#savetanahheaderedit").prop('disabled', true);
						}
						else{
							$("#savetanahheaderedit").prop('disabled', false);
							}
						}
					});
				}
			}
			else if(inputtype=='SELECT'){
				coledit.each(function(index, element) {
					var isReq = $(element).is(':required');
					if (isReq) {
						if(($(element).val()=='')||($(element).val()==null)){
							errorfield++;
							$('#'+($(this).attr('id'))+'_help').html('(*)');
							//$("#adddpbt").prop('disabled', true);
						}
						else{
							//errorfielddp=0;
							$('#'+($(this).attr('id'))+'_help').html('');
							//$("#adddpbt").prop('disabled', false);
						}
					}
				});
				$(element).on('change',function(e){
					errorfield=0;
					coledit.each(function(index, element) {
						var isReq = $(element).is(':required');
						if (isReq) {
							if(($(element).val()=='')||($(element).val()==null)){
								errorfield++;
								$('#'+($(this).attr('id'))+'_help').html('(*)');
								//$("#adddpbt").prop('disabled', true);
							}
							else{
								//errorfielddp=0;
								$('#'+($(this).attr('id'))+'_help').html('');
								//$("#adddpbt").prop('disabled', false);
							}
						}
					});
					if(errorfield>0) {
						//$("#savetanahadd").prop('disabled', true);
						$("#savetanahheaderedit").prop('disabled', true);
						//console.log("save disabled");
					}
					else{
						$("#savetanahheaderedit").prop('disabled', false);
						//console.log("save enabled" + ";"+errorfield);
					}
				});
				//console.log(errorfield);
			}
			if(errorfield>0) {
				//$("#savetanahadd").prop('disabled', true);
				$("#savetanahheaderedit").prop('disabled', true);
				//console.log("save disabled");
			}
			else{
				$("#savetanahheaderedit").prop('disabled', false);
				//console.log("save enabled" + ";"+errorfield);
			}			
		}
		
	});
	
	$('#savetanahheaderedit').on("click", function (event) {
			var $btn = $(this);
			var $form = $('#formdatatanahedit');
			// validate required fields before sending
			var errorfield = 0;
			$form.find(':input[type="text"],:input[type="number"],select').each(function() {
				if ($(this).is(':required')) {
					var val = $(this).val();
					var empty = (val === null || $.trim(val) === '');
					$('#' + $(this).attr('id') + '_help').html(empty ? '(*)' : '');
					if (empty) { errorfield++; }
				}
			});
			if (errorfield > 0) {
				$.notify({message: 'Mohon lengkapi field yang wajib diisi (*)', title: 'Error!', icon: 'la la-times-circle'}, {type: "danger", placement: {from: "top", align: "center"}});
				return;
			}
			$btn.prop('disabled', true);
			$.ajax({
				url: 'core.php',
				type: 'post',
				data: $form.serialize()
			}).done(function(response) {
				var resp = $.trim(response);
				var failed = (resp.indexOf('Error') === 0 || resp.indexOf('tersimpan') === -1);
				$.notify({message: resp, title: failed ? 'Error!' : 'Success!', icon: failed ? 'la la-times-circle' : 'la la-check-circle'}, {type: failed ? "danger" : "success", placement: {from: "top", align: "center"}});
				if (failed) {
					$btn.prop('disabled', false);
				} else {
					setTimeout(function() { location.reload(); }, 2500);
				}
			}).fail(function(xhr) {
				$.notify({message: 'Error! Save Data Failed (' + xhr.status + ')', title: 'Error!', icon: 'la la-times-circle'}, {type: "danger", placement: {from: "top", align: "center"}});
				$btn.prop('disabled', false);
			});
		});

		$.fn.toggleDPInputAdd = function (colNow) {
		if(jQuery.inArray("Tmp_Col_Varchar1", colNow) !== -1){
			$("#Tmp_Col_Varchar1").prop('disabled', false);
		}
		else{
			$("#Tmp_Col_Varchar1").prop('disabled', true);
		}
		if(jQuery.inArray("Tmp_Col_Varchar2", colNow) !== -1){
			$("#Tmp_Col_Varchar2").prop('disabled', false);
		}
		else{
			$("#Tmp_Col_Varchar2").prop('disabled', true);
		}
		if(jQuery.inArray("Tmp_Col_Datetime1", colNow) !== -1){
			$("#Tmp_Col_Datetime1").prop('disabled', false);
		}
		else{
			$("#Tmp_Col_Datetime1").prop('disabled', true);
		}
		if(jQuery.inArray("Tmp_Col_Datetime2", colNow) !== -1){
			$("#Tmp_Col_Datetime2").prop('disabled', false);
		}
		else{
			$("#Tmp_Col_Datetime2").prop('disabled', true);
		}
		if(jQuery.inArray("Tmp_Col_Numeric1", colNow) !== -1){
			$("#Tmp_Col_Numeric1").prop('disabled', false);
		}
		else{
			$("#Tmp_Col_Numeric1").prop('disabled', true);
		}
	}
	
	$.fn.toggleDPInputEdit = function (colNow) {
		if(jQuery.inArray("Tmp_Col_Varchar1", colNow) !== -1){
			$("#Tmp_Col_Varchar1_edit").prop('disabled', false);
		}
		else{
			$("#Tmp_Col_Varchar1_edit").prop('disabled', true);
		}
		if(jQuery.inArray("Tmp_Col_Varchar2", colNow) !== -1){
			$("#Tmp_Col_Varchar2_edit").prop('disabled', false);
		}
		else{
			$("#Tmp_Col_Varchar2_edit").prop('disabled', true);
		}
		if(jQuery.inArray("Tmp_Col_Datetime1", colNow) !== -1){
			$("#Tmp_Col_Datetime1_edit").prop('disabled', false);
		}
		else{
			$("#Tmp_Col_Datetime1_edit").prop('disabled', true);
		}
		if(jQuery.inArray("Tmp_Col_Datetime2", colNow) !== -1){
			$("#Tmp_Col_Datetime2_edit").prop('disabled', false);
		}
		else{
			$("#Tmp_Col_Datetime2_edit").prop('disabled', true);
		}
		if(jQuery.inArray("Tmp_Col_Numeric1", colNow) !== -1){
			$("#Tmp_Col_Numeric1_edit").prop('disabled', false);
		}
		else{
			$("#Tmp_Col_Numeric1_edit").prop('disabled', true);
		}
	}
	
	$('#modaldatatanahadd').on("shown.bs.modal", function () {
		$.ajax({
			url: 'core.php',
			type: 'get',
			data: {endpoint: "adddptanah"},
			async : false,
			success: function(response){ 
		
				        if (!$.trim(response)) {
							$("#detaildpadddiv").hide();
						} else {
							$("#detaildpadddiv").show();
									$("#detaildpadddiv").html(response);
						}
			}
		});
		
		$("#Tmp_Col_Varchar1").prop('disabled', true);
		$("#Tmp_Col_Varchar2").prop('disabled', true);
		$("#Tmp_Col_Datetime1").prop('disabled', true);
		$("#Tmp_Col_Datetime2").prop('disabled', true);
		$("#Tmp_Col_Numeric1").prop('disabled', true);
		$("#adddpbt").prop('disabled', true);
		var errorfield=0;
		var errorfielddp=0;
		
		
		$('#addDocType').select2({
		  theme: 'bootstrap4',
		  dropdownCssClass: 'smallSelect'	  	  
		});
		
		$('#addDocType').on('select2:select', function (e) {
		  if( $('#addDocDetail').length ) {
			  $('#addDocDetail').val('').trigger('change.select2');
		  }
		});
		
		$('#addDocDetail').select2({
		  theme: 'bootstrap4',	  
		  dropdownCssClass: 'smallSelect',
		  ajax: {
			url: 'core.php',
			type: 'get',
			dataType: 'json',
			data: function (params) {
			  if( $('#addDocType').length ) {
				var doctype = $('#addDocType').val();
				if($('#addDocType').find(":selected").val()){
					doctype = $('#addDocType').find(":selected").val();
				}
			  }
			  else{
				var doctype = $('#addDocType').find("option:first").val();
			  }
			  var query = {
				endpoint:"getdpdetailtanah",
				doctype: doctype,
				docdetailtext:params.term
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
		
		var docTypeDetail_load = $('#addDocDetail').find('option:first').val();
		//console.log(doctype_load+';'+docTypeDetail_load);
		//console.log(docTypeDetail_load);
		$.ajax({
			url: 'core.php',
			type: 'get',
			data: {savedata: "getColSetupDP",param:docTypeDetail_load},
			async : false,
			success: function(response){ 
				console.log(response);
				var obj = JSON.parse(response);
				var size = Object.keys(obj.colsetup).length;
				//console.log(size);
				if(size>1){
					$(obj['colsetup']).each(function (i, val) {
						$.each(val, function (k, v) {
						  if(k=='colname'){
							//console.log("#"+ v + " : " + v);
							$("#"+v).prop('disabled', false);
						  }
						  else {
							
						  }
						  if(k=='coldesc'){
							//console.log("#" + val['colname'] + " : " + v);
							l = val['colname'];
							lt = v+" :";
							//console.log(l + " : " + lt);
							$("label[for='"+l+"']").html(lt);
							$("#"+l).attr("placeholder", v).blur();
						  }
						});
					});
				}
				//$("label[for='Tmp_Col_Varchar2_edit']").html("Girik");
			}
		});
		
		
		$('#addDocDetail').on('select2:open', function (e) {
			$("#Tmp_Col_Varchar1").prop('disabled', true);
			$("#Tmp_Col_Varchar2").prop('disabled', true);
			$("#Tmp_Col_Datetime1").prop('disabled', true);
			$("#Tmp_Col_Datetime2").prop('disabled', true);
			$("#Tmp_Col_Numeric1").prop('disabled', true);
			$("label[for='Tmp_Col_Varchar1']").html('No :');
			$("label[for='Tmp_Col_Varchar2']").html('Nama :');
			$("label[for='Tmp_Col_Datetime1']").html('Tgl Terbit :');
			$("label[for='Tmp_Col_Datetime2']").html('Tgl Masa Berlaku :');
			$("label[for='Tmp_Col_Numeric1']").html('Luas :');
			$("#Tmp_Col_Varchar1").attr("placeholder", 'No ').blur();
			$("#Tmp_Col_Varchar2").attr("placeholder", 'Nama ').blur();
			$("#Tmp_Col_Datetime1").attr("placeholder", 'Tgl Terbit ').blur();
			$("#Tmp_Col_Datetime2").attr("placeholder", 'Tgl Masa Berlaku ').blur();
			$("#Tmp_Col_Numeric1").attr("placeholder", 'Luas ').blur();
		});
		
		$('#addDocDetail').on('select2:select', function (e) {
		  /* if( $('#editDocDetail').length ) {
			  $('#editDocDetail').val('').trigger('change.select2');
		  } */
			//var docType = $('#editDocType').find(':selected').val();
			
			var docTypeDetail = $('#addDocDetail').find(':selected').val();
			//docTypeDetail = docType+";"+docDetail;
			//colNow = colSetup[docTypeDetail];
			// console.log(docTypeDetail);
			$.ajax({
				url: 'core.php',
				type: 'get',
				data: {savedata: "getColSetupDP", param: docTypeDetail},
				async: false,
				success: function(response) {
					var obj = JSON.parse(response);
					var size = Object.keys(obj.colsetup).length;

					// Hide all possible labels and inputs by default
					["Tmp_Col_Varchar1", "Tmp_Col_Varchar2", "Tmp_Col_Datetime1", "Tmp_Col_Datetime2", "Tmp_Col_Numeric1"].forEach(function(id) {
						$("label[for='" + id + "']").hide();
						$("#" + id).hide().prop('disabled', true);
					});

					// Show only those that are present in colsetup and have both colname and coldesc
					if (size >= 1) {
						$(obj['colsetup']).each(function (i, val) {
							var colname = '';
							var coldesc = '';
							$.each(val, function (k, v) {
								if (k == 'colname') colname = v;
								if (k == 'coldesc') coldesc = v;
							});
							if (colname && coldesc) {
								$("label[for='" + colname + "']").html(coldesc + " :").show();
								$("#" + colname).attr("placeholder", coldesc).show().prop('disabled', false).blur();
							}
						});
					}
					// If nothing to show, all fields remain hidden as above
				}
			});
			//console.log(docType+";"+docDetail);
			//console.log(colNow);
			//$.fn.toggleDPInputEdit(colNow);
		});
		
		/* var colSetup = {};
		var colNow = {};
		var docType = $('#addDocType').find(':selected').val();
		var docDetail = $('#addDocDetail').find(':selected').val();
		var docTypeDetail = docType+";"+docDetail; */
		/* colSetup['BPS;001'] = ['Tmp_Col_Varchar1','Tmp_Col_Varchar2','Tmp_Col_Datetime1','Tmp_Col_Datetime2'];
		colSetup['BPS;002'] = ['Tmp_Col_Varchar1','Tmp_Col_Varchar2','Tmp_Col_Datetime1'];
		colSetup['BPY;001'] = ['Tmp_Col_Varchar1','Tmp_Col_Varchar2','Tmp_Col_Datetime1','Tmp_Col_Numeric1'];
		colSetup['BPY;002'] = ['Tmp_Col_Varchar1','Tmp_Col_Varchar2']; */
		/* $.ajax({
			url: 'core.php',
			type: 'get',
			data: {savedata: "getColSetupDP",param:docTypeDetail},
			async : false,
			success: function(response){ 
				console.log(response);
			}
		}); */
		//colNow = colSetup[docTypeDetail];
		//console.log(colNow);
		//$.fn.toggleDPInputAdd(colNow);				
		
		//var fields = $('#formdatadptanah' + ' :input[type="number"],:input[type="text"]' );
		var fields = $('#formdatadptanah').find(':input[type="number"],:input[type="text"]');
		fields.each(function(index, element) {
			var isDisabled = $(element).is(':disabled');
			console.log($(element).attr('name'));
			if (!isDisabled) {
				//console.log($(this).attr('name'));
				//console.log($(this).prop('tagName'));
				attrname = $(this).attr('name');
				inputtype = $(this).prop('tagName');				
				if(inputtype=='INPUT'){
					
					/* if($(this).val()==''){
						//errorfielddp++;
						//$('#'+($(this).attr('id'))+'_help').html('(*)');
						$("#adddpbt").prop('disabled', true);
					}
					else{
						//errorfielddp=0;
						//$('#'+($(this).attr('id'))+'_help').html('');
						$("#adddpbt").prop('disabled', false);
					} */
					$(element).on('input',function(e){
						errorfielddp=0;
						fields.each(function(index, element) {
							var isDisabled = $(element).is(':disabled');
							if (!isDisabled) {
								if($(element).val()==''){
									errorfielddp++;
									$('#'+($(this).attr('id'))+'_help').html('(*)');
								}
								else{
									$('#'+($(this).attr('id'))+'_help').html('');
								}
							}
						});
						if(errorfielddp>0) {
							$("#adddpbt").prop('disabled', true);
						}
						else{
							if($('#detaildpfileupl').val().length !== 0){
								$("#adddpbt").prop('disabled', false);
							}
							else{
								$("#adddpbt").prop('disabled', true);
							}
							
						}
						//console.log(errorfielddp);
					});
					$(element).on('change',function(e){
						//console.log($(element).val());
						errorfielddp=0;
						fields.each(function(index, element) {
							var isDisabled = $(element).is(':disabled');
							if (!isDisabled) {
								if($(element).val()==''){
									errorfielddp++;
									$('#'+($(this).attr('id'))+'_help').html('(*)');
								}
								else{
									$('#'+($(this).attr('id'))+'_help').html('');
								}
							}
						});
						if(errorfielddp>0) {
							$("#adddpbt").prop('disabled', true);
						}
						else{
							if($('#detaildpfileupl').val().length !== 0){
								$("#adddpbt").prop('disabled', false);
							}
							else{
								$("#adddpbt").prop('disabled', true);
							}
							
						}
						//console.log(errorfielddp+';'+$('#detaildpfileupl').val().length);
					});
					if (/datetime/i.test(attrname)){
						$(element).on('dp.change',function(e){
							//console.log($(element).val());
							errorfielddp=0;
							fields.each(function(index, element) {
								var isDisabled = $(element).is(':disabled');
								if (!isDisabled) {
									if($(element).val()==''){
										errorfielddp++;
										$('#'+($(this).attr('id'))+'_help').html('(*)');
									}
									else{
										$('#'+($(this).attr('id'))+'_help').html('');
									}
								}
							});
							if(errorfielddp>0) {
								$("#adddpbt").prop('disabled', true);
							}
							else{
								if($('#detaildpfileupl').val().length !== 0){
									$("#adddpbt").prop('disabled', false);
								}
								else{
									$("#adddpbt").prop('disabled', true);
								}
								
							}
							//console.log(errorfielddp+';'+$('#detaildpfileupl').val().length);
						});
					}
				}				
			}
			/* if(errorfielddp>=1) {
				//$("#savetanahadd").prop('disabled', true);
				$("#adddpbt").prop('disabled', true);
			}
			else{
				//$("#savetanahadd").prop('disabled', false);
				$("#adddpbt").prop('disabled', false);
			} */
		});
		
		/* if($('#detaildpfileupl').val().length !== 0){
			$("#adddpbt").prop('disabled', false);
		}
		else{
			$("#adddpbt").prop('disabled', true);
		} */

			// TABLE PARTIAL
		var lendcreatetable;
		if ($('#lendcreatetable').length) {
			lendcreatetable = $('#lendcreatetable').DataTable({
				createdRow: function(row, data, dataIndex) {
					$(row).css('cursor', 'pointer');
				},
				processing: true,
				serverSide: true,
				order: [[0, 'asc']],
				ajax: {
					url: 'API/server_processing_lend_create.php', // Replace with the path to your server-side script
					type: 'POST',
					data: function(d) {
					d.company = $('#ecnametanahlist').val(); // <-- pass selected company
					d.project = $('#project').val();
					d.kecamatan = $('#kecamatantanahlist').val();
					d.project = $('#pcnametanahlist').val();
					d.kotakab = $('#kotakablist').val();
					d.namakotakab = $('#namakotakablist').val();
					d.loklist = $('#loklist').val();
					d.tipedokumenlist = $('#tipedokumenlist').val();
				}
				},
				columns: [
					{ data: 'Land_Folder', className: 'text-center align-middle' },
					// { data: 'Peta_Bidang' },
					{ data: 'Land_SLI', className: 'text-center align-middle' },
					{ data: 'Land_Doc_No_DKM', className: 'text-center align-middle' },
					{ data: 'Owner_Name' , className: 'align-middle'},
					{ data: 'Land_City_Kab_Name' , className: 'align-middle'},
					{ data: 'Land_Kec' , className: 'align-middle'},
					{ data: 'Land_EC_Loc_Name' , className: 'align-middle'},
					{ data: 'Land_PC_Loc_Name' , className: 'align-middle'},
						{ 
					data: 'Land_Area',
					render: function(data, type, row) {
						// Format Land_Area with comma style like Excel (e.g. 1234567.89 -> 1,234,567.89)
						var num = typeof data === 'string' ? parseFloat(data.replace(/[,.]/g, function(m){return m === ',' ? '.' : '';})) : data;
						if (!isNaN(num)) {
							return num.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
						}
						return data;
					},
					className: 'dt-right align-middle'
				},
					{ data: 'Land_Loc_Doc' , className: 'align-middle'},
					{ data: 'Land_Cancel_Remarks' , className: 'align-middle'},
					{ data: 'actions', orderable: false, searchable: false ,  className: 'text-center align-middle'}
				]
			});
		}

		$(document).on('click', '#get_partial', function() {
			// Get the folder value from the row
			var rowData = $(this).closest('tr').find('td').map(function() {
				return $(this).text();
			}).get();
			var folder = rowData[0]; // Adjust index if needed

			// Fetch partial list via AJAX
			$.ajax({
				url: 'API/get_partial.php',
				type: 'POST',
				data: { folder: folder },
				success: function(response) {
					$('#partialModalLabel').text('Partial List (' + $.trim(folder) + ')');
					$('#partialModal .modal-body').html(response);

					if ($.fn.DataTable.isDataTable('#partial_table')) {
						$('#partial_table').DataTable().destroy();
					}

					$('#partial_table').DataTable({
						paging: false,
						lengthChange: true,
						searching: true,
						ordering: true,
						info: false,
						autoWidth: true,
						responsive: false
					});

					$('#partialModal').modal('show');
				}
			});
		});

		// Place this in get_partial.php, after the table is rendered
		$('#insert_checked_summary').on('click', function() {
			var checkedRows = [];
			$('input.get_summary:checked').each(function() {
				var $tr = $(this).closest('tr');
				checkedRows.push({
					Land_Folder: $tr.find('.Land_Folder').text(),
					Jenis: $tr.find('.Jenis').text(),
					Detail: $tr.find('.Detail').text(),
					Document_Number: $tr.find('.Document_Number').text(),
					Keterangan: $tr.find('.Keterangan').text(),
					Tanggal_Terbit: $tr.find('.Tanggal_Terbit').text(),
					Tanggal_Expired: $tr.find('.Tanggal_Expired').text(),
					Luasan: $tr.find('.Luasan').text(),
					Attachment: $tr.find('.Attachment').html()
				});
			});
			// Call parent function to insert rows
			window.parent.insertPartialToSummary(checkedRows);
			// Optionally close modal
			window.parent.$('#partialModal').modal('hide');
		});

		$(document).off('partialSummarySelected.indexMain').on('partialSummarySelected.indexMain', function(e, row) {
    if (!row) return;

    function getRowKeyFromSummaryRow($tr) {
        var key = $.trim($tr.find('.row_key_partial').val() || '');
        if (key) return key;

        return [
            $.trim($tr.find('td').eq(1).text()),
            $.trim($tr.find('td').eq(2).text()),
            $.trim($tr.find('td').eq(3).text()),
            $.trim($tr.find('td').eq(4).text()),
            $.trim($tr.find('td').eq(6).text())
        ].join('|');
    }

function getIncomingRowKey(row) {
    if (row.rowKey) return row.rowKey;   // ← add this line
    return [
        $.trim(row.Land_Folder || ''),
        $.trim(row.Jenis || ''),
        $.trim(row.Detail || ''),
        $.trim(row.Document_Number || ''),
        $.trim(row.Tanggal_Terbit || '')
    ].join('|');
}

    function buildActionCell(row) {
        return `
            <input type="hidden" class="row_key_partial" value="${getIncomingRowKey(row)}">
            <input type="hidden" class="DP_Group_Code_partial" value="${row.DP_Group_Code_partial || ''}">
            <input type="hidden" class="Col_Name1_partial" value="${row.Col_Name1_partial || ''}">
            <input type="hidden" class="DP_Detail_Code_partial" value="${row.DP_Detail_Code_partial || ''}">
            <input type="hidden" class="Detail_Seqn_partial" value="${row.Detail_Seqn_partial || ''}">
            <button class="btn btn-danger btn-sm delete-summary-row" type="button"><i class="fas fa-trash"></i></button>
        `;
    }

    function renumberSummaryRows() {
        if ($.fn.DataTable.isDataTable('#lend_create_summary')) {
            var table = $('#lend_create_summary').DataTable();

            table.rows().every(function(index) {
                var data = this.data();
                data[0] = index + 1;
                this.data(data);
            });

            table.draw(false);
            return;
        }

        $('#lend_create_summary tbody tr').each(function(index) {
            $(this).find('td').eq(0).text(index + 1);
        });
    }

    var rowKey = getIncomingRowKey(row);
    var isDt = $.fn.DataTable.isDataTable('#lend_create_summary');

    if (isDt) {
        var table = $('#lend_create_summary').DataTable();

        if (row.checked) {
            var exists = false;

            table.rows().every(function() {
                var $tr = $(this.node());
                if (getRowKeyFromSummaryRow($tr) === rowKey) {
                    exists = true;
                    return false;
                }
            });

            if (!exists) {
                table.row.add([
                    table.rows().count() + 1,
                    row.Land_Folder || '',
                    row.Jenis || '',
                    row.Detail || '',
                    row.Document_Number || '',
                    row.Keterangan || '',
                    row.Tanggal_Terbit || '',
                    row.Tanggal_Expired || '',
                    row.Luasan || '',
                    row.Attachment || '',
                    buildActionCell(row)
                ]).draw(false);

                renumberSummaryRows();
            }
        } else {
            table.rows().every(function() {
                var $tr = $(this.node());
                if (getRowKeyFromSummaryRow($tr) === rowKey) {
                    this.remove();
                }
            });

            table.draw(false);
            renumberSummaryRows();
        }

        return;
    }

    var $tbody = $('#lend_create_summary tbody');

    if (row.checked) {
        var exists = false;

        $tbody.find('tr').each(function() {
            if (getRowKeyFromSummaryRow($(this)) === rowKey) {
                exists = true;
                return false;
            }
        });

        if (!exists) {
            var rowNo = $tbody.find('tr').length + 1;
            var $tr = $('<tr>');
            $tr.append('<td class="text-center">' + rowNo + '</td>');
            $tr.append('<td class="text-center">' + (row.Land_Folder || '') + '</td>');
            $tr.append('<td>' + (row.Jenis || '') + '</td>');
            $tr.append('<td>' + (row.Detail || '') + '</td>');
            $tr.append('<td>' + (row.Document_Number || '') + '</td>');
            $tr.append('<td>' + (row.Keterangan || '') + '</td>');
            $tr.append('<td class="text-center">' + (row.Tanggal_Terbit || '') + '</td>');
            $tr.append('<td class="text-center">' + (row.Tanggal_Expired || '') + '</td>');
            $tr.append('<td>' + (row.Luasan || '') + '</td>');
            $tr.append('<td>' + (row.Attachment || '') + '</td>');
            $tr.append('<td class="text-center">' + buildActionCell(row) + '</td>');
            $tbody.append($tr);

            renumberSummaryRows();
        }
    } else {
        $tbody.find('tr').each(function() {
            if (getRowKeyFromSummaryRow($(this)) === rowKey) {
                $(this).remove();
            }
        });

        renumberSummaryRows();
    }
});
	// This will work for both plain tables and DataTables
$(document).off('click.deleteSummary.indexMain').on('click.deleteSummary.indexMain', '.delete-summary-row', function() {
    var $tr = $(this).closest('tr');
    var rowKey = $.trim($tr.find('.row_key_partial').val() || '');

    if (!rowKey && $.fn.DataTable.isDataTable('#lend_create_summary')) {
        var table = $('#lend_create_summary').DataTable();
        var rowData = table.row($tr).data() || [];
        var actionHtml = rowData[10] || '';
        var $tmp = $('<div>').html(actionHtml);
        rowKey = $.trim($tmp.find('.row_key_partial').val() || '');
    }

    if (rowKey) {
        var checkedRows = JSON.parse(localStorage.getItem('checkedRows') || '{}');
        delete checkedRows[rowKey];
        localStorage.setItem('checkedRows', JSON.stringify(checkedRows));

        $('.get_summary').each(function() {
            var $row = $(this).closest('tr');
            var currentKey = $.trim($row.find('.partial_row_uid').val() || '');
            if (currentKey === rowKey) {
                $(this).prop('checked', false);
                return false;
            }
        });
    }

    if ($.fn.DataTable.isDataTable('#lend_create_summary')) {
        var table = $('#lend_create_summary').DataTable();
        table.row($tr).remove().draw(false);

        table.rows().every(function(index) {
            var data = this.data();
            data[0] = index + 1;
            this.data(data);
        });
        table.draw(false);
    } else {
        $tr.remove();
        $('#lend_create_summary tbody tr').each(function(index) {
            $(this).find('td').eq(0).text(index + 1);
        });
    }

    var total = $('.get_summary').length;
    var checked = $('.get_summary:checked').length;

    $('#selectAllFile')
        .prop('checked', total > 0 && checked === total)
        .prop('indeterminate', checked > 0 && checked < total);
});

$(document).off('click.deleteAllSummary').on('click.deleteAllSummary', '#delete-all-summary', function() {
    localStorage.removeItem('checkedRows');

    // Uncheck all partial checkboxes in the modal (if open)
    $('.get_summary').prop('checked', false);
    $('#selectAllFile').prop('checked', false).prop('indeterminate', false);

    // Clear DataTables internal state if initialized
    if ($.fn.DataTable && $.fn.DataTable.isDataTable('#lend_create_summary')) {
        $('#lend_create_summary').DataTable().clear().draw(false);
    }
    // Always wipe the DOM too (rows added via plain append won't be in DT's state)
    $('#lend_create_summary tbody').empty();
});
	// TABLE PARTIAL
		
		$('#detaildpfileupl').on('change', function(){
			errorfielddp=0;
			fields.each(function(index, element) {
				var isDisabled = $(element).is(':disabled');
				if (!isDisabled) {
					if($(element).val()==''){
						errorfielddp++;
						$('#'+($(this).attr('id'))+'_help').html('(*)');
						//$("#adddpbt").prop('disabled', true);
					}
					else{
						//errorfielddp=0;
						$('#'+($(this).attr('id'))+'_help').html('');
						//$("#adddpbt").prop('disabled', false);
					}
				}
			});
			if($('#detaildpfileupl').val().length !== 0){
				if(errorfielddp==0) {
					$("#adddpbt").prop('disabled', false);
				}
				else{
					$("#adddpbt").prop('disabled', true);
				}
			}
			else{
				$("#adddpbt").prop('disabled', true);
			}
			//console.log('changed');
		});
		
		/* if(errorfield==1) {
			$("#savetanahadd").prop('disabled', true);
			$("#adddpbt").prop('disabled', true);
		}
		else{
			$("#adddpbt").prop('disabled', false);
			$("#savetanahadd").prop('disabled', false);
		} */
	});
	
	$('#detaildpmodaladd').on("shown.bs.modal", function () {
		//console.log($("#adddptanah").data("id"));
		var idfolder=$("#adddptanah").data("id");
		$.ajax({
			url: 'core.php',
			type: 'get',
			data: {endpoint: "adddptanah",idfolder: idfolder},
			async : false,
			success: function(response){ 
				$("#detaildpadddiv").html(response);
			}
		});
		
		$("#Tmp_Col_Varchar1").prop('disabled', true);
		$("#Tmp_Col_Varchar2").prop('disabled', true);
		$("#Tmp_Col_Datetime1").prop('disabled', true);
		$("#Tmp_Col_Datetime2").prop('disabled', true);
		$("#Tmp_Col_Numeric1").prop('disabled', true);
		$("#saveadddptanah").prop('disabled', true);
		
		
		
		$('#addDocType').select2({
		  theme: 'bootstrap4',
		  dropdownCssClass: 'smallSelect'	  	  
		});
		
		$('#addDocType').on('select2:select', function (e) {
		  if( $('#addDocDetail').length ) {
			  $('#addDocDetail').val('').trigger('change.select2');
		  }
		});
		
		$('#addDocDetail').select2({
		  theme: 'bootstrap4',	  
		  dropdownCssClass: 'smallSelect',
		  ajax: {
			url: 'core.php',
			type: 'get',
			dataType: 'json',
			data: function (params) {
			  if( $('#addDocType').length ) {
				var doctype = $('#addDocType').val();
				if($('#addDocType').find(":selected").val()){
					doctype = $('#addDocType').find(":selected").val();
				}
			  }
			  else{
				var doctype = $('#addDocType').find("option:first").val();
			  }
			  var query = {
				endpoint:"getdpdetailtanah",
				doctype: doctype,
				docdetailtext:params.term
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
		
		if( $('#addDocType').length ) {
			var doctype_load = $('#addDocType').val();
			if($('#addDocType').find(":selected").val()){
				doctype_load = $('#addDocType').find(":selected").val();
			}
		}
		else{
			var doctype_load = $('#addDocType').find("option:first").val();
		}
		var docTypeDetail_load = $('#addDocDetail').find('option:first').val();
		//console.log(doctype_load+';'+docTypeDetail_load);
		//console.log(docTypeDetail_load);
		$.ajax({
			url: 'core.php',
			type: 'get',
			data: {savedata: "getColSetupDP",param:docTypeDetail_load},
			async : false,
			success: function(response){ 
				console.log(response);
				var obj = JSON.parse(response);
				var size = Object.keys(obj.colsetup).length;
				//console.log(size);
				if(size>1){
					$(obj['colsetup']).each(function (i, val) {
						$.each(val, function (k, v) {
						  if(k=='colname'){
							//console.log("#"+ v + " : " + v);
							$("#"+v).prop('disabled', false);
						  }
						  else {
							
						  }
						  if(k=='coldesc'){
							//console.log("#" + val['colname'] + " : " + v);
							l = val['colname'];
							lt = v+" :";
							//console.log(l + " : " + lt);
							$("label[for='"+l+"']").html(lt);
							$("#"+l).attr("placeholder", v).blur();
						  }
						});
					});
				}
				//$("label[for='Tmp_Col_Varchar2_edit']").html("Girik");
			}
		});
		
		
		$('#addDocDetail').on('select2:open', function (e) {
			$("#Tmp_Col_Varchar1").prop('disabled', true);
			$("#Tmp_Col_Varchar2").prop('disabled', true);
			$("#Tmp_Col_Datetime1").prop('disabled', true);
			$("#Tmp_Col_Datetime2").prop('disabled', true);
			$("#Tmp_Col_Numeric1").prop('disabled', true);
			$("label[for='Tmp_Col_Varchar1']").html('No :');
			$("label[for='Tmp_Col_Varchar2']").html('Nama :');
			$("label[for='Tmp_Col_Datetime1']").html('Tgl Terbit :');
			$("label[for='Tmp_Col_Datetime2']").html('Tgl Masa Berlaku :');
			$("label[for='Tmp_Col_Numeric1']").html('Luas :');
			$("#Tmp_Col_Varchar1").attr("placeholder", 'No ').blur();
			$("#Tmp_Col_Varchar2").attr("placeholder", 'Nama ').blur();
			$("#Tmp_Col_Datetime1").attr("placeholder", 'Tgl Terbit ').blur();
			$("#Tmp_Col_Datetime2").attr("placeholder", 'Tgl Masa Berlaku ').blur();
			$("#Tmp_Col_Numeric1").attr("placeholder", 'Luas ').blur();
		});
		
		$('#addDocDetail').on('select2:select', function (e) {
		  /* if( $('#editDocDetail').length ) {
			  $('#editDocDetail').val('').trigger('change.select2');
		  } */
			//var docType = $('#editDocType').find(':selected').val();
			
			var docTypeDetail = $('#addDocDetail').find(':selected').val();
			//docTypeDetail = docType+";"+docDetail;
			//colNow = colSetup[docTypeDetail];
			// console.log(docTypeDetail);
			$.ajax({
				url: 'core.php',
				type: 'get',
				data: {savedata: "getColSetupDP", param: docTypeDetail},
				async: false,
				success: function(response) {
					var obj = JSON.parse(response);
					var size = Object.keys(obj.colsetup).length;

					// Hide all possible labels and inputs by default
					["Tmp_Col_Varchar1", "Tmp_Col_Varchar2", "Tmp_Col_Datetime1", "Tmp_Col_Datetime2", "Tmp_Col_Numeric1"].forEach(function(id) {
						$("label[for='" + id + "']").hide();
						$("#" + id).hide().prop('disabled', true);
					});

					// Show only those that are present in colsetup and have both colname and coldesc
					if (size >= 1) {
						$(obj['colsetup']).each(function (i, val) {
							var colname = '';
							var coldesc = '';
							$.each(val, function (k, v) {
								if (k == 'colname') colname = v;
								if (k == 'coldesc') coldesc = v;
							});
							if (colname && coldesc) {
								$("label[for='" + colname + "']").html(coldesc + " :").show();
								$("#" + colname).attr("placeholder", coldesc).show().prop('disabled', false).blur();
							}
						});
					}
					// If nothing to show, all fields remain hidden as above
				}
			});
			//console.log(docType+";"+docDetail);
			//console.log(colNow);
			//$.fn.toggleDPInputEdit(colNow);
		});
		
		/* var colSetup = {};
		var colNow = {};
		var docType = $('#addDocType').find(':selected').val();
		var docDetail = $('#addDocDetail').find(':selected').val();
		var docTypeDetail = docType+";"+docDetail; */
		/* colSetup['BPS;001'] = ['Tmp_Col_Varchar1','Tmp_Col_Varchar2','Tmp_Col_Datetime1','Tmp_Col_Datetime2'];
		colSetup['BPS;002'] = ['Tmp_Col_Varchar1','Tmp_Col_Varchar2','Tmp_Col_Datetime1'];
		colSetup['BPY;001'] = ['Tmp_Col_Varchar1','Tmp_Col_Varchar2','Tmp_Col_Datetime1','Tmp_Col_Numeric1'];
		colSetup['BPY;002'] = ['Tmp_Col_Varchar1','Tmp_Col_Varchar2']; */
		/* $.ajax({
			url: 'core.php',
			type: 'get',
			data: {savedata: "getColSetupDP",param:docTypeDetail},
			async : false,
			success: function(response){ 
				console.log(response);
			}
		}); */
		//colNow = colSetup[docTypeDetail];
		//console.log(colNow);
		//$.fn.toggleDPInputAdd(colNow);
		
		var fields = $('#formdatadptanahadd').find(':input[type="number"],:input[type="text"]');
		fields.each(function(index, element) {
			var isDisabled = $(element).is(':disabled');
			console.log($(element).attr('name'));
			if (!isDisabled) {
				attrname = $(this).attr('name');
				inputtype = $(this).prop('tagName');				
				if(inputtype=='INPUT'){					
					$(element).on('input',function(e){
						errorfielddp=0;
						fields.each(function(index, element) {
							var isDisabled = $(element).is(':disabled');
							if (!isDisabled) {
								if($(element).val()==''){
									errorfielddp++;
									$('#'+($(this).attr('id'))+'_help').html('(*)');
								}
								else{
									//errorfielddp=0;
									$('#'+($(this).attr('id'))+'_help').html('');
								}
							}
						});
						if(errorfielddp>0) {
							$("#saveadddptanah").prop('disabled', true);
						}
						else{
							if($('#detaildpfileupl').val().length !== 0){
								$("#saveadddptanah").prop('disabled', false);
							}
							else{
								$("#saveadddptanah").prop('disabled', true);
							}
							
						}
						//console.log(errorfielddp);
					});
					$(element).on('change',function(e){
						errorfielddp=0;
						fields.each(function(index, element) {
							var isDisabled = $(element).is(':disabled');
							if (!isDisabled) {
								if($(element).val()==''){
									errorfielddp++;
									$('#'+($(this).attr('id'))+'_help').html('(*)');
									//$("#adddpbt").prop('disabled', true);
								}
								else{
									//errorfielddp=0;
									$('#'+($(this).attr('id'))+'_help').html('');
									//$("#adddpbt").prop('disabled', false);
								}
							}
						});
						if(errorfielddp>0) {
							$("#saveadddptanah").prop('disabled', true);
						}
						else{
							if($('#detaildpfileupl').val().length !== 0){
								$("#saveadddptanah").prop('disabled', false);
							}
							else{
								$("#saveadddptanah").prop('disabled', true);
							}
							
						}
						//console.log(errorfielddp+';'+$('#detaildpfileupl').val().length);
					});
					if (/datetime/i.test(attrname)){
						$(element).on('dp.change',function(e){
							errorfielddp=0;
							fields.each(function(index, element) {
								var isDisabled = $(element).is(':disabled');
								if (!isDisabled) {
									if($(element).val()==''){
										errorfielddp++;
										$('#'+($(this).attr('id'))+'_help').html('(*)');
										//$("#adddpbt").prop('disabled', true);
									}
									else{
										//errorfielddp=0;
										$('#'+($(this).attr('id'))+'_help').html('');
										//$("#adddpbt").prop('disabled', false);
									}
								}
							});
							if(errorfielddp>0) {
								$("#saveadddptanah").prop('disabled', true);
							}
							else{
								if($('#detaildpfileupl').val().length !== 0){
									$("#saveadddptanah").prop('disabled', false);
								}
								else{
									$("#saveadddptanah").prop('disabled', true);
								}
								
							}
							//console.log(errorfielddp+';'+$('#detaildpfileupl').val().length);
						});
					}
				}				
			}
			/* if(errorfielddp>=1) {
				//$("#savetanahadd").prop('disabled', true);
				$("#adddpbt").prop('disabled', true);
			}
			else{
				//$("#savetanahadd").prop('disabled', false);
				$("#adddpbt").prop('disabled', false);
			} */
		});
		
		/* $('#formdatadptanahadd' + ' :input[type="text"],input[type="number"]' ).on('input',function(index, element) {
			var isDisabled = $(element).is(':disabled');
			if (!isDisabled) {
				if($(this).val()==''){
				   //console.log($(this).attr('name')+' harus diisi');
				   errorfield=1;
				   $('#'+($(this).attr('id'))+'_help').html('(*)');
			   }
			   else{
				   errorfield=0;
				   $('#'+($(this).attr('id'))+'_help').html('');
				   //console.log($('#ecnameaddtanah').val());
			   }
			} else {
				// Handle input is not disabled
			}
		}); */
		
		if($('#detaildpfileupl').val().length !== 0){
			$("#saveadddptanah").prop('disabled', false);
		}
		else{
			$("#saveadddptanah").prop('disabled', true);
		}
		
		/* $('#detaildpfileupl').on('change', function(){
			if($('#detaildpfileupl').val().length !== 0){
				$("#saveadddptanah").prop('disabled', false);
			}
			else{
				$("#saveadddptanah").prop('disabled', true);
			}
		}); */
		
		$('#detaildpfileupl').on('change', function(){
			errorfielddp=0;
			fields.each(function(index, element) {
				var isDisabled = $(element).is(':disabled');
				if (!isDisabled) {
					if($(element).val()==''){
						errorfielddp++;
						$('#'+($(this).attr('id'))+'_help').html('(*)');
					}
					else{
						//errorfielddp=0;
						$('#'+($(this).attr('id'))+'_help').html('');
					}
				}
			});
			if($('#detaildpfileupl').val().length !== 0){
				if(errorfielddp==0) {
					/* $("#adddpbt").prop('disabled', false);
					if( $('#ecname').val() === "" ) {
						//$("#savetanahadd").prop('disabled', true);
						$("#saveadddptanah").prop('disabled', true);
						errorfield=1;
					}
					else{
						//$("#savetanahadd").prop('disabled', false);
						$("#saveadddptanah").prop('disabled', false);
						errorfield=0;
					} */
					$("#saveadddptanah").prop('disabled', false);
				}
				else{
					$("#saveadddptanah").prop('disabled', true);
				}
			}
			else{
				$("#saveadddptanah").prop('disabled', true);
			}
			//console.log('changed');
		});
		
		/* if(errorfield==1) {
			$("#savetanahadd").prop('disabled', true);
			$("#adddpbt").prop('disabled', true);
		}
		else{
			$("#adddpbt").prop('disabled', false);
			$("#savetanahadd").prop('disabled', false);
		} */
	});
	
	$('#detaildpmodaledit').on("shown.bs.modal", function (e) {
		//console.log($(this).data('id'));
		//console.log($(e.relatedTarget).data('id'));
		var param = $(e.relatedTarget).data('id');
		$.ajax({
			url: 'core.php',
			type: 'get',
			data: {endpoint: "editdptanah",param:param},
			async : false,
			success: function(response){ 
				$("#detaildpeditdiv").html(response);
			}
		});
		
		var fields = $('#formdatadptanahedit').find(':input[type="number"],:input[type="text"]');
		fields.each(function(index, element) {
			var isDisabled = $(element).is(':disabled');
			console.log($(element).attr('name'));
			if (!isDisabled) {
				attrname = $(this).attr('name');
				inputtype = $(this).prop('tagName');				
				if(inputtype=='INPUT'){					
					$(element).on('input',function(e){
						errorfielddp=0;
						fields.each(function(index, element) {
							var isDisabled = $(element).is(':disabled');
							if (!isDisabled) {
								if($(element).val()==''){
									errorfielddp++;
									$('#'+($(this).attr('id'))+'_help').html('(*)');
								}
								else{
									//errorfielddp=0;
									$('#'+($(this).attr('id'))+'_help').html('');
								}
							}
						});
						if(errorfielddp>0) {
							$("#saveeditdptanah").prop('disabled', true);
						}
						else{
							$("#saveeditdptanah").prop('disabled', false);
						}
						console.log(errorfielddp);
					});
					$(element).on('change',function(e){
						errorfielddp=0;
						fields.each(function(index, element) {
							var isDisabled = $(element).is(':disabled');
							if (!isDisabled) {
								if($(element).val()==''){
									errorfielddp++;
									$('#'+($(this).attr('id'))+'_help').html('(*)');
									//$("#adddpbt").prop('disabled', true);
								}
								else{
									//errorfielddp=0;
									$('#'+($(this).attr('id'))+'_help').html('');
									//$("#adddpbt").prop('disabled', false);
								}
							}
						});
						if(errorfielddp>0) {
							//$("#savetanahadd").prop('disabled', true);
							$("#saveeditdptanah").prop('disabled', true);
						}
						else{
							$("#saveeditdptanah").prop('disabled', false);
						}
						//console.log(errorfielddp+';'+$('#detaildpfileupl').val().length);
					});
					if (/datetime/i.test(attrname)){
						$(element).on('dp.change',function(e){
							errorfielddp=0;
							fields.each(function(index, element) {
								var isDisabled = $(element).is(':disabled');
								if (!isDisabled) {
									if($(element).val()==''){
										errorfielddp++;
										$('#'+($(this).attr('id'))+'_help').html('(*)');
										//$("#adddpbt").prop('disabled', true);
									}
									else{
										//errorfielddp=0;
										$('#'+($(this).attr('id'))+'_help').html('');
										//$("#adddpbt").prop('disabled', false);
									}
								}
							});
							if(errorfielddp>0) {
								$("#saveeditdptanah").prop('disabled', true);
							}
							else{
								if($('#detaildpfileupl').val().length !== 0){
								$("#saveeditdptanah").prop('disabled', false);
								}
								else{
									$("#saveeditdptanah").prop('disabled', true);
								}
								
							}
							//console.log(errorfielddp+';'+$('#detaildpfileupl').val().length);
						});
					}
				}				
			}
			/* if(errorfielddp>=1) {
				//$("#savetanahadd").prop('disabled', true);
				$("#adddpbt").prop('disabled', true);
			}
			else{
				//$("#savetanahadd").prop('disabled', false);
				$("#adddpbt").prop('disabled', false);
			} */
		});
		
		/* $("#Tmp_Col_Varchar1_edit").prop('disabled', true);
		$("#Tmp_Col_Varchar2_edit").prop('disabled', true);
		$("#Tmp_Col_Datetime1_edit").prop('disabled', true);
		$("#Tmp_Col_Datetime2_edit").prop('disabled', true);
		$("#Tmp_Col_Numeric1_edit").prop('disabled', true); */
		//console.log('opened');
		
		/* $('#editDocType').select2({
		  theme: 'bootstrap4',
		  dropdownCssClass: 'smallSelect'	  	  
		});
		
		$('#editDocType').on('select2:select', function (e) {
		  if( $('#editDocDetail').length ) {
			  $('#editDocDetail').val('').trigger('change.select2');
		  }
		});
		
		$('#editDocDetail').select2({
		  theme: 'bootstrap4',	  
		  dropdownCssClass: 'smallSelect',
		  ajax: {
			url: 'core.php',
			type: 'get',
			dataType: 'json',
			data: function (params) {
			  if( $('#editDocType').length ) {
				var doctype = $('#editDocType').val();
				if($('#editDocType').find(":selected").val()){
					doctype = $('#editDocType').find(":selected").val();
				}
			  }
			  else{
				var doctype = $('#editDocType').find("option:first").val();
			  }
			  var query = {
				endpoint:"getdpdetailtanah",
				doctype: doctype,
				docdetailtext:params.term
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
		
		$('#editDocDetail').on('select2:open', function (e) {
			$("#Tmp_Col_Varchar1_edit").prop('disabled', true);
			$("#Tmp_Col_Varchar2_edit").prop('disabled', true);
			$("#Tmp_Col_Datetime1_edit").prop('disabled', true);
			$("#Tmp_Col_Datetime2_edit").prop('disabled', true);
			$("#Tmp_Col_Numeric1_edit").prop('disabled', true);
			$("label[for='Tmp_Col_Varchar1_edit']").html('No :');
			$("label[for='Tmp_Col_Varchar2_edit']").html('Nama :');
			$("label[for='Tmp_Col_Datetime1_edit']").html('Tgl Terbit :');
			$("label[for='Tmp_Col_Datetime2_edit']").html('Tgl Masa Berlaku :');
			$("label[for='Tmp_Col_Numeric1_edit']").html('Luas :');
			$("#Tmp_Col_Varchar1_edit").attr("placeholder", 'No ').blur();
			$("#Tmp_Col_Varchar2_edit").attr("placeholder", 'Nama ').blur();
			$("#Tmp_Col_Datetime1_edit").attr("placeholder", 'Tgl Terbit ').blur();
			$("#Tmp_Col_Datetime2_edit").attr("placeholder", 'Tgl Masa Berlaku ').blur();
			$("#Tmp_Col_Numeric1_edit").attr("placeholder", 'Luas ').blur();
		});
		
		$('#editDocDetail').on('select2:select', function (e) {
			//var docType = $('#editDocType').find(':selected').val();
			
			var docTypeDetail = $('#editDocDetail').find(':selected').val();
			//docTypeDetail = docType+";"+docDetail;
			//colNow = colSetup[docTypeDetail];
			$.ajax({
				url: 'core.php',
				type: 'get',
				data: {savedata: "getColSetupDP",param:docTypeDetail},
				async : false,
				success: function(response){ 
					//console.log(response);
					var obj = JSON.parse(response);
					var size = Object.keys(obj.colsetup).length;
					//console.log(size);
					if(size>1){
						$(obj['colsetup']).each(function (i, val) {
							$.each(val, function (k, v) {
							  if(k=='colname'){
								console.log("#"+v+"_edit" + " : " + v);
								$("#"+v+"_edit").prop('disabled', false);
							  }
							  else {
								
							  }
							  if(k=='coldesc'){
								console.log("#"+val['colname']+"_edit" + " : " + v);
								l = val['colname']+"_edit";
								lt = v+" :";
								console.log(l + " : " + lt);
								$("label[for='"+l+"']").html(lt);
								$("#"+l).attr("placeholder", v).blur();
							  }
							});
						});
					}
					//$("label[for='Tmp_Col_Varchar2_edit']").html("Girik");
				}
			});
			//console.log(docType+";"+docDetail);
			//console.log(colNow);
			//$.fn.toggleDPInputEdit(colNow);
		}); */
		
		/* $("#Tmp_Col_Varchar1_edit").prop('disabled', true);
		$("#Tmp_Col_Varchar2_edit").prop('disabled', true);
		$("#Tmp_Col_Datetime1_edit").prop('disabled', true);
		$("#Tmp_Col_Datetime2_edit").prop('disabled', true);
		$("#Tmp_Col_Numeric1_edit").prop('disabled', true);
		var colSetup = {};
		var colNow = {};
		var docType = $('#editDocType').find(':selected').val();
		var docDetail = $('#editDocDetail').find(':selected').val();
		var docTypeDetail = docType+";"+docDetail; */
		/* colSetup['BPS;001'] = ['Tmp_Col_Varchar1','Tmp_Col_Varchar2','Tmp_Col_Datetime1','Tmp_Col_Datetime2'];
		colSetup['BPS;002'] = ['Tmp_Col_Varchar1','Tmp_Col_Varchar2','Tmp_Col_Datetime1'];
		colSetup['BPY;001'] = ['Tmp_Col_Varchar1','Tmp_Col_Varchar2','Tmp_Col_Datetime1','Tmp_Col_Numeric1'];
		colSetup['BPY;002'] = ['Tmp_Col_Varchar1','Tmp_Col_Varchar2']; */
		//colNow = colSetup[docTypeDetail];
		//console.log(colNow);
		//$.fn.toggleDPInputEdit(colNow);
		
		/* $('#editDocType').on('change', function(){
			var docType = $('#editDocType').find(':selected').val();
			var docDetail = $('#editDocDetail').find(':selected').val();
			docTypeDetail = docType+";"+docDetail;
			colNow = colSetup[docTypeDetail];
			//console.log(docType+";"+docDetail);
			//console.log(colNow);
			//$.fn.toggleDPInputEdit(colNow);
		});
		$('#editDocDetail').on('change', function(){
			var docType = $('#editDocType').find(':selected').val();
			var docDetail = $('#editDocDetail').find(':selected').val();
			docTypeDetail = docType+";"+docDetail;
			colNow = colSetup[docTypeDetail];
			//console.log(docType+";"+docDetail);
			//console.log(colNow);
			$.fn.toggleDPInputEdit(colNow);
		}); */
	});
	

	$('#saveadddptanah').on("click", function (event) {
		var formnya = $('#formdatadptanahadd')[0];
		var data = new FormData(formnya);
		var errorfield = 0;
		var savedata="adddptanah_save";
		data.append('savedata',savedata);
		/* var file = $('.doc_file')[0].files[0];
		data.append('fileList',file); */
		for (var pair of data.entries()) {
			console.log(pair[0]+ ', ' + pair[1]); 
		}
		/* var fields = $( form + " :input" ).not( "button" );
		fields.each(function(index, element) {
			var isDisabled = $(element).is(':disabled');
			if (isDisabled) {
				$(element).prop('disabled', false);
				if($(element).val()==''){
					console.log($(this).attr('name')+' harus diisi');
				}
			} else {
				// Handle input is not disabled
			}
		}); */
			// JIKA TIDAK BISA SAVE ADD NEW MANUAL
				// $('input[type="text"],input[type="number"]').each(function () {
				//    if (!$(this).prop('disabled')) {
				// 	   if($(this).val()==''){
				// 		   console.log($(this).attr('name')+' harus diisi');
				// 		   errorfield=1;
				// 		   $('#'+($(this).attr('id'))+'_help').html('(*)');
				// 	   }
				// 	   else{
				// 		   $('#'+($(this).attr('id'))+'_help').html('');
				// 	   }
				//    }
				// });
			// JIKA TIDAK BISA SAVE ADD NEW MANUAL
		if(errorfield==1){
			console.log('Form not submitted.');
		}
		else{
			$.ajax({
				url: 'core.php',
				type: 'post',
				data: data,
				contentType: false,
				processData:false,
				//dataType : 'json',
				success: function(response){ 
					//$('.modal-body').html(response);
					//console.log(response);
					/* var content = {};
					//response = response.split(';');
					//content.message = 'Data ss!';
					content.title = 'Data saved!';
					//content.title = response;
					content.message= '';
					content.icon = 'la la-check-circle';				
					content.url = '#';
					content.target = '_blank';

					$.notify(content,{
						type: "success",
						placement: {
							from: "top",
							align: "center"
						},
						time: 500,
					});
					location.reload(); */
					/* if(response[2]){
						location.href = '?pg=datapermitbpdetail/view/'+response[2];
					}
					else{
						location.reload();
					} */
				}
			}).done(function() {
				var content = {};
				content.message = 'Data tersimpan!';
				content.title = 'Success!';
				content.icon = 'la la-check-circle';				
				content.url = '#';
				content.target = '_blank';

				$.notify(content,{
					type: "success",
					placement: {
						from: "top",
						align: "center"
					}
				});
				setTimeout(function() { 
					location.reload();
				}, 2500);		  
			});
		}
	});
	
	$('#saveeditdptanah').on("click", function (event) {
		event.preventDefault();

		var form = $('#formdatadptanahedit');
		var fields = form.find(':input[type="text"],:input[type="number"],textarea, select');
		var errorfield = 0;

		// Get old input values from modal (not from AJAX)
		var oldData = {};
		fields.each(function() {
			var name = $(this).attr('name');
			var baseName = name.replace('_edit', '_Base');
			var $baseElem = $('#' + baseName);
			var oldVal;
			if ($baseElem.is('select')) {
				oldVal = $baseElem.find('option:selected').text();
			} else {
				oldVal = $baseElem.val();
			}
			oldData[name] = oldVal;
		});

		// Prepare new data from _edit input values
		var newData = {};
		fields.each(function() {
			var name = $(this).attr('name');
			var newVal;
			if ($(this).is('select')) {
				// Get selected text for select fields
				newVal = $(this).find('option:selected').text();
			} else {
				newVal = $(this).val();
			}
			newData[name] = newVal;
		});

		var hasEdit = false;
		var html = '<span class="text-red"><small>*Hanya menampilkan yang di edit</small></span>';
		html += '<table class="table table-bordered table-sm"><thead class="text-center"><tr><th>Field</th><th>Sebelum</th><th>Sesudah</th></tr></thead><tbody>';
		for (var key in newData) {
			var label = $('label[for="' + key + '"]').text();
			if (!label) {
				var inputId = $('[name="' + key + '"]').attr('id');
				if (inputId) {
					label = $('label[for="' + inputId + '"]').text();
				}
			}
			if (!label) label = key;
			label = label.replace(/:$/, '');

			var oldVal = oldData[key] || '';
			var newVal = newData[key] || '';
			if (oldVal !== newVal) {
				hasEdit = true;
				var diffClass = 'style="color:red"';
				html += '<tr><td>' + label + '</td><td ' + diffClass + '>' + oldVal + '</td><td ' + diffClass + '>' + newVal + '</td></tr>';
			}
		}

		// Lampiran row at the bottom, only if changed
		var oldAttachment = $('#Attach_Base').val() || '';
		var newAttachment = $('#Attachment_Edit').val() || '';
		newAttachment = newAttachment.replace(/^C:\\fakepath\\/, '');
		if (!newAttachment) {
			newAttachment = oldAttachment;
		}
		var attachmentEdited = oldAttachment !== newAttachment;
		if (attachmentEdited) {
			hasEdit = true;
			var diffAttachmentClass = 'style="color:red"';
			html += '<tr><td>Lampiran</td><td ' + diffAttachmentClass + '>' + oldAttachment + '</td><td ' + diffAttachmentClass + '>' + newAttachment + '</td></tr>';
		}
		html += '</tbody></table>';
		if (!hasEdit) {
			bootbox.alert("Tidak ada perubahan data yang diedit.");
			return;
		}

		bootbox.confirm({
			title: "Konfirmasi Edit Data",
			message: html,
			buttons: {
				confirm: { label: 'Simpan', className: 'btn-success' },
				cancel: { label: 'Batal', className: 'btn-danger' }
			},
			callback: function(result) {
				if (result) {
					// Submit edit
					if (attachmentEdited) {
						// Send as FormData to include file
						var formElement = form[0];
						var formData = new FormData(formElement);
						formData.append('savedata', 'editdptanah_save');
						var fileInput = $('#Attachment_Edit')[0];
						if (fileInput && fileInput.files.length > 0) {
							formData.append('attachment', fileInput.files[0]);
						}
						$.ajax({
							url: 'core.php',
							type: 'post',
							data: formData,
							processData: false,
							contentType: false,
							success: function(response) {
								$.notify({ message: 'Data tersimpan!' }, { type: "success" });
								setTimeout(function() { 
									// Hard refresh to ensure new attachment is loaded
									window.location.reload(true); 
								}, 1500);
							}
						});
					} else {
						// No attachment change, send as normal
						$.ajax({
							url: 'core.php',
							type: 'post',
							data: form.serialize() + '&savedata=editdptanah_save',
							success: function(response) {
								$.notify({ message: 'Data tersimpan!' }, { type: "success" });
								setTimeout(function() { location.reload(); }, 1500);
							}
						});
					}
				}
			}
		});
	});

	// PERMIT BP
	$('#savepermitadd').on('click', function (event) {
	event.preventDefault();
	var $btn = $(this);
	// Block double clicks: ignore if a save is already in flight
	if ($btn.data('saving')) { return; }
	$btn.data('saving', true).prop('disabled', true)
		.data('orig-html', $btn.html())
		.html('<span class="spinner-border spinner-border-sm" role="status"></span> Saving...');
	if ($('#permitSaveOverlay').length === 0) {
		$('body').append('<div id="permitSaveOverlay" style="position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(255,255,255,.6);z-index:99999;display:flex;align-items:center;justify-content:center;"><div class="spinner-border text-primary" style="width:3rem;height:3rem;" role="status"></div></div>');
	}
	function unlock() {
		$('#permitSaveOverlay').remove();
		$btn.data('saving', false).prop('disabled', false).html($btn.data('orig-html'));
	}

	var form = $('#formpermitbp')[0];
	var formData = new FormData(form);
	formData.append('savedata', 'datapermit_save');
	formData.append('flagopr', 'addnew');

	$.ajax({
		url: 'core.php',
		type: 'POST',
		data: formData,
		processData: false,
		contentType: false,
		success: function(response) {
			if (typeof response === 'string' && response.indexOf('Error!') !== -1) {
				unlock();
				$.notify({ message: 'Gagal menyimpan Data Permit BP.', title: 'Error!', icon: 'la la-warning' },
					{ type: "danger", placement: { from: "top", align: "center" } });
				return;
			}
			// Keep the button locked until the redirect so it can't be resubmitted
			$.notify({ message: 'Data Permit BP tersimpan!', title: 'Success!', icon: 'la la-check-circle' },
				{ type: "success", placement: { from: "top", align: "center" } });
			var m = String(response).match(/addnew\s*;\s*([A-Za-z0-9.\-]+)/) || String(response).match(/\b(P\.[A-Za-z0-9\-]+\.\d{5})\b/);
			// Redirect to the newly created folder (button stays locked meanwhile)
			setTimeout(function() { if (m) { location.href = '?pg=datapermitbpdetail/view/' + m[1]; } else { location.reload(); } }, 1500);
		},
		error: function() {
			unlock();
			$.notify({ message: 'Terjadi kesalahan koneksi, silakan coba lagi.', title: 'Error!' },
				{ type: "danger", placement: { from: "top", align: "center" } });
		}
	});
});

	// PERMIT BP
								
	// PERMIT BP - EDIT
	$('#savepermitbpedit').on('click', function (event) {
		event.preventDefault();
		var $btn = $(this);
		if ($btn.data('saving')) { return; }
		$btn.data('saving', true).prop('disabled', true)
			.data('orig-html', $btn.html())
			.html('<span class="spinner-border spinner-border-sm" role="status"></span> Updating...');
		if ($('#permitSaveOverlay').length === 0) {
			$('body').append('<div id="permitSaveOverlay" style="position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(255,255,255,.6);z-index:99999;display:flex;align-items:center;justify-content:center;"><div class="spinner-border text-primary" style="width:3rem;height:3rem;" role="status"></div></div>');
		}
		function unlock() {
			$('#permitSaveOverlay').remove();
			$btn.data('saving', false).prop('disabled', false).html($btn.data('orig-html'));
		}
		var formData = new FormData($('#formpermitbp')[0]);
		formData.set('savedata', 'datapermit_save');
		formData.set('flagopr', 'update');
		formData.set('dp_detail_text', $('#dp_detail option:selected').text());
		$.ajax({
			url: 'core.php',
			type: 'POST',
			data: formData,
			processData: false,
			contentType: false,
			success: function(response) {
				if (typeof response === 'string' && response.indexOf('Error!') !== -1) {
					unlock();
					console.log(response);
					$.notify({ message: 'Gagal mengupdate Data Permit BP.', title: 'Error!', icon: 'la la-warning' },
						{ type: "danger", placement: { from: "top", align: "center" } });
					return;
				}
				$.notify({ message: 'Data Permit BP berhasil diupdate!', title: 'Success!', icon: 'la la-check-circle' },
					{ type: "success", placement: { from: "top", align: "center" } });
				// Stay locked until the page reloads (no redirect), so the form shows the saved data
				setTimeout(function() { location.reload(); }, 1500);
			},
			error: function() {
				unlock();
				$.notify({ message: 'Terjadi kesalahan koneksi, silakan coba lagi.', title: 'Error!' },
					{ type: "danger", placement: { from: "top", align: "center" } });
			}
		});
	});
	var testtable= $('#testtable').DataTable({
		"paging": true,
		"lengthChange": true,
		"searching": true,
		"ordering": true,
		"info": true,
		"autoWidth": true,
		"responsive": false,
		"scrollX":true,
	});

	$("#refdocview_before_tbl").DataTable({
      "responsive": true, "lengthChange": true, "autoWidth": false,
	  dom:'lBfrtip',
      "buttons": ["excel", "pdf"]
    }).buttons().container().appendTo('#refdocview_before_tbl_wrapper .col-md-6:eq(0)');

	$("#refdocview_after_tbl").DataTable({
      "responsive": true, "lengthChange": true, "autoWidth": false,
	  dom:'lBfrtip',
      "buttons": ["excel", "pdf"]
    }).buttons().container().appendTo('#refdocview_after_tbl_wrapper .col-md-6:eq(0)');
	
	$("#refdocview_before_tbl").find("button").remove();
	$("#refdocview_after_tbl").find("button").remove();
	
	$('#adddpdetail').on("click", function (event) {	
		var calc1 = $('#calc1').val();
		//console.log(calc1);
		var ttt = $('#detaildpfileupl')[0].files[0];
		var filet = URL.createObjectURL(ttt);
		newRow = testtable.row.add( [
			$('#Tmp1').val(),
			$('#Tmp2').val(),
			$('#Tmp3').val(),
			'<a href="'+filet+'" target="_blank">'+ttt.name+'</a><input type="file" name="doc_file[]" class="doc_file" style="display:none">',
			]).draw().node();
		var dataTransfer = new DataTransfer();
		dataTransfer.items.add(ttt);
		$('.doc_file')[calc1].files=dataTransfer.files;
		//console.log(filet);
		calc1++;
		$('#calc1').val(calc1);
		$('#adddp').modal('toggle');
	});
	
	$('#savetest').on("click", function () {	
		//var formdata = $('#formdp').serialize();
		//var filedata = $('.doc_file')[0].files;		
		//console.log($('.doc_file').length);
		var fileList = [];
		for(var i=0; i< $('.doc_file').length; i++){
		   var file = $('.doc_file')[i].files[0];
		   name = file.name.toLowerCase();
		   size = file.size;
		   type = file.type;
		   //console.log(name+';'+type+';'+size);
		   fileList.push($('.doc_file')[i].files[0]);
		}
		//console.log(fileList);
		//console.log('Clicked');
		var savedata = "testdata";
		let formData = new FormData();
		formData.append("savedata", savedata);
		formData.append("fileList", fileList);
		//console.log(savedata);
		fileList.forEach(function (file) {
            formData.append('fileList[]', file);
        });
		$.ajax({
			url: 'core.php',
			type: 'post',
			data: formData,
			processData: false,
			contentType: false,
			cache : false,
			async:false,
			success: function(response){ 
				console.log(response);
			}
		});	
	});
	
	$('#ecnameaddtanah').select2({
      theme: 'bootstrap4',
	  dropdownCssClass: 'smallSelect',	  
	  ajax: {
		url: 'core.php',
		type: 'get',
		dataType: 'json',
		data: function (params) {
		  var query = {
			endpoint:"geteclist",
			ecname:params.term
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
	
	$('#ecnameaddtanah').on('select2:select', function (e) {
		if($('#formdatatanahadd').length){
			var coledit = $('#formdatatanahadd').find(':input[type="text"],:input[type="number"],select').filter('[required]');
		}
		else if($('#formdatatanahedit').length){
			var coledit = $('#formdatatanahedit').find(':input[type="text"],:input[type="number"],select').filter('[required]');
		}
		var errorfield=0;
		coledit.each(function(index, element) {
			inputtype = $(this).prop('tagName');
			attrname = $(this).attr('name');
			coledit.each(function(index, element) {
				var isReq = $(element).is(':required');
				if (isReq) {
					if(($(element).val()=='')||($(element).val()==null)){
						errorfield++;
						$('#'+($(this).attr('id'))+'_help').html('(*)');
						//$("#adddpbt").prop('disabled', true);
					}
					else{
						//errorfielddp=0;
						$('#'+($(this).attr('id'))+'_help').html('');
						//$("#adddpbt").prop('disabled', false);
					}
				}
			});	
			
			if(errorfield>0) {
				if($("#savetanahadd").length){
					$("#savetanahadd").prop('disabled', true);
				}
				else if($("#savetanahheaderedit").length){
					$("#savetanahheaderedit").prop('disabled', true);
				}
				//console.log("save disabled");
			}
			else{
				if($("#savetanahadd").length){
					$("#savetanahadd").prop('disabled', false);
				}
				else if($("#savetanahheaderedit").length){
					$("#savetanahheaderedit").prop('disabled', false);
				}
				//console.log("save enabled" + ";"+errorfield);
			}
		});
	});
	
	$('#adddpbt').on("click", function (event) {	
		var calc1 = $('#calc1').val();
		var errorfield=0;
		console.log(calc1);
		if($('#Tmp_Col_Varchar1').is(':disabled')){
			Col_Varchar1='';
		}
		else{
			Col_Varchar1=$('#Tmp_Col_Varchar1').val();
		}
		if($('#Tmp_Col_Varchar2').is(':disabled')){
			Col_Varchar2='';
		}
		else{
			Col_Varchar2=$('#Tmp_Col_Varchar2').val();
		}
		if($('#Tmp_Col_Datetime1').is(':disabled')){
			Col_Datetime1='';
		}
		else{
			Col_Datetime1=$('#Tmp_Col_Datetime1').val();
		}
		if($('#Tmp_Col_Datetime2').is(':disabled')){
			Col_Datetime2='';
		}
		else{
			Col_Datetime2=$('#Tmp_Col_Datetime2').val();
		}
		if($('#Tmp_Col_Numeric1').is(':disabled')){
			Col_Numeric1='';
		}
		else{
			Col_Numeric1=$('#Tmp_Col_Numeric1').val();
		}
		if( $('#addDocType').length ) {
			var doctype = $('#addDocType').val();
			var doctypetext = $('#addDocType').text();
			if($('#addDocType').find(":selected").val()){
				doctype = $('#addDocType').find(":selected").val();
				doctypetext = $('#addDocType').find(":selected").text();
			}
		}
		else{
			var doctype = $('#addDocType').find("option:first").val();
			var doctypetext = $('#addDocType').find("option:first").text();
		}
		if( $('#addDocDetail').length ) {
			var docdetail = $('#addDocDetail').val();
			var docdetailtext = $('#addDocDetail').text();
			if($('#addDocType').find(":selected").val()){
				docdetail = $('#addDocDetail').find(":selected").val();
				docdetailtext = $('#addDocDetail').find(":selected").text();
			}
		}
		else{
			var docdetail = $('#addDocDetail').find("option:first").val();
			var docdetailtext = $('#addDocDetail').find("option:first").text();
		}
		//var fields = $('#formdatadptanah' + ' :input[type="text"],input[type="number"]' );
		var fields = $('#formdatadptanah').find(':input[type="text"],:input[type="number"]');
		fields.each(function(index, element) {
			var isDisabled = $(element).is(':disabled');
			if (!isDisabled) {
				if($(this).val()==''){
				   //console.log($(this).attr('name')+' harus diisi');
				   errorfield=1;
				   $('#'+($(this).attr('id'))+'_help').html('(*)');
			   }
			   else{
				   errorfield=0;
				   $('#'+($(this).attr('id'))+'_help').html('');
				   //console.log($('#ecnameaddtanah').val());
			   }
			} else {
				// Handle input is not disabled
			}
		});
		if(errorfield==1){
			//console.log('Form not submitted.');
		}
		else{
			//console.log('Form submitted.');
		//}
			docdetail = docdetail.split(';');
			groupcode = docdetail[0];
			detailcode = docdetail[1];
			//console.log(groupcode+' & '+detailcode);
			//console.log('CV1 = '+Col_Varchar1+' ; CV2 = '+Col_Varchar2+' ; CD1 = '+Col_Datetime1+' ; CD2 = '+Col_Datetime2+' ; CN1 = '+Col_Numeric1);
			var ttt = $('#detaildpfileupl')[0].files[0];
			var filet = URL.createObjectURL(ttt);
			newRow = docsupportaddtable.row.add( [
				groupcode,
				doctypetext,
				detailcode,
				docdetailtext,
				Col_Varchar1,
				Col_Varchar2,
				Col_Datetime1,
				Col_Datetime2,
				Col_Numeric1,
				$('#origDoc').val(),
				'<a href="'+filet+'" target="_blank">'+ttt.name+'</a><input type="file" name="doc_file[]" class="doc_file" style="display:none">',
				$('#Remarks').val(),
				'<button type="button" class="btn btn-default btn-sm deldp"><i class="fas fa-trash-alt"></i></button>'
				]).draw().node();
			var dataTransfer = new DataTransfer();
			dataTransfer.items.add(ttt);
			$('.doc_file')[calc1].files=dataTransfer.files;
			//console.log(filet);
			calc1++;
			$('#calc1').val(calc1);
			/* if( $('#ecnameaddtanah').val() === null ) {
				$("#savetanahadd").prop('disabled', true);
			}
			else{
				$("#savetanahadd").prop('disabled', false);
			} */
			var coladdx = $('#formdatatanahadd').find(':input[type="text"],:input[type="number"],select').filter('[required]');
			var errorfield=0;
			coladdx.each(function(index, element) {
				var isRequired = $(element).is(':required');
				if (isRequired) {
					console.log($(this).attr('name'));
					//console.log($(this).prop('tagName'));
					inputtype = $(this).prop('tagName');
					attrname = $(this).attr('name');
					coladdx.each(function(index, element) {
						var isReq = $(element).is(':required');
						if (isReq) {
							if(($(element).val()=='')||($(element).val()==null)){
								errorfield++;
								$('#'+($(this).attr('id'))+'_help').html('(*)');
								//$("#adddpbt").prop('disabled', true);
							}
							/* else if($(element).val()==null){
								errorfield++;
								$('#'+($(this).attr('id'))+'_help').html('(*)');
								//$("#adddpbt").prop('disabled', true);
							} */
							else{
								//errorfielddp=0;
								$('#'+($(this).attr('id'))+'_help').html('');
								//$("#adddpbt").prop('disabled', false);
							}
						}
					});
					if(errorfield>0) {
						$("#savetanahadd").prop('disabled', true);
					}
					else{
						$("#savetanahadd").prop('disabled', false);
						/* if(docsupportaddtable.rows().count()<=0){
							$("#savetanahadd").prop('disabled', true);
						}
						else{
							$("#savetanahadd").prop('disabled', false);
						} */
					}			
				}
			});
			$('#modaldatatanahadd').modal('toggle');
		}
		
	});
	
	$('#docsupportaddtable tbody').on('click', 'button.deldp', function () {
		docsupportaddtable.row($(this).parents('tr')).remove().draw();
		/* console.log(docsupportaddtable.rows().count());
		if(docsupportaddtable.rows().count()<=0){
			$("#savetanahadd").prop('disabled', true);
		}
		else{
			$("#savetanahadd").prop('disabled', false);
		} */
		var coladdx = $('#formdatatanahadd').find(':input[type="text"],:input[type="number"],select').filter('[required]');
		var errorfield=0;
		var calc1 = $('#calc1').val();
		calc1--;
		$('#calc1').val(calc1);
		console.log(calc1);
		coladdx.each(function(index, element) {
			var isRequired = $(element).is(':required');
			if (isRequired) {
				console.log($(this).attr('name'));
				//console.log($(this).prop('tagName'));
				inputtype = $(this).prop('tagName');
				attrname = $(this).attr('name');
				coladdx.each(function(index, element) {
					var isReq = $(element).is(':required');
					if (isReq) {
						if(($(element).val()=='')||($(element).val()==null)){
							errorfield++;
							$('#'+($(this).attr('id'))+'_help').html('(*)');
							//$("#adddpbt").prop('disabled', true);
						}
						/* else if($(element).val()==null){
							errorfield++;
							$('#'+($(this).attr('id'))+'_help').html('(*)');
							//$("#adddpbt").prop('disabled', true);
						} */
						else{
							//errorfielddp=0;
							$('#'+($(this).attr('id'))+'_help').html('');
							//$("#adddpbt").prop('disabled', false);
						}
					}
				});
				if(errorfield>0) {
					$("#savetanahadd").prop('disabled', true);
				}
				else{
					//$("#savetanahadd").prop('disabled', false);
					if(docsupportaddtable.rows().count()<=0){
						$("#savetanahadd").prop('disabled', true);
					}
					else{
						$("#savetanahadd").prop('disabled', false);
					}
				}			
			}
		});
	});
	
	$('#adddp').on("hidden.bs.modal", function () {
		$(this).find('form').trigger('reset');
	});
	
	/* $('#savetanahadd2').on("click", function (event) {
		var fileList = [];
		for(var i=0; i< $('.doc_file').length; i++){
		   var file = $('.doc_file')[i].files[0];
		   name = file.name.toLowerCase();
		   size = file.size;
		   type = file.type;
		   //console.log(name+';'+type+';'+size);
		   fileList.push($('.doc_file')[i].files[0]);
		}
		console.log(fileList);
	}); */
	
	$('#dev_mode').on("click", function () {
		if (!$('#formdatatanahadd').length) {
			Swal.fire({ icon: 'info', title: 'Not available', text: 'Auto-fill is only available on the Add Data Tanah page.' });
			return;
		}

		var stamp = Date.now();

		function setSelect2Value(sel, id, text) {
			var $sel = $(sel);
			if ($sel.find('option[value="' + id + '"]').length === 0) {
				$sel.append(new Option(text, id, true, true));
			}
			$sel.val(id).trigger('change');
		}

		function formatDisplayDate(d) {
			var monthNames = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];
			return ('0' + d.getDate()).slice(-2) + ' ' + monthNames[d.getMonth()] + ' ' + d.getFullYear();
		}

		function fetchCityKabName(provinceName) {
			return $.getJSON('core.php', { endpoint: 'getcitykabname', province_q: provinceName, citykab: 'Kota' }).then(function (res) {
				var item = (res.items || [])[0];
				if (item) {
					return { citykab: 'Kota', item: item };
				}
				return $.getJSON('core.php', { endpoint: 'getcitykabname', province_q: provinceName, citykab: 'Kabupaten' }).then(function (res2) {
					var item2 = (res2.items || [])[0];
					if (!item2) { throw new Error('No city/kab master data found for province ' + provinceName + '.'); }
					return { citykab: 'Kabupaten', item: item2 };
				});
			});
		}

		var today = new Date();
		var nextYear = new Date();
		nextYear.setFullYear(today.getFullYear() + 1);

		Swal.fire({
			title: 'Auto-filling...',
			html: '<div class="spinner-border text-success" role="status"></div>',
			showConfirmButton: false,
			allowOutsideClick: false,
			allowEscapeKey: false
		});

		$.getJSON('core.php', { endpoint: 'getprovince' }).then(function (resProvince) {
			var provinceItem = (resProvince.items || [])[0];
			if (!provinceItem) { throw new Error('No province master data found.'); }
			setSelect2Value('#province', provinceItem.id, provinceItem.name);

			return fetchCityKabName(provinceItem.name).then(function (cityKabResult) {
				$('#citykab').val(cityKabResult.citykab).trigger('change');
				var cityItem = cityKabResult.item;
				setSelect2Value('#citykabname', cityItem.id, cityItem.name);

				return $.getJSON('core.php', { endpoint: 'getkecname', province_q: provinceItem.name, citykab: cityKabResult.citykab, citykabname: cityItem.name }).then(function (resKec) {
					var kecItem = (resKec.items || [])[0];
					if (!kecItem) { throw new Error('No kecamatan master data found.'); }
					setSelect2Value('#kecname', kecItem.id, kecItem.name);

					return $.getJSON('core.php', { endpoint: 'getkelname', province_q: provinceItem.name, citykab: cityKabResult.citykab, citykabname: cityItem.name, kecname: kecItem.name }).then(function (resKel) {
						var kelItem = (resKel.items || [])[0];
						if (!kelItem) { throw new Error('No kelurahan master data found.'); }
						setSelect2Value('#kelname', kelItem.id, kelItem.name);
					});
				});
			});
		}).then(function () {
			return $.getJSON('core.php', { endpoint: 'geteclist' });
		}).then(function (resEc) {
			var ecItem = (resEc.items || []).filter(function (it) { return it.id !== ''; })[0];
			if (!ecItem) { throw new Error('No company master data found.'); }
			setSelect2Value('#ecnameaddtanah', ecItem.id, ecItem.name);

			$('#nodin').val('AUTO-' + stamp).trigger('change');
			$('#docno').val('AUTO-DOC-' + stamp).trigger('change');
			$('#rtrw').val('001/001').trigger('change');
			$('#locdoc').val('Auto-fill test location').trigger('change');
			$('#petabidangno').val('AUTO-PB-' + stamp).trigger('change');
			$('#jalan').val('Jl. Auto Fill').trigger('change');
			$('#refdoc').val('-').trigger('change');
			$('#areawide').val('100').trigger('change');
			$('#kampung').val('-').trigger('change');
			$('#sli').val('AUTO-SLI-' + stamp).trigger('change');
			$('#block').val('-').trigger('change');
			$('#remarks').val('Auto-filled test data').trigger('change');
			$('#tglterbit').val(formatDisplayDate(today)).trigger('change');
			$('#tglmsber').val(formatDisplayDate(nextYear)).trigger('change');

			$('#savetanahadd').prop('disabled', false);

			Swal.close();
			$.notify({
				message: 'Header auto-filled with test data.'
			}, {
				type: 'success',
				placement: { from: 'top', align: 'right' },
				delay: 2000
			});
		}).catch(function (err) {
			Swal.close();
			Swal.fire({ icon: 'error', title: 'Auto-fill failed', text: (err && err.message) ? err.message : 'Could not load master data.' });
		});
	});

	$('#savetanahadd').on("click", function (event) {
		var $btn = $(this);
		if ($btn.prop('disabled')) {
			return;
		}
		$btn.prop('disabled', true);
		Swal.fire({
			title: 'Saving...',
			html: '<div class="spinner-border text-success" role="status"></div>',
			showConfirmButton: false,
			allowOutsideClick: false,
			allowEscapeKey: false
		});
		// Defer to the next tick so the browser paints the dialog above
		// before running the (synchronous) form/table serialization below.
		setTimeout(function() {
		var fileList = [];
		for(var i=0; i< $('.doc_file').length; i++){
		   var file = $('.doc_file')[i].files[0];
		   name = file.name.toLowerCase();
		   size = file.size;
		   type = file.type;
		   //console.log(name+';'+type+';'+size);
		   fileList.push($('.doc_file')[i].files[0]);
		}
		//console.log(fileList);
		//console.log('Clicked');
		var formdata1 = $('#formdatatanahadd').serializeArray();
		var savedata = "saveaddtanah";
		let formData = new FormData();
		formData.append("savedata", savedata);
		formData.append("fileList", fileList);
		//console.log(savedata);
		fileList.forEach(function (file) {
            formData.append('fileList[]', file);
        });
		formdata1.forEach(function(fields){
			formData.append(fields.name, fields.value);
		});
		var GroupCodeArray = docsupportaddtable.column(0).data().toArray();
		var DetailCodeArray = docsupportaddtable.column(2).data().toArray();
		var ColVarchar1Array = docsupportaddtable.column(4).data().toArray();
		var ColVarchar2Array = docsupportaddtable.column(5).data().toArray();
		var ColDatetime1Array = docsupportaddtable.column(6).data().toArray();
		var ColDatetime2Array = docsupportaddtable.column(7).data().toArray();
		var ColNumeric1Array = docsupportaddtable.column(8).data().toArray();
		var OrigDocArray = docsupportaddtable.column(9).data().toArray();
		var RemarksArray = docsupportaddtable.column(11).data().toArray();
		/* formData.append("groupcode", GroupCodeArray);
		formData.append("detailcode", DetailCodeArray);
		formData.append("colvarchar1", ColVarchar1Array);
		formData.append("colvarchar2", ColVarchar2Array);
		formData.append("coldatetime1", ColDatetime1Array);
		formData.append("coldatetime2", ColDatetime2Array);
		formData.append("colnumeric1", ColNumeric1Array);
		formData.append("origdoc", OrigDocArray);
		formData.append("Remarks", RemarksArray); */
		if(GroupCodeArray instanceof Array){
			GroupCodeArray.forEach(value => formData.append('groupcode[]' , value));           
		}else{
			formData.append("groupcode", GroupCodeArray);    
		}
		if(DetailCodeArray instanceof Array){
			DetailCodeArray.forEach(value => formData.append('detailcode[]', value));           
		}else{
			formData.append("detailcode", DetailCodeArray);    
		}
		if(ColVarchar1Array !== null){
			if(ColVarchar1Array instanceof Array){
				ColVarchar1Array.forEach(value => formData.append('colvarchar1[]', value));           
			}else{
				formData.append("colvarchar1", ColVarchar1Array);    
			}
		}
		if(ColVarchar2Array !== null){
			if(ColVarchar2Array instanceof Array){
				ColVarchar2Array.forEach(value => formData.append('colvarchar2[]', value));           
			}else{
				formData.append("colvarchar2", ColVarchar2Array);    
			}
		}
		if(ColDatetime1Array !== null){
			if(ColDatetime1Array instanceof Array){
				ColDatetime1Array.forEach(value => formData.append('coldatetime1[]', value));           
			}else{
				formData.append("coldatetime1", ColDatetime1Array);    
			}
		}
		if(ColDatetime2Array !== null){
			if(ColDatetime2Array instanceof Array){
				ColDatetime2Array.forEach(value => formData.append('coldatetime2[]', value));           
			}else{
				formData.append("coldatetime2", ColDatetime2Array);    
			}
		}
		if(ColNumeric1Array !== null){
			if(ColNumeric1Array instanceof Array){
				ColNumeric1Array.forEach(value => formData.append('colnumeric1[]', value));           
			}else{
				formData.append("colnumeric1", ColNumeric1Array);    
			}
		}
		if(OrigDocArray instanceof Array){
			OrigDocArray.forEach(value => formData.append('origdoc[]', value));           
		}else{
			formData.append("origdoc", OrigDocArray);    
		}
		if(RemarksArray instanceof Array){
			RemarksArray.forEach(value => formData.append('Remarks[]', value));           
		}else{
			formData.append("Remarks", RemarksArray);    
		}
		//console.table(Object.fromEntries(formData));
		$.ajax({
			url: 'core.php',
			type: 'post',
			data: formData,
			processData: false,
			contentType: false,
			success: function(response){ 
				Swal.close();
				if(response.indexOf('Error!') === 0){
					$btn.prop('disabled', false);
					$.notify({
						message: response
					}, {
						type: "danger",
						placement: {
							from: "top",
							align: "right"
						},
						delay: 3000
					});
					return;
				}
				$.notify({
					// message only
					message: 'Data tersimpan!'
				}, {
					type: "success", // green color
					placement: {
						from: "top",
						align: "right"
					},
					delay: 1500
				});
				setTimeout(function() {
					location.replace('?pg=datatanahdetail/view/' + response);
				}, 1500);
			},
			error: function(xhr){
				Swal.close();
				$btn.prop('disabled', false);
				Swal.fire({
					icon: 'error',
					title: 'Error ' + xhr.status,
					text: xhr.responseText || 'Failed to save data. Please try again.'
				});
			}
		});
		}, 0);
	});

	// FORMAT TANGGAL
		// TANGGAL TERBIT DI DATATANAHDETAIL
		$(document).on('focus', "#tglterbit", function () {
			$(this).datetimepicker({
				format: 'DD-MM-YYYY',
				icons: {
					time: "la la-clock-o",
					date: "la la-calendar",
					up: "la la-arrow-up",
					down: "la la-arrow-down",
					previous: "la la-chevron-left",
					next: "la la-chevron-right",
					today: "la la-calendar-check-o",
					clear: "la la-trash-o"
				}
			})
			// Remove previous handler to avoid duplicates
			$(this).off('dp.change.tglterbit');
			$(this).on('dp.change.tglterbit', function (e) {
				if (!e.date) return;
				var dateObj = e.date.toDate();
				const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
				let formatted = ('0' + dateObj.getDate()).slice(-2) + ' ' + monthNames[dateObj.getMonth()] + ' ' + dateObj.getFullYear();
				$(this).val(formatted);
				$(this).attr('data-original', e.date.format('DD-MM-YYYY'));
			});
		});

		// TANGGAL TERBIT DI DATATANAHDETAIL

		// TANGGAL BERAKHIR DI DATATANAHDETAIL
		$(document).on('focus', "#tglmsber", function () {
			$(this).datetimepicker({
				format: 'DD-MM-YYYY',
				icons: {
					time: "la la-clock-o",
					date: "la la-calendar",
					up: "la la-arrow-up",
					down: "la la-arrow-down",
					previous: "la la-chevron-left",
					next: "la la-chevron-right",
					today: "la la-calendar-check-o",
					clear: "la la-trash-o"
				}
			})
			// Remove previous handler to avoid duplicates
			$(this).off('dp.change.tglmsber');
			$(this).on('dp.change.tglmsber', function (e) {
				if (!e.date) return;
				var dateObj = e.date.toDate();
				const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
				let formatted = ('0' + dateObj.getDate()).slice(-2) + ' ' + monthNames[dateObj.getMonth()] + ' ' + dateObj.getFullYear();
				$(this).val(formatted);
				$(this).attr('data-original', e.date.format('DD-MM-YYYY'));
			});
		});
		// TANGGAL BERAKHIR DI DATATANAHDETAIL

		
		$('#formdatatanahedit').on('submit', function() {
			var tglInput = $('#tglterbit');
			var tglmsber = $('#tglmsber');
			if (tglInput.val().match(/^[0-9]{2} [A-Za-z]{3} [0-9]{4}$/)) {
				let parts = tglInput.val().split(' ');
				const monthMap = {
					Jan: '01', Feb: '02', Mar: '03', Apr: '04', May: '05', Jun: '06',
					Jul: '07', Aug: '08', Sep: '09', Oct: '10', Nov: '11', Dec: '12'
				};
				let dmy = parts[0] + '-' + monthMap[parts[1]] + '-' + parts[2];
				tglInput.val(dmy);
			}else if(tglmsber.val().match(/^[0-9]{2} [A-Za-z]{3} [0-9]{4}$/)){
				let parts = tglmsber.val().split(' ');
				const monthMap = {
					Jan: '01', Feb: '02', Mar: '03', Apr: '04', May: '05', Jun: '06',
					Jul: '07', Aug: '08', Sep: '09', Oct: '10', Nov: '11', Dec: '12'
				};
				let asd = parts[0] + '-' + monthMap[parts[1]] + '-' + parts[2];
				tglmsber.val(asd);
			} else if (tglInput.attr('data-original')) {
				tglInput.val(tglInput.attr('data-original'));
			}
		});

	// FORMAT TANGGAL

	/* $('.tesal').click(function(event) { 
        bootbox.confirm({
			title: "Peringatan!",
			message: "Hapus data ini?",
			buttons: {
				confirm: {
					label: 'Ya',
					className: 'btn-success'
				},
				cancel: {
					label: 'Tidak',
					className: 'btn-danger'
				}
			},
			callback: function (result) {
				if(result=='true'){
					console.log('Data akan dihapus!');
				}
				else{
					console.log('Data tidak jadi dihapus!');
				}
			}
		});
    });
	$('.deltanah').click(function(event) { 
        bootbox.confirm({
			title: "Peringatan!",
			message: "Hapus data ini?",
			buttons: {
				confirm: {
					label: 'Ya',
					className: 'btn-success'
				},
				cancel: {
					label: 'Tidak',
					className: 'btn-danger'
				}
			},
			callback: function (result) {
				if(result=='true'){
					console.log('Data akan dihapus!');
				}
				else{
					console.log('Data tidak jadi dihapus!');
				}
			}
		});
    }); */

	// MASTER ACCESS

		$('#get_user_access').select2({
			theme: 'bootstrap4',
			dropdownCssClass: 'smallSelect',	  
			ajax: {
				url: 'core.php',
				type: 'get',
				dataType: 'json',
				data: function (params) {
				var query = {
					endpoint:"getaccessuserlist",
					accessuser:params.term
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

			$('#doctypeaccess').select2({
			theme: 'bootstrap4',
			dropdownCssClass: 'smallSelect',	  
			ajax: {
				url: 'core.php',
				type: 'get',
				dataType: 'json',
				data: function (params) {
				var query = {
					endpoint:"getdoctypeaccess",
					doctypeaccess:params.term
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



			var tablemasteraccess =
			$('#tablemasteraccess').DataTable({
			autoWidth: false,
			processing: true,
			serverSide: true,
			order: [[0, 'asc']],
			ajax: {
				url: 'API/get_master_access_by_user.php',
				type: 'POST',
				data: function (d) {
				d.user_access = $('#get_user_access').val();
				}
			},
			columns: [
				{ data: 'no', defaultContent: '' },
				{ data: 'Doc_Type', defaultContent: '' },
				{ data: 'Land_Folder', defaultContent: '' },
				{ data: 'actions', defaultContent: '' }
			],
			columnDefs: [
				{ targets: 0, width: '2%', className: 'text-center' },
				{ targets: 1, width: '8%', className: 'text-center' },
				{ targets: 2, width: '62%', className: 'text-truncate-cell' },
				{ targets: 3, width: '15%', orderable: false, searchable: false, className: 'text-center' }
			]
			});

			$('#tablemasteraccess tbody').on('click', '.del-access', function () {
				var folder = $(this).data('folder');
				var docType = $(this).data('doctype');
				var userAccess = $('#get_user_access').val();

				if (!folder || !userAccess) {
				Swal.fire({ icon: 'warning', title: 'Warning', text: 'Invalid row or user.' });
				return;
				}

				Swal.fire({
					icon: 'question',
					title: 'Confirmation',
					text: 'Delete access for folder "' + folder + '" ?',
					showCancelButton: true,
					confirmButtonText: 'Delete',
					cancelButtonText: 'Cancel'
				}).then(function (result) {
					if (!result.isConfirmed) return;

					$.ajax({
						url: 'API/delete_access.php',
						type: 'POST',
						dataType: 'json',
						data: {
						user_access: userAccess,
						folder_key: folder,
						doc_type: docType
						},
							success: function (res) {
								if (res && res.success) {
									Swal.fire({ icon: 'success', title: 'Success', text: 'Access deleted.' });
									tablemasteraccess.ajax.reload(null, false);
									list_access_available.ajax.reload(null, false);
								} else {
									Swal.fire({ icon: 'error', title: 'Failed', text: (res && res.message) ? res.message : 'Delete failed.' });
								}
							},
								error: function (xhr) {
									Swal.fire({ icon: 'error', title: 'Error ' + xhr.status, text: 'Failed to proceed' });
								}
					});
				});
			});

			$('#get_user_access').on('change', function() {
				tablemasteraccess.ajax.reload();
			});

			var list_access_available= 
			$('#list_access_available').DataTable({
				autoWidth: false,
				createdRow: function(row, data, dataIndex) {
				$(row).css('cursor', 'pointer');
			},
			processing: true,
			serverSide: true,
			order: [[0, 'asc']],
			ajax: {
					url: 'API/get_list_access_available.php', // Replace with the path to your server-side script
				type: 'POST',
				data: function(d) {
					d.user_access = $('#get_user_access').val();
					d.company = $('#ecnametanahlist').val(); // <-- pass selected company
					d.project = $('#project').val();
					d.kecamatan = $('#kecamatantanahlist').val();
					d.project = $('#pcnametanahlist').val();
					d.kotakab = $('#kotakablist').val();
					d.namakotakab = $('#namakotakablist').val();
					d.loklist = $('#loklist').val();
					d.tipedokumenlist = $('#doctypeaccess').val();
				}
			},
			columns: [
					{ data: 'no', width: "5px", className: "text-center" },
					{ data: 'Doc_Type', width: "20px", className: "text-center" },
					{ data: 'Land_Folder', width: "50px", className: "text-center"},
					{ data: 'Land_City_Kab_Name', width: "20px" },
					{ data: 'Land_Kec', width: "20px" },
					{ data: 'Land_EC_Loc_Name', width: "20px" },
					{ data: 'Land_PC_Loc_Name', width: "20px" },
					{ data: 'actions', width: "50px", orderable: false, searchable: false, className: "text-center" }
				],
				    initComplete: function () {
					var $filter = $('#list_access_available_wrapper .dataTables_filter');
						$filter.css({
						display: 'flex',
						alignItems: 'center'
						});

						if ($('#btnGrantAccess').length === 0) {
						$('<button>', {
							id: 'btnGrantAccess',
							type: 'button',
							class: 'btn btn-sm btn-outline-success mr-2 mb-2',
							text: 'Grant Access'
						}).insertBefore($filter.find('label'));
					}
			}});

			// Keep selected keys across DataTable redraw/page change
			var selectedAccessItems = new Map();

			function updateSelectAllHeaderState() {
				var $rows = $('#list_access_available tbody .row-access-check');
				var total = $rows.length;
				var checked = $rows.filter(':checked').length;

				// Only check "Select All" if every visible row is checked.
				$('#selectAllAccess')
					.prop('indeterminate', false)
					.prop('checked', total > 0 && checked === total);
			}

			// Header checkbox: check/uncheck visible rows and sync Set
			$('#selectAllAccess').on('change', function () {
				var isChecked = this.checked;
					$('#list_access_available tbody .row-access-check').each(function () {
						var key = String($(this).data('key'));
						var docType = String($(this).data('doctype') || '');
						$(this).prop('checked', isChecked);

						if (isChecked) {
						selectedAccessItems.set(key, { folder_key: key, doc_type: docType });
						} else {
						selectedAccessItems.delete(key);
						}
					});
				this.indeterminate = false;
			});

			$(document).on('click', '#btnGrantAccess', function () {
				var userAccess = $('#get_user_access').val();
				var folderKeys = Array.from(selectedAccessItems);
				var selectedRows = Array.from(selectedAccessItems.values());
				if (selectedRows.length === 0) {
					Swal.fire({ icon: 'warning', title: 'Warning', text: 'Please select at least 1 folder.' });
					return;
				}

				if (!userAccess) {
					Swal.fire({ icon: 'warning', title: 'Warning', text: 'Please select user first.' });
					return;
				}

				if (folderKeys.length === 0) {
					Swal.fire({ icon: 'warning', title: 'Warning', text: 'Please select at least 1 folder.' });
					return;
				}

				Swal.fire({
					icon: 'question',
					title: 'Confirmation',
					text: 'Grant access for ' + folderKeys.length + ' folder(s) to user "' + userAccess + '"?',
					showCancelButton: true,
					confirmButtonText: 'Submit',
					cancelButtonText: 'Cancel'
				}).then(function (result) {
					if (!result.isConfirmed) return;

					$.ajax({
						url: 'API/grant_access.php',
						type: 'POST',
						dataType: 'json',
						contentType: 'application/json; charset=UTF-8',
						processData: false,
						data: JSON.stringify({
							user_access: userAccess,
							selected_rows: selectedRows
						}),
						success: function (res) {
							if (res && res.success) {
							Swal.fire({ icon: 'success', title: 'Success', text: 'Grant Access success.' });
							selectedAccessItems.clear();
							$('#selectAllAccess').prop('checked', false).prop('indeterminate', false);
							list_access_available.ajax.reload(null, false);
							tablemasteraccess.ajax.reload(null, false);
							} else {
							Swal.fire({ icon: 'error', title: 'Failed', text: (res && res.message) ? res.message : 'Grant Access failed.' });
							}
						},
						error: function (xhr) {
							Swal.fire({ icon: 'error', title: 'Error ' + xhr.status, text: xhr.responseText || 'Failed to proceed' });
						}
					});
				});
			});

			// Row checkbox: sync Set + header state
			$('#list_access_available tbody').on('change', '.row-access-check', function () {
				var key = String($(this).data('key'));
				var docType = String($(this).data('doctype') || '');
					if (this.checked) {
						selectedAccessItems.set(key, { folder_key: key, doc_type: docType });
					} else {
						selectedAccessItems.delete(key);
					}
				updateSelectAllHeaderState();
			});

			// On every draw (next page/search/order), re-apply checks from Set
			list_access_available.on('draw', function () {
				$('#list_access_available tbody .row-access-check').each(function () {
					var key = String($(this).data('key'));
					$(this).prop('checked', selectedAccessItems.has(key));
				});
				updateSelectAllHeaderState();
			});

			$('#get_user_access').on('change', function() {
				selectedAccessItems.clear();
				$('#selectAllAccess').prop('checked', false).prop('indeterminate', false);
				list_access_available.ajax.reload();
			});


			$('#get_user_access').on('change', function() {
				list_access_available.ajax.reload();
		});

			$('#ecnametanahlist, #kotakablist, #kecamatantanahlist, #pcnametanahlist, #namakotakablist, #loklist, #doctypeaccess').on('change', function() {
				list_access_available.ajax.reload();
			});

			localStorage.removeItem('checkedRows');
	// MASTER ACCESS

	// APPROVAL
		$(function () {
		var landCode_apv = $('#land_code_apv').val() || '';

		$('#lend_apv_summary').DataTable({
			processing: true,
			serverSide: true,
			paging: true,
			lengthChange: true,
			searching: true,
			ordering: false,
			info: true,
			autoWidth: false,
			responsive: false,
			ajax: {
				url: 'API/server_processing_lend_approval.php',
				type: 'POST',
				data: function (d) {
					d.Land_Code = landCode_apv;
				}
			},
			columns: [
				{
					data: null,
					render: function (data, type, row, meta) {
						return meta.row + meta.settings._iDisplayStart + 1;
					}, className: 'text-center'
				},
				{ data: 'Land_Folder', defaultContent: '' , className: 'text-center' },
				{ data: 'DP_Name', defaultContent: '' },
				{ data: 'Detail', defaultContent: '' },
				{ data: 'Document_Number', defaultContent: '' },
				{ data: 'Keterangan', defaultContent: '' },
				{ data: 'Tanggal_Terbit', defaultContent: '' },
				{ data: 'Tanggal_Expired', defaultContent: '' },
				{ data: 'Luasan', defaultContent: '' },
				{ data: 'Attachment', defaultContent: '' },
				{ data: 'Action', defaultContent: '' }
			]
		});
	});
	// APPROVAL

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

