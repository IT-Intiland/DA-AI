<!-- Content Header (Page header) -->
    <script>
		viewflag='add';
	</script>
	<div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Add Data Tanah</h1>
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
					<h3 class="card-title">Data Header</h3>
				  </div>
				  <!-- /.card-header -->
				  <div class="card-body">					
					<form class="form-inline" name="formdatatanahadd" id="formdatatanahadd">
					<table class="w-100 form-control-sm table-sm">
						<tr>
							<td class="text-right pl-2 form-control-sm">ID</td>
							<td style="min-width:200px;"><input id="idfolder" name="idfolder" class="form-control form-control-sm" readonly value=""></td>
							<td class="text-right pl-2 form-control-sm">Provinsi</td>
							<td style="min-width:200px;">
							<div class="form-inline">
							<select class="form-control select2bs4" id="province" name="province" style="width: 90%;" required></select>&nbsp;
							<small id="province_help" class="float-right form-text text-bold text-danger"></small>
							</div>
							</td>
							<td class="text-right pl-2 form-control-sm">No. DIN</td>
							<td><input id="nodin" value="" name="nodin" type="text" class="form-control form-control-sm" style="width: 88%;" placeholder="No DIN"></td>
							<td class="text-right pl-2 form-control-sm">Tanggal Terbit</td>
							<td><div class="position-relative form-inline"><input id="tglterbit" name="tglterbit" value="" name="tglterbit" type="text" class="form-control form-control-sm date" data-toggle="datepicker" style="width: 88%;" placeholder="Tanggal Terbit" required></input>&nbsp;
							<small id="tglterbit_help" class="float-right form-text text-bold text-danger"></small>
							</div></td>
						</tr>
						<!--<tr class="tr-sm">
							<td colspan=8>&nbsp;</td>
						</tr>-->
						<tr>
							<td class="text-right pl-2 form-control-sm">PT</td>
							<td>
							<div class="form-inline">
							<select class="form-control select2bs4" id="ecnameaddtanah" name="ecnameaddtanah" style="width: 90%;" required></select>&nbsp;
							<small id="ecnameaddtanah_help" class="float-right pr-0 form-text text-bold text-danger"></small>
							</div>
							</td>
							<td class="text-right pl-2 form-control-sm">Kota/Kab</td>
							<td>
							<select class="form-control select2bs4" id="citykab" name="citykab" style="width: 90%;">
							<option>Kota</option>
							<option>Kabupaten</option>
							</select>							
							</td>
							<td class="text-right pl-2 form-control-sm">No Dokumen</td>
							<td>
							<div class="form-inline">
							<input id="docno" value="" name="docno" type="text" class="form-control form-control-sm form-inline" style="width: 88%;" placeholder="No Doc" required>&nbsp;<small id="docno_help" class="float-right form-text text-bold text-danger"></small>
							</div>
							</td>
							<td class="text-right pl-2 form-control-sm">Tanggal Berakhir</td>
							<td><div class="position-relative"><input id="tglmsber" value="" name="tglmsber" type="text" class="form-control form-control-sm date" style="width: 88%;" placeholder="Tanggal Berakhir"></div></td>
						</tr>
						<!--<tr class="tr-sm">
							<td colspan=8>&nbsp;</td>
						</tr>-->
						<tr>
							<td class="text-right pl-2 form-control-sm">Proyek</td>
							<td><select class="form-control select2bs4" id="pcname" name="pcname" style="width: 90%;"></select></td>
							<td class="text-right pl-2 form-control-sm">Nama Kota/Kab</td>
							<td>
							<div class="form-inline">
							<select class="form-control select2bs4" id="citykabname" name="citykabname" style="width: 90%;" required></select>&nbsp;
							<small id="citykabname_help" class="float-right form-text text-bold text-danger"></small>
							</div>
							</td>
							<td class="text-right pl-2 form-control-sm">RT/RW</td>
							<td><input id="rtrw" value="" name="rtrw" type="text" class="form-control form-control-sm" style="width: 88%;" placeholder="RT/RW"></td>
							<td class="text-right pl-2 form-control-sm">Lokasi Dokumen</td>
							<td>
							<div class="form-inline">
							<input id="locdoc" value="" name="locdoc" type="text" class="form-control form-control-sm" style="width: 88%;" placeholder="Lokasi Doc" required>&nbsp;
							<small id="locdoc_help" class="float-right form-text text-bold text-danger"></small>
							</div>
							</td>
						</tr>
						<!--<tr class="tr-sm">
							<td colspan=8>&nbsp;</td>
						</tr>-->
						<tr>
							<td class="text-right pl-2 form-control-sm">No Peta Bidang</td>
							<td><input name="petabidangno" id="petabidangno" class="form-control form-control-sm" value="" placeholder="No Peta Bidang"></td>
							<td class="text-right pl-2 form-control-sm">Kecamatan</td>
							<td>
							<div class="form-inline">
							<select class="form-control select2bs4" id="kecname" name="kecname" style="width: 90%;" required></select>&nbsp;
							<small id="kecname_help" class="float-right form-text text-bold text-danger"></small>
							</div>
							</td>
							<td class="text-right pl-2 form-control-sm">Jalan</td>
							<td><input name="jalan" id="jalan" class="form-control form-control-sm" style="width: 88%;" placeholder="Jalan"></td>
							<td class="text-right pl-2 form-control-sm">Ref Doc</td>
							<td><input id="refdoc" value="" name="refdoc" type="text" class="form-control form-control-sm" style="width: 88%;" placeholder="Ref Doc"></td>
						</tr>
						<!--<tr class="tr-sm">
							<td colspan=7>&nbsp;</td>
							<td class="text-right form-control-sm"><a href="" data-toggle="modal" data-target="#docfolderhistory">History</a></td>
						</tr>-->
						<tr>
							<td class="text-right pl-2 form-control-sm">Luas Area</td>
							<td><input id="areawide" value="" name="areawide" type="number" class="form-control form-control-sm w-75" placeholder="Luas Area" required>  m2<small id="areawide_help" class="float-right form-text text-bold text-danger"></small></td>
							<td class="text-right pl-2 form-control-sm">Kelurahan</td>
							<td>
							<div class="form-inline">
							<select class="form-control select2bs4" id="kelname" name="kelname" style="width: 90%;" required></select>&nbsp;
							<small id="kelname_help" class="float-right form-text text-bold text-danger"></small>
							</div>
							</td>
							<td class="text-right pl-2 form-control-sm">Kampung</td>
							<td><input id="kampung" value="" name="kampung" type="text" class="form-control form-control-sm" style="width: 88%;" placeholder="Kampung"></td>
							<td class="text-right pl-2 form-control-sm">Status Folder</td>
							<td><input id="statusfolder" value="Active" name="statusfolder" readonly type="text" class="form-control form-control-sm w-50" placeholder="Status"></td>
						</tr>
						<!--<tr class="tr-sm">
							<td colspan=8>&nbsp;</td>
						</tr>-->
						<tr>
							<td class="text-right pl-2 form-control-sm">SLI</td>
							<td><input id="sli" name="sli" type="text" class="form-control form-control-sm" required><small id="sli_help" class="float-right form-text text-bold text-danger"></small></td>
							<td class="text-right pl-2 form-control-sm">Blok</td>
							<td colspan=5><input  id="block" name="block" value="" type="text" class="form-control form-control-sm" style="width: 100%;" placeholder="Blok"></td>
						</tr>
						<tr>
							<td class="text-right pl-2 form-control-sm">Remarks</td>
							<td colspan=7><input  id="remarks" name="remarks" value="" type="text" class="form-control form-control-sm" style="width: 100%;" placeholder="Remarks"></td>
						</tr>
					</table>					
					</form>
					<br>
				  </div>
				  <!-- /.card-body -->
				  <div class="card-header">
					<h3 class="card-title">Data Pendukung</h3>
				  </div>
				  <div class="card-body">
					<button type="button" class="btn btn-success" id="adddptanah" data-toggle="modal" data-target="#modaldatatanahadd" data-backdrop="static" data-keyboard="false">Add New</button>
					<div class="table-responsive" style="width: 100%;overflow-x: scroll;white-space: nowrap;background-color:#FFF;"><br>
					<table id="docsupportaddtable" style="width: 100%;" class="display table table-sm table-bordered table-striped table-hover">
					  <thead>
					  <tr class="text-center align-middle">
						<th>Group Code</th>
						<th>Jenis</th>
						<th>Detail Code</th>
						<th>Detail</th>
						<th>No Doc</th>
						<th>Keterangan</th>
						<th>Tgl Terbit</th>
						<th>Tgl Masa Berlaku</th>
						<th>Luas</th>
						<th>OR Doc</th>
						<th>File</th>
						<th>Remarks</th>
						<th>&nbsp;</th>
					  </tr>
					  </thead>
					  <form id="formdp" name="formdp">
					  <input id="calc1" name="calc1" type="hidden" value="0">
					  <tbody>
						<!--<td>Group Code</td>
						<td>Jenis</td>
						<td>Detail Code</td>
						<td>Detail</td>
						<td>No Doc</td>
						<td>Keterangan</td>
						<td>Tgl Terbit</td>
						<td>Tgl Masa Berlaku</td>
						<td>Luas</td>
						<td>OR Doc</td>
						<td>File</td>
						<td class="text-center"><button type="button" class="btn btn-default btn-sm"><i class="fas fa-trash-alt"></i></button></td>-->
					  </tbody>
					  </form>
					</table><br>
					<div class="row">
						<div class="col-md-12 d-flex justify-content-center">							
							<button type="button" class="btn btn-success" id="savetanahadd" title="Save" disabled>Save</button>&nbsp;&nbsp;
							<!--<button type="button" class="btn btn-success" id="savetanahadd2" title="Test Save">Test Save</button>&nbsp;&nbsp;-->
							<button type="reset" class="btn btn-warning" title="Cancel">Cancel</button>
						</div>
					</div><br>
					</div>
				  </div>
				</div>
				<!-- /.card -->
			  </div>
		</div>
	  </div>
	</section>
    <!-- /.content -->
	
	<div class="modal fade" id="modaldatatanahadd">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(90deg, rgba(230, 211, 242, 1) 0%, rgba(171, 216, 255, 1) 50%, rgba(244, 244, 244, 1) 100%);">
              <h4 class="modal-title">Add Detail Data Pendukung</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" id="detaildpmodalbody">
				<form name="formdatadptanah" id="formdatadptanah">
				<div class="col-lg-12" id="detaildpadddiv">					
				</div>
				</form>
            </div>
            <div class="modal-footer justify-content-end">
              <button type="button" class="btn btn-success" id="adddpbt">Add</button>
			  <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
	
	