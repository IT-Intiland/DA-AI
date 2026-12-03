<!-- Content Header (Page header) -->
<?php
		switch($action){
			case "view" : $act="View";$readonly="readonly";$disabled="disabled";break;
			case "edit" : $act="Edit";$readonly="";$disabled="";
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
            <h1 class="m-0">Data Tanah Detail <?php echo $act;?></h1>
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
						$usercc = $_SESSION['usercc'] ?? '';
						$ec = substr($usercc, 0, 4);
						$pc = substr($usercc, 0, 7);
						// $sql="select Doc_Type,Land_Folder,Flow_Type,DA_Loc_Code,Land_Doc_Group,Land_Doc_Group_Name, Land_Level, ";
						// $sql.="Land_DIN,Land_EC_Owner,Land_PC_Owner,Land_EC_Loc,Land_PC_Loc,Land_Desc,Land_Loc,Land_Floor, ";
						// $sql.="Land_Cabinet,Land_Drawer,Land_Folder_No,Land_SLI,Land_Street,Land_Kampung,Land_Desa,Land_Kel,Land_Kec,Land_City_Kab, ";
						// $sql.="Land_City_Kab_Name,Land_RT,Land_RW,Land_Province,Land_Area,Land_Field_Map_No,Land_Folder_Ref, ";
						// $sql.="Land_Cancel_Remarks,Land_Loc_Doc,Land_Doc_No_DKM,Sts_Record,Land_Block, UE, CONVERT(varchar, DTE,105)+' '+CONVERT(varchar, DTE,108) as DTE, ";
						// $sql.="convert(varchar,Land_Issue_Date,105) as Land_Issue_Date,convert(varchar,Land_Expired_Date,105) as Land_Expired_Date from Trx_Land_Header ";
						// $sql.="where Doc_Type='TNH' and Land_Folder='$id'";
						$Doc_Type = "TNH";
						$sql = "EXEC [dbo].[DA_SP_Land_Header] '{$Doc_Type}', '{$ec}', '{$pc}', '{$usercc}', '{$id}'";
						$res = runSQL_srv_amecs($sql);
						$row = $res->fetch(PDO::FETCH_ASSOC);
						$ecname=get_EC_Name($row["Land_EC_Loc"]);
						if(($row["Land_PC_Loc"]=='')||($row["Land_PC_Loc"]=='-')){
							$pcname=$row["Land_PC_Loc"];
						}
						else{
							$pcname=get_PC_Name($row["Land_PC_Loc"]);
						}
						// DA_SP_Land_Header prepends a prefix (e.g. "SHGB-") to Land_Doc_No_DKM, so read the raw stored value for the form
							global $conn_sql_amecs;
							dbconnect_sql_amecs();
							$stmt_raw_docno = $conn_sql_amecs->prepare("SELECT Land_Doc_No_DKM FROM dbo.Trx_Land_Header WHERE Doc_Type='TNH' AND Land_Folder=?");
							$stmt_raw_docno->execute(array($id));
							$raw_docno = $stmt_raw_docno->fetchColumn();
							if($raw_docno !== false){
								$row["Land_Doc_No_DKM"] = $raw_docno;
							}
							$get_land_folder=$row["Land_Folder"];
						$get_land_ec_owner=$row["Land_EC_Owner"];
						$get_land_pc_owner=$row["Land_PC_Owner"];
						$get_land_cc_owner=$row["Land_CC_Owner"];
						$get_land_class_cc_owner=$row["Land_Class_CC_Owner"];
						
						/* $Land_Issue_Date=strtotime((string)$row["Land_Issue_Date"]);
						$Land_Issue_Date=date('d-m-Y',$Land_Issue_Date);
						$Land_Expired_Date=strtotime((string)$row["Land_Expired_Date"]);
						$Land_Expired_Date=date('d-m-Y',$Land_Expired_Date); */

						// UPDATED BY NABIL
						// $row["Land_Area"]=str_replace(',00', '', number_format((float)$row["Land_Area"], 2, ',', '.'));
						// UPDATED BY NABIL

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
					?>
					<h3 class="card-title">ID Folder : <?php echo $id;?></h3>
					<?php 
						if(($row["DTE"]=='01-01-1900')||($row["DTE"]=='01-01-1970')||($row["DTE"]===NULL)){
							$DTE='';
						}else{
							$DTE=$row["DTE"];
							$DTE = date('d M Y,H:i', strtotime($DTE));
						}
					?>
					<h4 class="card-title card-tools">Entry Date : <?=$DTE;?> by <?php echo $row['UE'];?></h4>
				  </div>
				  <!-- /.card-header -->
				  <div class="card-body pl-2">
					<!--<form class="form-horizontal">
					<div class="row d-flex justify-content-start w-100">
						<div class="form-group col-3">
							<label for="inputEmail3" class="col-sm-4 col-form-label form-control-sm">Email</label>
							<input type="text" class="form-control form-control-sm input-group-append" placeholder=".col-3">
						</div>
						<div class="form-group col-3">
							<label for="inputEmail3" class="col-sm-4 col-form-label form-control-sm">Email</label>
							<input type="text" class="form-control form-control-sm input-group-append" placeholder=".col-4">
						</div>
						<div class="form-group col-3">
							<label for="inputEmail3" class="col-sm-4 col-form-label form-control-sm">Email</label>
							<input type="text" class="form-control form-control-sm input-group-append" placeholder=".col-5">
						</div>
						<div class="form-group col-3">
							<label for="inputEmail3" class="col-sm-4 col-form-label form-control-sm">Email</label>
							<input type="text" class="form-control form-control-sm input-group-append" placeholder=".col-6">
						</div>
					</div>
					</form>
					<form class="form-horizontal">
						<div class="form-group row">
							<label for="inputEmail3" class="col-sm-2 col-form-label">Email</label>
							<div class="col-sm-10">
								<input type="email" class="form-control" id="inputEmail3" placeholder="Email">
							</div>
						</div>
						<div class="form-group row">
							<label for="inputPassword3" class="col-sm-2 col-form-label">Password</label>
							<div class="col-sm-10">
								<input type="password" class="form-control" id="inputPassword3" placeholder="Password">
							</div>
						</div>
					</form>
					<div class="row mb-1 ml-1">
                          <div class="col-md-1">
                            <span>ID</span>
                          </div>
                          <span class="form-control-group ml-1">:</span>
                          <div class="col-md-1 ml-1">
                            <input name="TDP_Code" class="form-control form-control-sm" readonly="" value="<?php echo $id;?>">
                          </div>

                          <div class="col-md-1 ml-1 mt-1">
                            <span>Desa</span>
                          </div>
                          <span class="form-control-group mt-1 ml-1">:</span>
                          <div class="col-md-1 ml-1 mt-1">
                            <input id="assno" value="Wanakerta" name="AssesNo" readonly="" type="text" class="form-control form-control-sm" placeholder="Desa No">
                          </div>
						  <div class="col-md-1 ml-1 mt-1">
                            <span>Provinsi</span>
                          </div>
                          <span class="form-control-group mt-1 ml-1">:</span>
                          <div class="col-md-1 ml-1 mt-1">
                            <input id="assno" value="Banten" name="AssesNo" readonly="" type="text" class="form-control form-control-sm" placeholder="Provinsi No">
                          </div>
						  <div class="col-md-1 ml-1 mt-1">
                            <span>Tanggal Terbit</span>
                          </div>
                          <span class="form-control-group mt-1 ml-1">:</span>
                          <div class="col-md-1 ml-1 mt-1">
                            <input id="assno" value="" name="AssesNo" readonly="" type="text" class="form-control form-control-sm" placeholder="Tanggal Terbit">
                          </div>
                    </div>-->
					
					<form class="form-inline" name="formdatatanahedit" id="formdatatanahedit">					
					<input id="flagopr" name="flagopr" type="hidden" value="update"></input>
					<input id="savedata" name="savedata" type="hidden" value="datatanahheader_save"></input>
					<table class="w-100 form-control-sm table-sm">
						<tr>
							<td class="text-right pl-2 form-control-sm">ID</td>
							<td><input id="idfolder" name="idfolder" style="width:90%" class="form-control form-control-sm" readonly value="<?php echo $id;?>"></td>
							<td class="text-right pl-2 form-control-sm">Provinsi</td>
							<td style="min-width:180px;">
							<div class="form-inline">
							<select class="form-control form-control-sm select2bs4" id="province" name="province" style="width: 90%;" <?php echo $disabled;?> required><option value="<?php echo $row["Land_Province"];?>" selected="selected"><?php echo $row["Land_Province"];?></option></select>&nbsp;
							<small id="province_help" class="form-text text-bold text-danger"></small>
							</div>
							</td>
							<td class="text-right pl-2 form-control-sm">No. DIN</td>
							<td><input id="nodin" value="<?php echo $row["Land_DIN"];?>" name="nodin" <?php echo $readonly;?> type="text" class="form-control form-control-sm" style="width: 90%;" placeholder="No DIN"></td>
							<td class="text-right pl-2 form-control-sm">Tanggal Terbit</td>
							<?php 
								$Land_Issue_Date = $row["Land_Issue_Date"];
								if ($Land_Issue_Date) {
									$Land_Issue_Date = date('d M Y', strtotime($Land_Issue_Date));
								}
							?>
							<td><div class="position-relative form-inline"><input id="tglterbit" name="tglterbit" value="<?php echo $Land_Issue_Date;?>" name="tglterbit" <?php echo $readonly;?> type="text" class="form-control form-control-sm date" data-toggle="datepicker" placeholder="Tanggal Terbit" required></input>&nbsp;
							<small id="tglterbit_help" class="form-text text-bold text-danger"></small></div>
							</td>
						</tr>
						<!--<tr class="tr-sm">
							<td colspan=8>&nbsp;</td>
						</tr>-->
						<tr>
							<td class="text-right pl-2 form-control-sm">PT</td>
							<td>
							<div class="form-inline">
							<select class="form-control form-control-sm select2bs4" id="ecname" name="ecname" style="width: 90%;" required <?php echo $disabled;?>><option value="<?php echo $row["Land_EC_Loc"];?>" selected="selected"><?php echo $ecname;?></option></select>&nbsp;
							<small id="ecname_help" class="form-text text-bold text-danger"></small>
							</div>
							</td>
							<td class="text-right pl-2 form-control-sm">Kota/Kab</td>
							<td>
							<select class="form-control form-control-sm select2bs4" id="citykab" name="citykab" style="width: 90%;" <?php echo $disabled;?>>
							<option <?=$row["Land_City_Kab"]=='Kota'?'selected':''?>>Kota</option>
							<option <?=$row["Land_City_Kab"]=='Kabupaten'?'selected':''?>>Kabupaten</option>
							</select>							
							</td>
							
							<td class="text-right pl-2 form-control-sm">Tipe Dokumen</td>
							<td>
							<div class="form-inline">
							<input id="docno" value="<?php echo $row["Land_Doc_No_DKM"];?>" name="docno" <?php echo $readonly;?> type="text" class="form-control form-control-sm" style="width: 90%;" placeholder="No Doc" required>&nbsp;
							<small id="docno_help" class="form-text text-bold text-danger"></small>
							</div>
							</td>							
							<td class="text-right pl-2 form-control-sm">Tanggal Berakhir</td>
							<?php 
								$Land_Expired_Date = $row["Land_Expired_Date"];
								if ($Land_Expired_Date) {
									$Land_Expired_Date = date('d M Y', strtotime($Land_Expired_Date));
								}
							?>
							<td><div class="position-relative"><input id="tglmsber" value="<?php echo $Land_Expired_Date;?>" name="tglmsber" <?php echo $readonly;?> type="text" class="form-control form-control-sm date" placeholder="Tanggal Berakhir"></div></td>
						</tr>
						<!--<tr class="tr-sm">
							<td colspan=8>&nbsp;</td>
						</tr>-->
						<tr>
							<td class="text-right pl-2 form-control-sm">Proyek</td>
							<td><select class="form-control form-control-sm select2bs4" id="pcname" name="pcname" style="width: 90%;" <?php echo $disabled;?>><option value="<?php echo $row["Land_PC_Loc"];?>" selected="selected"><?php echo $pcname;?></option></select></td>
							<td class="text-right pl-2 form-control-sm">Nama Kota/Kab</td>
							<td>
							<div class="form-inline">
							<select class="form-control form-control-sm select2bs4" id="citykabname" name="citykabname" style="width: 90%;" <?php echo $disabled;?> required><option value="<?php echo $row["Land_City_Kab_Name"];?>" selected="selected"><?php echo $row["Land_City_Kab_Name"];?></option></select>&nbsp;
							<small id="citykabname_help" class="form-text text-bold text-danger"></small>
							</div>
							</td>
							<td class="text-right pl-2 form-control-sm">Owner Name</td>
							<td><input id="level" value="<?php echo $row["Owner_Name"];?>" name="level" <?php echo $readonly;?> type="text" class="form-control form-control-sm" style="width: 90%;" placeholder="Level"></td>
							
							<td class="text-right pl-2 form-control-sm">Lokasi Dokumen</td>
							<td>
							<div class="form-inline">
							<input id="locdoc" value="<?php echo $row["Land_Loc_Doc"];?>" name="locdoc" <?php echo $readonly;?> type="text" class="form-control form-control-sm" placeholder="Lokasi Doc" required>&nbsp;
							<small id="locdoc_help" class="form-text text-bold text-danger"></small>
							</div>
							</td>							
						</tr>
						<!--<tr class="tr-sm">
							<td colspan=8>&nbsp;</td>
						</tr>-->
						<tr>
							<td class="text-right pl-2 form-control-sm">No Peta Bidang</td>
							<td><input name="petabidangno" id="petabidangno" style="width:90%" class="form-control form-control-sm" <?php echo $readonly;?> value="<?php echo $row["Land_Field_Map_No"];?>" placeholder="No Peta Bidang"></td>
							<td class="text-right pl-2 form-control-sm">Kecamatan</td>
							<td>
							<div class="form-inline">
							<select class="form-control form-control-sm select2bs4" id="kecname" name="kecname" style="width: 90%;" required <?php echo $disabled;?>><option value="<?php echo $row["Land_Kec"];?>" selected="selected"><?php echo $row["Land_Kec"];?></option></select>&nbsp;
							<small id="kecname_help" class="form-text text-bold text-danger"></small>
							</div>
							</td>
							<td class="text-right pl-2 form-control-sm">RT/RW</td>
							<td><input id="rtrw" value="<?php echo $row["Land_RT"].'/'.$row["Land_RW"];?>" name="rtrw" <?php echo $readonly;?> type="text" class="form-control form-control-sm" style="width: 90%;" placeholder="RT/RW"></td>
							<td class="text-right pl-2 form-control-sm">Status Folder</td>
							<td><input id="statusfolder" value="<?php echo $stsfolder;?>" name="statusfolder" readonly type="text" class="form-control form-control-sm w-50" placeholder="Status">&nbsp;<a href="" data-toggle="modal" class="font-weight-bold" data-target="#docfolderhistory">History</a></td>
						</tr>
						<!--<tr class="tr-sm">
							<td colspan=7>&nbsp;</td>
							<td class="text-right form-control-sm"><a href="" data-toggle="modal" data-target="#docfolderhistory">History</a></td>
						</tr>-->
						<tr>
							<td class="text-right pl-2 form-control-sm">Luas Area</td>
							<td>
								<div class="input-group input-group-sm" style="width:90%">
									<input id="areawide"  value="<?php echo $row["Land_Area"];?>" name="areawide" <?php echo $readonly;?> type="number" class="form-control" placeholder="Luas Area" required>
									<div class="input-group-append">
										<span class="input-group-text">m<sup>2</sup></span>
									</div>
								</div>
								<small id="areawide_help" class="form-text text-bold text-danger"></small>
							</td>
							<td class="text-right pl-2 form-control-sm">Kelurahan</td>
							<td>
							<div class="form-inline">
							<select class="form-control form-control-sm select2bs4" id="kelname" name="kelname" style="width: 90%;" required <?php echo $disabled;?>><option value="<?php echo $row["Land_Kel"];?>" selected="selected"><?php echo $row["Land_Kel"];?></option></select>&nbsp;
							<small id="kelname_help" class="form-text text-bold text-danger"></small>
							</div>
							</td>		
							<td class="text-right pl-2 form-control-sm">Jalan</td>
							<td><input name="jalan" id="jalan" class="form-control form-control-sm" <?php echo $readonly;?> value="<?php echo $row["Land_Street"];?>" style="width: 90%;" placeholder="Jalan"></td>
							<td class="text-right pl-2 form-control-sm">Ref Doc</td>
							<!-- <td><input id="refdoc" value="<?php echo $row["Land_Folder_Ref"];?>" name="refdoc" <?php echo $readonly;?> type="text" class="form-control form-control-sm" placeholder="Ref Doc"></td> -->
								<td>
									<button type="button" class="btn btn-outline-secondary btn-sm viewrefdoc" data-id="<?=$get_land_folder;?>_<?=$get_land_ec_owner;?>_<?=$get_land_pc_owner;?>_<?=$get_land_cc_owner;?>_<?=$get_land_class_cc_owner;?>" id="refdocbtn" title="View Ref Doc"><i class="fa fa-eye"></i></button>
								</td>
						</tr>
						<!--<tr class="tr-sm">
							<td colspan=8>&nbsp;</td>
						</tr>-->
						<tr>
							<td class="text-right pl-2 form-control-sm">SLI</td>
							<td>
							<div class="form-inline">
							<input id="sli" name="sli" type="text" style="width:90%" class="form-control form-control-sm" <?php echo $readonly;?> value="<?php echo $row["Land_SLI"];?>" placeholder="SLI" required>&nbsp;
							<small id="sli_help" class="form-text text-bold text-danger"></small>
							</div>
							</td>
							<td class="text-right pl-2 form-control-sm">Blok</td>
							<td colspan="1"><input id="block" value="<?php echo $row["Land_Block"];?>" name="block" <?php echo $readonly;?> type="text" class="form-control form-control-sm" style="width: 90%;" placeholder="Blok"></td>
							<td class="text-right pl-2 form-control-sm">Kampung</td>
							<td><input id="kampung" value="<?php echo $row["Land_Kampung"];?>" name="kampung" <?php echo $readonly;?> type="text" class="form-control form-control-sm" style="width: 90%;" placeholder="Kampung"></td>
						</tr>
						<tr>
							<td class="text-right pl-2 form-control-sm">Remarks</td>
							<td colspan=7><input  id="remarks" name="remarks" value="<?php echo $row["Land_Cancel_Remarks"];?>" <?php echo $readonly;?> type="text" class="form-control form-control-sm" style="width: 95%;" placeholder="Remarks"></td>
						</tr>
					</table>					
					</form>
					<br>
					<?php
					if($action=="edit"){
					?>				
					<div class="row">
						<div class="col-md-12 d-flex justify-content-center">							
							<button type="button" class="btn btn-success" id="savetanahheaderedit" title="Save">Save</button>&nbsp;&nbsp;
							<button type="reset" class="btn btn-warning" title="Cancel">Cancel</button>
						</div>
					</div>					
					<?php
					}
					?>	
				  </div>
				  <!-- /.card-body -->
				  <div class="card-header">
					<h3 class="card-title">Data Pendukung</h3>
				  </div>
				  <div class="card-body">
					<div class="form-group row d-flex justify-content-start w-100">
						<label for="searchDocGroup" class="col-sm-2 col-form-label text-right">Jenis :</label>
						<div class="input-group col-sm-4">
						<select class="form-control" name="searchDocGroup" id="searchDocGroup">
							<option value="">All</option>
							<?php
							$resdocgroup=get_Doc_Type();
							while($rowdocgroup = $resdocgroup->fetch( PDO::FETCH_ASSOC )) {
							?>
							<option value="<?php echo $rowdocgroup['DP_Group_Desc'];?>"><?php echo $rowdocgroup['DP_Group_Desc'];?></option>
							<?php
							}
							?>
						</select>
						</div>
					</div>
					<div class="form-group row d-flex justify-content-start w-100">
						<label for="searchDocDetail" class="col-sm-2 col-form-label text-right">Detail :</label>
						<div class="input-group col-sm-4">
						<select class="form-control" name="searchDocDetail" id="searchDocDetail">
							<option value="">All</option>
							<?php
							$resdocdet=get_Doc_Type_Detail();
							while($rowdocdet = $resdocdet->fetch( PDO::FETCH_ASSOC )) {
							?>
							<!--<option value="<?php echo $rowdocdet['DP_Group_Code']."-".$rowdocdet['DP_Detail_Code'];?>"><?php echo $rowdocdet['DP_Name'];?></option>-->
							<option value="<?php echo $rowdocdet['DP_Name'];?>"><?php echo $rowdocdet['DP_Name'];?></option>
							<?php
							}
							?>
						</select>
						</div>
					</div>
					<!--<div class="form-group row d-flex justify-content-start w-100">
						<label class="col-sm-2"></label>
						<div class="col-sm-4">
						<button type="submit" class="btn btn-info" id="filtertanah">Filter</button>
						</div>
					</div>-->
				    <?php
						if($act=="Edit"){
					?>
					<button type="button" class="btn btn-success" id="adddptanah" data-toggle="modal" data-id="<?php echo $id;?>" data-target="#detaildpmodaladd" data-backdrop="static" data-keyboard="false">Add New</button>
					<?php
						}
					?>
					<div class="table-responsive" style="width: 100%;overflow-x: scroll;white-space: nowrap;background-color:#FFF;"><br>
					<table id="docsupportlisttable" style="width: 100%;" class="display table table-sm table-bordered table-striped table-hover">
					  <thead>
					  <tr class="text-center align-middle">
						<th>Group Code</th>
						<th>Jenis</th>
						<th>Detail Code</th>
						<th>Detail Seqn</th>
						<th>Detail</th>
						<th>No Doc</th>
						<th>Keterangan</th>
						<!--<th>Nama</th>-->
						<th>Tgl Terbit</th>
						<th>Tgl Masa Berlaku</th>
						<th>Luas</th>
						<th>Original Doc</th>
						<th>File</th>
						<?php
						if($act=="Edit"){
						?>
						<th>&nbsp;</th>
						<?php
						}
						?>
					  </tr>
					  </thead>
					  <tbody>
					  <?php
							/* $sql="select 'Permit-Blue Print' as doctype, b.Doc_Group_Name, a.Col_Value_Varchar, a.Detail_Desc, a.Col_Desc, ";
							$sql.=" d.Tmp_Doc_Auth,c.File_Path,c.Attach_File_Name";
							$sql.=" from Trx_Land_Detail a, ST_Group_DP_Header b,ST_Group_DP_Header c,Trx_Land_Attach d,Template_Upload_Detail e";
							$sql.=" where a.DP_Group_Code=b.DP_Group_Code and b.DP_Group_Code=c.DP_Group_Code and a.DP_Detail_Code=c.DP_Detail_Code";
							$sql.=" and a.Land_Folder=d.Land_Folder and a.Land_Folder=e.Tmp_Folder and a.Doc_Type='TNH' and a.Land_Folder='$id'"; */
							$usercc = $_SESSION['usercc'] ?? '';
							$ec = substr($usercc, 0, 4);
							$pc = substr($usercc, 0, 7);
							$userclasscc = $_SESSION['usercc_class'] ?? '';
							$sql="SELECT Doc_Type,Land_Folder,DP_Group_Code,DP_Detail_Code,DP_Attach,Flow_Type, ";
							$sql.="Col_Name1,Land_Detail_Seqn,Jenis,Detail,Document_Number,Keterangan, ";
							$sql.="convert(varchar,Tanggal_Terbit,105) as Tanggal_Terbit,convert(varchar,Tanggal_Expired,105) as Tanggal_Expired, ";
							$sql.="Luasan,Land_Doc_Auth,File_Path,Attach_Desc,Attach_File_Name,File_Ext,Full_File_Path,Sts_Record ";
							$sql.="FROM [dbo].[DA_Fn_View_Detail] ('TNH','$id', '$ec', '$pc', '$usercc', '$userclasscc') where Sts_Record='A'";
							$resdet=runSQL_srv_amecs($sql);
							while($rowdet =  $resdet->fetch( PDO::FETCH_ASSOC )) {
								if($rowdet["Land_Doc_Auth"]=='OR'){
									$doc_orig='Y';
								}
								else{
									$doc_orig='N';
								}
								
								if(($rowdet["Tanggal_Expired"]=='01-01-1900')||($rowdet["Tanggal_Expired"]=='01-01-1970')||($rowdet["Tanggal_Expired"]===NULL)){
									$Tanggal_Expired='';
								}
								else{
									$Tanggal_Expired=$rowdet["Tanggal_Expired"];
									$Tanggal_Expired = date('d M Y', strtotime($Tanggal_Expired));
								}

								if(($rowdet["Tanggal_Terbit"]=='01-01-1900')||($rowdet["Tanggal_Terbit"]=='01-01-1970')||($rowdet["Tanggal_Terbit"]===NULL)){
									$Tanggal_Terbit='';
								}
								else{
									$Tanggal_Terbit=$rowdet["Tanggal_Terbit"];
									$Tanggal_Terbit = date('d M Y', strtotime($Tanggal_Terbit));
								}
								// MODIFY
								$Attach_File_Name = $rowdet["Attach_File_Name"];
								$Attach_File_Name = str_replace("/", "-",$Attach_File_Name);
								// MODIFY

								// OLD
								// $filepath=$rowdet["File_Path"].'\\'.$rowdet["Attach_File_Name"].".".$rowdet["File_Ext"];
								// $filename=$rowdet["Attach_File_Name"].".".$rowdet["File_Ext"];
								// OLD
								$filepath=$rowdet["File_Path"].'\\'.$Attach_File_Name.".".$rowdet["File_Ext"];
								$filename=$Attach_File_Name.".".$rowdet["File_Ext"];
								$fileid="TNH;$id;".$rowdet['DP_Group_Code'].";".$rowdet['DP_Detail_Code'].";".$rowdet['Land_Detail_Seqn'].";1";
								//$luasan=number_format((float)$rowdet["Luasan"],2,",",".");
								$luasan=str_replace(',00', '', number_format((float)$rowdet["Luasan"], 2, ',', '.'));
					  ?>
					  <tr>
						<td><?php echo $rowdet["DP_Group_Code"];?></td>
						<td class="text-left"><?php echo $rowdet["Jenis"];?></td>
						<td><?php echo $rowdet["DP_Detail_Code"];?></td>
						<td><?php echo $rowdet["Land_Detail_Seqn"];?></td>
						<td class="text-left"><?php echo $rowdet["Detail"];?></td>
						<td class="text-left"><?php echo $rowdet["Document_Number"];?></td>
						<td class="text-left"><?php echo $rowdet["Keterangan"];?></td>
						<!--<td><?php echo "Nama";?></td>-->
						<td><?php echo $Tanggal_Terbit;?></td>
						<td><?php echo $Tanggal_Expired;?></td>
						<td class="text-right"><?php echo $luasan;?></td>
						<td><?php echo $doc_orig;?></td>
						<?php //if($rowdet["File_Path"]==''){?>
						<!--<td><a href="">...</a></td>
						<?//}else{?>
						<!--<td><a href=""><?php //echo $rowdet["File_Path"].$rowdet["Attach_File_Name"].".".$rowdet["File_Ext"];?></a></td>-->
						<?//}?>
						<!--<td><button type="button" class="btn btn-default btn-sm viewdoclist" title="" data-id="<?php echo $id.';'.$rowdet["DP_Group_Code"].';'.$rowdet["DP_Detail_Code"];?>">...</button></td>-->
						<td class="text-center">
						<div class="btn-group">
						<!--<button type="button" class="btn btn-default viewtanahfile" title="" data-id="<?php echo $rowdet["File_Path"].'/'.$rowdet["Attach_File_Name"].".".$rowdet["File_Ext"];?>" data-target="#docview" data-toggle="modal"><i class="far fa-eye nav-icon"></i></button>-->
						<button type="button" class="btn btn-default viewtanahfile" title="" data-id="<?php echo $fileid;?>" data-target="#docview" data-toggle="modal"><i class="far fa-eye nav-icon"></i></button>
						</div>
						</td>
						<?php
						if($act=="Edit"){
						?>
						<td class="text-center">
						<div class="btn-group">
						<button type="button" class="btn btn-default editdptanah" data-id="<?php echo $id.';'.$rowdet["DP_Group_Code"].';'.$rowdet["DP_Detail_Code"].';'.$rowdet["Land_Detail_Seqn"].';'.$act;?>" data-toggle="modal" data-target="#detaildpmodaledit" title="Edit"><i class="fas fa-edit"></i></button>
						<button type="button" class="btn btn-default deldptanah" data-id="<?php echo $id.';'.$rowdet["DP_Group_Code"].';'.$rowdet["DP_Detail_Code"].';'.$rowdet["Land_Detail_Seqn"]?>" title="Delete"><i class="fas fa-trash-alt"></i></button>
						</div>
						</td>
						<?php
						}
						?>
					  </tr>
					  <?php
							}
					  ?>
					  </tbody>					 
					</table>
					</div>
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
	
	<div class="modal fade" id="docpendukunglist">
        <div class="modal-dialog modal-md">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Document List</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" id="modalbodydoclist">
				
            </div>
            <div class="modal-footer justify-content-end">
              <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
	
	<div class="modal fade" id="detaildpmodaladd">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(90deg, rgba(230, 211, 242, 1) 0%, rgba(171, 216, 255, 1) 50%, rgba(244, 244, 244, 1) 100%);">
              <h4 class="modal-title">Add Detail Data Pendukung</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" id="detaildpmodalbody">
				<form name="formdatadptanahadd" id="formdatadptanahadd">
				<input type="hidden" id="idtanah" name="idtanah" value="<?php echo $id;?>">
				<div class="col-lg-12" id="detaildpadddiv">
					<!-- <div class="row">
						<div class="col-sm-6 form-group d-flex justify-content-start w-100">
							<label for="addDocType" class="col-sm-4 col-form-label-sm text-right">Jenis :</label>
							<div class="input-group col-sm-8">
								<select class="form-control form-control-sm" name="addDocType" id="addDocType">
								<?php
								$resdocgroup=get_Doc_Type();
								while($rowdocgroup = $resdocgroup->fetch( PDO::FETCH_ASSOC )) {
								?>
								<option value="<?php echo $rowdocgroup['DP_Group_Code'];?>"><?php echo $rowdocgroup['DP_Group_Desc'];?></option>
								<?php
								}
								?>
								</select>
							</div>
						</div>
						<div class="col-sm-6 form-group d-flex justify-content-start w-100">
							<label for="Tmp_Col_Varchar1" class="col-sm-5 col-form-label-sm text-right">No :</label>
							<div class="input-group col-sm-7">
								<input id="Tmp_Col_Varchar1" name="Tmp_Col_Varchar1" type="text" class="form-control form-control-sm" placeholder="No">
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-sm-6 form-group d-flex justify-content-start w-100">
							<label for="addDocDetail" class="col-sm-4 col-form-label-sm text-right">Detail :</label>
							<div class="input-group col-sm-8">
								<select class="form-control form-control-sm" name="addDocDetail" id="addDocDetail">
								<?php
								$resdocdet=get_Doc_Type_Detail();
								while($rowdocdet = $resdocdet->fetch( PDO::FETCH_ASSOC )) {
								?>								
								<option value="<?php echo $rowdocdet['DP_Detail_Code'];?>"><?php echo $rowdocdet['DP_Name'];?></option>
								<?php
								}
								?>
								</select>
							</div>
						</div>
						<div class="col-sm-6 form-group d-flex justify-content-start w-100">
							<label for="Tmp_Col_Varchar2" class="col-sm-5 col-form-label-sm text-right">Nama :</label>
							<div class="input-group col-sm-7">
								<input id="Tmp_Col_Varchar2" name="Tmp_Col_Varchar2" type="text" class="form-control form-control-sm" placeholder="Nama">
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-sm-6 form-group d-flex justify-content-start w-100">
							<label for="searchIDFolder" class="col-sm-4 col-form-label-sm text-right">Original :</label>
							<div class="input-group col-sm-8">
								<select class="form-control form-control-sm" name="searchDocDetail" id="searchDocDetail">
								<option value="">Y</option>
								</select>
							</div>
						</div>
						<div class="col-sm-6 form-group d-flex justify-content-start w-100">
							<label for="Tmp_Col_Datetime1" class="col-sm-5 col-form-label-sm text-right">Tgl Terbit :</label>
							<div class="input-group col-sm-7">
								<input id="Tmp_Col_Datetime1" name="Tmp_Col_Datetime1" type="text" class="form-control form-control-sm" placeholder="Tgl Terbit">
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-sm-6 form-group d-flex justify-content-start w-100">
							<label for="searchIDFolder" class="col-sm-4 col-form-label-sm text-right">Status Doc :</label>
							<div class="input-group col-sm-8">
								<select class="form-control form-control-sm" name="searchDocDetail" id="searchDocDetail">
								<option value="">Available</option>
								</select>
							</div>
						</div>
						<div class="col-sm-6 form-group d-flex justify-content-start w-100">
							<label for="Tmp_Col_Datetime2" class="col-sm-5 col-form-label-sm text-right">Tgl Masa Berlaku :</label>
							<div class="input-group col-sm-7">
								<input id="Tmp_Col_Datetime2" name="Tmp_Col_Datetime2" type="text" class="form-control form-control-sm" placeholder="Tgl Masa Berlaku">
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-sm-6 form-group d-flex justify-content-start w-100">
							<label for="searchIDFolder" class="col-sm-4 col-form-label-sm text-right">Remarks :</label>
							<div class="input-group col-sm-8">
								<textarea id="1" name="1" rows="3" class="form-control form-control-sm" placeholder="Remarks"></textarea>
							</div>
						</div>
						<div class="col-sm-6 form-group d-flex justify-content-start w-100">
							<label for="Tmp_Col_Numeric1" class="col-sm-5 col-form-label-sm text-right">Luas :</label>
							<div class="input-group col-sm-12">
								<div class="row">
								<div class="input-group col-sm-12 w-100">
								<input id="Tmp_Col_Numeric1" name="Tmp_Col_Numeric1" type="text" class="col-sm-6 form-control form-control-sm" placeholder="Luas">&nbsp;m2
								</div><input type="file" class="form-control-sm" name="detaildpfileupl" id="detaildpfileupl">
								</div>
							</div>
							
						</div>
					</div> -->
				</div>
				</form>
            </div>
            <div class="modal-footer justify-content-end">
              <button type="button" class="btn btn-success" id="saveadddptanah">Save</button>
			  <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
	
	
	<div class="modal fade" id="detaildpmodaledit">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(90deg, rgba(230, 211, 242, 1) 0%, rgba(171, 216, 255, 1) 50%, rgba(244, 244, 244, 1) 100%);">
              <h4 class="modal-title">Edit Detail Data Pendukung</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" id="detaildpmodalbody">				
				<form name="formdatadptanahedit" id="formdatadptanahedit">
				<div class="col-lg-12" id="detaildpeditdiv">
				</div>
				</form>
            </div>
            <div class="modal-footer justify-content-end">
              <button type="button" class="btn btn-success" id="saveeditdptanah">Save</button>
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
            <div class="modal-body" id="modalbodytanahdoc">			
            </div>
            <div class="modal-footer justify-content-end">
              <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
	
	<div class="modal fade" id="refdocview">
		<div class="modal-dialog modal-lg">
		  <div class="modal-content">
			<div class="modal-header">
			  <h4 class="modal-title">Reference Document</h4>
			  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true">&times;</span>
			  </button>
			</div>
			<div class="modal-body" id="modalbodyrefdoc">
				<!-- DOKUMEN SEBELUM -->
				<div class="table-responsive" style="width: 100%;overflow-x: scroll;white-space: nowrap;background-color:#FFF;"><br>
					<table id="refdocview_before_tbl" style="width: 100%;" class="display table table-sm table-bordered table-striped table-hover">
					  <thead>
					  <tr>
						<th colspan="2" class="text-center align-middle" >Dokumen Sebelum</th>
					  </tr>
					  <tr class="text-center align-middle">
						<th>No Folder</th>
						<th>No Dokumen</th>
					  </tr>
					  </thead>
					  <tbody id="#" class="text-center align-middle">
						<?php 
							include 'conn.php';
							$no=1;
							$usercc = $_SESSION['usercc'] ?? '';
							$ec_owner = substr($usercc, 0, 4);
							$pc_owner = substr($usercc, 0, 7);
							$class_cc = $_SESSION['usercc_class'] ?? '';
							$stmt_get_refdoc = "SELECT Land_Folder, Land_Doc_No_DKM
												FROM   [dbo].[DA_Fn_Pecah_Gabung]
												('TNH', '$ec_owner', '$pc_owner', '$usercc', '$class_cc',  '$id', 'B')";
							$query_get_refdoc = sqlsrv_query($conn, $stmt_get_refdoc);
							WHILE($result_get_refdoc = sqlsrv_fetch_array($query_get_refdoc)) {
								$Land_Folder = $result_get_refdoc['Land_Folder'];
								$Land_Doc_No_DKM = $result_get_refdoc['Land_Doc_No_DKM'];
						?>
						<tr>
							<td><?=$Land_Folder?></td>
							<td><?=$Land_Doc_No_DKM?></td>
						</tr>
						<?php } ?>
					  </tbody>
					</table>
				</div>
				<!-- DOKUMEN SEBELUM -->
				<!-- DOKUMEN SELANJUTNYA -->
				<div class="table-responsive" style="width: 100%;overflow-x: scroll;white-space: nowrap;background-color:#FFF;"><br>
					<table id="refdocview_after_tbl" style="width: 100%;" class="display table table-sm table-bordered table-striped table-hover">
					  <thead>
					  <tr>
						<th colspan="2" class="text-center align-middle" >Dokumen Selanjutnya</th>
					  </tr>
					  <tr class="text-center align-middle">
						<th>No Folder</th>
						<th>No Dokumen</th>
					  </tr>
					  </thead>
					  <tbody id="#" class="text-center align-middle">
						<?php 
							include 'conn.php';
							$no=1;
							$usercc = $_SESSION['usercc'] ?? '';
							$ec_owner = substr($usercc, 0, 4);
							$pc_owner = substr($usercc, 0, 7);
							$class_cc = $_SESSION['usercc_class'] ?? '';
							$stmt_get_refdoc = "SELECT Land_Folder, Land_Doc_No_DKM
												FROM   [dbo].[DA_Fn_Pecah_Gabung]
												('TNH', '$ec_owner', '$pc_owner', '$usercc', '$class_cc',  '$id', 'A')";
							$query_get_refdoc = sqlsrv_query($conn, $stmt_get_refdoc);
							WHILE($result_get_refdoc = sqlsrv_fetch_array($query_get_refdoc)) {
								$Land_Folder = $result_get_refdoc['Land_Folder'];
								$Land_Doc_No_DKM = $result_get_refdoc['Land_Doc_No_DKM'];
							
						?>
						<tr>
							<td><?=$Land_Folder?></td>
							<td><?=$Land_Doc_No_DKM?></td>
						</tr>
						<?php } ?>
					  </tbody>
					</table>	
				</div>
				<!-- DOKUMEN SELANJUTNYA -->
			</div>
			<div class="modal-footer justify-content-end">
			  <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
			</div>
		  </div>
		  <!-- /.modal-content -->
		</div>
		<!-- /.modal-dialog -->

	</div>