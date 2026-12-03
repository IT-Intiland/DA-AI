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
<?php $Land_Code = isset($_POST['Land_Code']) ? $_POST['Land_Code'] : ''; ?>
<form method="POST" action="#" id="submit_form" role="form">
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
                                    <?php 
                                        include 'conn.php';
                                        $username = $_SESSION['userid'];
                                    ?>
                                    <input type="hidden" id="land_code_apv" value="<?= htmlspecialchars($Land_Code, ENT_QUOTES, 'UTF-8') ?>">
                                    <div class="card-body">
                                        <div class="col-md-12">

                                            <div class="row">

                                                <!-- COST CENTER -->
                                                    <div class="col-md-6">
                                                        <div class="form-group row d-flex justify-content-start w-100">
                                                            <label for="searchCompany"
                                                                class="col-sm-4 col-form-label ml-3 text-right">Peminjam
                                                                :</label>
                                                            <div class="input-group col-sm-6 align-middle text-right">
                                                                <input type="text"
                                                                    class="form-control form-control-sm align-middle mt-1"
                                                                    value="<?=$username;?>" disabled>
                                                            </div>
                                                            <label for="searchIDFolder"
                                                                class="col-sm-4 col-form-label ml-3 mt-2 text-right">Jenis
                                                                Pengajuan :</label>
                                                            <div class="input-group col-sm-6"><input type="text" placeholder="Jenis Pengajuan" class="form-control form-control-sm align-middle mt-2" value="" disabled></div>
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
                                                                <input type="text"
                                                                    class="form-control form-control-sm align-middle mt-2"
                                                                    value="<?=date('m/d/Y')?>" disabled>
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
                                                                value="<?= htmlspecialchars($Land_Code, ENT_QUOTES, 'UTF-8') ?>" disabled>
                                                        </div>
                                                        <label for="searchIDFolder"
                                                            class="col-sm-4 col-form-label ml-3 mt-1 text-right">Reason
                                                            :</label>
                                                        <div class="input-group col-sm-6">
                                                            <textarea id="Leret_Desc_id" class="form-control form-control-sm mt-2" name="Leret_Desc" rows="7" disabled></textarea>
                                                        </div>
                                                        <div class="col-sm-4 ml-3"></div>
                                                        <div class="col-sm-6 text-right">
                                                            <span class="text-muted text-right" id="Leret_Desc_Validation_id" style="font-size:10px;display:none;"></span>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- END DATA HEADER -->

                            <!-- START SUMMARY -->
                            <div class="tab-pane fade zoom-section" id="custom-tabs-four-suppdoc" role="tabpanel"
                                aria-labelledby="custom-tabs-four-com-tab">
                                <div class="container-fluid">
                                    <div class="card-body">
                                        <div class="table-responsive"
                                            style="width: 100%;overflow-x: scroll;white-space: nowrap;background-color:#FFF;">
                                            <br>
                                            <table style="width: 100%;" id="lend_apv_summary" class="display table table-sm table-bordered table-striped table-hover">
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
                                    title="Cancel">Reject</button>
                            </div>
                            <div class="col-md-1">
                                <button type='button' onclick="return validateSubmit();" id='save_leret' class="btn btn-block btn-sm" style='background-color:#ADD8FF' title="Save">Approve</button>&nbsp;&nbsp;
                            </div>

                        </div>
                    </div>
                    <!-- BUTTON SAVE & BACK -->
                </div>
            </div>
    </div>
</form>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
            </script>
    </div>
</section>