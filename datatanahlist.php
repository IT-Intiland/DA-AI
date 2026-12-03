<!-- Content Header (Page header) -->
<div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Doc List - Land</h1>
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
					<h3 class="card-title">List of Land Doc</h3>
				  </div>
				  <!-- /.card-header -->
				  <div class="card-body">
					<div class="form-group row d-flex justify-content-start w-100">
						<label for="ecnametanahlist" class="col-sm-1 col-form-label text-right">Company :</label>
						<div class="input-group col-sm-2">
						<select class="form-control select2bs4" id="ecnametanahlist" name="ecnametanahlist"><option value="">All</option></select>
						</div>
						<!-- <label for="kotakablist" class="col-sm-1 col-form-label text-right">Kota/Kab :</label>
						<div class="input-group col-sm-2">
						<select class="form-control select2bs4" id="kotakablist" name="kotakablist"><option value="">All</option></select>
						</div> -->

						<label for="kecamatantanahlist" class="col-sm-1 col-form-label text-right">Kecamatan :</label>
						<div class="input-group col-sm-2">
						<select class="form-control select2bs4" id="kecamatantanahlist" name="kecamatantanahlist"><option value="">All</option></select>
						</div>

						<label for="tipedokumenlist" class="col-sm-1 col-form-label text-right">Tipe Dokumen :</label>
						<div class="input-group col-sm-2">
						<select class="form-control select2bs4" id="tipedokumenlist" name="tipedokumenlist"><option value="">All</option></select>
						</div>
					</div>
					<div class="form-group row d-flex justify-content-start w-100">
						<label for="pcnametanahlist" class="col-sm-1 col-form-label text-right">Project :</label>
						<div class="input-group col-sm-2">
						<select class="form-control select2bs4" id="pcnametanahlist" name="pcnametanahlist"><option value="">All</option></select>
						</div>
						<label for="namakotakablist" class="col-sm-1 col-form-label text-right">Nama Kota/Kab :</label>
						<div class="input-group col-sm-2">
						<select class="form-control select2bs4" id="namakotakablist" name="namakotakablist"><option value="">All</option></select>
						</div>
						<label for="loklist" class="col-sm-1 col-form-label text-right">Lokasi :</label>
						<div class="input-group col-sm-2">
						<select class="form-control select2bs4" id="loklist" name="loklist"><option value="">All</option></select>
						</div>
					</div>
					<!--<div class="form-group row d-flex justify-content-start w-100">
						<label class="col-sm-2"></label>
						<div class="col-sm-4">
						<button type="submit" class="btn btn-info" id="filtertanah">Filter</button>
						</div>
					</div>-->
					<button type="button" class="btn btn-success" id="addnewtanah" onclick="window.location.href='index.php?pg=datatanahadd'">Add New</button>
					
				    <div class="table-responsive" style="width: 100%;overflow-x: scroll;white-space: nowrap;background-color:#FFF;"><br>
					<table id="doctanahlisttable" style="width: 100%;" class="display table table-sm table-bordered table-striped table-hover">
					  <thead>
					  <tr class="text-center align-middle">
						<th>ID</th>
						<!-- <th>No Peta Bidang</th> -->
						<th>SLI</th>
						<th>Tipe Dokumen</th>
						<th>Owner Name</th>
						<th>Nama Kota/Kab</th>
						<th>Kecamatan</th>
						<th>PT</th>
						<th>Proyek</th>
						<th>Luas</th>
						<th>Lokasi</th>
						<th>Remark</th>
						<th>Action</th>
					  </tr>
					  </thead>
					  				 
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