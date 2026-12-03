<!-- Content Header (Page header) -->
<div class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6">
				<h1 class="m-0">List - Peminjaman</h1>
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
						<h3 class="card-title">List - Peminjaman</h3>
					</div>
					<!-- /.card-header -->
					<div class="card-body">
						<div class="table-responsive"
							style="width: 100%;overflow-x: scroll;white-space: nowrap;background-color:#FFF;"><br>
							<table id="Lend_List" style="width: 100%;"
								class="display table table-sm table-bordered table-striped table-hover">
								<thead>
									<tr>
										<th>No</th>
										<th>ID</th>
										<th>Jenis Pengajuan</th>
										<th>Profit Center Pemohon</th>
										<th>Pemohon</th>
										<th>Tanggal Pengajuan</th>
										<th>Tanggal Pengembalian</th>
										<th>Jumlah</th>
										<th>Status</th>
									</tr>
								</thead>
								<tbody>
									<?php
										include "conn.php";
										$no = 1;
										$stmt_get_ld_header = "SELECT * FROM [dbo].[Trx_LD_Header] WHERE Sts_Record='A'";
										$query_get_ld_header = sqlsrv_query($conn, $stmt_get_ld_header);
										while($result_get_ld_header = sqlsrv_fetch_array($query_get_ld_header)){
											$Doc_Type = $result_get_ld_header['Doc_Type'];
											$LD_Code  = $result_get_ld_header['LD_Code'];
											$LD_PIC_Req = $result_get_ld_header['LD_PIC_Req'];
											$LD_PC_Req = $result_get_ld_header['LD_PC_Req'];
											$LD_Submission_Date = date_format($result_get_ld_header['LD_Submission_Date'], 'd M Y H:i:s');
											$LD_Desc = $result_get_ld_header['LD_Desc'];
									?>
									<tr class="lend-row"
										data-land-code="<?= htmlspecialchars($LD_Code, ENT_QUOTES, 'UTF-8') ?>"
										style="cursor:pointer;">
										<td class="text-center align-middle"><?= $no++ ?></td>
										<td class="text-center align-middle"><?= $LD_Code ?></td>
										<td class="text-center align-middle"><?= $Doc_Type ?></td>
										<td class="text-center align-middle"><?= $LD_PC_Req ?></td>
										<td><?= $LD_PIC_Req ?></td>
										<td class="text-center align-middle"><?= $LD_Submission_Date ?></td>
										<td><?= $LD_Desc ?></td>
										<td><?= $LD_Desc ?></td>
										<td><?= $LD_Desc ?></td>
									</tr>
									<?php } ?>
								</tbody>
							</table>

							<form id="goApprovalForm" method="POST" action="index.php?pg=Lend_Approval"
								style="display:none;">
								<input type="hidden" name="Land_Code" id="Land_Code_Input">
							</form>
						</div>
					</div>
					<!-- /.card-body -->
				</div>
				<!-- /.card -->
			</div>
		</div>
	</div>
</section>

<script>
	document.addEventListener('click', function (e) {
	var row = e.target.closest('#Lend_List tbody tr');
	if (!row) return;

	var landCode = row.getAttribute('data-land-code');
	if (!landCode) return;

	var input = document.getElementById('Land_Code_Input');
	var form = document.getElementById('goApprovalForm');
	if (!input || !form) return;

	input.value = landCode;
	form.submit();
	});
</script>