<!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Recycle Bin - Land Certificate</h1>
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
					<h3 class="card-title">Land Certificate List</h3>
				  </div>
				  <!-- /.card-header -->
				  <div class="card-body">
					<div class="form-group row d-flex justify-content-start w-100">
						<label for="ecnametanahlist" class="col-sm-2 col-form-label text-right">Company :</label>
						<div class="input-group col-sm-4">
						<!--<input type="hidden" name="searchCompany" id="searchCompany">
						<input type="text" class="form-control" name="searchCompanyText" id="searchCompanyText" placeholder="Company">
						<span class="input-group-append">
						<button type="button" class="btn btn-info btn-flat" id="bsearchCompany" data-toggle="modal" data-target="#searchCompanyModal"><i class="fas fa-search"></i></button>
						</span>-->
						<select class="form-control select2bs4" id="ecnametanahlist" name="ecnametanahlist"><option value="">All</option></select>
						</div>
						<label for="pcnametanahlist" class="col-sm-2 col-form-label text-right">Project :</label>
						<div class="input-group col-sm-4">
						<select class="form-control select2bs4" id="pcnametanahlist" name="pcnametanahlist"><option value="">All</option></select>
						</div>
					</div>
					<div class="form-group row d-flex justify-content-start w-100">
						<label for="foldertanahlist" class="col-sm-2 col-form-label text-right">ID :</label>
						<div class="input-group col-sm-4">
						<!--<input type="text" class="form-control" name="searchIDFolder" id="searchIDFolder" placeholder="ID">
						<span class="input-group-append">
						<button type="button" class="btn btn-info btn-flat" id="bsearchID" data-toggle="modal" data-target="#searchIDModal"><i class="fas fa-search"></i></button>
						</span>-->
						<select class="form-control select2bs4" id="foldertanahlist" name="foldertanahlist"><option value="">All</option></select>
						</div>
					</div>
					<!--<div class="form-group row d-flex justify-content-start w-100">
						<label class="col-sm-2"></label>
						<div class="col-sm-4">
						<button type="submit" class="btn btn-info" id="filtertanah">Filter</button>
						</div>
					</div>-->
				    <button type="button" class="btn btn-success" id="restoretanahall">Restore Selected</button>
					<button type="button" class="btn btn-danger" id="deletepermtanahall">Delete Selected</button>
					<div class="table-responsive" style="width: 100%;overflow-x: scroll;white-space: nowrap;background-color:#FFF;"><br>
					<table id="doctanahreclisttable" style="width: 100%;" class="display table table-sm table-bordered table-striped table-hover">
					  <thead>
					  <tr class="text-center align-middle">
						<th>IDxx</th>
						<th>ID</th>
						<th>No Peta Bidang</th>
						<th>SLI</th>
						<th>Kota/Kab</th>
						<th>Nama Kota/Kab</th>
						<th>Kecamatan</th>
						<th>PT</th>
						<th>Proyek</th>
						<th>Luas</th>
						<th>Isi Folder</th>
						<th>Tgl Delete</th>
						<th>&nbsp;</th>
					  </tr>
					  </thead>
					  <tbody>
					  <?php
							//$sql="select * from Trx_Land_Header where Doc_Type='TNH' and Sts_Record='X'";
							$sql="select a.*,b.jumdetail from Trx_Land_Header a, (select Land_Folder,count(*) as jumdetail from Trx_Land_Detail ";
							$sql.="where Doc_Type='TNH' and Sts_Record='X' group by Land_Folder) as b where a.Doc_Type='TNH' ";
							$sql.="and a.Land_Folder=b.Land_Folder ";
							//$sql.="from dbo.ST_General_Config b join dbo.ST_General_App a ";
							//$sql.="on a.App_Group=b.App_Group where a.Sts_Record='A'";
							$res=runSQL_srv_amecs($sql);
							//$allow_edit=1;
							while($row =  $res->fetch( PDO::FETCH_ASSOC )) {
								$ecname=get_EC_Name($row["Land_EC_Loc"]);
								$pcname=get_PC_Name($row["Land_PC_Loc"]);
								$DTU=strtotime((string)$row["DTU"]);
								$DTU=date('d-M-Y',$DTU);
					  ?>
					  <tr style="cursor: pointer;">
						<td><?php echo $row["Land_Folder"];?></td>
						<td class="disp"><?php echo $row["Land_Folder"];?></td>
						<td class="disp"><?php echo $row["Land_Field_Map_No"];?></td>
						<td class="disp"><?php echo $row["Land_SLI"];?></td>
						<td class="disp"><?php echo $row["Land_City_Kab"];?></td>
						<td class="disp"><?php echo $row["Land_City_Kab_Name"];?></td>
						<td class="disp"><?php echo $row["Land_Kec"];?></td>
						<td class="disp"><?php echo $ecname;?></td>
						<td class="disp"><?php echo $pcname;?></td>
						<td class="disp"><?php echo $row["Land_Area"];?></td>
						<td class="disp text-left">
						<?php 
							if($row["Sts_Record"]=='X'){
								echo "All docs + folder";
							}
							else{
								echo $row["jumdetail"]." docs";
							}
						?> 
						</td>
						<td class="disp"><?php echo $DTU;?></td>
						<td>
						<div class="btn-group">
						<!--<button type="button" class="btn btn-default"><i class="fas fa-edit"></i></button>
						<button type="button" class="btn btn-default"><i class="fas fa-trash-alt"></i></button>
						<a class="btn btn-default" href="?pg=datatanahdetail/view/<?php echo $row["Land_Folder"];?>" target="_blank" title="View"><i class="fas fa-ellipsis-h"></i></a>-->
						<!--<a class="btn btn-default" id="edittanah" href="?pg=datatanahdetail/edit/<?php echo $row["Land_Folder"];?>" target="_blank" title="Edit"><i class="fas fa-edit"></i></a>
						<a class="btn btn-default" id="deltanah" href="#" target="_blank" title="Delete"><i class="fas fa-trash-alt"></i></a>-->
						<button type="button" class="btn btn-default restoretanah" title="Restore"><i class="fas fa-arrow-up"></i></button>
						<button type="button" class="btn btn-default delpermtanah" title="Delete Permanently"><i class="fas fa-trash-alt"></i></button>
						</div>
						</td>
					  </tr>
					  <?php
							}
					  ?>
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
    <!-- /.content -->
	
	<div class="modal fade" id="searchCompanyModal">
        <div class="modal-dialog modal-md">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Company List</h4>
			  <input type="hidden" id="allow_edit" value="<?php echo $allow_edit;?>"></input>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" id="modal-body">
				<div class="table-responsive"><br>
					<table id="tabselectcomp" style="width:100%" class="display table table-bordered table-striped table-hover">
						<thead>
							<tr>
								<th>Company Code</th>
								<th>Company Name</th>
								<th>&nbsp;</th>
							</tr>
						</thead>
						<tbody>
						<?php
							$resec=get_EC_List();
							while($rowec = $resec->fetch( PDO::FETCH_ASSOC )) {
						?>
							<tr>
								<td><?php echo $rowec["Entity_Code"];?></td>
								<td><?php echo $rowec["EC_Name"];?></td>                                            													
								<td class="text-center">
								<button type="button" class="btn btn-info selectComp" rel="tooltip" title="Select" id="selectComp">Select</button>													
								</td>
							</tr>												
						<?php
							}
						?>											
						</tbody>
					</table>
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
	  
	  <div class="modal fade" id="searchIDModal">
        <div class="modal-dialog modal-md">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Folder ID List</h4>
			  <input type="hidden" id="allow_edit" value="<?php echo $allow_edit;?>"></input>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" id="modal-body">
				<div class="table-responsive"><br>
					<table id="tabselectfolder" style="width:100%" class="display table table-bordered table-striped table-hover">
						<thead>
							<tr>
								<th>Folder ID</th>
								<th>DIN</th>
								<th>&nbsp;</th>
							</tr>
						</thead>
						<tbody>
						<?php
							$resfold=get_Folder_List('TNH');
							while($rowfold = $resfold->fetch( PDO::FETCH_ASSOC )) {
						?>
							<tr>
								<td><?php echo $rowfold["Land_Folder"];?></td>
								<td><?php echo $rowfold["Land_DIN"];?></td>                                            													
								<td class="text-center">
								<button type="button" class="btn btn-info selectFolder" rel="tooltip" title="Select" id="selectFolder">Select</button>													
								</td>
							</tr>												
						<?php
							}
						?>											
						</tbody>
					</table>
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