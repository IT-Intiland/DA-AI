<!-- Content Header (Page header) -->
    <?php
		$user=$_SESSION['userid'];
		switch($action){
			case "view" : $act="View";$readonly="readonly";$disabled="disabled";break;
			case "edit" : $act="Edit";$readonly="readonly";$disabled="disabled";break;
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
            <h1 class="m-0">Data Permit/BP Detail (Recycle Bin)</h1>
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
						
						$sql="select a.Doc_Type,a.Land_Folder,a.Flow_Type,a.DA_Loc_Code,a.Land_Doc_Group,a.Land_Doc_Group_Name, ";
						$sql.="a.Land_DIN,a.Land_EC_Owner,a.Land_PC_Owner,a.Land_EC_Loc,a.Land_PC_Loc,a.Land_Desc,a.Land_Loc,a.Land_Floor, ";
						$sql.="a.Land_Cabinet,a.Land_Drawer,a.Land_Folder_No,a.Land_SLI,a.Land_Street,a.Land_Kampung,a.Land_Desa,a.Land_Kel,a.Land_Kec,a.Land_City_Kab, ";
						$sql.="a.Land_City_Kab_Name,a.Land_RT,a.Land_RW,a.Land_Province,a.Land_Area,a.Land_Field_Map_No,a.Land_Issue_By, ";
						$sql.="a.Land_Cancel_Remarks,a.Land_Loc_Doc,a.Land_Doc_No_DKM,a.Sts_Record, a.UE, CONVERT(varchar, a.DTE,105)+' '+CONVERT(varchar, a.DTE,108) as DTE, ";
						$sql.="convert(varchar,a.Land_Issue_Date,105) as Land_Issue_Date,convert(varchar,a.Land_Expired_Date,105) as Land_Expired_Date, ";
						$sql.="b.File_Path,b.Attach_File_Name,b.File_Ext,c.Col_Value_Varchar as docname,d.Col_Value_Varchar as docno ";
						$sql.="from Trx_Land_Header a, Trx_Land_Attach b, Trx_Land_Detail c, Trx_Land_Detail d ";
						$sql.="where a.Doc_Type=b.Doc_Type and a.Doc_Type=c.Doc_Type and a.Land_Folder=b.Land_Folder ";
						$sql.=" and a.Land_Folder=c.Land_Folder and a.Land_Folder=d.Land_Folder "; 
						$sql.=" and c.Col_Setup='Tmp_Col_Varchar1' and d.Col_Setup='Tmp_Col_Varchar2' ";
						$sql.=" and a.Doc_Type='PRB' and a.Land_Folder='$id'";
						$res=runSQL_srv_amecs($sql);
						$row =  $res->fetch( PDO::FETCH_ASSOC );
						$ecname=get_EC_Name($row["Land_EC_Loc"]);
						if(($row["Land_PC_Loc"]=='')||($row["Land_PC_Loc"]=='-')){
							$pcname=$row["Land_PC_Loc"];
						}
						else{
							$pcname=get_PC_Name($row["Land_PC_Loc"]);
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
						$fileid="PRB;$id;1;1";
						$filedisp=getattachedfiledisp($fileid,$user);
					?>
					<h3 class="card-title">Data Permit/BP</h3>
					<h4 class="card-title card-tools">Entry Date : <?php echo $row['DTE'];?> by <?php echo $row['UE'];?></h4>
				  </div>
				  <!-- /.card-header -->
				  <div class="card-body">
					<form class="form-inline" name="formpermitbp" id="formpermitbp">						
					<input id="flagopr" name="flagopr" type="hidden" value="update"></input>
					<input id="savedata" name="savedata" type="hidden" value="datapermit_save"></input>	
					<table class="w-100 form-control-sm table-sm">
						<tr>							
							<td class="text-right pl-2 form-control-sm">Nama Dokumen</td>
							<td colspan=8><input id="docname" name="docname" class="form-control form-control-sm w-100" <?php echo $readonly;?> value="<?php echo $row["docname"];?>"></td>							
						</tr>
						<tr>
							<td class="text-right pl-2 form-control-sm">ID</td>
							<td><input id="idfolder" name="idfolder" class="form-control form-control-sm" readonly value="<?php echo $id;?>"></td>
							<td class="text-right pl-2 form-control-sm">Provinsi</td>
							<td><select class="form-control select2bs4" id="province" name="province" style="width: 97%;" <?php echo $disabled;?>><option value="<?php echo $row["Land_Province"];?>" selected="selected"><?php echo $row["Land_Province"];?></option></select></td>
							<td class="text-right pl-2 form-control-sm">PT</td>
							<td><select class="form-control select2bs4" id="ecname" name="ecname" style="width: 97%;" <?php echo $disabled;?>><option value="<?php echo $row["Land_EC_Loc"];?>" selected="selected"><?php echo $ecname;?></option></select></td>
							<td class="text-right pl-2 form-control-sm">Proyek</td>
							<td><select class="form-control select2bs4" id="pcname" name="pcname" style="width: 97%;" <?php echo $disabled;?>><option value="<?php echo $row["Land_PC_Loc"];?>" selected="selected"><?php echo $pcname;?></option></select></td>
						</tr>
						<tr>
							<td class="text-right pl-2 form-control-sm">Tipe Dokumen</td>
							<td><select class="form-control select2bs4" id="dp_detail" name="dp_detail" style="width: 97%;" <?php echo $disabled;?>><option value="<?php echo $row["Land_Doc_Group"];?>" selected="selected"><?php echo $row["Land_Doc_Group_Name"];?></option></select></td>
							<td class="text-right pl-2 form-control-sm">Kota/Kab</td>
							<td>
							<select class="form-control select2bs4" id="citykab" name="citykab" style="width: 97%;" <?php echo $disabled;?>>
							<option <?php $row["Land_City_Kab"]=='Kota'?'selected':''?>>Kota</option>
							<option <?php $row["Land_City_Kab"]=='Kabupaten'?'selected':''?>>Kabupaten</option>
							</select>							
							</td>
							<td class="text-right pl-2 form-control-sm">Tanggal Terbit</td>
							<td><div class="position-relative"><input id="tglterbit" name="tglterbit" value="<?php echo $Land_Issue_Date;?>" <?php echo $readonly;?> type="text" class="form-control form-control-sm date" data-toggle="datepicker" placeholder="Tanggal Terbit"></input></div></td>
							<td class="text-right pl-2 form-control-sm">Tanggal Masa Berlaku</td>
							<td><div class="position-relative"><input id="tglmsber" name="tglmsber" value="<?php echo $Land_Expired_Date;?>" <?php echo $readonly;?> type="text" class="form-control form-control-sm date" placeholder="Tanggal Masa Berlaku"></div></td>
						</tr>
						<tr>							
							<td class="text-right pl-2 form-control-sm">SLI</td>
							<td><input id="sli" name="sli" class="form-control form-control-sm" <?php echo $readonly;?> value="<?php echo $row["Land_SLI"];?>"></td>
							<td class="text-right pl-2 form-control-sm">Nama Kota/Kab</td>
							<td><select class="form-control select2bs4" id="citykabname" name="citykabname" style="width: 97%;" <?php echo $disabled;?>><option value="<?php echo $row["Land_City_Kab_Name"];?>" selected="selected"><?php echo $row["Land_City_Kab_Name"];?></option></select></td>							
							<!--<td class="text-right pl-2 form-control-sm">Nama Dokumen</td>
							<td colspan=4><input id="docname" name="docname" class="form-control form-control-sm w-100" <?php echo $readonly;?> value="<?php echo $row["docname"];?>" data-toggle="tooltip" data-placement="bottom" title="<?php echo $row["docname"];?>"></td>-->
							<td class="text-right pl-2 form-control-sm">Status Folder</td>
							<td><input id="statusfolder" name="statusfolder" value="<?php echo $stsfolder;?>" readonly type="text" class="form-control form-control-sm w-50" placeholder="Status"></td>							
							<!--<td class="text-right pl-2 form-control-sm">File</td>
							<td><a href="" class="viewpermitfile" data-id="<?php echo $filepath;?>" data-target="#docview" data-toggle="modal" class="font-weight-bold">View File</a></td>
							<td><input type="text" name="permitfile" id="permitfile "class="form-control form-control-sm viewpermitfile" data-id="<?php echo $fileid;?>" data-target="#docview" data-toggle="modal" value="<?php echo $filename;?>" style="cursor: pointer;" readonly></input></td>-->
							<?php if($action=="edit"){?>
							<td class="text-right pl-2 form-control-sm">&nbsp;</td>
							<td><input type="file" name="permitfileupl" id="permitfileupl"></td>
							<?php }?>
						</tr>
						<tr>							
							<td class="text-right pl-2 form-control-sm">No Dokumen</td>
							<td><input id="docno" name="docno" class="form-control form-control-sm" <?php echo $readonly;?> value="<?php echo $row["docno"];?>"></td>							
							<td class="text-right pl-2 form-control-sm">Diterbitkan Oleh</td>
							<td><input id="issuedby" name="issuedby" value="<?php echo $row["Land_Issue_By"];?>" <?php echo $readonly;?> type="text" class="form-control form-control-sm" placeholder="Diterbitkan oleh"></td>							
							<!--<td class="text-right pl-2 form-control-sm">Remarks</td>
							<td colspan=4 rowspan=3 class="align-top"><textarea class="form-control form-control-sm w-100" style="resize: none;" id="remarks" name="remarks" rows="4" value="<?php echo $row["Land_Cancel_Remarks"];?>" <?php echo $readonly;?> placeholder="Remarks"><?php echo $row["Land_Cancel_Remarks"];?></textarea></td>-->
							<td class="text-right pl-2 form-control-sm">Remarks</td>
							<!--<td colspan=4 rowspan=3 class="align-top"><textarea class="form-control form-control-sm w-100" style="resize: none;" id="remarks" name="remarks" rows="3" value="<?php echo $row["Land_Cancel_Remarks"];?>" <?php echo $readonly;?> placeholder="Remarks"><?php echo $row["Land_Cancel_Remarks"];?></textarea></td>-->
							<td colspan=4><input id="remarks" name="remarks" class="form-control form-control-sm w-100" <?php echo $readonly;?> value="<?php echo $row["Land_Cancel_Remarks"];?>"></td>
						</tr>
					</table>
					</form>
					<br>
					<embed type="application/pdf" src="<?php echo $filedisp;?>" frameborder="0" zoom="" width="100%" height="600px">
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
	
	