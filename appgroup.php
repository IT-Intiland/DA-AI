<!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Application Group</h1>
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
					<h3 class="card-title">Group of Applications</h3>
				  </div>
				  <!-- /.card-header -->
				  <div class="card-body">
					<table id="appgrouptable" class="table table-bordered table-striped table-hover dataTable dtr-inline">
					  <thead>
					  <tr>
						<th>App Group</th>
						<th>Group Name</th>
						<th>Status</th>
					  </tr>
					  </thead>
					  <tbody>
					  <?php
							$sql="select * from dbo.[ST_General_App]";
							$res=runSQL_srv($sql);
							while($row =  $res->fetch( PDO::FETCH_ASSOC )) {
					  ?>
					  <tr>
						<td><?php echo $row["App_Group"];?></td>
						<td><?php echo $row["Group_Name"];?></td>
						<td><?php echo $row["Sts_Record"];?></td>
					  </tr>
					  <?php
							}
					  ?>
					  </tbody>					 
					</table>
				  </div>
				  <!-- /.card-body -->
				</div>
				<!-- /.card -->
			  </div>
		</div>
	  </div>
	</section>
    <!-- /.content -->
	
	<div class="modal fade" id="detailAppGroupModal">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Application Detail</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div class="row">
          <div class="col-12 col-sm-12">
            <div class="card card-lightblue card-outline card-tabs">
              <div class="card-header p-0 pt-1 border-bottom-0">
                <ul class="nav nav-tabs" id="appgroup-tab" role="tablist">
                  <li class="nav-item">
                    <a class="nav-link active" id="appgroup-tab-home-tab" data-toggle="pill" href="#appgroup-tab-home" role="tab" aria-controls="app-tab-home">Application Detail</a>
                  </li>
              </div>
              <div class="card-body">
                <div class="tab-content" id="app-tab-tabContent">
                  <div class="tab-pane fade" id="appgroup-tab-home" role="tabpanel" aria-labelledby="appgroup-tab-home-tab">
				  <form class="form-horizontal">
					<div class="card-body">
					  <div class="form-group row">
						<label for="inputEmail3" class="col-sm-2 col-form-label">Email</label>
						<div class="col-sm-4">
						  <input type="email" class="form-control" id="inputEmail3" placeholder="Email">
						</div>
						<label for="inputEmail3" class="col-sm-2 col-form-label text-right">Email</label>
						<div class="col-sm-4">
						  <input type="email" class="form-control" id="inputEmail3" placeholder="Email">
						</div>
					  </div>
					  <div class="form-group row">
						<label for="inputPassword3" class="col-sm-2 col-form-label">Password</label>
						<div class="col-sm-10">
						  <input type="password" class="form-control" id="inputPassword3" placeholder="Password">
						</div>
					  </div>
					</div>
					<!-- /.card-footer -->
				  </form>
                  </div>
                </div>
              </div>
              <!-- /.card -->
            </div>
          </div>
            </div>
            <div class="modal-footer justify-content-end">
              <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->