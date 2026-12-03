<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Audit Trail</h1>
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
                        <h3 class="card-title">List of Audit Trail</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <!-- FILTER -->
                        <div class="form-group row d-flex justify-content-start w-100">
                            <!-- <div class="input-group col-sm-1"></div> -->
                            <label for="username_audit" class="col-sm-1 col-form-label text-right">Username :</label>
                            <div class="input-group col-sm-2">
                                <select class="form-control select2bs4" id="username_audit" name="username_audit">
                                    <option value="">All</option>
                                </select>
                            </div>
                            <label for="datefrom_audit" class="col-sm-1 col-form-label text-right">Date From :</label>
                            <div class="input-group col-sm-2">
                                <input type="date" class="form-control" id="datefrom_audit" name="datefrom_audit">
                                <span id="datefrom_audit_display"></span>
                            </div>

                            <!-- <label for="ecloc_audit" class="col-sm-1 col-form-label text-right">EC Loc
                                :</label>
                            <div class="input-group col-sm-2">
                                <select class="form-control select2bs4" id="ecloc_audit"
                                    name="ecloc_audit">
                                    <option value="">All</option>
                                </select>
                            </div> -->

                        </div>
                        <div class="form-group row d-flex justify-content-start w-100">
                            <!-- <div class="input-group col-sm-1"></div> -->
                            <label for="folder_audit" class="col-sm-1 col-form-label text-right">Folder :</label>
                            <div class="input-group col-sm-2">
                                <select class="form-control select2bs4" id="folder_audit" name="folder_audit">
                                    <option value="">All</option>
                                </select>
                            </div>
                            <label for="dateto_audit" class="col-sm-1 col-form-label text-right">Date To
                                :</label>
                            <div class="input-group col-sm-2">
                                <input type="date" class="form-control" id="dateto_audit" name="dateto_audit">
                            </div>
                            <!-- <label for="pcloc_audit" class="col-sm-1 col-form-label text-right">PC Loc :</label>
                            <div class="input-group col-sm-2">
                                <select class="form-control select2bs4" id="pcloc_audit" name="pcloc_audit">
                                    <option value="">All</option>
                                </select>
                            </div> -->
                        </div>
                        <!-- FILTER -->

                        <div class="table-responsive"
                            style="width: 100%;overflow-x: scroll;white-space: nowrap;background-color:#FFF;"><br>
                            <table id="audittrail" style="width: 100%;"
                                class="display table table-sm table-bordered table-striped table-hover">
                                <thead>
                                    <tr class="text-center align-middle">
                                        <th>No</th>
                                        <th>Folder</th>
                                        <th>Username</th>
                                        <th>DB Name</th>
                                        <th>Table Name</th>
                                        <th>Host Name</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Set "Date To" min to "Date From" value
document.addEventListener('DOMContentLoaded', function() {
    var dateFrom = document.getElementById('datefrom_audit');
    var dateTo = document.getElementById('dateto_audit');

    // Set initial min for "Date To" as today
    var today = new Date();
    var yyyy = today.getFullYear();
    var mm = String(today.getMonth() + 1).padStart(2, '0');
    var dd = String(today.getDate()).padStart(2, '0');
    var minDate = yyyy + '-' + mm + '-' + dd;
    dateTo.setAttribute('min', minDate);

    // Update "Date To" min when "Date From" changes
    dateFrom.addEventListener('change', function() {
        if (dateFrom.value) {
            dateTo.setAttribute('min', dateFrom.value);
            // Optional: clear "Date To" if it's less than new "Date From"
            if (dateTo.value && dateTo.value < dateFrom.value) {
                dateTo.value = '';
            }
        } else {
            dateTo.setAttribute('min', minDate);
        }
    });
});
</script>