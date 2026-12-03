<!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Recycle Bin - Permit/BP</h1>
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
					<h3 class="card-title">List of Permit/BP Doc</h3>
				  </div>
				  <!-- /.card-header -->
				  <div class="card-body">
					<div class="form-group row d-flex justify-content-start w-100">
						<label for="searchCompany" class="col-sm-2 col-form-label text-right">Company :</label>
						<div class="input-group col-sm-4">
						<!--<input type="hidden" name="searchCompany" id="searchCompany">
						<input type="text" class="form-control" name="searchCompanyText" id="searchCompanyText" placeholder="Company">
						<span class="input-group-append">
						<button type="button" class="btn btn-info btn-flat" id="bsearchCompany" data-toggle="modal" data-target="#searchCompanyModal"><i class="fas fa-search"></i></button>
						</span>-->
						<select class="form-control select2bs4" id="ecnamepermitlist" name="ecnamelist"><option value="">All</option></select>
						</div>
						<label for="pcnamepermitlist" class="col-sm-2 col-form-label text-right">Project :</label>
						<div class="input-group col-sm-4">
						<select class="form-control select2bs4" id="pcnamepermitlist" name="pcnamepermitlist"><option value="">All</option></select>
						</div>
					</div>
					<div class="form-group row d-flex justify-content-start w-100">
						<label for="searchIDFolder" class="col-sm-2 col-form-label text-right">ID :</label>
						<div class="input-group col-sm-4">
						<!--<input type="text" class="form-control" name="searchIDFolder" id="searchIDFolder" placeholder="ID">
						<span class="input-group-append">
						<button type="button" class="btn btn-info btn-flat" id="bsearchID" data-toggle="modal" data-target="#searchIDModal"><i class="fas fa-search"></i></button>
						</span>-->
						<select class="form-control select2bs4" id="folderpermitlist" name="foldertanahlist"><option value="">All</option></select>
						</div>
					</div>					
					<!--<div class="form-group row d-flex justify-content-start w-100">
						<label class="col-sm-2"></label>
						<div class="col-sm-4">
						<button type="submit" class="btn btn-info" id="filterpermitbp">Filter</button>
						</div>
					</div>-->
				    <button type="button" class="btn btn-success" id="restorepermitbpall">Restore Selected</button>
					<button type="button" class="btn btn-danger" id="deletepermpermitbpall">Delete Selected</button>
					<div class="table-responsive" style="width: 100%;overflow-x: scroll;background-color:#FFF;"><br>
					<table id="docpermitreclisttable" style="table-layout: fixed;width: 100%;" class="display table table-sm table-bordered table-striped table-hover">
					  <thead>
					  <tr>
						<th class="text-center">IDxx</th>
						<th class="text-center">ID</th>
						<th class="text-center">SLI</th>
						<th class="text-center">PT</th>
						<th class="text-center">Proyek</th>
						<th class="text-center">Type Doc</th>
						<th class="text-center">Nama Doc</th>
						<th class="text-center">No Doc</th>
						<th class="text-center">Tgl Delete</th>
						<th class="text-center">Ori</th>
						<th class="text-center">Action</th>
					  </tr>
					  </thead>
					  <tbody>
					  <?php
							//$sql="select * from Trx_Land_Header where Doc_Type='PRB'";
							$sql="select Land_Folder,Land_SLI,Land_EC_Owner,Land_PC_Owner,Land_EC_Loc,Land_PC_Loc, Land_Doc_Group_Name,Land_Loc_Doc,";
							$sql.="Col.[Tmp_Col_Varchar1] as DocName,Col.[Tmp_Col_Varchar2] as DocNo, Land_Doc_Auth, DTU ";
							$sql.="from ( select a.Land_Folder,a.Land_SLI,a.Land_EC_Owner,a.Land_PC_Owner,a.Land_EC_Loc,a.Land_PC_Loc,";
							$sql.="a.Land_Doc_Group_Name,a.Land_Loc_Doc,a.DTU,b.Col_Setup,b.Col_Value_Varchar,b.Land_Doc_Auth ";
							$sql.="from Trx_Land_Header a, Trx_Land_Detail b ";
							$sql.="where a.Doc_Type='PRB' and a.Doc_Type=b.Doc_Type and a.Land_Folder=b.Land_Folder and a.Sts_Record='X') a ";
							$sql.="PIVOT (max(Col_Value_Varchar) For Col_Setup in ([Tmp_Col_Varchar1],[Tmp_Col_Varchar2])) Col";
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
						<td class="disp"><?php echo $row["Land_SLI"];?></td>
						<td class="disp"><?php echo $ecname;?></td>
						<td class="disp"><?php echo $pcname;?></td>
						<td class="disp"><?php echo $row["Land_Doc_Group_Name"];?></td>
						<td class="disp"><?php echo $row["DocName"];?></td>
						<td class="disp"><?php echo $row["DocNo"];?></td>
						<td class="disp"><?php echo $DTU;?></td>
						<td class="disp text-center"><?php echo $row["Land_Doc_Auth"];?></td>
						<td class="text-center">
						<div class="btn-group">
						<!--<button type="button" class="btn btn-default editpermitbp" onclick="window.open('?pg=datapermitbpdetail/edit/<?php echo $row["Land_Folder"];?>','_blank')" title="Edit"><i class="fas fa-edit"></i></button>
						<button type="button" class="btn btn-default delpermitbp" title="Delete"><i class="fas fa-trash-alt"></i></button>-->
						<button type="button" class="btn btn-default restorepermitbp" title="Restore"><i class="fas fa-arrow-up"></i></button>
						<button type="button" class="btn btn-default delpermpermitbp" title="Delete Permanently"><i class="fas fa-trash-alt"></i></button>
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
					<table id="tabselectcomp" style="width:100%" class="display table table-sm table-bordered table-striped table-hover">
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
							//$resec="";
							while($rowec = $resec->fetch( PDO::FETCH_ASSOC )) {
						?>
							<tr>
								<td><?php echo $rowec["Entity_Code"];?></td>
								<td><?php echo $rowec["EC_Name"];?></td>                                            													
								<td class="text-center">
								<button type="button" class="btn btn-info btn-sm selectComp" rel="tooltip" title="Select" id="selectComp">Select</button>													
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
					<table id="tabselectfolder" style="width:100%" class="display table table-sm table-bordered table-striped table-hover">
						<thead>
							<tr>
								<th>Folder ID</th>
								<th>&nbsp;</th>
							</tr>
						</thead>
						<tbody>
						<?php
							$resfold=get_Folder_List('PRB');
							while($rowfold = $resfold->fetch( PDO::FETCH_ASSOC )) {
						?>
							<tr>
								<td><?php echo $rowfold["Land_Folder"];?></td>                                       													
								<td class="text-center">
								<button type="button" class="btn btn-sm btn-info selectFolder" rel="tooltip" title="Select" id="selectFolder">Select</button>													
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