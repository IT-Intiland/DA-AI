<!-- Content Header (Page header) -->
<div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Push Email - Reminder</h1>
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
					<h3 class="card-title">List Email</h3>
				  </div>
				  <!-- /.card-header -->
				  <div class="card-body">
					<button type="button" class="btn btn-primary" onclick="location.href='API/api_send_all_email.php'">Send all Email</button>
				    <div class="table-responsive" style="width: 100%;overflow-x: scroll;white-space: nowrap;background-color:#FFF;"><br>
					<table id="" style="width: 100%;" class="display table table-sm table-bordered table-striped table-hover">
					  <thead>
					  <tr class="text-center align-middle">
						<th class="text-center align-middle">No</th>
						<th class="text-center align-middle">Land Folder</th>
						<th class="text-center align-middle">EC Loc</th>
						<th class="text-center align-middle">Land Level</th>
						<th class="text-center align-middle">SLI</th>
						<th class="text-center align-middle">Expired Date</th>
						<th class="text-center align-middle">User</th>
						<th class="text-center align-middle">Status</th>
						<th class="text-center align-middle">Action</th>
					  </tr>
					  </thead>
                      <tbody>
                        <tr>
                            <?php 
                                include 'conn.php';
                                $stmt_get_email = "SELECT   Land_Folder, Land_EC_Loc, Land_SLI, Expired_Date, Apv_User_Email, Land_Level
                                                   FROM     [dbo].[DA_Fn_Reminder_List]
                                                   ('ID01', 'ID01001', 'ID01001710', '1')";
                                $query_get_email = sqlsrv_query($conn, $stmt_get_email);
                                $no=1;
                                WHILE($result_get_email = sqlsrv_fetch_array($query_get_email)){
                                    $Land_Folder     = $result_get_email['Land_Folder'];
                                    $Land_EC_Loc    = $result_get_email['Land_EC_Loc'];
                                    $Land_SLI       = $result_get_email['Land_SLI'];
                                    $Expired_Date   = $result_get_email['Expired_Date']->format('d-M-Y');
                                    $Apv_User_Email = $result_get_email['Apv_User_Email'];
                                    $Land_Level = $result_get_email['Land_Level'];
                                
                            ?>
                            <td class="text-center align-middle"><?=$no++; ?></td>
                            <td class="text-center align-middle"><?=$Land_Folder; ?></td>
                            <td class="text-center align-middle"><?=$Land_EC_Loc; ?></td>
                            <td class="text-center align-middle"><?=$Land_Level; ?></td>
                            <td class="text-center align-middle"><?=$Land_SLI; ?></td>
                            <td class="text-center align-middle"><?=$Expired_Date; ?></td>
                            <td><?=$Apv_User_Email; ?></td>
                            <td class="text-center align-middle">Ini Status</td>
                            <td class="text-center align-middle"><button title="Send Email" class="btn btn-sm btn-small btn-outline-primary"><i class="fa fa-solid fa-paper-plane"></i></button></td>
                        </tr>
                        <?php } ?>
                      </tbody>
					  				 
					</table>
					</div>
				  </div>
				  <!-- /.card-body -->
				</div>
				<!-- /.card -->
			  </div>
		</div>
	  </div>
	</section>