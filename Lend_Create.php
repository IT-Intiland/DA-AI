<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css" integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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
                <h1 class="m-0">Add Document Check-Out</h1>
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
    <!-- onsubmit="return validateSubmit();" -->
<form method="POST" action="API/exc-lend-create.php" id="submit_form" role="form">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-sm-12">
                <div class="card">
                    <div class="card-header p-0 border-bottom-0">
                        <ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" style="color:black;" id="custom-tabs-four-com-tab"
                                    data-toggle="pill" href="#custom-tabs-four-com" role="tab"
                                    aria-controls="custom-tabs-four-com" aria-selected="true">Data Header</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" style="color:black;" id="custom-tabs-four-home-tab"
                                    data-toggle="pill" href="#custom-tabs-four-home" role="tab"
                                    aria-controls="custom-tabs-four-home" aria-selected="true">List Folder & Dokumen</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" style="color:black;" id="custom-tabs-four-suppdoc-tab"
                                    data-toggle="pill" href="#custom-tabs-four-suppdoc" role="tab"
                                    aria-controls="custom-tabs-four-suppdoc" aria-selected="false">Summary</a>
                            </li>
                        </ul>
                    </div>

                    <!-- CARD BODY -->
                    <div class="card-body">
                        <div class="tab-content" id="custom-tabs-four-tabContent">

                            <!-- START DATA HEADER -->
                            <div class="tab-pane fade show active zoom-section" id="custom-tabs-four-com" role="tabpanel"
                                aria-labelledby="custom-tabs-four-com-tab">
                                <div class="container-fluid">
                                    <div class="card-body">
                                        <div class="col-md-12">

                                            <div class="row">

                                                <!-- COST CENTER -->
                                                    <div class="col-md-6">
                                                        <div class="form-group row d-flex justify-content-start w-100">

                                                            <!-- COST CENTER -->
                                                                <!-- <label for="searchCompany" class="col-sm-4 col-form-label ml-3 text-right">Cost Center :</label>
                                                                    <div class="input-group col-sm-6 align-middle text-right">
                                                                        <select id="Cost_Center_Req_id" name="Cost_Center_Req" class="form-control form-control-sm select2">
                                                                            <option value="0" selected>(Select Cost Center)</option>
                                                                            <?php 
                                                                                include 'conn.php';
                                                                                $username = $_SESSION['userid'];
                                                                                $stmt_get_cc = "SELECT D.Cost_Center 
                                                                                                FROM            [DILD_MASTER].[dbo].[APP_UserAccess]        AS  A
                                                                                                    INNER JOIN  [DILD_MASTER].[dbo].[APP_GroupAccess]       AS  B
                                                                                                                                                            ON	B.App_Code  = A.App_Code AND
                                                                                                                                                                B.GroupCd   = A.GroupCd
                                                                                                    INNER JOIN  [DILD_MASTER].[dbo].[APP_Event]             AS  C
                                                                                                                                                            ON	C.App_Code = A.App_Code AND
                                                                                                                                                                C.App_Code = B.App_Code AND
                                                                                                                                                                C.ModuleCd = B.ModuleCd AND
                                                                                                                                                                C.MenuCd   = B.MenuCd	AND
                                                                                                                                                                C.EventCd  = B.EVentCd	AND
                                                                                                                                                                C.Path_Url = '?pg=doccheckoutlist'
                                                                                                    INNER JOIN  [DILD_MASTER].[dbo].[APP_GroupCostCenter]   AS  D
                                                                                                                                                            ON	D.App_Code = A.App_Code AND
                                                                                                                                                                D.App_Code = B.App_Code AND
                                                                                                                                                                D.GroupCd  = B.GroupCd 
                                                                                            WHERE A.App_Code    =   'ZINT_AMECS' 
                                                                                            AND   App_User_Id   =   '$username' ";
                                                                                $query_get_cc = sqlsrv_query($conn, $stmt_get_cc);
                                                                                WHILE($result_get_cc = sqlsrv_fetch_array($query_get_cc)){
                                                                                    $Cost_Center = $result_get_cc['Cost_Center'];
                                                                                
                                                                            ?>
                                                                            <option value="<?=$Cost_Center?>"><?=$Cost_Center?></option>
                                                                            <?php } ?>
                                                                        </select>
                                                                    </div> -->
                                                            <!-- COST CENTER -->

                                                            <label for="searchCompany"
                                                                class="col-sm-4 col-form-label ml-3 text-right">Peminjam
                                                                :</label>
                                                            <div class="input-group col-sm-6 align-middle text-right">
                                                                <input type="text"
                                                                    class="form-control form-control-sm align-middle mt-1"
                                                                    value="<?=$username;?>" disabled>
                                                            </div>
                                                            <label for="searchIDFolder"
                                                                class="col-sm-4 col-form-label ml-3 mt-2 text-right">Document
                                                                Type :</label>
                                                            <div class="input-group col-sm-6">
                                                                <select name="Doc_Type" id="Doc_Type_id" class="form-control form-control-sm mt-2">
                                                                    <option value="0" selected>(Select Document Type)</option>
                                                                    <?php 
                                                                        $stmt_get_doc_type = " SELECT Doc_Type, Doc_Type_Desc 
                                                                                                FROM [dbo].[ST_Doc_Type]
                                                                                                WHERE Sts_Record='A'
                                                                                                ORDER BY Doc_Type_Order";
                                                                        $query_get_doc_type = sqlsrv_query($conn, $stmt_get_doc_type);
                                                                        WHILE($result_get_doc_type = sqlsrv_fetch_array($query_get_doc_type)){
                                                                            $Doc_Type = $result_get_doc_type['Doc_Type'];
                                                                            $Doc_Type_Desc = $result_get_doc_type['Doc_Type_Desc'];
                                                                            if($Doc_Type == "BPR"){
                                                                                $disabled = 'disabled style="background-color:#E9ECEF"';
                                                                            }else if($Doc_Type == "PRM"){
                                                                                $disabled = 'disabled style="background-color:#E9ECEF"';
                                                                            }else{
                                                                                $disabled = '';
                                                                            }
                                                                        
                                                                    ?>
                                                                    <option <?=$disabled?> value="<?=$Doc_Type?>"><?=$Doc_Type_Desc?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                            <label for="searchCompany"
                                                                class="col-sm-4 col-form-label ml-3 mt-1 text-right">Tgl
                                                                Pengajuan :</label>
                                                            <div class="input-group col-sm-6">
                                                                <input type="text"
                                                                    class="form-control form-control-sm align-middle mt-2"
                                                                    value="<?=date('m/d/Y')?>" disabled>
                                                            </div>
                                                            <label for="searchCompany"
                                                                class="col-sm-4 col-form-label ml-3 mt-1 text-right align-middle">Tgl
                                                                Peminjaman/Penarikan :</label>
                                                            <div class="input-group col-sm-6">
                                                                <input type="text" readonly
                                                                    class="form-control form-control-sm align-middle mt-2"
                                                                    value="<?=date('m/d/Y')?>">
                                                            </div>

                                                            <label for="searchCompany"
                                                                class="col-sm-4 col-form-label ml-3 mt-1 text-right">Due
                                                                Date :</label>
                                                            <div class="input-group col-sm-6">
                                                                <input type="date" id="Due_Date_id" name="Leret_Date"
                                                                    class="form-control form-control-sm align-middle mt-2"
                                                                    min="<?=date('Y-m-d')?>">
                                                            </div>

                                                        </div>
                                                    </div>
                                                <!-- COST CENTER -->

                                                <div class="col-md-6">
                                                    <div class="form-group row d-flex justify-content-start w-100">
                                                        <label for="searchCompany"
                                                            class="col-sm-4 col-form-label ml-3 text-right">Kode
                                                            :</label>
                                                        <div class="input-group col-sm-6 align-middle text-right">
                                                            <input type="text"
                                                                class="form-control form-control-sm align-middle mt-1"
                                                                value="LND-<?=date('Ymd')?>-XXXXX" disabled>
                                                        </div>
                                                        <!-- <label for="searchIDFolder"
                                                            class="col-sm-4 col-form-label ml-3 mt-1 text-right">Criteria :</label>
                                                        <div class="input-group col-sm-6">
                                                            <select class="form-control form-control-sm mt-2"
                                                                id="Criteria_Type" name="FlowCrit">
                                                                <option value="0" selected>(Select Criteria)</option>
                                                                <?php 
                                                                    $stmt_get_criteria = "  SELECT Doc_Type, Flow_Type, Criteria_Type, Criteria_Desc 
                                                                                            FROM [dbo].[ST_Criteria_Type] 
                                                                                            WHERE Sts_Record='A'";
                                                                    $query_get_criteria = sqlsrv_query($conn, $stmt_get_criteria);
                                                                    WHILE($result_get_criteria = sqlsrv_fetch_array($query_get_criteria)){
                                                                        $Doc_Type_get_criteria = $result_get_criteria['Doc_Type'];
                                                                        $Flow_Type_get_criteria = $result_get_criteria['Flow_Type'];
                                                                        $Criteria_Type_get_criteria = $result_get_criteria['Criteria_Type'];
                                                                        $Criteria_Desc_get_criteria = $result_get_criteria['Criteria_Desc'];
                                                                        if($Doc_Type_get_criteria == "PRB"){
                                                                            $res_Doc_Type_get_criteria = "Permit Blue Print";
                                                                        }else if($Doc_Type_get_criteria == "TNH"){
                                                                            $res_Doc_Type_get_criteria = "Tanah";
                                                                        }else{
                                                                            $res_Doc_Type_get_criteria = "undefined";
                                                                        }
                                                                ?>
                                                                <option value="<?=$Flow_Type_get_criteria."-".$Criteria_Type_get_criteria?>"><?=$res_Doc_Type_get_criteria?> - <?=$Criteria_Desc_get_criteria?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div> -->
                                                        <label for="searchIDFolder"
                                                            class="col-sm-4 col-form-label ml-3 mt-1 text-right">Reason
                                                            :</label>
                                                        <div class="input-group col-sm-6">
                                                        <?php 
                                                                $stmt_get_data_type_length = "  SELECT  CHARACTER_MAXIMUM_LENGTH 
                                                                                                FROM    INFORMATION_SCHEMA.COLUMNS 
                                                                                                WHERE   TABLE_CATALOG='ZINT_AMECS' 
                                                                                                AND     TABLE_NAME='Trx_LD_Header' 
                                                                                                AND     COLUMN_NAME='Leret_Desc'";
                                                                $query_get_data_type_length = sqlsrv_query($conn, $stmt_get_data_type_length);
                                                                WHILE($result_get_data_type_length = sqlsrv_fetch_array($query_get_data_type_length)){
                                                                    $get_max = $result_get_data_type_length['CHARACTER_MAXIMUM_LENGTH'];
                                                                }
                                                        ?>
                                                            <textarea id="Leret_Desc_id" class="form-control form-control-sm mt-2" name="Leret_Desc"  maxlength="<?=$get_max?>" rows="7"></textarea>
                                                        </div>
                                                        <div class="col-sm-4 ml-3"></div>
                                                        <div class="col-sm-6 text-right">
                                                            <span class="text-muted text-right" id="Leret_Desc_Validation_id" style="font-size:10px;display:none;">(0/<?=$get_max?> Characters)</span>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- END DATA HEADER -->

                            <!-- START LIST FOLDER -->
                            <div class="tab-pane fade zoom-section" id="custom-tabs-four-home" role="tabpanel"
                                aria-labelledby="custom-tabs-four-com-tab">
                                <div class="container-fluid">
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
                                        
                                        <div class="table-responsive" style="width: 100%;overflow-x: scroll;white-space: nowrap;background-color:#FFF;"><br>
                                        <table id="lendcreatetable" style="width: 100%;" class="display table table-sm table-bordered table-striped table-hover">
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
                                </div>
                            </div>
                                <!-- MODAL PARTIAL -->
                                    <div class="modal fade zoom-section" id="partialModal" tabindex="-1" role="dialog" aria-labelledby="partialModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-xl" role="document">
                                            <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="partialModalLabel">Partial List</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <!-- AJAX content here -->
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                <!-- MODAL PARTIAL -->
                            <!-- END LIST FOLDER -->

                            <!-- START SUMMARY -->
                            <div class="tab-pane fade zoom-section" id="custom-tabs-four-suppdoc" role="tabpanel"
                                aria-labelledby="custom-tabs-four-com-tab">
                                <div class="container-fluid">
                                    <div class="card-body">
                                        <div class="table-responsive"
                                            style="width: 100%;overflow-x: scroll;white-space: nowrap;background-color:#FFF;">
                                          <br>
<br>
<button type="button" id="delete-all-summary" class="btn btn-danger btn-sm mb-2">
    <i class="fas fa-trash"></i> Delete All
</button>
<table style="width: 100%;" id="lend_create_summary" class="display table table-sm table-bordered table-striped table-hover">
    <thead>
        <tr class="text-center align-middle">
            <th>No</th>
            <th>Land Folder</th>
            <th>Jenis</th>
            <th>Detail</th>
            <th>Document Number</th>
            <th>Keterangan</th>
            <th>Tanggal Terbit</th>
            <th>Tanggal Expired</th>
            <th>Luasan</th>
            <th>Attachment</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    </tbody>
</table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- END SUMMARY -->

                        </div>
                    </div>
                    <!-- CARD BODY -->
                </div>
            </div>
        </div>
            <div class="row">
                <div class="col-12">
                    <!-- BUTTON SAVE & BACK -->
                    <div class="row">
                        <div class="col-md-12 d-flex justify-content-center">
                            <div class="col-md-1">
                                <button type="button" class="btn btn-block btn-sm" style='background-color:#E0D3F3'
                                    title="Cancel">Back</button>
                            </div>
                            <div class="col-md-1">
                                <button type='button' onclick="return validateSubmit();" id='save_leret' class="btn btn-block btn-sm" style='background-color:#ADD8FF' title="Save">Save</button>&nbsp;&nbsp;
                            </div>

                        </div>
                    </div>
                    <!-- BUTTON SAVE & BACK -->
                </div>
            </div>
    </div>
</form>

<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> -->
        <script>
            function appendSummaryRowsToForm() {
                // Remove previous hidden inputs
                $('.dynamic-summary-input').remove();

                // Loop through each row in #lend_create_summary
                $('#lend_create_summary tbody tr').each(function(index, tr) {
                    var $tr = $(tr);
                    var rowData = {
                        Land_Folder: $tr.find('td').eq(1).text(),
                        Jenis: $tr.find('td').eq(2).text(),
                        Detail: $tr.find('td').eq(3).text(),
                        Document_Number: $tr.find('td').eq(4).text(),
                        Keterangan: $tr.find('td').eq(5).text(),
                        Tanggal_Terbit: $tr.find('td').eq(6).text(),
                        Tanggal_Expired: $tr.find('td').eq(7).text(),
                        Luasan: $tr.find('td').eq(8).text(),
                        DP_Group_Code_partial: $tr.find('input.DP_Group_Code_partial').val(),
                        Col_Name1_partial: $tr.find('input.Col_Name1_partial').val(),
                        DP_Detail_Code_partial: $tr.find('input.DP_Detail_Code_partial').val(),
                        Detail_Seqn_partial: $tr.find('input.Detail_Seqn_partial').val(),
                        Attachment: $tr.find('td').eq(9).text()
                    };
                    // Append each field as a hidden input to the form
                    $.each(rowData, function(key, value) {
                        $('<input>')
                            .attr({
                                type: 'hidden',
                                name: 'summary[' + index + '][' + key + ']',
                                value: value,
                                class: 'dynamic-summary-input'
                            })
                            .appendTo('#submit_form');
                             // Change to your actual form ID
                    });
                });
            }

            // Example usage: call appendSummaryRowsToForm() before form submission

            function validateSubmit() {
                    form_submit     = $('#submit_form');
                var Doc_Type        = $('#Doc_Type_id').val();
                var Reason          = $('#Leret_Desc_id').val();
                    Due_Date        = $('#Due_Date_id').val();
                    Criteria_Type   = $('#Criteria_Type').val();
                var tbody           = $("#lend_create_summary tbody");
                // alert(tbody.children().length);
                // return false;
              if(Doc_Type == "" || Doc_Type == 0){
                    Swal.fire({
                        title: "Validate",
                        text: "Please Select Document Type",
                        icon: "warning"
                    });
                    return false;
                }else if(Criteria_Type == "" || Criteria_Type == 0){
                    Swal.fire({
                        title: "Validate",
                        text: "Criteria is Empty",
                        icon: "warning"
                    });
                    return false;
                }else if(Reason == ""){
                    Swal.fire({
                        title: "Validate",
                        text: "Reason is Empty",
                        icon: "warning"
                    });
                    return false;
                }else if(Due_Date == ""){
                    Swal.fire({
                        title: "Validate",
                        text: "Due Date is Empty",
                        icon: "warning"
                    });
                    return false;
                }else if (tbody.children().length == 0) {
                    Swal.fire({
                        title: "Validate",
                        text: "Table Summary is Empty",
                        icon: "warning"
                    });
                    return false;
                }else{
                    Swal.fire({
                    title: "Are you sure want to save?",
                    text: "You won't be able to revert this!",
                    icon: "info",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Save"
                    }).then((result) => {
                    if (result.isConfirmed) {
                        appendSummaryRowsToForm();
                        form_submit.submit();
                    }
                    });return false;
                }
            }

         

            $('.select2').select2();
            var partial_table= $('#partial_table').DataTable({
                "paging": false,
                "lengthChange": true,
                "searching": false,
                "ordering": false,
                "info": false,
                "autoWidth": true,
                "responsive": false
            });	
            function checkAllPartial(checkbox) {
                var checkboxes = document.getElementsByName('checkALL_' + checkbox.dataset.folder);

                for (var i = 0; i < checkboxes.length; i++) {
                    // update checked state
                    checkboxes[i].checked = checkbox.checked;

                    // ALWAYS trigger change so add/remove syncs with #lend_create_summary
                    $(checkboxes[i]).trigger('change');
                }
            }
            </script>
            <script>
$(document).on('input keyup keydown', '#Leret_Desc_id', updateCountLD2);

function updateCountLD2() {
    var cs = $(this).val().length;
    $("#Leret_Desc_Validation_id").css("display", "block");
    $('#Leret_Desc_Validation_id').text("(" + cs + " /<?=$get_max?> Characters)");
}

function getSummaryTable() {
    if ($.fn.DataTable.isDataTable('#lend_create_summary')) {
        return $('#lend_create_summary').DataTable();
    }

    return $('#lend_create_summary').DataTable({
        paging: false,
        lengthChange: false,
        searching: false,
        ordering: false,
        info: false,
        autoWidth: true,
        responsive: false
    });
}

function buildSummaryRowHtml(row) {
    return `
        <input type="hidden" class="row_key_partial" value="${row.rowKey || ''}">
        <input type="hidden" class="DP_Group_Code_partial" value="${row.DP_Group_Code_partial || ''}">
        <input type="hidden" class="Col_Name1_partial" value="${row.Col_Name1_partial || ''}">
        <input type="hidden" class="DP_Detail_Code_partial" value="${row.DP_Detail_Code_partial || ''}">
        <input type="hidden" class="Detail_Seqn_partial" value="${row.Detail_Seqn_partial || ''}">
        <button class="btn btn-danger btn-sm delete-summary-row" type="button">Delete</button>
    `;
}

function summaryRowExists(table, rowKey) {
    var exists = false;

    table.rows().every(function() {
        var $tr = $(this.node());
        var existingKey = $.trim($tr.find('.row_key_partial').val() || '');

        if (existingKey === $.trim(rowKey || '')) {
            exists = true;
            return false;
        }
    });

    return exists;
}

function removeSummaryRow(table, rowKey) {
    table.rows().every(function() {
        var $tr = $(this.node());
        var existingKey = $.trim($tr.find('.row_key_partial').val() || '');

        if (existingKey === $.trim(rowKey || '')) {
            this.remove();
        }
    });

    table.draw(false);
    renumberSummaryRows(table);
}

function renumberSummaryRows(table) {
    table.rows().every(function(index) {
        var data = this.data();
        data[0] = index + 1;
        this.data(data);
    });

    table.draw(false);
}

function addSummaryRow(table, row) {
    table.row.add([
        table.rows().count() + 1,
        row.Land_Folder || '',
        row.Jenis || '',
        row.Detail || '',
        row.Document_Number || '',
        row.Keterangan || '',
        row.Tanggal_Terbit || '',
        row.Tanggal_Expired || '',
        row.Luasan || '',
        row.Attachment || '',
        buildSummaryRowHtml(row)
    ]).draw(false);
}

function insertPartialToSummary(rows) {
    var table = getSummaryTable();

    rows.forEach(function(row) {
        if (!summaryRowExists(table, row.rowKey)) {
            addSummaryRow(table, row);
        }
    });

    renumberSummaryRows(table);
}

function removePartialFromSummary(row) {
    var table = getSummaryTable();
    removeSummaryRow(table, row.rowKey);
}

$(document).off('partialSummarySelected.lendCreate').on('partialSummarySelected.lendCreate', function(e, row) {
    if (!row) return;

    var table = getSummaryTable();
    var safeRowKey = $.trim(row.rowKey || '');

    if (!safeRowKey) {
        safeRowKey = [
            $.trim(row.Land_Folder || ''),
            $.trim(row.Document_Number || ''),
            $.trim(row.Jenis || ''),
            $.trim(row.Detail || ''),
            $.trim(row.Tanggal_Terbit || '')
        ].join('|');
    }

    row.rowKey = safeRowKey;

    if (row.checked) {
        if (!summaryRowExists(table, row.rowKey)) {
            addSummaryRow(table, row);
            renumberSummaryRows(table);
        }
    } else {
        removeSummaryRow(table, row.rowKey);
    }
});

$(document).off('click.deleteSummaryRow').on('click.deleteSummaryRow', '#lend_create_summary .delete-summary-row', function() {
    var table = getSummaryTable();
    var $summaryTr = $(this).closest('tr');
    var rowKey = '';

    // Get rowKey before removing the summary row
    if ($summaryTr.find('.row_key_partial').length) {
        rowKey = $.trim($summaryTr.find('.row_key_partial').val() || '');
    }

    if (!rowKey) {
        var rowData = table.row($summaryTr).data() || [];
        var actionHtml = rowData[10] || '';
        var $tmp = $('<div>').html(actionHtml);
        rowKey = $.trim($tmp.find('.row_key_partial').val() || '');
    }

    // Update storage first so modal restore uses unchecked state
    if (rowKey) {
        var checkedRows = JSON.parse(localStorage.getItem('checkedRows') || '{}');
        delete checkedRows[rowKey];
        localStorage.setItem('checkedRows', JSON.stringify(checkedRows));
    }

    // Uncheck currently rendered partial checkbox if modal is open
    if (rowKey) {
        $('.get_summary').each(function() {
            var $partialTr = $(this).closest('tr');
            var partialKey = $.trim($partialTr.find('.partial_row_uid').val() || '');

            if (partialKey === rowKey) {
                $(this).prop('checked', false);
                return false;
            }
        });
    }

    table.row($summaryTr).remove().draw(false);
    renumberSummaryRows(table);

    var total = $('.get_summary').length;
    var checked = $('.get_summary:checked').length;

    $('#selectAllFile')
        .prop('checked', total > 0 && checked === total)
        .prop('indeterminate', checked > 0 && checked < total);
});
$(document).off('click.deleteAllSummary').on('click.deleteAllSummary', '#delete-all-summary', function() {
    localStorage.removeItem('checkedRows');
    $('.get_summary').prop('checked', false);
    $('#selectAllFile').prop('checked', false).prop('indeterminate', false);

    var $table = $('#lend_create_summary');

    // Destroy DataTables completely (clears its internal state)
    if ($.fn.DataTable && $.fn.DataTable.isDataTable($table[0])) {
        $table.DataTable().destroy();
    }

    // Force-remove all tbody rows directly from the DOM
    $table.find('tbody tr').remove();
});

$(document).ready(function() {
    localStorage.removeItem('checkedRows');
});
</script>
    </div>
</section>