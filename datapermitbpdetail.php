<!-- Content Header (Page header) -->
    <?php
		$user=$_SESSION['userid'];
		switch($action){
			case "view" : $act="View";$readonly="readonly";$disabled="disabled";break;
			case "edit" : $act="Edit";$readonly="";
	?>
			<script>
			viewflag='edit';
			</script>
	<?php			
			break;
			default : break;
		}
	?>
	<div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Data Permit/BP Detail <?php echo $act;?></h1>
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
					<?php
						$usercc=$_SESSION['usercc'];
						$ec_owner=substr($usercc,0,4);
						$pc_owner=substr($usercc,0,7);
						$class_cc=$_SESSION['usercc_class'] ?? '1';
						$sql="SELECT * FROM dbo.DA_Fn_View_Header_Detail ('PRB','$id','$ec_owner','$pc_owner','$usercc','$class_cc')";
						$res=runSQL_srv_amecs($sql);
						$row =  $res->fetch( PDO::FETCH_ASSOC );
						$row["docname"]=$row["Document_Number"] ?? '';
						$row["docno"]=$row["Keterangan"] ?? '';
						$row["DTE"]=!empty($row["DTE"]) ? date('d-m-Y H:i:s', strtotime((string)$row["DTE"])) : '';
						$row["Land_Issue_Date"]=!empty($row["Land_Issue_Date"]) ? date('d-m-Y', strtotime((string)$row["Land_Issue_Date"])) : '';
						$row["Land_Expired_Date"]=!empty($row["Land_Expired_Date"]) ? date('d-m-Y', strtotime((string)$row["Land_Expired_Date"])) : '';
						$ecname=get_EC_Name($row["Land_EC_Loc"]);
						if(($row["Land_PC_Loc"]=='')||($row["Land_PC_Loc"]=='-')){
							$pcname=$row["Land_PC_Loc"];
						}
						else{
							$pcname=get_PC_Name($row["Land_PC_Loc"]);
						}
						if(($row["Doc_Type"]=='') && ($row["Land_Folder"]=='')){
							echo"
								<script>
									alert('Data ". $id ." Not Found()');
									window.close();
								</script>
							";
//							echo"<meta http-equiv='refresh' content='0; url=http://int-apps02.intiland.com:88/Document_Archive/?pg=datapermitbplist'>";
							die;
//							http://int-apps02.intiland.com:88/Document_Archive/index.php?pg=datapermitbplist
						}
						/* $Land_Issue_Date=strtotime((string)$row["Land_Issue_Date"]);
						$Land_Issue_Date=date('d-m-Y',$Land_Issue_Date);
						$Land_Expired_Date=strtotime((string)$row["Land_Expired_Date"]);
						$Land_Expired_Date=date('d-m-Y',$Land_Expired_Date); */
						$Land_Issue_Date=$row["Land_Issue_Date"];
						$Land_Expired_Date=$row["Land_Expired_Date"];
						if(($Land_Expired_Date=='01-01-1900')||($Land_Expired_Date=='01-01-1970')){
							$Land_Expired_Date='-';
						}
						if($row["Sts_Record"]=='A'){
							$stsfolder='Active';
						}
						else{
							$stsfolder='Inactive';
						}
						//$filepath=$row["File_Path"].'/'.$id.'-'.$row["Attach_File_Name"].".".$row["File_Ext"];
						//$filepath=$row["File_Path"].'/'.$row["Attach_File_Name"].".".$row["File_Ext"];
						$filepath=$row["File_Path"].'\\'.$row["Attach_File_Name"].".".$row["File_Ext"];
						$filename=$row["Attach_File_Name"].".".$row["File_Ext"];
							$filename_disp=empty($row["Attach_File_Name"]) ? 'Belum ada file' : $filename;
						$fileid="PRB;$id;1;1;$usercc";
						$filedisp=getattachedfiledisp($fileid,$user);
						$filedisp_error = (!$filedisp || !is_file($filedisp)) ? 'Dokumen (file) untuk data ini belum tersedia. Data header sudah tersimpan, namun detail dokumen dan lampiran file-nya belum diinput.' : '';
					?>
					<h3 class="card-title">Data Permit/BP</h3>
					<h4 class="card-title card-tools">Entry Date : <?php echo $row['DTE'];?> by <?php echo $row['UE'];?></h4>
				  </div>
				  <!-- /.card-header -->
				  <div class="card-body">
					<form method="post" enctype="multipart/form-data" class="form-inline" name="formpermitbp" id="formpermitbp">						
					<input id="flagopr" name="flagopr" type="hidden" value="update"></input>
					<input id="savedata" name="savedata" type="hidden" value="datapermit_save"></input>	
					<table class="w-100 form-control-sm table-sm">
						<tr>							
							<td class="text-right pl-2 form-control-sm">Nama Dokumen</td>
							<td colspan=8><input id="docname" name="docname" class="form-control form-control-sm w-100" <?php echo $readonly;?> value="<?php echo $row["docname"];?>"></td>							
						</tr>
						<tr>
							<td class="text-right pl-2 form-control-sm">ID</td>
							<td><input id="idfolder" name="idfolder" class="form-control form-control-sm w-100" readonly value="<?php echo $id;?>"></td>
							<td class="text-right pl-2 form-control-sm">Provinsi</td>
							<td><select class="form-control select2bs4" id="province" name="province" style="width: 97%;" <?php echo $disabled;?>><option value="<?php echo $row["Land_Province"];?>" selected="selected"><?php echo $row["Land_Province"];?></option></select></td>
							<td class="text-right pl-2 form-control-sm">PT</td>
							<td><select class="form-control select2bs4" id="ecname" name="ecname" style="width: 97%;" <?php echo $disabled;?>><option value="<?php echo $row["Land_EC_Loc"];?>" selected="selected"><?php echo $ecname;?></option></select></td>
							<td class="text-right pl-2 form-control-sm">Proyek</td>
							<td><select class="form-control select2bs4" id="pcname" name="pcname" style="width: 97%;" <?php echo $disabled;?>><option value="<?php echo $row["Land_PC_Loc"];?>" selected="selected"><?php echo $pcname;?></option></select></td>
						</tr>
						<tr>
							<td class="text-right pl-2 form-control-sm">Tipe Dokumen</td>
							<td><select class="form-control select2bs4" id="dp_detail" name="dp_detail" style="width: 100%;" <?php echo $disabled;?>><option value="<?php echo $row["Land_Doc_Group"];?>" selected="selected"><?php echo $row["Land_Doc_Group_Name"];?></option></select></td>
							<td class="text-right pl-2 form-control-sm">Kota/Kab</td>
							<td>
							<select class="form-control select2bs4" id="citykab" name="citykab" style="width: 97%;" <?php echo $disabled;?>>
							<option <?php echo $row["Land_City_Kab"]=='Kota'?'selected':''; ?>>Kota</option>
							<option <?php echo $row["Land_City_Kab"]=='Kabupaten'?'selected':''; ?>>Kabupaten</option>
							</select>							
							</td>
							<td class="text-right pl-2 form-control-sm">Tanggal Terbit</td>
							<td><div class="position-relative"><input id="tglterbit" name="tglterbit" value="<?php echo $Land_Issue_Date;?>" <?php echo $readonly;?> type="text" class="form-control form-control-sm date w-100" data-toggle="datepicker" placeholder="Tanggal Terbit"></input></div></td>
							<td class="text-right pl-2 form-control-sm">Tanggal Masa Berlaku</td>
							<td><div class="position-relative"><input id="tglmsber" name="tglmsber" value="<?php echo $Land_Expired_Date;?>" <?php echo $readonly;?> type="text" class="form-control form-control-sm date w-100" placeholder="Tanggal Masa Berlaku"></div></td>
							
						</tr>
						<tr>							
							<td class="text-right pl-2 form-control-sm">SLI</td>
							<td><input id="sli" name="sli" class="form-control form-control-sm w-100" <?php echo $readonly;?> value="<?php echo $row["Land_SLI"];?>"></td>
							<td class="text-right pl-2 form-control-sm">Nama Kota/Kab</td>
							<td><select class="form-control select2bs4" id="citykabname" name="citykabname" style="width: 97%;" <?php echo $disabled;?>><option value="<?php echo $row["Land_City_Kab_Name"];?>" selected="selected"><?php echo $row["Land_City_Kab_Name"];?></option></select></td>							
							<!--<td class="text-right pl-2 form-control-sm">Nama Dokumen</td>
							<td colspan=4><input id="docname" name="docname" class="form-control form-control-sm w-100" <?php echo $readonly;?> value="<?php echo $row["docname"];?>" data-toggle="tooltip" data-placement="bottom" title="<?php echo $row["docname"];?>"></td>-->
							<td class="text-right pl-2 form-control-sm">Status Folder</td>
							<td><input id="statusfolder" name="statusfolder" value="<?php echo $stsfolder;?>" readonly type="text" class="form-control form-control-sm w-100" placeholder="Status"></td>							
							<!--<td class="text-right pl-2 form-control-sm">File</td>
							<td><a href="" class="viewpermitfile" data-id="<?php echo $filepath;?>" data-target="#docview" data-toggle="modal" class="font-weight-bold">View File</a></td>
							<td><input type="text" name="permitfile" id="permitfile "class="form-control form-control-sm viewpermitfile" data-id="<?php echo $fileid;?>" data-target="#docview" data-toggle="modal" value="<?php echo $filename;?>" style="cursor: pointer;" readonly></input></td>-->
							<td class="text-right pl-2 form-control-sm">Diterbitkan Oleh</td>
							<td><input id="issuedby" name="issuedby" value="<?php echo $row["Land_Issue_By"];?>" <?php echo $readonly;?> type="text" class="form-control form-control-sm w-100" placeholder="Diterbitkan oleh"></td>							
							<?php if($action=="edit"){?>
							<td class="text-right pl-2 form-control-sm">&nbsp;</td>
							<td><input type="file" name="permitfileupl" id="permitfileupl" accept=".pdf,application/pdf"><div class="small text-muted mt-1">File saat ini: <b><?php echo htmlspecialchars($filename_disp);?></b></div></td>
							<?php }?>
						</tr>
						<tr>							
							<td class="text-right pl-2 form-control-sm">No Dokumen</td>
							<td colspan=5><input id="docno" name="docno" class="form-control form-control-sm w-100" <?php echo $readonly;?> value="<?php echo $row["docno"];?>"></td>							
							
							<!--<td class="text-right pl-2 form-control-sm">Remarks</td>
							<td colspan=4 rowspan=3 class="align-top"><textarea class="form-control form-control-sm w-100" style="resize: none;" id="remarks" name="remarks" rows="4" value="<?php echo $row["Land_Cancel_Remarks"];?>" <?php echo $readonly;?> placeholder="Remarks"><?php echo $row["Land_Cancel_Remarks"];?></textarea></td>-->
							<td class="text-right pl-2 form-control-sm">Remarks</td>
							<!--<td colspan=4 rowspan=3 class="align-top"><textarea class="form-control form-control-sm w-100" style="resize: none;" id="remarks" name="remarks" rows="3" value="<?php echo $row["Land_Cancel_Remarks"];?>" <?php echo $readonly;?> placeholder="Remarks"><?php echo $row["Land_Cancel_Remarks"];?></textarea></td>-->
							<td colspan=4><input id="remarks" name="remarks" class="form-control form-control-sm w-100" <?php echo $readonly;?> value="<?php echo (($row["Land_Cancel_Remarks"] ?? '-')=='-') ? '' : htmlspecialchars((string)$row["Land_Cancel_Remarks"]);?>"></td>
							</tr>
							<tr>
								<td class="text-right pl-2 form-control-sm">Nama File</td>
								<td colspan=5><input id="attachname" name="attachname" class="form-control form-control-sm w-100" readonly value="<?php echo $filename_disp;?>"></td>
							</tr>
						</table>
						</form>
					<br>
					<?php
					if($action=="edit"){
					?>
					<div class="row col-lg-12 col-md-12 d-flex justify-content-center">										
						<button type="button" class="btn btn-success" id="savepermitbpedit" title="Save">Save</button>&nbsp;&nbsp;
						<button type="reset" class="btn btn-warning" title="Cancel" onclick="window.location.href='?pg=datapermitbplist'">Cancel</button>
					</div>
					<?php
					}
					?>
					<?php
					if($act=="View" || $act=="Edit"){
						if($act=="Edit"){ echo '<hr><h6 class="w-100">Dokumen saat ini: <b>'.htmlspecialchars($filename_disp).'</b></h6>'; }
						if($filedisp_error){
					?>
					<div class="d-flex flex-column align-items-center justify-content-center text-center bg-light border rounded" style="width: 100%; height: 300px;">
						<i class="fas fa-file-excel text-muted" style="font-size: 48px;"></i>
						<h5 class="mt-3 mb-1">Dokumen Belum Tersedia</h5>
						<p class="text-muted mb-0" style="max-width: 480px;"><?php echo $filedisp_error;?></p>
					</div>
					<?php
						}else{
					?>
					<embed type="application/pdf" src="<?php echo $filedisp;?>" frameborder="0" zoom="" width="100%" height="600px">
					<?php
						}
					}
					?>
				  </div>				  
				</div>
				<!-- /.card -->
			  </div>
		</div>
	  </div>
	</section>
    <!-- /.content -->
	
	<div class="modal fade" id="docfolderhistory">
        <div class="modal-dialog modal-md">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Folder History</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" id="modal-body">
            </div>
            <div class="modal-footer justify-content-end">
              <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
	
	<div class="modal fade" id="docview">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">&nbsp;</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" id="modalbodypermitdoc">			
            </div>
            <div class="modal-footer justify-content-end">
              <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
	
	