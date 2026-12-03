<!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Import File</h1>
          </div><!-- /.col -->
          <!-- <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard v1</li>
            </ol>
          </div>/.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
		<div class="row">
			<div class="col-12">            
				<div class="card">
				  <div class="card-header">
					<h3 class="card-title">Import File Permit/BP</h3>
				  </div>
				  <!-- /.card-header -->
				  <div class="card-body">					
					<div class="row">
					  <div class="col-md-12">
						<div class="card card-default">
						  <div class="card-header">
							<h3 class="card-title w-100">Upload File <a href="http://int-apps02.intiland.com:88/Document_Archive/uploads/Template/Template%20Data%20PermitBP.xlsx" target="_blank" style="float: right;">Download Template File</a></h3>
						  </div>
						  <div class="card-body">
							<div id="actionspmtbp" class="row">
							  <div class="col-lg-6">
								<div class="btn-group w-100">
								  <!--<span class="btn btn-success col fileinput-button dz-clickable">
									<i class="fas fa-plus"></i>
									<span>Add file</span>
								  </span>-->
								  <button class="btn btn-success col fileinput-button dz-clickable">
									<i class="fas fa-plus"></i>
									<span>Add file</span>
								  </button>
								  <button type="submit" class="btn btn-primary col start">
									<i class="fas fa-upload"></i>
									<span>Start upload</span>
								  </button>
								  <button data-dz-remove type="reset" class="btn btn-warning col cancel">
									<i class="fas fa-times-circle"></i>
									<span>Cancel upload</span>
								  </button>
								</div>
							  </div>
							  <div class="col-lg-6 d-flex align-items-center">
								<div class="fileupload-process w-100">
								  <div id="total-progress" class="progress progress-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
									<div class="progress-bar progress-bar-success" style="width:0%;" data-dz-uploadprogress=""></div>
								  </div>
								</div>
							  </div>
							</div>
							<div class="table table-striped files" id="previewspmtbp">
								<div id="templatepmtbp" class="row mt-2">
									<div class="col-auto">
										<span class="preview"><img src="data:," alt="" data-dz-thumbnail /></span>
									</div>
									<div class="col d-flex align-items-center">
										<p class="mb-0">
										  <span class="lead" data-dz-name></span>
										  (<span data-dz-size></span>)
										</p>
										<strong class="error text-danger" data-dz-errormessage></strong>
									</div>
									<div class="col-4 d-flex align-items-center">
										<div class="progress progress-striped active w-100" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
										  <div class="progress-bar progress-bar-success" style="width:0%;" data-dz-uploadprogress></div>
										</div>
									</div>
									<div class="col-auto d-flex align-items-center">
									  <div class="btn-group">
										<button class="btn btn-danger delete">
										  <i class="fas fa-trash"></i>
										  <span>Delete</span>
										</button>
									  </div>
									</div>
								</div>
							</div><br>
							<div id="actionpmtbp" class="row">
							  <div class="col-lg-12 text-center">
								<div class="btn-group w-50">
									<button type="submit" class="btn btn-primary col process" disabled>
									<i class="fas fa-upload"></i>
									<span>Process</span>
								  </button>
								</div>
							  </div>
							</div><br>
							<div id="dispprocess" class="row">
							  <div class="col-lg-12 text-center">
								<div class="filmoving-process w-100">
								  <div id="moving-progress" class="progress progress-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
									<!--<div class="progress-bar progress-bar-success" style="width:0%;"></div>-->
								  </div>
								</div>								
							  </div>
							  <div id="message"></div>
							  <div class="col-lg-12 text-center mt-2">
								<button type="button" id="btnShowSummaryPmtbp" class="btn btn-info btn-sm" style="display:none;">
									<i class="fas fa-list-alt"></i> Lihat Ringkasan Proses
								</button>
							  </div>
							</div>
						  </div>
						  <!-- /.card-body -->
						  <div class="d-flex justify-content-center">
							<div class="spinner-border text-info" id="loading" style="display:none" role="status"><span class="sr-only">Loading...</span></div>
						  </div>
						  <div class="card-footer bg-white">
							Log :
							<div class="btn-group float-right">
							  <button type="button" class="btn btn-default btn-md" id="savelog" data-container="body" title="Save">
								<i class="far fa-save"></i>
							  </button>
							</div>
							<div class="col-lg-12 bg-light mt-3 w-100" id="error-log" style="min-height:100px;">
							</div><br>
							<div class="col-lg-12 p-0 m-0" id="error-tablewrap" style="min-height:150px;">
								<table id="error-table" class="display table table-sm table-bordered table-striped rounded-3 border overflow-hidden p-0 m-0">
								  <thead>
								  <tr>
									<th class="text-center">ID Folder</th>
									<th class="text-center">Tipe</th>
									<th class="text-center">Group / Detail</th>
									<th class="text-center">File Name</th>
									<th class="text-center">Status</th>
									<th class="text-center">Keterangan Error</th>
								  </tr>
								  </thead>
								  <tbody>
								  </tbody>
								</table>
							</div>							
						  </div>
						</div>
						<!-- /.card -->
					  </div>
					</div>
				  
					
				  </div>
				  <!-- /.card-body -->
				</div>
				<!-- /.card -->
			  </div>
		</div>
	  </div>
	</section>
    <!-- /.content -->
	<script src="assets/plugins/dropzone/min/dropzone.min.js"></script>
	<!-- jQuery -->
	<script src="assets/plugins/jquery/jquery.min.js"></script>
	<!-- jQuery UI 1.11.4 -->
	<script src="assets/plugins/jquery-ui/jquery-ui.min.js"></script>
	<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
	<script>
	  $.widget.bridge('uibutton', $.ui.button)
	</script>
	<!-- Bootstrap 4 -->
	<script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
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
	<link type="text/css" href="assets/plugins/datatables-checkbox/dataTables.checkboxes.css" rel="stylesheet" />
	<script type="text/javascript" src="assets/plugins/datatables-checkbox/dataTables.checkboxes.min.js"></script>
	<script>	
	var previewNodepmtbp = document.querySelector("#templatepmtbp");
	previewNodepmtbp.id = "";
	var previewTemplatepmtbp = previewNodepmtbp.parentNode.innerHTML;
	previewNodepmtbp.parentNode.removeChild(previewNodepmtbp);
	
	//var prfile = "<?php echo session_id() ?>"+(0|Math.random()*9e6).toString(36);
	var prfile = Math.random().toString(36).substring(2,12);

	function escapeHtmlPmtbp(str){
		return String(str==null ? "" : str).replace(/[&<>"']/g, function(c){
			return ({"&":"&amp;","<":"&lt;",">":"&gt;","\"":"&quot;","'":"&#39;"})[c];
		});
	}

	var errortable = $('#error-table').DataTable({
		dom: 'Bfrtip',
		"buttons": [{extend: 'excel', text: 'Download Excel'}, {extend: 'copy', text: 'Copy'}],
		searching: true,
		ordering: true,
		paging: true,
		pageLength: 25,
		responsive: true,
		data: [],
		columns : [
			{
				data: 'folder',
				render: function(d){ return escapeHtmlPmtbp(d); }
			},
			{
				data: 'type',
				className: 'text-center',
				render: function(d){ return escapeHtmlPmtbp(d||'-'); }
			},
			{
				data: 'group',
				render: function(d){ return escapeHtmlPmtbp(d||''); }
			},
			{
				data: 'file',
				render: function(d){ return escapeHtmlPmtbp(d||''); }
			},
			{
				data: 'status',
				className: 'text-center',
				render: function(d){
					var cls = (d === 'Gagal') ? 'text-danger' : 'text-success';
					return '<span class="'+cls+'">'+escapeHtmlPmtbp(d)+'</span>';
				}
			},
			{
				data: 'error',
				render: function(d){ return escapeHtmlPmtbp(d||''); }
			}
		]
	});
	
	var myDropzonepmtbp = new Dropzone(document.body, { // Make the whole body a dropzone
		url: "upfilepermitbp_v2.php", // Set the url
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
	})
	
	myDropzonepmtbp.on("addedfile", function(file) {
		// Hookup the start button
		//file.previewElement.querySelector(".start").onclick = function() { myDropzone.enqueueFile(file) }
		document.querySelector("#actionspmtbp .start").onclick = function() {
			myDropzonepmtbp.enqueueFiles(myDropzonepmtbp.getFilesWithStatus(Dropzone.ADDED));
			//console.log(myDropzonepmtbp.files[0].upload['filename']);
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
			xhttp.open("POST", "upfilepermitbp_v2.php", false);
			xhttp.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
			xhttp.send("action=deletefile&filedelete="+myDropzonepmtbp.files[0].upload['filename']);
			myDropzonepmtbp.removeAllFiles(true);
			document.querySelector("#actionpmtbp .process").setAttribute("disabled", "disabled");
			document.querySelector(".card-footer").innerHTML="";
			document.querySelector("#message").innerHTML="";
			//document.querySelector("#error-log").innerHTML="";
			document.querySelector("#total-progress .progress-bar").style.width = "0%";
		}
	})
	
	myDropzonepmtbp.on("totaluploadprogress", function(progress) {
		document.querySelector("#total-progress .progress-bar").style.width = progress + "%"
	})
	
	myDropzonepmtbp.on("sending", function(file) {
		// Show the total progress bar when upload starts
		document.querySelector("#total-progress").style.opacity = "1"
		// And disable the start button
		//file.previewElement.querySelector(".start").setAttribute("disabled", "disabled")
		
	})
	
	myDropzonepmtbp.on("queuecomplete", function(progress) {
		document.querySelector("#total-progress").style.opacity = "0"
		document.querySelector("#actionpmtbp .process").removeAttribute("disabled")
	})
	
	function processdocpmtbp(){
		var filename=myDropzonepmtbp.files[0].upload['filename'];		
		$("#error-log").html('');
		$.ajax({
			url: "upfilepermitbp_v2.php",
			type: 'post',
			async: true,
			contentType: 'application/x-www-form-urlencoded',
			data: {filename: filename,prfile:prfile},
			success:function(response){ 
				console.log(filename);
				//$("#error-log").val(response);
				//$("#message").append("Finished");
				document.getElementById("loading").style.display = 'none';
				$("#error-log").html(response);
			}
		})
	}
	
	document.querySelector("#actionspmtbp .start").onclick = function() {
		myDropzonepmtbp.enqueueFiles(myDropzonepmtbp.getFilesWithStatus(Dropzone.ADDED))
	}
	document.querySelector("#actionpmtbp .process").onclick = function() {
		document.getElementById("loading").style.display = '';
		startmonpmtbp();
		processdocpmtbp();
		document.querySelector("#actionpmtbp .process").setAttribute("disabled", "disabled");
		document.querySelector("#actionspmtbp .cancel").setAttribute("disabled", "disabled");
		document.querySelector("#actionspmtbp .start").setAttribute("disabled", "disabled");
		document.querySelector("#actionspmtbp .fileinput-button").setAttribute("disabled", "disabled");
		document.querySelector("#previewspmtbp .delete").setAttribute("disabled", "disabled");
	}
	document.querySelector("#actionspmtbp .cancel").onclick = function() {
		myDropzonepmtbp.removeAllFiles(true);
		document.querySelector("#actionpmtbp .process").setAttribute("disabled", "disabled");
		document.getElementById("loading").style.display = 'none';
	}
	
	function startmonpmtbp(){
		//console.log("calling startmon");
		starttime = performance.now();
		timer = window.setInterval(refreshProgresspmtbp, 100);
	}
	
	var lastUploadResultPmtbp = null;

	function completedpmtbp(data) {
      endtime = performance.now();
	  duration = endtime-starttime;
	  duration = msToTime(duration);
	  $("#message").append("<br>Completed in : "+duration+" seconds.");
      window.clearInterval(timer);

	  lastUploadResultPmtbp = data;
	  document.getElementById("btnShowSummaryPmtbp").style.display = '';

	  if(data && data.summary && data.summary.details){
		  errortable.clear().rows.add(data.summary.details).draw();
	  }

	  showSummaryPopupPmtbp(data);
    }

	document.getElementById("btnShowSummaryPmtbp").onclick = function(){
		if(lastUploadResultPmtbp){
			showSummaryPopupPmtbp(lastUploadResultPmtbp);
		}
	}

	function showSummaryPopupPmtbp(data) {
	  var summary = data && data.summary ? data.summary : null;
	  if(summary){
		  var totalErrorFolder = summary.total_error_folder || 0;
		  var hasError = totalErrorFolder > 0;
		  Swal.fire({
			  title: hasError ? "Proses Selesai Dengan Error" : "Proses Selesai",
			  icon: hasError ? "warning" : "success",
			  html: hasError
				  ? "Total folder yang error: <b>"+totalErrorFolder+"</b>"
				  : "Semua data berhasil diproses.<br>"
					  + "Total Folder : <b>"+summary.total_folder+"</b><br>"
					  + "Total Folder Berhasil : <b>"+summary.total_processed+"</b>"
		  });
	  }
	  else{
		  var isError = data && data.message && data.message.toLowerCase().indexOf("error") !== -1;
		  Swal.fire({
			  title: isError ? "Proses Gagal" : "Proses Selesai",
			  icon: isError ? "error" : "success",
			  html: (data && data.message) ? data.message : "Upload data selesai diproses."
		  });
	  }
    }
	
	function refreshProgresspmtbp() {
      // We use Ajax again to check the progress by calling the checker script.
      // Also pass the session id to read the file because the file which storing the progress is placed in a file per session.
      // If the call was success, display the progress bar.
	  
      //$("#message").html(Date());
	  
	  $.ajax({
        //url: "progdaemon.php?file=<?php echo session_id() ?>",
		url: "progdaemon.php?file="+prfile,
        success:function(data){
          $("#moving-progress").html('<div class="progress-bar progress-bar-success" style="width:' + data.percent + '%;"></div>');
          if (data.message) {
			$("#message").html(data.message);
		  }
          // If the process is completed, we should stop the checking process.
          if (data.percent == 100) {
            window.clearInterval(timer);
            completedpmtbp(data);
          }
        }
      });
    }
	</script>
	
