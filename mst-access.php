<style>
  .zoom-section {
  transform: scale(0.9);
  transform-origin: top left;
  width: 111.11%; /* compensate for scale */
}
</style>
<!-- Content Header (Page header) -->
<div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">User Access Folder</h1>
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
    <section class="content zoom-section">
      <div class="container-fluid">
		<div class="row">
			<div class="col-12">            
				<div class="card">
				  <div class="card-header">
					<div class="row">
								<div class="col-md-2">
									<select id="get_user_access" class="form-control form-control-sm"></select>
								</div>
							</div>
				  </div>
				  <!-- /.card-header -->
        <div class="card">
				  <div class="card-body">
            <div class="form-group row d-flex justify-content-start w-100">
              <label for="doctypeaccess" class="col-sm-1 col-form-label text-right">Doc Type :</label>
              <div class="input-group col-sm-2">
                <select class="form-control select2bs4" id="doctypeaccess" name="doctypeaccess"><option value="">All</option></select>
              </div>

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

              <!-- <label for="tipedokumenlist" class="col-sm-1 col-form-label text-right">Tipe Dokumen :</label>
              <div class="input-group col-sm-2">
              <select class="form-control select2bs4" id="tipedokumenlist" name="tipedokumenlist"><option value="">All</option></select>
              </div> -->
            </div>
            <div class="form-group row d-flex justify-content-start w-100">

              <!-- <label for="pcnametanahlist" class="col-sm-1 col-form-label text-right"></label>
              <div class="input-group col-sm-2"></div> -->

              <label for="pcnametanahlist" class="col-sm-1 col-form-label text-right">Project :</label>
              <div class="input-group col-sm-2">
              <select class="form-control select2bs4" id="pcnametanahlist" name="pcnametanahlist"><option value="">All</option></select>
              </div>
              <label for="namakotakablist" class="col-sm-1 col-form-label text-right">Nama Kota/Kab :</label>
              <div class="input-group col-sm-2">
              <select class="form-control select2bs4" id="namakotakablist" name="namakotakablist"><option value="">All</option></select>
              </div>
              <!-- <label for="loklist" class="col-sm-1 col-form-label text-right">Lokasi :</label>
              <div class="input-group col-sm-2">
              <select class="form-control select2bs4" id="loklist" name="loklist"><option value="">All</option></select>
              </div> -->
            </div>
            <!--<div class="form-group row d-flex justify-content-start w-100">
              <label class="col-sm-2"></label>
              <div class="col-sm-4">
              <button type="submit" class="btn btn-info" id="filtertanah">Filter</button>
              </div>
            </div>-->
            <div class="table-responsive" style="width: 100%;overflow-x: scroll;white-space: nowrap;background-color:#FFF;"><br>
              <table id="list_access_available" style="width: 100%;" class="display table table-sm table-bordered table-striped table-hover">
                <thead>
                <tr class="text-center align-middle">
                <th>No</th>
                <th>Doc Type</th>
                <th>ID</th>
                <!-- <th>No Peta Bidang</th> -->
                <!-- <th>SLI</th>
                <th>Tipe Dokumen</th>
                <th>Owner Name</th> -->
                <th>Nama Kota/Kab</th>
                <th>Kecamatan</th>
                <th>PT</th>
                <th>Proyek</th>
                <!-- <th>Luas</th>
                <th>Lokasi</th>
                <th>Remark</th> -->
                <th>Action&nbsp;<input type="checkbox" id="selectAllAccess"></th>
                </tr>
                </thead>
                        
              </table>
            </div>
            <br>
            <hr>
            <hr>
            <h2>List Current Access</h2>
            <div class="table-responsive" style="width: 100%;overflow-x: scroll;white-space: nowrap;background-color:#FFF;"><br>
              <table id="tablemasteraccess" style="width: 100%;" class="display table table-sm table-bordered table-striped table-hover">
                <thead>
                <tr class="text-center align-middle">
                <th>No</th>
                <th>Doc Type</th>
                <th>Land Folder</th>
                <th>Action</th>
                </tr>
                </thead>
                        
              </table>
            </div>
          </div>
                      <!-- <div class="card-body">
                        <div id="wrap" class="container">
                          <div class="row">
                            <div class="col-sm-12">
                              <center>
                                <button type="button" class="btn btn-outline-success btn-sm"
                                  onclick="detailx(); return false;" disabled="">Detail</button>
                                &nbsp;&nbsp;
                                <button class="btn btn-outline-danger btn-sm" disabled="">Process</button>
                              </center>
                            </div>
                          </div>
                        </div>
                      </div> -->
                <!-- /.content -->
              </div>
				  <!-- /.card-body -->
				</div>
				<!-- /.card -->
			  </div>
		</div>
	  </div>
	</section>
    <!-- /.content -->
