<!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Application List</h1>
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
					<h3 class="card-title">List of Applications</h3>
				  </div>
				  <!-- /.card-header -->
				  <div class="card-body">
					<table id="applisttable" class="table table-bordered table-striped table-hover dataTable dtr-inline">
					  <thead>
					  <tr>
						<th>App Code</th>
						<th>App Group</th>
						<th>Group Name</th>
						<th>DB Name</th>
					  </tr>
					  </thead>
					  <tbody>
					  <?php
							$sql="select b.App_Group,a.Group_Name,b.App_Code,b.App_DB_Name ";
							$sql.="from dbo.ST_General_Config b join dbo.ST_General_App a ";
							$sql.="on a.App_Group=b.App_Group where a.Sts_Record='A'";
							$res=runSQL_srv($sql);
							//$allow_edit=1;
							while($row =  $res->fetch( PDO::FETCH_ASSOC )) {
					  ?>
					  <tr>
						<td><?php echo $row["App_Code"];?></td>
						<td><?php echo $row["App_Group"];?></td>
						<td><?php echo $row["Group_Name"];?></td>
						<td><?php echo $row["App_DB_Name"];?></td>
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
	
	<div class="modal fade" id="detailAppListModal">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Application Detail</h4>
			  <input type="hidden" id="allow_edit" value="<?php echo $allow_edit;?>"></input>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" id="modal-body-applist">              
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