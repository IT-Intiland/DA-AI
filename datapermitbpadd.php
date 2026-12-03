<script>
viewflag='add';
</script>
<!-- Content Header (Page header) -->
	<div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Add Data Permit/BP</h1>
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
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
		<div class="row">
			<div class="col-12">            
				<div class="card">
				  <div class="card-header">
					<h3 class="card-title">Data Permit/BP</h3>
				  </div>
				  <!-- /.card-header -->
				  <div class="card-body">					
					<form method="post" enctype="multipart/form-data" class="form-inline" name="formpermitbp" id="formpermitbp">						
					<input id="flagopr" name="flagopr" type="hidden" value="addnew"></input>
					<input id="savedata" name="savedata" type="hidden" value="datapermit_save"></input>	
					<table class="w-100 form-control-sm table-sm">
						<tr>
							<td class="text-right pl-2 form-control-sm">ID</td>
							<td style="width:15%"><input id="idfolder" name="idfolder" class="form-control form-control-sm" readonly></td>
							<td class="text-right pl-2 form-control-sm">Provinsi</td>
							<td style="width:15%"><select class="form-control select2bs4" id="province" name="province" style="width: 95%;"></select></td>
							<td class="text-right pl-2 form-control-sm">Tanggal Terbit</td>
							<td style="width:15%"><div class="position-relative"><input id="tglterbit" name="tglterbit" type="text" class="form-control form-control-sm date" data-toggle="datepicker" placeholder="Tanggal Terbit"></input></div></td>
							<td class="text-right pl-2 form-control-sm">Status Folder</td>
							<td style="width:15%"><input id="statusfolder" name="statusfolder" value="Active" readonly type="text" class="form-control form-control-sm w-50" placeholder="Status"></td>
						</tr>
						<tr>
							<td class="text-right pl-2 form-control-sm">Tipe Dokumen</td>
							<td><select class="form-control select2bs4" id="dp_detail" name="dp_detail" style="width: 98%;"></select></td>
							<td class="text-right pl-2 form-control-sm">Kota/Kab</td>
							<td>
							<select class="form-control select2bs4" id="citykab" name="citykab" style="width: 95%;">
							<option>Kota</option>
							<option>Kabupaten</option>
							</select>							
							</td>
							<td class="text-right pl-2 form-control-sm">Tanggal Masa Berlaku</td>
							<td><div class="position-relative"><input id="tglmsber" name="tglmsber" type="text" class="form-control form-control-sm date" placeholder="Tanggal Masa Berlaku"></div></td>
							<td class="text-right pl-2 form-control-sm">File</td>
							<td><input type="file" name="permitfileupl" id="permitfileupl"></td>
							<!--
							<td>
							<div class="input-group">
							<div class="custom-file">
							<input type="file" class="custom-file-input" name="permitfileupl" id="permitfileupl">
							<label class="custom-file-label justify-content-start" for="permitfileupl">Choose file</label>
							</div>
							</div>
							</td>-->
						</tr>
						<tr>
							<td class="text-right pl-2 form-control-sm">Nama Dokumen</td>
							<td><input id="docname" name="docname" class="form-control form-control-sm"></td>
							<td class="text-right pl-2 form-control-sm">Nama Kota/Kab</td>
							<td><select class="form-control select2bs4" id="citykabname" name="citykabname" style="width: 95%;"></select></td>
							<td class="text-right pl-2 form-control-sm">Diterbitkan Oleh</td>
							<td><input id="issuedby" name="issuedby" type="text" class="form-control form-control-sm" placeholder="Diterbitkan oleh"></td>
							<!--<td class="text-right pl-2 form-control-sm">&nbsp;</td>
							<td><input type="file" name="permitfileupl" id="permitfileupl"></td>-->
						</tr>
						<tr>							
							<td class="text-right pl-2 form-control-sm">SLI</td>
							<td><input id="sli" name="sli" class="form-control form-control-sm" placeholder="SLI"></td>							
							<td class="text-right pl-2 form-control-sm">PT</td>
							<td><select class="form-control select2bs4" id="ecname" name="ecname" style="width: 95%;"></select></td>
							<td class="text-right pl-2 form-control-sm">Remarks</td>
							<td colspan=4 rowspan=2 class="align-top"><textarea class="form-control form-control-sm w-100" style="resize: none;" id="remarks" name="remarks" rows="4" placeholder="Remarks"></textarea></td>
						</tr>
						<tr>							
							<td class="text-right pl-2 form-control-sm">No Dokumen</td>
							<td><input id="docno" name="docno" class="form-control form-control-sm" placeholder="Doc No"></td>
							<td class="text-right pl-2 form-control-sm">Proyek</td>
							<td><select class="form-control select2bs4" id="pcname" name="pcname" style="width: 95%;"></select></td>
						</tr>
					</table>
					</form>
					<br>
					<div class="row col-lg-12 col-md-12 d-flex justify-content-center">										
						<button type="button" class="btn btn-success" id="savepermitadd" title="Save">Save</button>&nbsp;&nbsp;
						<button type="reset" class="btn btn-warning" title="Cancel">Cancel</button>
					</div>				
				  </div>				  
				</div>
				<!-- /.card -->
			  </div>
		</div>
	  </div>
	</section>
    <!-- /.content -->
	
	
	
	