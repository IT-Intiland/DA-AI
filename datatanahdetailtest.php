<!-- Content Header (Page header) -->
    <?
		switch($action){
			case "view" : $act="View";$readonly="readonly";break;
			case "edit" : $act="Edit";$readonly="";
	?>
			<script>
			viewflag='edit';
			</script>
	<?			
			break;
			default : break;
		}
	?>
	<div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Data Tanah Detail <? echo $act;?></h1>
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
					<h3 class="card-title">ID Folder : <? echo $id;?></h3>
				  </div>
				  <!-- /.card-header -->
				  <div class="card-body">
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
                            <input name="TDP_Code" class="form-control form-control-sm" readonly="" value="<? echo $id;?>">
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
					<?
						$sql="select * from Trx_Land_Header where Doc_Type='TNH' and Land_Folder='$id'";
						$res=runSQL_srv_amecs($sql);
						$row =  $res->fetch( PDO::FETCH_ASSOC );
						$ecname=get_EC_Name($row["Land_EC_Owner"]);
						$pcname=get_PC_Name($row["Land_PC_Owner"]);
						/* $Land_Issue_Date=strtotime($row["Land_Issue_Date"]);
						$Land_Issue_Date=date('d-m-Y',$Land_Issue_Date);
						$Land_Expired_Date=strtotime($row["Land_Expired_Date"]);
						$Land_Expired_Date=date('d-m-Y',$Land_Expired_Date); */
						if($row["Sts_Record"]=='A'){
							$stsfolder='Active';
						}
						else{
							$stsfolder='Inactive';
						}
					?>
					<form class="form-inline">
					<table class="w-100 form-control-sm table-sm">
						<tr>
							<td class="text-right pl-2 form-control-sm">ID</td>
							<td><input name="TDP_Code" class="form-control form-control-sm" <? echo $readonly;?> value="<? echo $id;?>"></td>
							<td class="text-right pl-2 form-control-sm">Provinsi</td>
							<td><select class="form-control select2bs4" id="province" style="width: 99%;"></select><input id="provincetext" value="<? echo $row["Land_Province"];?>" name="provincetext" <? echo $readonly;?> type="text" class="form-control form-control-sm" placeholder="Provinsi"></td>
							<td class="text-right pl-2 form-control-sm">No. DIN</td>
							<td><input id="assno" value="<? echo $row["Land_DIN"];?>" name="AssesNo" <? echo $readonly;?> type="text" class="form-control form-control-sm" placeholder="Provinsi No"></td>
							<td class="text-right pl-2 form-control-sm">Tanggal Terbit</td>
							<td><input id="assno" value="<? echo $row["Land_Issue_Date"]?date("d-m-Y", strtotime($row["Land_Issue_Date"])):"";?>" name="AssesNo" <? echo $readonly;?> type="text" class="form-control form-control-sm" placeholder="Tanggal Terbit"></td>
						</tr>
						<!--<tr class="tr-sm">
							<td colspan=8>&nbsp;</td>
						</tr>-->
						<tr>
							<td class="text-right pl-2 form-control-sm">PT</td>
							<td><input name="TDP_Code" class="form-control form-control-sm" <? echo $readonly;?> value="<? echo $ecname;?>"></td>
							<td class="text-right pl-2 form-control-sm">Kota/Kab</td>
							<td>
							<select class="form-control select2bs4" id="citykab" style="width: 99%;">
							<option>Kota</option>
							<option>Kabupaten</option>
							</select>
							<input id="citykabtext" value="<? echo $row["Land_City_Kab"];?>" name="citykabtext" <? echo $readonly;?> type="text" class="form-control form-control-sm">
							</td>
							<td class="text-right pl-2 form-control-sm">Luas Area</td>
							<td><input id="assno" value="<? echo $row["Land_Area"];?>" name="AssesNo" <? echo $readonly;?> type="text" class="form-control form-control-sm w-75" placeholder="Provinsi No">m2</td>
							<td class="text-right pl-2 form-control-sm">Tanggal Berakhir</td>
							<td><input id="assno" value="<? echo $row["Land_Expired_Date"]?date("d-m-Y", strtotime($row["Land_Expired_Date"])):"";?>" name="AssesNo" <? echo $readonly;?> type="text" class="form-control form-control-sm" placeholder="Tanggal Terbit"></td>
						</tr>
						<!--<tr class="tr-sm">
							<td colspan=8>&nbsp;</td>
						</tr>-->
						<tr>
							<td class="text-right pl-2 form-control-sm">Proyek</td>
							<td><input name="TDP_Code" class="form-control form-control-sm" <? echo $readonly;?> value="<? echo $pcname;?>"></td>
							<td class="text-right pl-2 form-control-sm">Nama Kota/Kab</td>
							<td><select class="form-control select2bs4" id="citykabname" style="width: 99%;"></select><input id="citykabnametext" value="<? echo $row["Land_City_Kab_Name"];?>" name="citykabnametext" <? echo $readonly;?> type="text" class="form-control form-control-sm"></td>
							<td class="text-right pl-2 form-control-sm">Lokasi Dokumen</td>
							<td><input id="assno" value="<? echo $row["Land_Loc_Doc"];?>" name="AssesNo" <? echo $readonly;?> type="text" class="form-control form-control-sm" placeholder="Provinsi No"></td>
							<td class="text-right pl-2 form-control-sm">Ref Doc</td>
							<td><input id="assno" value="<? echo $row["Land_Folder_Ref"];?>" name="AssesNo" <? echo $readonly;?> type="text" class="form-control form-control-sm" placeholder="Tanggal Terbit"></td>
						</tr>
						<!--<tr class="tr-sm">
							<td colspan=8>&nbsp;</td>
						</tr>-->
						<tr>
							<td class="text-right pl-2 form-control-sm">No Peta Bidang</td>
							<td><input name="TDP_Code" class="form-control form-control-sm" <? echo $readonly;?> value="<? echo $row["Land_Field_Map_No"];?>"></td>
							<td class="text-right pl-2 form-control-sm">Kecamatan</td>
							<td><select class="form-control select2bs4" id="kecname" style="width: 99%;"><input id="kecnametext" value="<? echo $row["Land_Kec"];?>" name="kecnametext" <? echo $readonly;?> type="text" class="form-control form-control-sm"></td>
							<td class="text-right pl-2 form-control-sm">Jalan</td>
							<td><input name="TDP_Code" class="form-control form-control-sm" <? echo $readonly;?> value="<? echo $row["Land_Street"];?>"></td>
							<td class="text-right pl-2 form-control-sm">Status Folder</td>
							<td><input id="assno" value="<? echo $stsfolder;?>" name="AssesNo" <? echo $readonly;?> type="text" class="form-control form-control-sm w-50" placeholder="Status">&nbsp;<a href="" data-toggle="modal" class="font-weight-bold" data-target="#docfolderhistory">History</a></td>
						</tr>
						<!--<tr class="tr-sm">
							<td colspan=7>&nbsp;</td>
							<td class="text-right form-control-sm"><a href="" data-toggle="modal" data-target="#docfolderhistory">History</a></td>
						</tr>-->
						<tr>
							<td class="text-right pl-2 form-control-sm">Kelurahan</td>
							<td><select class="form-control select2bs4" id="kelname" style="width: 99%;"><input id="kelnametext" value="<? echo $row["Land_Kel"];?>" name="kelnametext" <? echo $readonly;?> type="text" class="form-control form-control-sm" placeholder="Desa No"></td>
							<td class="text-right pl-2 form-control-sm">RT/RW</td>
							<td><input id="assno" value="<? echo $row["Land_RT"].'/'.$row["Land_RW"];?>" name="AssesNo" <? echo $readonly;?> type="text" class="form-control form-control-sm" placeholder="Tanggal Terbit"></td>
							<td class="text-right pl-2 form-control-sm">Kampung</td>
							<td><input id="assno" value="<? echo $row["Land_Kampung"];?>" name="AssesNo" <? echo $readonly;?> type="text" class="form-control form-control-sm" placeholder="Desa No"></td>
							<td class="text-right pl-2 form-control-sm">&nbsp;</td>
							<td>&nbsp;</td>
						</tr>
						<!--<tr class="tr-sm">
							<td colspan=8>&nbsp;</td>
						</tr>-->
						<tr>
							<td class="text-right pl-2 form-control-sm">SLI</td>
							<td><input name="TDP_Code" class="form-control form-control-sm" <? echo $readonly;?> value="<? echo $row["Land_SLI"];?>"></td>
							<td class="text-right pl-2 form-control-sm">Remark</td>
							<td colspan=5><input id="assno" value="<? echo $row["Land_Cancel_Remarks"];?>" name="AssesNo" <? echo $readonly;?> type="text" class="form-control form-control-sm" style="width: 95%;" placeholder="Desa No"></td>
						</tr>
					</table>
					</form>
				  </div>
				  <!-- /.card-body -->
				  <div class="card-header">
					<h3 class="card-title">Data Pendukung</h3>
				  </div>
				  <div class="card-body">
					<div class="form-group row d-flex justify-content-start w-100">
						<label for="searchIDFolder" class="col-sm-2 col-form-label text-right">Jenis :</label>
						<div class="input-group col-sm-4">
						<select class="form-control" name="searchDocGroup" id="searchDocGroup">
							<option value="all">All</option>
							<?
							$resdocgroup=get_Doc_Type();
							while($rowdocgroup = $resdocgroup->fetch( PDO::FETCH_ASSOC )) {
							?>
							<option value="<? echo $rowdocgroup['DP_Group_Code'];?>"><? echo $rowdocgroup['DP_Group_Desc'];?></option>
							<?
							}
							?>
						</select>
						</div>
					</div>
					<div class="form-group row d-flex justify-content-start w-100">
						<label for="searchIDFolder" class="col-sm-2 col-form-label text-right">Detail :</label>
						<div class="input-group col-sm-4">
						<select class="form-control" name="searchDocDetail" id="searchDocDetail">
							<option value="all">All</option>
							<?
							$resdocdet=get_Doc_Type_Detail();
							while($rowdocdet = $resdocdet->fetch( PDO::FETCH_ASSOC )) {
							?>
							<option value="<? echo $rowdocdet['DP_Group_Code']."-".$rowdocdet['DP_Detail_Code'];?>"><? echo $rowdocdet['DP_Name'];?></option>
							<?
							}
							?>
						</select>
						</div>
					</div>
					<div class="form-group row d-flex justify-content-start w-100">
						<label class="col-sm-2"></label>
						<div class="col-sm-4">
						<button type="submit" class="btn btn-info" id="filtertanah">Filter</button>
						</div>
					</div>
				    
					<div class="table-responsive" style="width: 100%;overflow-x: scroll;white-space: nowrap;background-color:#FFF;"><br>
					<table id="doclisttable" style="width: 100%;" class="display table table-sm table-bordered table-striped table-hover">
					  <thead>
					  <tr class="text-center align-middle">
						<th>Jenis</th>
						<th>Detail</th>
						<th>No Doc</th>
						<th>Keterangan</th>
						<!--<th>Nama</th>-->
						<th>Tgl Terbit</th>
						<th>Tgl Masa Berlaku</th>
						<th>Luas</th>
						<th>Original Doc</th>
						<th>File</th>
					  </tr>
					  </thead>
					  <tbody>
					  <?
							/* $sql="select 'Permit-Blue Print' as doctype, b.Doc_Group_Name, a.Col_Value_Varchar, a.Detail_Desc, a.Col_Desc, ";
							$sql.=" d.Tmp_Doc_Auth,c.File_Path,c.Attach_File_Name";
							$sql.=" from Trx_Land_Detail a, ST_Group_DP_Header b,ST_Group_DP_Header c,Trx_Land_Attach d,Template_Upload_Detail e";
							$sql.=" where a.DP_Group_Code=b.DP_Group_Code and b.DP_Group_Code=c.DP_Group_Code and a.DP_Detail_Code=c.DP_Detail_Code";
							$sql.=" and a.Land_Folder=d.Land_Folder and a.Land_Folder=e.Tmp_Folder and a.Doc_Type='TNH' and a.Land_Folder='$id'";
							$sql="SELECT * FROM [dbo].[DA_Fn_View_Detail] ('TNH','$id')"; */
							$sqldel="delete from TEMPDOCDETAIL";
							runSQL_srv_local($sqldel);
							$sqlinsert="insert into TEMPDOCDETAIL select Land_Folder,DP_Group_Code,DP_Detail_Code,Attach_Seqn,null,null,null,null,null,'OR',concat(File_Path,'/',Attach_File_Name,'.',File_Ext) ";
							$sqlinsert.="from Trx_Land_Attach where Doc_Type='TNH' and Land_Folder='$id'";
							runSQL_srv_local($sqlinsert);
							//no Doc
							//doc name
							//issued date
							//expired date
							//luas
							$sql="select a.*,b.DP_Group_Desc,c.DP_Name from TEMPDOCDETAIL a,ST_Group_DP_Header b,ST_Group_DP_Detail c ";
							$sql.="where a.DP_Group_Code=b.DP_Group_Code and b.DP_Group_Code=c.DP_Group_Code and a.DP_Detail_Code=c.DP_Detail_Code";
							//$sql="select * from TEMPDOCDETAIL";
							$resdet=runSQL_srv_local($sql);
							while($rowdet =  $resdet->fetch( PDO::FETCH_ASSOC )) {
								if($rowdet["Land_Doc_Auth"]=='OR'){
									$doc_orig='Y';
								}
								else{
									$doc_orig='N';
								}
					  ?>
					  <tr>
						<td><? echo str_replace('_',' ',$rowdet["DP_Group_Desc"]);?></td>
						<td><? echo $rowdet["DP_Name"];?></td>
						<td><? echo $rowdet["Doc_No"];?></td>
						<td><? echo $rowdet["Doc_Desc"];?></td>
						<!--<td><? echo "Nama";?></td>-->
						<td><? echo $rowdet["Issued_Date"]?date("d-m-Y", strtotime($rowdet["Issued_Date"])):"";?></td>
						<td><? echo $rowdet["Expired_Date"]?date("d-m-Y", strtotime($rowdet["Expired_Date"])):"";?></td>
						<td><? echo $rowdet["Area_Wide"];?></td>
						<td><? echo $rowdet["Land_Doc_Auth"];?></td>
						<? //if($rowdet["File_Path"]==''){?>
						<!--<td><a href="">...</a></td>-->
						<?//}else{?>
						<td><a class="btn btn-default btn-sm" href="<? echo $rowdet["File_Path"];?>" target="_blank">...</a></td>
						<?//}?>
						<!--<td><button type="button" class="btn btn-default btn-sm viewdoclist" title="" data-id="<? echo $id.';'.$rowdet["DP_Group_Code"].';'.$rowdet["DP_Detail_Code"];?>">...</button></td>-->
						<!--<td><a href="">...</a></td>-->
					  </tr>
					  <?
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
			test
            </div>
            <div class="modal-footer justify-content-end">
              <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
	