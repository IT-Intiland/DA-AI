<?php
include "assets/func.php";
session_start();
$response = "";
$eventname = "";
global $doc_folder,$dir_sep;
$da_loc = "JKT01";
$user=$_SESSION['userid'];
$userCC=$_SESSION["usercc"];
$userCC_Class=1;
$userPC=substr($userCC, 0, 7);
//$userPC="-";
$userEC=substr($userCC, 0, 4);

/**
 * Moves the files of the ACTIVE attachments (Trx_Land_Attach.Sts_Record='A') of a record into
 * <root>\DA\DELETED_FILE\, mirroring the attach record's own path:
 *   \DA\{CC}\{DocType}\{Folder}\  ->  \DA\DELETED_FILE\{CC}\{DocType}\{Folder}\
 * The destination folder is created when missing. Must be called BEFORE the attach rows are set to 'X'.
 * $extraWhere narrows the attach rows (e.g. a single detail). Returns the number of files NOT moved.
 */
function moveAttachToDeleted($docType,$folder,$extraWhere=""){
	global $app_name;
	$failed=0;
	$cfg=runSQL_srv_amecs("SELECT File_Path FROM [DILD_MASTER].[dbo].[ST_General_Config] WHERE (App_Code = '$app_name')")->fetch(PDO::FETCH_ASSOC);
	$root=rtrim(str_replace('/','\\',(string)$cfg['File_Path']),'\\');
	if($root===''){
		error_log("moveAttachToDeleted: attachment root not found in ST_General_Config for $app_name");
		return 1;
	}
	$res=runSQL_srv_amecs("select File_Path,Attach_File_Name,File_Ext from Trx_Land_Attach where Doc_Type='$docType' and Land_Folder='$folder' and Sts_Record='A' ".$extraWhere);
	while($row=$res->fetch(PDO::FETCH_ASSOC)){
		$rel='\\'.trim(str_replace('/','\\', (string)$row['File_Path']),'\\');
		if(stripos($rel.'\\','\\DA\\')!==0 || stripos($rel.'\\','\\DA\\DELETED_FILE\\')===0){
			error_log("moveAttachToDeleted: unexpected File_Path '".$row['File_Path']."' ($docType $folder)");
			$failed++;
			continue;
		}
		$srcDir=$root.$rel;
		$destDir=$root.'\\DA\\DELETED_FILE\\'.substr($rel,4);
		$ext=($row['File_Ext']!=='' && $row['File_Ext']!==null) ? '.'.$row['File_Ext'] : '';
		$found='';
		foreach(array($row['Attach_File_Name'].$ext, str_replace('/','-', (string)$row['Attach_File_Name']).$ext) as $cand){
			if(is_file($srcDir.'\\'.$cand)){ $found=$cand; break; }
		}
		if($found===''){
			error_log("moveAttachToDeleted: file not found $srcDir\\".$row['Attach_File_Name'].$ext);
			$failed++;
			continue;
		}
		if(!is_dir($destDir) && !@mkdir($destDir,0775,true) && !is_dir($destDir)){
			error_log("moveAttachToDeleted: cannot create folder $destDir");
			$failed++;
			continue;
		}
		$destName=$found;
		$n=0;
		while(file_exists($destDir.'\\'.$destName)){
			$n++;
			$pi=pathinfo($found);
			$destName=$pi['filename'].'_'.$n.(isset($pi['extension']) ? '.'.$pi['extension'] : '');
		}
		$from=$srcDir.'\\'.$found;
		$to=$destDir.'\\'.$destName;
		if(!@rename($from,$to)){
			if(@copy($from,$to)){
				@unlink($from);
			}
			else{
				error_log("moveAttachToDeleted: cannot move $from to $to");
				$failed++;
			}
		}
	}
	return $failed;
}


if(@$_POST['request']){
	$request = explode(";", (string)$_POST['request']);
	$eventname = $request[0];
	$dataid = $request[1];
}
else if(@$_POST['savedata']){
	$eventname = $_POST['savedata'];
	if(isset($_POST['filename'])){
		$filename=$_POST['filename'];
	}
	else{
		$filename="";
	}
}
else if(@$_GET['savedata']){
	$eventname = $_GET['savedata'];
	if(isset($_GET['param'])){
		$param=$_GET['param'];
	}
	else{
		$param="0";
	}
	if(isset($_GET['filename'])){
		$filename=$_GET['filename'];
	}
	else{
		$filename="";
	}
}

else{
	$eventname=@$_GET['endpoint'];
	/* if(isset($_GET['citykab'])){
		$citykab=$_GET['citykab'];
		if(isset($_GET['citykabname'])){
			$citykabname=$_GET['citykabname'];
		}
		else{
			$citykabname="";
		}
	}
	else{
		$citykabname="";
	} */
}

switch($eventname){
	case "adddptanah" :
		$response='<div class="row">';
		if(isset($_GET['idfolder'])){
			$response.='			<input id="idfolder" name="idfolder" type="hidden" value="'.$_GET['idfolder'].'">';
		}
		$response.='	<div class="col-sm-6 form-group d-flex justify-content-start w-100">';
		$response.='		<label for="addDocType" class="col-sm-4 col-form-label-sm text-right">Jenis :</label>';
		$response.='		<div class="input-group col-sm-8">';
		$response.='			<select class="form-control form-control-sm" name="addDocType" id="addDocType">';
		$resdocgroup=get_Doc_Type();
		while($rowdocgroup = $resdocgroup->fetch( PDO::FETCH_ASSOC )) {
			$response.='			<option value="'.$rowdocgroup['DP_Group_Code'].'">'.$rowdocgroup['DP_Group_Desc'].'</option>';
		}
		$response.='			</select>';
		$response.='		</div>';
		$response.='	</div>';
		$response.='	<div class="col-sm-6 form-group d-flex justify-content-start w-100">';
		$response.='		<label for="Tmp_Col_Varchar1" class="col-sm-5 col-form-label-sm text-right">No :</label>';
		$response.='		<div class="input-group col-sm-7">';
		$response.='			<input id="Tmp_Col_Varchar1" name="Tmp_Col_Varchar1" type="text" class="form-control form-control-sm" placeholder="No">';
		$response.= '<small id="Tmp_Col_Varchar1_help" class="form-text text-bold text-danger"></small>';
		$response.='		</div>';
		$response.='	</div>';
		$response.='</div>';
		$response.='<div class="row">';
		$response.='	<div class="col-sm-6 form-group d-flex justify-content-start w-100">';
		$response.='		<label for="addDocDetail" class="col-sm-4 col-form-label-sm text-right">Detail :</label>';
		$response.='		<div class="input-group col-sm-8">';
		$response.='			<select class="form-control form-control-sm" name="addDocDetail" id="addDocDetail">';
		$resdocdet=get_Doc_Type_Detail();
		while($rowdocdet = $resdocdet->fetch( PDO::FETCH_ASSOC )) {								
			$response.='			<option value="'.$rowdocdet['DP_Group_Code'].';'.$rowdocdet['DP_Detail_Code'].'">'.$rowdocdet['DP_Name'].'</option>';
		}
		$response.='			</select>';
		$response.='		</div>';
		$response.='	</div>';
		$response.='	<div class="col-sm-6 form-group d-flex justify-content-start w-100">';
		$response.='		<label for="Tmp_Col_Varchar2" class="col-sm-5 col-form-label-sm text-right">Nama :</label>';
		$response.='		<div class="input-group col-sm-7">';
		$response.='			<input id="Tmp_Col_Varchar2" name="Tmp_Col_Varchar2" type="text" class="form-control form-control-sm" placeholder="Nama">';
		$response.= '<small id="Tmp_Col_Varchar2_help" class="form-text text-bold text-danger"></small>';
		$response.='		</div>';
		$response.='	</div>';
		$response.='</div>';
		$response.='<div class="row">';
		$response.='	<div class="col-sm-6 form-group d-flex justify-content-start w-100">';
		$response.='		<label for="origDoc" class="col-sm-4 col-form-label-sm text-right">Original :</label>';
		$response.='		<div class="input-group col-sm-8">';
		$response.='			<select class="form-control form-control-sm" name="origDoc" id="origDoc">';
		$response.='			<option value="OR">Y</option>';
		$response.='			<option value="CP">N</option>';
		$response.='			</select>';
		$response.='		</div>';
		$response.='	</div>';
		$response.='	<div class="col-sm-6 form-group d-flex justify-content-start w-100">';
		$response.='		<label for="Tmp_Col_Datetime1" class="col-sm-5 col-form-label-sm text-right">Tgl Terbit :</label>';
		$response.='		<div class="input-group col-sm-7">';
		$response.='			<input id="Tmp_Col_Datetime1" name="Tmp_Col_Datetime1" type="text" class="form-control form-control-sm" placeholder="Tgl Terbit">';
		$response.= '<small id="Tmp_Col_Datetime1_help" class="form-text text-bold text-danger"></small>';
		$response.='		</div>';
		$response.='	</div>';
		$response.='</div>';
		$response.='<div class="row">';
		$response.='	<div class="col-sm-6 form-group d-flex justify-content-start w-100">';
		$response.='		<label for="statusDoc" class="col-sm-4 col-form-label-sm text-right">Status Doc :</label>';
		$response.='		<div class="input-group col-sm-8">';
		$response.='			<select class="form-control form-control-sm" name="statusDoc" id="statusDoc">';
		$response.='			<option value="A">Available</option>';
		$response.='			<option value="N">Not Available</option>';
		$response.='			</select>';
		$response.='		</div>';
		$response.='	</div>';
		$response.='	<div class="col-sm-6 form-group d-flex justify-content-start w-100">';
		$response.='		<label for="Tmp_Col_Datetime2" class="col-sm-5 col-form-label-sm text-right">Tgl Masa Berlaku :</label>';
		$response.='		<div class="input-group col-sm-7">';
		$response.='			<input id="Tmp_Col_Datetime2" name="Tmp_Col_Datetime2" type="text" class="form-control form-control-sm" placeholder="Tgl Masa Berlaku">';
		$response.= '<small id="Tmp_Col_Datetime2_help" class="form-text text-bold text-danger"></small>';
		$response.='		</div>';
		$response.='	</div>';
		$response.='</div>';
		$response.='<div class="row">';
		$response.='	<div class="col-sm-6 form-group d-flex justify-content-start w-100">';
		$response.='		<label for="searchIDFolder" class="col-sm-4 col-form-label-sm text-right">Remarks :</label>';
		$response.='		<div class="input-group col-sm-8">';
		$response.='			<textarea id="Remarks" name="Remarks" rows="3" class="form-control form-control-sm" placeholder="Remarks"></textarea>';
		$response.='		</div>';
		$response.='	</div>';
		$response.='	<div class="col-sm-6 form-group d-flex justify-content-start w-100">';
		$response.='		<label for="Tmp_Col_Numeric1" class="col-sm-5 col-form-label-sm text-right">Luas :</label>';
		$response.='		<div class="input-group col-sm-12">';
		$response.='			<div class="row">';
		$response.='			<div class="input-group col-sm-12 w-100">';
		$response.='			<input id="Tmp_Col_Numeric1" name="Tmp_Col_Numeric1" type="number" class="col-sm-6 form-control form-control-sm" placeholder="Luas">&nbsp;';
		$response.= '<small id="Tmp_Col_Numeric1_help" class="form-text text-bold text-danger"></small>';
		$response.='			</div><input type="file" class="form-control-sm" name="detaildpfileupl" id="detaildpfileupl">';
		$response.='			</div>';
		$response.='		</div>';
		$response.='	</div>';
		$response.='</div>';
		break;
	case "editdptanah" :
		$param=$_GET['param'];
		$param=explode(';',$param);
		$idfolder=$param[0];
		$DP_Group_Code=$param[1];
		$DP_Detail_Code=$param[2];
		$Detail_Seqn=$param[3];
		$act=$param[4];
		$sqllanddetail="select Col_Setup,Col_Desc,Col_Value_Varchar,Col_Value_Integer,Col_Value_Numeric,convert(varchar,Col_Value_Datetime,105) as Col_Value_Datetime,Detail_Desc,Land_Doc_Auth, Land_Doc_Status from Trx_Land_Detail where Land_Folder='$idfolder' and DP_Group_Code='$DP_Group_Code' and DP_Detail_Code='$DP_Detail_Code' and Detail_Seqn=$Detail_Seqn";
		$reslanddetail=runSQL_srv_amecs($sqllanddetail);
		$sqllandattach="select File_Path,Attach_File_Name,File_Ext from Trx_Land_Attach where Land_Folder='$idfolder' and DP_Group_Code='$DP_Group_Code' and DP_Detail_Code='$DP_Detail_Code' and Detail_Seqn=$Detail_Seqn";
		$reslandattach=runSQL_srv_amecs($sqllandattach);
		$rowlandattach = $reslandattach->fetch( PDO::FETCH_ASSOC );
		//$filepath = $rowlandattach['File_Path'].'\\'.$rowlandattach['Attach_File_Name'].'.'.$rowlandattach['File_Ext'];
		$filepath = $rowlandattach['File_Path'].'/'.$rowlandattach['Attach_File_Name'].'.'.$rowlandattach['File_Ext'];
		$filename_attach = $rowlandattach['Attach_File_Name'].'.'.$rowlandattach['File_Ext'];
		$sqldp="select b.DP_Group_Desc,c.DP_Name from ST_Group_DP_Header b,ST_Group_DP_Detail c ";
		$sqldp.="where b.DP_Group_Code='$DP_Group_Code' and c.DP_Detail_Code='$DP_Detail_Code' ";
		$sqldp.="and b.DP_Group_Code=c.DP_Group_Code";
		$resdp=runSQL_srv_amecs($sqldp);
		$rowdp = $resdp->fetch( PDO::FETCH_ASSOC );
		$sql="select * from ST_DP_Column where Doc_Type='TNH' and DP_Group_Code='$DP_Group_Code' and DP_Detail_Code='$DP_Detail_Code' and Sts_Record='A' order by Col_Order";
		$res=runSQL_srv_amecs($sql);
		$data = array();
		$lblcv1 = "No";
		$rodiscv1 = "readonly disabled";
		$valcv1 = "";
		$lblcv2 = "Nama";
		$rodiscv2 = "readonly disabled";
		$valcv2 = "";
		$lbldt1 = "Tgl Terbit";
		$rodisdt1 = "readonly disabled";
		$valdt1 = "";
		$lbldt2 = "Tgl Masa Berlaku";
		$rodisdt2 = "readonly disabled";
		$valdt2 = "";
		$lblnm1 = "Luas";
		$rodisnm1 = "readonly disabled";
		$valnm1 = "";
		$remarks = "";
		$ordoc = "";
		while( $row = $res->fetch( PDO::FETCH_ASSOC ) ){
			switch($row['Col_Setup']){
				case "Tmp_Col_Varchar1":
					$lblcv1 = $row['Col_Desc'];
					//$encv1 = "A";
					if($act=='View'){
						$rodiscv1 = "readonly disabled";
					}
					else if($act=='Edit'){
						if($row['Col_Name1']=='Attach_File'){
							$lblcv1 = "No";
							$rodiscv1 = "readonly disabled";
						}
						else{
							$rodiscv1 = "";
						}
					}
					/* $lblcv2 = "Nama";
					$rodiscv2 = "readonly disabled";
					$lbldt1 = "Tgl Terbit";
					$rodiscdt1 = "readonly disabled";
					$lbldt2 = "Tgl Masa Berlaku";
					$rodiscdt2 = "readonly disabled";
					$lblnm1 = "Luas";
					$rodisnm1 = "readonly disabled"; */
					break;
				case "Tmp_Col_Varchar2":
					/* $lblcv1 = "No";
					$rodiscv1 = "readonly disabled"; */
					$lblcv2 = $row['Col_Desc'];
					//$encv2 = "A";
					if($act=='View'){
						$rodiscv2 = "readonly disabled";
					}
					else if($act=='Edit'){
						if($row['Col_Name1']=='Attach_File'){
							$lblcv2 = "Nama";
							$rodiscv2 = "readonly disabled";
						}
						else{
							$rodiscv2 = "";
						}
					}
					/* $lbldt1 = "Tgl Terbit";
					$rodiscdt1 = "readonly disabled";
					$lbldt2 = "Tgl Masa Berlaku";
					$rodiscdt2 = "readonly disabled";
					$lblnm1 = "Luas";
					$rodisnm1 = "readonly disabled"; */
					break;
				case "Tmp_Col_Datetime1":
					/* $lblcv1 = "No";
					$rodiscv1 = "readonly disabled";
					$lblcv2 = "Nama";
					$rodiscv2 = "readonly disabled"; */
					$lbldt1 = $row['Col_Desc'];
					//$endt1 = "A";
					if($act=='View'){
						$rodisdt1 = "readonly disabled";
					}
					else if($act=='Edit'){
						if($row['Col_Name1']=='Attach_File'){
							$lbldt1 = "Tgl Terbit";
							$rodisdt1 = "readonly disabled";
						}
						else{
							$rodisdt1 = "";
						}
					}
					/* $lbldt2 = "Tgl Masa Berlaku";
					$rodiscdt2 = "readonly disabled";
					$lblnm1 = "Luas";
					$rodisnm1 = "readonly disabled"; */
					break;
				case "Tmp_Col_Datetime2":
					/* $lblcv1 = "No";
					$rodiscv1 = "readonly disabled";
					$lblcv2 = "Nama";
					$rodiscv2 = "readonly disabled";
					$lbldt1 = "Tgl Terbit";
					$rodiscdt1 = "readonly disabled"; */
					$lbldt2 = $row['Col_Desc'];
					//$endt2 = "A";
					if($act=='View'){
						$rodisdt2 = "readonly disabled";
					}
					else if($act=='Edit'){
						if($row['Col_Name1']=='Attach_File'){
							$lbldt2 = "Tgl Masa Berlaku";
							$rodisdt2 = "readonly disabled";
						}
						else{
							$rodisdt2 = "";
						}
					}
					/* $lblnm1 = "Luas";
					$rodisnm1 = "readonly disabled"; */
					break;
				case "Tmp_Col_Numeric1":
					/* $lblcv1 = "No";
					$rodiscv1 = "readonly disabled";
					$lblcv2 = "Nama";
					$rodiscv2 = "readonly disabled";
					$lbldt1 = "Tgl Terbit";
					$rodisdt1 = "readonly disabled";
					$lbldt2 = "Tgl Masa Berlaku";
					$rodisdt2 = "readonly disabled"; */
					$lblnm1 = $row['Col_Desc'];
					//$ennm1 = "A";
					if($act=='View'){
						$rodisnm1 = "readonly disabled";
					}
					else if($act=='Edit'){
						if($row['Col_Name1']=='Attach_File'){
							$lblnm1 = "Luas";
							$rodisnm1 = "readonly disabled";
						}
						else{
							$rodisnm1 = "";
						}
					}
					break;
				default:break;
			}
			if($row['Col_Main']=='Y')
			{
				$colref=$row['Col_Setup'];
			}
		}
		while( $rowlanddetail = $reslanddetail->fetch( PDO::FETCH_ASSOC ) ){
			switch($rowlanddetail['Col_Setup']){
				case "Tmp_Col_Varchar1":
					$valcv1 = $rowlanddetail['Col_Value_Varchar'];					
					break;
				case "Tmp_Col_Varchar2":
					$valcv2 = $rowlanddetail['Col_Value_Varchar'];
					break;
				case "Tmp_Col_Datetime1":
					$valdt1 = $rowlanddetail['Col_Value_Datetime'];
					break;
				case "Tmp_Col_Datetime2":
					$valdt2 = $rowlanddetail['Col_Value_Datetime'];
					break;
				case "Tmp_Col_Numeric1":
					$valnm1 = $rowlanddetail['Col_Value_Numeric'];
					break;
				default:break;
			}
			if($colref==$rowlanddetail['Col_Setup'])
			{
				$remarks=$rowlanddetail['Detail_Desc'];
				$ordoc=$rowlanddetail['Land_Doc_Auth'];
			}
			// $Land_Doc_Auth_Edit = $rowlanddetail['Land_Doc_Auth'];		// Original / Copy
			$Land_Doc_Status_Edit = $rowlanddetail['Land_Doc_Status'];	// Available / Not Available
		}
		$ordoc_base = ($ordoc == "OR") ? "Y" : (($ordoc == "CP") ? "N" : $ordoc);
		$Land_Doc_Status_base = ($Land_Doc_Status_Edit == "E") ? "Not Available" : (($Land_Doc_Status_Edit == "I") ? "Available" : $Land_Doc_Status_Edit);
		$response='<div class="row">';
		$response.='	<div class="col-sm-6 form-group d-flex justify-content-start w-100">';
		$response.='		<label for="editDocType" class="col-sm-4 col-form-label-sm text-right">Jenis :</label>';
		$response.='		<div class="input-group col-sm-8">';
		/* $response.='			<select class="form-control form-control-sm" name="editDocType" id="editDocType">';
		$resdocgroup=get_Doc_Type();
		while($rowdocgroup = $resdocgroup->fetch( PDO::FETCH_ASSOC )) {
			$response.='			<option value="'.$rowdocgroup['DP_Group_Code'].'">'.$rowdocgroup['DP_Group_Desc'].'</option>';
		}
		$response.='			</select>'; */
		$response.='			<input id="idfolder" name="idfolder" type="hidden" value="'.$idfolder.'">';
		$response.='			<input id="dpgroupcode" name="dpgroupcode" type="hidden" value="'.$DP_Group_Code.'">';
		$response.='			<input id="dpdetailcode" name="dpdetailcode" type="hidden" value="'.$DP_Detail_Code.'">';
		$response.='			<input id="detailseqn" name="detailseqn" type="hidden" value="'.$Detail_Seqn.'">';
		// BASE
		$response.='			<input id="Tmp_Col_Varchar1_Base" type="hidden" value="'.$valcv1.'">';
		$response.='			<input id="Tmp_Col_Varchar2_Base" type="hidden" value="'.$valcv2.'">';
		$response.='			<input id="Tmp_Col_Datetime1_Base" type="hidden" value="'.$valdt1.'">';
		$response.='			<input id="Tmp_Col_Datetime2_Base" type="hidden" value="'.$valdt2.'">';
		$response.='			<input id="Tmp_Col_Numeric1_Base" type="hidden" value="'.$valnm1.'">';
		$response.='			<input id="Remarks_Base" type="hidden" value="'.$remarks.'">';
		$response.='			<input id="Attach_Base" type="hidden" value="'.$filename_attach.'">';
		$response.='			<input id="origDoc_Base" type="hidden" value="'.$ordoc_base.'">';
		$response.='			<input id="statusDoc_Base" type="hidden" value="'.$Land_Doc_Status_base.'">';
		// BASE
		$response.='			<input id="editDocType" name="editDocType" type="text" class="form-control form-control-sm" value="'.$rowdp['DP_Group_Desc'].'" readonly>';
		$response.='		</div>';
		$response.='	</div>';
		$response.='	<div class="col-sm-6 form-group d-flex justify-content-start w-100">';
		$response.='		<label for="Tmp_Col_Varchar1_edit" class="col-sm-5 col-form-label-sm text-right">'.$lblcv1.' :</label>';
		$response.='		<div class="input-group col-sm-7">';
		$response.='			<input id="Tmp_Col_Varchar1_edit" name="Tmp_Col_Varchar1_edit" type="text" class="form-control form-control-sm" value="'.$valcv1.'" placeholder="'.$lblcv1.'" '.$rodiscv1.'>';
		$response.= '<small id="Tmp_Col_Varchar1_edit_help" class="form-text text-bold text-danger"></small>';
		$response.='		</div>';
		$response.='	</div>';
		$response.='</div>';
		$response.='<div class="row">';
		$response.='	<div class="col-sm-6 form-group d-flex justify-content-start w-100">';
		$response.='		<label for="editDocDetail" class="col-sm-4 col-form-label-sm text-right">Detail :</label>';
		$response.='		<div class="input-group col-sm-8">';
		/* $response.='			<select class="form-control form-control-sm" name="editDocDetail" id="editDocDetail">';
		//$resdocdet=get_Doc_Type_Detail();
		//while($rowdocdet = $resdocdet->fetch( PDO::FETCH_ASSOC )) {								
		//	$response.='			<option value="'.$rowdocdet['DP_Detail_Code'].'">'.$rowdocdet['DP_Name'].'</option>';
		//}
		$response.='			</select>'; */
		$response.='			<input id="editDocDetail" name="editDocDetail" type="text" class="form-control form-control-sm" value="'.$rowdp['DP_Name'].'" readonly>';
		$response.='		</div>';
		$response.='	</div>';
		$response.='	<div class="col-sm-6 form-group d-flex justify-content-start w-100">';
		$response.='		<label for="Tmp_Col_Varchar2_edit" class="col-sm-5 col-form-label-sm text-right">'.$lblcv2.' :</label>';
		$response.='		<div class="input-group col-sm-7">';
		$response.='			<input id="Tmp_Col_Varchar2_edit" name="Tmp_Col_Varchar2_edit" type="text" class="form-control form-control-sm" value="'.$valcv2.'" placeholder="'.$lblcv2.'" '.$rodiscv2.'>';
		$response.= '<small id="Tmp_Col_Varchar2_edit_help" class="form-text text-bold text-danger"></small>';
		$response.='		</div>';
		$response.='	</div>';
		$response.='</div>';
		$response.='<div class="row">';
		$response.='	<div class="col-sm-6 form-group d-flex justify-content-start w-100">';
		$response.='		<label for="origDoc_edit" class="col-sm-4 col-form-label-sm text-right">Original :</label>';
		$response.='		<div class="input-group col-sm-8">';
		$response.='			<select class="form-control form-control-sm" name="origDoc_edit" id="origDoc_edit">';
		if($ordoc=="OR"){
			$response.='			<option value="OR" selected>Y</option>';
			$response.='			<option value="CP">N</option>';
		}
		else{
			$response.='			<option value="OR">Y</option>';
			$response.='			<option value="CP" selected>N</option>';
		}
		$response.='			</select>';
		$response.='		</div>';
		$response.='	</div>';
		$response.='	<div class="col-sm-6 form-group d-flex justify-content-start w-100">';
		$response.='		<label for="Tmp_Col_Datetime1_edit" class="col-sm-5 col-form-label-sm text-right">'.$lbldt1.' :</label>';
		$response.='		<div class="input-group col-sm-7">';
		$response.='			<input id="Tmp_Col_Datetime1_edit" name="Tmp_Col_Datetime1_edit" type="text" class="form-control form-control-sm" value="'.$valdt1.'" placeholder="'.$lbldt1.'" '.$rodisdt1.'>';
		$response.= '<small id="Tmp_Col_Datetime1_edit_help" class="form-text text-bold text-danger"></small>';
		$response.='		</div>';
		$response.='	</div>';
		$response.='</div>';
		$response.='<div class="row">';
		$response.='	<div class="col-sm-6 form-group d-flex justify-content-start w-100">';
		$response.='		<label for="statusDoc_edit" class="col-sm-4 col-form-label-sm text-right">Status Doc :</label>';
		$response.='		<div class="input-group col-sm-8">';
		$response.='			<select class="form-control form-control-sm" name="statusDoc_edit" id="statusDoc_edit">';
		if($Land_Doc_Status_Edit=="I"){
			$response.='			<option value="I" selected>Available</option>';
			$response.='			<option value="E">Not Available</option>';
		}
		else{
			$response.='			<option value="I">Available</option>';
			$response.='			<option value="E" selected>Not Available</option>';
		}
		$response.='			</select>';
		$response.='		</div>';
		$response.='	</div>';
		$response.='	<div class="col-sm-6 form-group d-flex justify-content-start w-100">';
		$response.='		<label for="Tmp_Col_Datetime2_edit" class="col-sm-5 col-form-label-sm text-right">'.$lbldt2.' :</label>';
		$response.='		<div class="input-group col-sm-7">';
		$response.='			<input id="Tmp_Col_Datetime2_edit" name="Tmp_Col_Datetime2_edit" type="text" class="form-control form-control-sm" value="'.$valdt2.'" placeholder="'.$lbldt2.'" '.$rodisdt2.'>';
		$response.= '<small id="Tmp_Col_Datetime2_edit_help" class="form-text text-bold text-danger"></small>';
		$response.='		</div>';
		$response.='	</div>';
		$response.='</div>';
		$response.='<div class="row">';
		$response.='	<div class="col-sm-6 form-group d-flex justify-content-start w-100">';
		$response.='		<label for="Remarks" class="col-sm-4 col-form-label-sm text-right">Remarks :</label>';
		$response.='		<div class="input-group col-sm-8">';
		$response.='			<textarea id="Remarks_edit" name="Remarks_edit" rows="3" class="form-control form-control-sm" placeholder="Remarks">'.$remarks.'</textarea>';
		$response.='		</div>';
		$response.='	</div>';
		$response.='	<div class="col-sm-6 form-group d-flex justify-content-start w-100">';
		$response.='		<label for="Tmp_Col_Numeric1_edit" class="col-sm-5 col-form-label-sm text-right">'.$lblnm1.' :</label>';
		$response.='		<div class="input-group col-sm-12">';
		$response.='			<div class="row">';
		$response.='			<div class="input-group col-sm-12 w-100">';
		$response.='			<input id="Tmp_Col_Numeric1_edit" name="Tmp_Col_Numeric1_edit" type="number" class="col-sm-5 form-control form-control-sm" value="'.$valnm1.'" placeholder="'.$lblnm1.'" '.$rodisnm1.'>&nbsp;';
		$response.= '<small id="Tmp_Col_Numeric1_edit_help" class="form-text text-bold text-danger"></small>';
		//$response.='			<a href="'.$filepath.'" target="_blank">View File</a>';
		$response.='			</div>';
		// $response.='				<input type="file" class="form-control-sm" name="detaildpfileupl" id="detaildpfileupl" \>';
		$response.='				<div class="input-group mt-2 col-sm-8 w-100">';
		$response.='					<label id="Attach_File_Detail" style="font-weight: normal; max-width: 140px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; display: inline-block; vertical-align: middle;" title="'.$filename_attach.'" class="form-control form-control-sm">'.$filename_attach.'</label>';
		$response.='					<div class="input-group-prepend">';
		$response.='						<input type="file" class="form-control form-control-sm" id="Attachment_Edit" style="display:none" name="detaildpfileupl" onchange="document.getElementById(\'Attach_File_Detail\').innerText = this.files[0] ? this.files[0].name : \''.$filename_attach.'\'; document.getElementById(\'Attach_File_Detail\').title = this.files[0] ? this.files[0].name : \''.$filename_attach.'\';" />';
		$response.='						<label class="btn btn-sm btn-outline-dark" for="Attachment_Edit" style="border-top-right-radius:5px;border-bottom-right-radius:5px;font-weight: normal;">Browse</label>';
		$response.='					</div>';
		$response.='				</div>';
		$response.='			</div>';
		$response.='		</div>';
		$response.='	</div>';
		$response.='</div>';
		break;
	case "getdpdetailtanah" :
		$doctype=$_GET['doctype'];
		if(isset($_GET['docdetailtext'])){
			$docdetailtext=$_GET['docdetailtext'];
		}
		else{
			$docdetailtext="";
		}
		if($docdetailtext<>''){
			$sql="select DP_Group_Code,DP_Detail_Code,DP_Name from dbo.ST_Group_DP_Detail where Doc_Type='TNH' and DP_Group_Code='$doctype' and DP_Name like '%$docdetailtext%' and Sts_Record='A' ";
		}
		else{
			$sql="select DP_Group_Code,DP_Detail_Code,DP_Name from dbo.ST_Group_DP_Detail where Doc_Type='TNH' and DP_Group_Code='$doctype' and Sts_Record='A' ";
		}
		$res=runSQL_srv_amecs($sql);
		$data = array();
		while( $row = $res->fetch( PDO::FETCH_ASSOC ) ){
			$nestedData['id'] = $row['DP_Group_Code'].';'.$row['DP_Detail_Code'];
			$nestedData['name'] = $row['DP_Name'];
			$data[] = $nestedData;
		}
		$json_data = array(
            "items"            => $data,
        );
        echo json_encode($json_data);
		break;
	case "getappconfig" :
		$sql="select * from dbo.[ST_General_Config] where App_Code='$dataid'";
		$res=runSQL_srv($sql);
		$row =  $res->fetch( PDO::FETCH_ASSOC );
		$response='<div class="row">';
		$response.='	<div class="col-12 col-sm-12">';
		$response.='		<div class="card card-lightblue card-outline card-tabs">';
		$response.='		  <div class="card-header p-0 pt-1 border-bottom-0">';
		$response.='			<ul class="nav nav-tabs" id="app-tab" role="tablist">';
		$response.='			  <li class="nav-item">';
		$response.='				<a class="nav-link active" id="app-tab-home-tab" data-toggle="pill" href="#app-tab-home" role="tab" aria-controls="app-tab-home">Application Detail</a>';
		$response.='			  </li>';
		$response.='			  <li class="nav-item">';
		$response.='				<a class="nav-link" id="app-tab-config-tab" data-toggle="pill" href="#app-tab-config" role="tab" aria-controls="app-tab-config">Application Config</a>';
		$response.='			  </li>';
		$response.='			</ul>';
		$response.='		  </div>';
		$response.='<form class="form-horizontal">';     
		$response.='		  <div class="card-body">';
		$response.='			<div class="tab-content" id="app-tab-tabContent">';
		$response.='			  <div class="tab-pane fade" id="app-tab-home" role="tabpanel" aria-labelledby="app-tab-home-tab">';
		$response.='          <div class="form-group row">';
        $response.='            <label for="inputEmail3" class="col-sm-2 col-form-label">App Code</label>';
        $response.='            <div class="col-sm-4">';
        $response.='              <input type="text" class="form-control" id="inputEmail3" placeholder="" value='.$row['App_Code'].'>';
        $response.='            </div>';
		$response.='            <label for="inputEmail3" class="col-sm-2 col-form-label text-right">App Group</label>';
        $response.='            <div class="col-sm-4">';
        $response.='              <input type="text" class="form-control" id="inputEmail3" placeholder="" value='.$row['App_Group'].'>';
        $response.='            </div>';
        $response.='          </div>';
		$response.='		  <div class="form-group row">';
        $response.='            <label for="inputPassword3" class="col-sm-2 col-form-label">App DB Name</label>';
        $response.='            <div class="col-sm-10">';
        $response.='              <input type="text" class="form-control" id="inputPassword3" placeholder="" value='.$row['App_DB_Name'].'>';
        $response.='            </div>';
        $response.='          </div>';
		$response.='		  <div class="form-group row">';
        $response.='            <label for="inputPassword3" class="col-sm-2 col-form-label">URL</label>';
        $response.='            <div class="col-sm-10">';
        $response.='              <input type="text" class="form-control" id="inputPassword3" placeholder="" value="'.$row['Link_Path'].'">';
        $response.='            </div>';
        $response.='          </div>';
		$response.='		  <div class="form-group row">';
        $response.='            <label for="inputPassword3" class="col-sm-2 col-form-label">Login Bypass</label>';
        $response.='            <div class="col-sm-10">';
        $response.='              <input type="text" class="form-control" id="inputPassword3" placeholder="" value="'.$row['login_bypass'].'">';
        $response.='            </div>';
        $response.='          </div>';
		$response.='		  <div class="form-group row">';
        $response.='            <label for="inputPassword3" class="col-sm-2 col-form-label">Null Password</label>';
        $response.='            <div class="col-sm-4">';
        $response.='              <select class="form-control col-sm-3"><option value="Y">Y</option><option value="N">N</option></select>';
        $response.='            </div>';
		$response.='            <label for="inputPassword3" class="col-sm-2 col-form-label text-right">PRQ List</label>';
        $response.='            <div class="col-sm-4">';
        $response.='              <select class="form-control col-sm-3"><option value="Y">Y</option><option value="N">N</option></select>';
        $response.='            </div>';
        $response.='          </div>';
		$response.='			  </div>';
		$response.='			  <div class="tab-pane fade" id="app-tab-config" role="tabpanel" aria-labelledby="app-tab-config-tab">';		
		$response.='			  </div>';
		$response.='			</div>';
		$response.='		  </div>';
		$response.='      </form>';
		$response.='		</div>';
		$response.='	</div>';
		$response.='</div>';
		break;
	case "getappconfigreadonly" :
		$sql="select * from dbo.[ST_General_Config] where App_Code='$dataid'";
		$res=runSQL_srv($sql);
		$row =  $res->fetch( PDO::FETCH_ASSOC );
		$response='<div class="row">';
		$response.='	<div class="col-12 col-sm-12">';
		$response.='		<div class="card card-lightblue card-outline card-tabs">';
		$response.='		  <div class="card-header p-0 pt-1 border-bottom-0">';
		$response.='			<ul class="nav nav-tabs" id="app-tab" role="tablist">';
		$response.='			  <li class="nav-item">';
		$response.='				<a class="nav-link active" id="app-tab-home-tab" data-toggle="pill" href="#app-tab-home" role="tab" aria-controls="app-tab-home">Application Detail</a>';
		$response.='			  </li>';
		$response.='			  <li class="nav-item">';
		$response.='				<a class="nav-link" id="app-tab-config-tab" data-toggle="pill" href="#app-tab-config" role="tab" aria-controls="app-tab-config">Approval Config</a>';
		$response.='			  </li>';
		$response.='			  <li class="nav-item">';
		$response.='				<a class="nav-link" id="app-tab-emailconfig-tab" data-toggle="pill" href="#app-tab-emailconfig" role="tab" aria-controls="app-tab-emailconfig">Email Config</a>';
		$response.='			  </li>';
		$response.='			  <li class="nav-item">';
		$response.='				<a class="nav-link" id="app-tab-emailparam-tab" data-toggle="pill" href="#app-tab-emailparam" role="tab" aria-controls="app-tab-emailparam">Email Parameter</a>';
		$response.='			  </li>';
		$response.='			</ul>';
		$response.='		  </div>';
		$response.='<form class="form-horizontal">';     
		$response.='		  <div class="card-body">';
		$response.='			<div class="tab-content" id="app-tab-tabContent">';
		$response.='			  <div class="tab-pane fade" id="app-tab-home" role="tabpanel" aria-labelledby="app-tab-home-tab">';
		$response.='          <div class="form-group row">';
        $response.='            <label for="inputEmail3" class="col-sm-2 col-form-label">App Code</label>';
        $response.='            <div class="col-sm-4">';
        $response.='              <input type="text" class="form-control" id="inputEmail3" placeholder="" readonly value='.$row['App_Code'].'>';
        $response.='            </div>';
		$response.='            <label for="inputEmail3" class="col-sm-2 col-form-label text-right">App Group</label>';
        $response.='            <div class="col-sm-4">';
        $response.='              <input type="text" class="form-control" id="inputEmail3" placeholder="" readonly value='.$row['App_Group'].'>';
        $response.='            </div>';
        $response.='          </div>';
		$response.='		  <div class="form-group row">';
        $response.='            <label for="inputPassword3" class="col-sm-2 col-form-label">App DB Name</label>';
        $response.='            <div class="col-sm-10">';
        $response.='              <input type="text" class="form-control" id="inputPassword3" placeholder="" readonly value='.$row['App_DB_Name'].'>';
        $response.='            </div>';
        $response.='          </div>';
		$response.='		  <div class="form-group row">';
        $response.='            <label for="inputPassword3" class="col-sm-2 col-form-label">URL</label>';
        $response.='            <div class="col-sm-10">';
        $response.='              <input type="text" class="form-control" id="inputPassword3" placeholder="" readonly value="'.$row['Link_Path'].'">';
        $response.='            </div>';
        $response.='          </div>';
		$response.='		  <div class="form-group row">';
        $response.='            <label for="inputPassword3" class="col-sm-2 col-form-label">Login Bypass</label>';
        $response.='            <div class="col-sm-10">';
        $response.='              <input type="text" class="form-control" id="inputPassword3" placeholder="" readonly value="'.$row['login_bypass'].'">';
        $response.='            </div>';
        $response.='          </div>';
		$response.='		  <div class="form-group row">';
        $response.='            <label for="inputPassword3" class="col-sm-2 col-form-label">Modul Run</label>';
        $response.='            <div class="col-sm-2">';
        $response.='              <input type="text" class="form-control col-sm-12" id="inputPassword3" placeholder="" readonly value="'.$row['Modul_Run'].'">';
        $response.='            </div>';
		$response.='            <label for="inputPassword3" class="col-sm-2 col-form-label">Null Password</label>';
        $response.='            <div class="col-sm-2">';
        $response.='              <input type="text" class="form-control col-sm-6" id="inputPassword3" placeholder="" readonly value="'.$row['Null_Password'].'">';
        $response.='            </div>';
		$response.='            <label for="inputPassword3" class="col-sm-2 col-form-label text-right">PRQ List</label>';
        $response.='            <div class="col-sm-2">';
        $response.='              <input type="text" class="form-control col-sm-6" id="inputPassword3" placeholder="" readonly value="'.$row['PRQ_List'].'">';
        $response.='            </div>';
        $response.='          </div>';
		$response.='			  </div>';
		$response.='			  <div class="tab-pane fade" id="app-tab-config" role="tabpanel" aria-labelledby="app-tab-config-tab">';		
		$response.='			  </div>';
		$response.='			  <div class="tab-pane fade" id="app-tab-emailconfig" role="tabpanel" aria-labelledby="app-tab-emailconfig-tab">';		
		$response.='			  </div>';
		$response.='			  <div class="tab-pane fade" id="app-tab-emailparam" role="tabpanel" aria-labelledby="app-tab-emailparam-tab">';
		$response.='		  <div class="form-group row">';
        $response.='            <label for="inputPassword3" class="col-sm-2 col-form-label">Email Name</label>';
        $response.='            <div class="col-sm-2">';
        $response.='              <input type="text" class="form-control col-sm-8" id="inputPassword3" placeholder="" readonly value='.$row['email_name'].'>';
        $response.='            </div>';
		$response.='            <label for="inputPassword3" class="col-sm-2 col-form-label">Email Host</label>';
		$response.='            <div class="col-sm-6">';
        $response.='              <input type="text" class="form-control col-sm-12" id="inputPassword3" placeholder="" readonly value='.$row['email_host'].'>';
        $response.='            </div>';
        $response.='          </div>';
		$response.='		  <div class="form-group row">';
        $response.='            <label for="inputPassword3" class="col-sm-2 col-form-label">Email User</label>';
        $response.='            <div class="col-sm-6">';
        $response.='              <input type="text" class="form-control col-sm-12" id="inputPassword3" placeholder="" readonly value='.$row['email_user'].'>';
        $response.='            </div>';
		$response.='            <label for="inputPassword3" class="col-sm-2 col-form-label">Email Pass</label>';
		$response.='            <div class="col-sm-2">';
        $response.='              <input type="password" class="form-control col-sm-12" id="inputPassword3" placeholder="" readonly value='.$row['email_pass'].'>';
        $response.='            </div>';
        $response.='          </div>';
		$response.='		  <div class="form-group row">';
        $response.='            <label for="inputPassword3" class="col-sm-2 col-form-label">Email Database</label>';
        $response.='            <div class="col-sm-4">';
        $response.='              <input type="text" class="form-control col-sm-8" id="inputPassword3" placeholder="" readonly value='.$row['email_database'].'>';
        $response.='            </div>';
		$response.='            <label for="inputPassword3" class="col-sm-2 col-form-label">Email Folder</label>';
		$response.='            <div class="col-sm-4">';
        $response.='              <input type="text" class="form-control col-sm-12" id="inputPassword3" placeholder="" readonly value='.$row['email_folder'].'>';
        $response.='            </div>';
        $response.='          </div>';
		$response.='		  <div class="form-group row">';
        $response.='            <label for="inputPassword3" class="col-sm-2 col-form-label">Email Server</label>';
        $response.='            <div class="col-sm-2">';
        $response.='              <input type="text" class="form-control" style="width:150px;" id="inputPassword3" placeholder="" readonly value="'.$row['email_server'].'">';
        $response.='            </div>';
		$response.='            <label for="inputPassword3" class="col-sm-2 col-form-label text-right">Email Port</label>';
        $response.='            <div class="col-sm-2">';
        $response.='              <input type="text" class="form-control col-sm-8" id="inputPassword3" placeholder="" readonly value="'.$row['email_port'].'">';
        $response.='            </div>';
		$response.='            <label for="inputPassword3" class="col-sm-2 col-form-label">Protocol</label>';
        $response.='            <div class="col-sm-2">';
        $response.='              <input type="text" class="form-control col-sm-12" id="inputPassword3" placeholder="" readonly value="'.$row['email_smtp'].'">';
        $response.='            </div>';
        $response.='          </div>';
		$response.='			  </div>';
		$response.='			</div>';
		$response.='		  </div>';
		$response.='      </form>';
		$response.='		</div>';
		$response.='	</div>';
		$response.='</div>';
		break;
	case "getdocattachlist":
		$param=explode(";",$param);
		$sql="select * from Trx_Land_Attach where Land_Folder='$param[0]' and DP_Group_Code='$param[1]' and DP_Detail_Code='$param[2]' order by Attach_Seqn";
		$result=runSQL_srv_amecs($sql);
		$response.= '<div class="position-relative row form-group">';
		//$response.= $sql;
		$response.= '<table id="tablistattach" class="display table table-sm table-bordered table-striped table-hover">';
		$response.= '<tr><th>No</th>';
		$response.= '<th>Desc</th>';
		$response.= '<th>File</th></tr>';
		while( $row = $result->fetch( PDO::FETCH_ASSOC ) ){
			$filepath= $row['File_Path'].'/'.$row['Attach_File_Name'].'.'.$row['File_Ext'];
			$response.= '<tr><td>'.$row['Attach_Seqn'].'</td>';
			$response.= '<td>'.$row['Attach_Desc'].'</td>';
			$response.= '<td><a href="'.$filepath.'" target="_blank">'.$row['Attach_File_Name'].'</a></td></tr>';
		};
		$response.= '</table>';
		break;
	case "getprovince" :
		if(isset($_GET['province_q'])){
			$province_q=$_GET['province_q'];
		}
		else{
			$province_q="";
		}
		if($province_q<>''){
			$sql="select distinct(Province) from dbo.ST_Daerah_Source where Province like '%$province_q%' and Sts_Record='A' order by Province";
		}
		else{
			$sql="select distinct(Province) from dbo.ST_Daerah_Source where Sts_Record='A' order by Province";
		}
		$res=runSQL_srv($sql);
		$data = array();
		while( $row = $res->fetch( PDO::FETCH_ASSOC ) ){
			$nestedData['id'] = $row['Province'];
			$nestedData['name'] = $row['Province'];
			$data[] = $nestedData;
		}
		
		$json_data = array(
                    "items"            => $data,
                    );
            
        echo json_encode($json_data);
		break;	
	case "getcitykabname" :
		$province_q=$_GET['province_q'];
		$citykab=$_GET['citykab'];
		if(isset($_GET['citykabname'])){
			$citykabname=$_GET['citykabname'];
		}
		else{
			$citykabname="";
		}
		if($citykabname<>''){
			$sql="select distinct(City_Kab_Name) from dbo.ST_Daerah_Source ";
			$sql.="where Province like '%$province_q%' and City_Kab='$citykab' and City_Kab_Name like '%$citykabname%'";
			$sql.="and Sts_Record='A' order by City_Kab_Name";
		}
		else{
			//$sql="select distinct top 5(City_Kab_Name) from dbo.ST_Daerah_Source ";
			$sql="select distinct(City_Kab_Name) from dbo.ST_Daerah_Source ";
			$sql.="where Province like '%$province_q%' and City_Kab='$citykab' and City_Kab_Name like '%%'";
			$sql.="and Sts_Record='A' order by City_Kab_Name";
		}
		$res=runSQL_srv($sql);
		$data = array();
		while( $row = $res->fetch( PDO::FETCH_ASSOC ) ){
			$nestedData['id'] = $row['City_Kab_Name'];
			$nestedData['name'] = $row['City_Kab_Name'];
			$data[] = $nestedData;
		}
		
		if($province_q<>''){
			$json_data = array(
                    "items"            => $data,
                    );
        }
		else{
			$json_data = [];
		}
        echo json_encode($json_data);
		break;
	case "getkecname" :
		$province_q=$_GET['province_q'];
		$citykab=$_GET['citykab'];
		$citykabname=$_GET['citykabname'];
		if(isset($_GET['kecname'])){
			$kecname=$_GET['kecname'];
		}
		else{
			$kecname="";
		}
		if($kecname<>''){
			$sql="select distinct(Kec_subDistrict) from dbo.ST_Daerah_Source ";
			$sql.="where Province='$province_q' and City_Kab='$citykab' and City_Kab_Name='$citykabname' and Kec_subDistrict like '%$kecname%'";
			$sql.="and Sts_Record='A' order by Kec_subDistrict";
		}
		else{
			$sql="select distinct(Kec_subDistrict) from dbo.ST_Daerah_Source ";
			$sql.="where Province='$province_q' and City_Kab='$citykab' and City_Kab_Name='$citykabname' and Kec_subDistrict like '%%'";
			$sql.="and Sts_Record='A' order by Kec_subDistrict";
		}
		$res=runSQL_srv($sql);
		$data = array();
		while( $row = $res->fetch( PDO::FETCH_ASSOC ) ){
			$nestedData['id'] = $row['Kec_subDistrict'];
			$nestedData['name'] = $row['Kec_subDistrict'];
			$data[] = $nestedData;
		}
		
		if(($province_q<>'')&&($citykabname<>'')){
			$json_data = array(
                    "items"            => $data,
                    );
        }
		else{
			$json_data = [];
		}
        echo json_encode($json_data);
		break;
	case "getkelname" :
		$province_q=$_GET['province_q'];
		$citykab=$_GET['citykab'];
		$citykabname=$_GET['citykabname'];
		$kecname=$_GET['kecname'];
		if(isset($_GET['kelname'])){
			$kelname=$_GET['kelname'];
		}
		else{
			$kelname="";
		}
		if($kelname<>''){
			$sql="select distinct(Kelurahan_village) from dbo.ST_Daerah_Source ";
			$sql.="where Province='$province_q' and City_Kab='$citykab' and City_Kab_Name='$citykabname' and Kec_subDistrict='$kecname' ";
			$sql.="and Kelurahan_village like '%$kelname%' and Sts_Record='A' order by Kelurahan_village";
		}
		else{
			$sql="select distinct(Kelurahan_village) from dbo.ST_Daerah_Source ";
			$sql.="where Province='$province_q' and City_Kab='$citykab' and City_Kab_Name='$citykabname' and Kec_subDistrict='$kecname' ";
			$sql.="and Kelurahan_village like '%%' and Sts_Record='A' order by Kelurahan_village";
		}
		$res=runSQL_srv($sql);
		$data = array();
		while( $row = $res->fetch( PDO::FETCH_ASSOC ) ){
			$nestedData['id'] = $row['Kelurahan_village'];
			$nestedData['name'] = $row['Kelurahan_village'];
			$data[] = $nestedData;
		}
		
		if(($province_q<>'')&&($citykabname<>'')&&($kecname<>'')){
			$json_data = array(
                    "items"            => $data,
                    );
        }
		else{
			$json_data = [];
		}
        echo json_encode($json_data);
		break;
	case "geteclist" :
		if(isset($_GET['ecname'])){
			$ecname=$_GET['ecname'];
		}
		else{
			$ecname="";
		}
		if($ecname<>''){
			$sql="select * from dbo.MST_Company ";
			$sql.="where EC_Name like '%$ecname%' and Sts_Record='A' order by EC_Name";
		}
		else{
			$sql="select * from dbo.Mst_Company where Sts_Record='A' order by EC_Name";
		}
		$res=runSQL_srv_amecs($sql);
		$data = array();
		$nestedData['id'] = "";
		$nestedData['name'] = "All";
		$data[] = $nestedData;
		while( $row = $res->fetch( PDO::FETCH_ASSOC ) ){
			$nestedData['id'] = $row['Entity_Code'];
			$nestedData['name'] = $row['EC_Name'];
			$data[] = $nestedData;
		}		
		$json_data = array(
            "items"            => $data,
            );
		echo json_encode($json_data);
		break;
	// AUDIT TRAIL
	case "getusernameaudit" :
		if(isset($_GET['username_audit'])){
			$username_audit=$_GET['username_audit'];
		}
		else{
			$username_audit="";
		}
		if($username_audit<>''){
			$sql="select DISTINCT AT_User from dbo.Trx_DA_Audit_Trail ";
			$sql.="WHERE AT_User LIKE '%%$username_audit%%' AND CC_Data='$userCC' AND Sts_Record='A'";
		}
		else{
			$sql="select DISTINCT AT_User from dbo.Trx_DA_Audit_Trail where CC_Data='$userCC' AND Sts_Record='A' order by AT_User";
		}
		$res=runSQL_srv_amecs($sql);
		$data = array();
		$nestedData['id'] = "";
		$nestedData['name'] = "All";
		$data[] = $nestedData;
		while( $row = $res->fetch( PDO::FETCH_ASSOC ) ){
			$nestedData['id'] = $row['AT_User'];
			$nestedData['name'] = $row['AT_User'];
			$data[] = $nestedData;
		}		
		$json_data = array(
			"items"            => $data,
			);
		echo json_encode($json_data);
	break;
	case "getfolderaudit" :
		if(isset($_GET['folder'])){
			$folder=$_GET['folder'];
		}
		else{
			$folder="";
		}
		if($folder<>''){
			$sql="SELECT DISTINCT Land_Folder FROM Trx_Land_Header ";
			$sql.="WHERE Land_Folder LIKE '%%$folder%%' AND Sts_Record='A'";
		}
		else{
			$sql="SELECT DISTINCT Land_Folder FROM Trx_Land_Header ORDER BY Land_Folder";
		}
		$res=runSQL_srv_amecs($sql);
		$data = array();
		$nestedData['id'] = "";
		$nestedData['name'] = "All";
		$data[] = $nestedData;
		while( $row = $res->fetch( PDO::FETCH_ASSOC ) ){
			$nestedData['id'] = $row['Land_Folder'];
			$nestedData['name'] = $row['Land_Folder'];
			$data[] = $nestedData;
		}		
		$json_data = array(
			"items"            => $data,
			);
		echo json_encode($json_data);
	break;
	// AUDIT TRAIL
	case "getpclist" :
		/* $ecname=$_GET['ecname'];
		if(isset($_GET['pcname'])){
			$pcname=$_GET['pcname'];
		}
		else{
			$pcname="";
		}
		if($pcname<>''){
			if($ecname<>''){
				$sql="select * from dbo.ST_Profit_Center where Company_Code='$ecname' and Profit_Center_Name like '%$pcname%' ";
				$sql.="and Sts_Record='A' order by Profit_Center_Name";
			}
			else{
				$sql="select * from dbo.ST_Profit_Center where Profit_Center_Name like '%$pcname%' ";
				$sql.="and Sts_Record='A' order by Profit_Center_Name";
			}
		}
		else{
			if($ecname<>''){
				$sql="select * from dbo.ST_Profit_Center where Sts_Record='A' order by Profit_Center_Name";
			}
			else{
				$sql="select * from dbo.ST_Profit_Center where Profit_Center_Name like '%$pcname%' ";
				$sql.="and Sts_Record='A' order by Profit_Center_Name";
			}
		} */
		if(isset($_GET['pcname'])){
			$pcname=$_GET['pcname'];
		}
		else{
			$pcname="";
		}
		if($pcname<>''){
			$sql="select * from dbo.MST_Profit_Center where Profit_Center_Name like '%$pcname%' ";
			$sql.="and Sts_Record='A' order by Profit_Center_Name";			
		}
		else{
			$sql="select * from dbo.Mst_Profit_Center ";
			$sql.="where Sts_Record='A' order by Profit_Center_Name";
		}
		$res=runSQL_srv_amecs($sql);
		$data = array();		
		$nestedData['id'] = "-";
		$nestedData['name'] = "-";
		$data[] = $nestedData;
		$nestedData['id'] = "";
		$nestedData['name'] = "All";
		$data[] = $nestedData;
		while( $row = $res->fetch( PDO::FETCH_ASSOC ) ){
			$nestedData['id'] = $row['Profit_Center'];
			$nestedData['name'] = $row['Profit_Center_Name'];
			$data[] = $nestedData;
		}
		$json_data = array(
            "items"            => $data,
            );
        echo json_encode($json_data);
		break;
	case "getpclistwoecname" :
		if(isset($_GET['pcname'])){
			$pcname=$_GET['pcname'];
		}
		else{
			$pcname="";
		}
		if($pcname<>''){
			$sql="select * from dbo.Mst_Profit_Center where Profit_Center_Name like '%$pcname%' ";
			$sql.="and Sts_Record='A' order by Profit_Center_Name";
		}
		else{
			$sql="select * from dbo.Mst_Profit_Center where Sts_Record='A' order by Profit_Center_Name";			
		}
		$res=runSQL_srv_amecs($sql);
		$data = array();
		$nestedData['id'] = "";
		$nestedData['name'] = "All";
		$data[] = $nestedData;
		while( $row = $res->fetch( PDO::FETCH_ASSOC ) ){
			$nestedData['id'] = $row['Profit_Center'];
			$nestedData['name'] = $row['Profit_Center_Name'];
			$data[] = $nestedData;
		}
		
		/* if($pcname<>''){
			$json_data = array(
                    "items"            => $data,
                    );
        }
		else{
			$json_data = [];
		} */
		$json_data = array(
            "items"            => $data,
            );
        echo json_encode($json_data);
		break;
	case "getdpdetaillist" :
		if(isset($_GET['ecname'])){
			$ecname=$_GET['ecname'];
		}
		else{
			$ecname="";
		}
		if($ecname<>''){
			$sql="select * from dbo.Mst_Company ";
			$sql.="where EC_Name like '%$ecname%' and Sts_Record='A' order by EC_Name";
		}
		else{
			$sql="select * from dbo.Mst_Company where Sts_Record='A' order by EC_Name";
		}
		$res=runSQL_srv_amecs($sql);
		$data = array();
		while( $row = $res->fetch( PDO::FETCH_ASSOC ) ){
			$nestedData['id'] = $row['Entity_Code'];
			$nestedData['name'] = $row['EC_Name'];
			$data[] = $nestedData;
		}
		$json_data = array(
            "items"            => $data,
            );
		echo json_encode($json_data);
		break;
	case "getpermitdoctype" :
		if(isset($_GET['dp_detail'])){
			$dp_detail=$_GET['dp_detail'];
		}
		else{
			$dp_detail="";
		}
		if($dp_detail<>''){			
			$sql="select * from ST_Group_DP_Detail where Doc_Type='PRB' and DP_Group_Code='TDC' ";
			$sql.="and DP_Name like '%$dp_detail%' and Sts_Record='A' order by DP_Name";
		}
		else{
			$sql="select * from ST_Group_DP_Detail where Doc_Type='PRB' and DP_Group_Code='TDC' and Sts_Record='A' order by DP_Name";
		}
		$res=runSQL_srv_amecs($sql);
		$data = array();
		while( $row = $res->fetch( PDO::FETCH_ASSOC ) ){
			$nestedData['id'] = $row['DP_Detail_Code'];
			$nestedData['name'] = $row['DP_Name'];
			$data[] = $nestedData;
		}
		
		$json_data = array(
                    "items"            => $data,
                    );
        echo json_encode($json_data);
		break;
	case "getfolderlist" :
		if(isset($_GET['idfolder'])){
			$idfolder=$_GET['idfolder'];
		}
		else{
			$idfolder="";
		}
		$doctype=$_GET['doctype'];
		if($idfolder<>''){
			$sql="select * from dbo.Trx_Land_Header where Doc_Type='$doctype' ";
			$sql.="and Land_Folder like '%$idfolder%' and Sts_Record='A' order by Land_Folder";
		}
		else{
			//$sql="select top 5 * from dbo.Trx_Land_Header where Doc_Type='$doctype' and Sts_Record='A' order by Land_Folder";
			$sql="select * from dbo.Trx_Land_Header where Doc_Type='$doctype' and Sts_Record='A' order by Land_Folder";
		}
		$res=runSQL_srv_amecs($sql);
		$data = array();
		$nestedData['id'] = "";
		$nestedData['name'] = "All";
		$data[] = $nestedData;
		while( $row = $res->fetch( PDO::FETCH_ASSOC ) ){
			$nestedData['id'] = $row['Land_Folder'];
			$nestedData['name'] = $row['Land_Folder'];
			$data[] = $nestedData;
		}		
		$json_data = array(
            "items"            => $data,
            );
		echo json_encode($json_data);
		break;
	// UPDATED BY NABIL
	case "getkecamatantanahlist":
		if(isset($_GET['kecname'])){
			$kecname=$_GET['kecname'];
		}
		else{
			$kecname="";
		}
		if($kecname<>''){
			$sql="select DISTINCT Land_Kec from dbo.Trx_Land_Header where Land_Kec like '%$kecname%' ";
			$sql.="and Sts_Record='A' order by Land_Kec";
		}
		else{
			$sql="select DISTINCT Land_Kec from dbo.Trx_Land_Header where Sts_Record='A' order by Land_Kec";			
		}
		$res=runSQL_srv_amecs($sql);
		$data = array();
		$nestedData['id'] = "";
		$nestedData['name'] = "All";
		$data[] = $nestedData;
		while( $row = $res->fetch( PDO::FETCH_ASSOC ) ){
			$nestedData['id'] = $row['Land_Kec'];
			$nestedData['name'] = $row['Land_Kec'];
			$data[] = $nestedData;
		}
		$json_data = array(
			"items" => $data,
		);
		echo json_encode($json_data);
		break;
	case "getkotakablist":
		if(isset($_GET['kotakab'])){
			$kotakab=$_GET['kotakab'];
		}
		else{
			$kotakab="";
		}
		if($kotakab<>''){
			$sql="select DISTINCT Land_City_Kab from dbo.Trx_Land_Header where Land_City_Kab like '%$kotakab%' ";
			$sql.="and Sts_Record='A' order by Land_City_Kab";
		}
		else{
			$sql="select DISTINCT Land_City_Kab from dbo.Trx_Land_Header where Sts_Record='A' order by Land_City_Kab";			
		}
		$res=runSQL_srv_amecs($sql);
		$data = array();
		$nestedData['id'] = "";
		$nestedData['name'] = "All";
		$data[] = $nestedData;
		while( $row = $res->fetch( PDO::FETCH_ASSOC ) ){
			$nestedData['id'] = $row['Land_City_Kab'];
			$nestedData['name'] = $row['Land_City_Kab'];
			$data[] = $nestedData;
		}
		$json_data = array(
			"items" => $data,
		);
		echo json_encode($json_data);
	break;
	case "getnamakotakab":
		if(isset($_GET['namakotakab'])){
			$namakotakab=$_GET['namakotakab'];
		}
		else{
			$namakotakab="";
		}
		if($namakotakab<>''){
			$sql="select DISTINCT Land_City_Kab_Name from dbo.Trx_Land_Header where Land_City_Kab_Name like '%$namakotakab%' ";
			$sql.="and Sts_Record='A' order by Land_City_Kab_Name";
		}
		else{
			$sql="select DISTINCT Land_City_Kab_Name from dbo.Trx_Land_Header where Sts_Record='A' order by Land_City_Kab_Name";			
		}
		$res=runSQL_srv_amecs($sql);
		$data = array();
		$nestedData['id'] = "";
		$nestedData['name'] = "All";
		$data[] = $nestedData;
		while( $row = $res->fetch( PDO::FETCH_ASSOC ) ){
			$nestedData['id'] = $row['Land_City_Kab_Name'];
			$nestedData['name'] = $row['Land_City_Kab_Name'];
			$data[] = $nestedData;
		}
		$json_data = array(
			"items" => $data,
		);
		echo json_encode($json_data);
	break;
	case "getdokumenlist":
		if(isset($_GET['tipedokumenlist'])){
			$tipedokumenlist=$_GET['tipedokumenlist'];
		}
		else{
			$tipedokumenlist="";
		}
		if($tipedokumenlist<>''){
			$sql="select DISTINCT Level_Code, Level_Name from dbo.ST_Doc_Level where Doc_Type='TNH' AND Level_Code like '%$tipedokumenlist%' ";
			$sql.="and Sts_Record='A' order by Level_Name";
		}
		else{
			$sql="select DISTINCT Level_Code, Level_Name from dbo.ST_Doc_Level where Doc_Type='TNH' AND Sts_Record='A' order by Level_Name";			
		}
		$res=runSQL_srv_amecs($sql);
		$data = array();
		$nestedData['id'] = "";
		$nestedData['name'] = "All";
		$data[] = $nestedData;
		while( $row = $res->fetch( PDO::FETCH_ASSOC ) ){
			$nestedData['id'] = $row['Level_Code'];
			$nestedData['name'] = $row['Level_Name'];
			$data[] = $nestedData;
		}
		$json_data = array(
			"items" => $data,
		);
		echo json_encode($json_data);
	break;
	case "getloklist":
		if(isset($_GET['loklist'])){
			$loklist=$_GET['loklist'];
		}
		else{
			$loklist="";
		}
		if($loklist<>''){
			$sql="select DISTINCT Land_Loc_Doc from dbo.Trx_Land_Header where Land_Loc_Doc like '%$loklist%' ";
			$sql.="and Sts_Record='A' order by Land_Loc_Doc";
		}
		else{
			$sql="select DISTINCT Land_Loc_Doc from dbo.Trx_Land_Header where Sts_Record='A' order by Land_Loc_Doc";			
		}
		$res=runSQL_srv_amecs($sql);
		$data = array();
		$nestedData['id'] = "";
		$nestedData['name'] = "All";
		$data[] = $nestedData;
		while( $row = $res->fetch( PDO::FETCH_ASSOC ) ){
			$nestedData['id'] = $row['Land_Loc_Doc'];
			$nestedData['name'] = $row['Land_Loc_Doc'];
			$data[] = $nestedData;
		}
		$json_data = array(
			"items" => $data,
		);
		echo json_encode($json_data);
	break;
	// UPDATED BY NABIL
	case "getColSetupDP" :
		if(isset($_GET['param'])){
			$param=$_GET['param'];
			$param=explode(';',$param);
		}
		$dpgroup=$param[0];
		$dpdetail=$param[1];
		$sql="select * from ST_DP_Column where Doc_Type='TNH' and DP_Group_Code='$dpgroup' and DP_Detail_Code='$dpdetail' and Col_Show_Hide='S' and Sts_Record='A' order by Col_Order";
		$res=runSQL_srv_amecs($sql);
		$data = array();
		while( $row = $res->fetch( PDO::FETCH_ASSOC ) ){
			$nestedData['colname'] = $row['Col_Setup'];
			$nestedData['coldesc'] = $row['Col_Desc'];
			$data[] = $nestedData;
		}		
		$json_data = array(
            "colsetup"            => $data,
            );
		echo json_encode($json_data);
		break;
	// REF DOC
	case "getrefdoc" :
		if(isset($_GET['id'])){
			$param=$_GET['id'];
			$param=explode('_',$param);
		}
		$land_folder=$param[0];
		$ec_owner=$param[1];
		$pc_owner=$param[2];
		$cc_owner=$param[3];
		$cc_class_owner=$param[4];
		$sql="SELECT * FROM [dbo].[Trx_Split_Merge] WHERE Doc_Type='TNH' AND EC_Owner='$ec_owner' AND PC_Owner='$pc_owner' AND CC_Owner='$cc_owner' AND Class_CC_Owner='$cc_class_owner' AND (Land_Folder_Begin='$land_folder' OR Land_Folder_End='$land_folder')";
		$res=runSQL_srv_amecs($sql);
		$data = array();
		while( $row = $res->fetch( PDO::FETCH_ASSOC ) ){
			$nestedData['Land_Folder_Begin'] = $row['Land_Folder_Begin'];
			$nestedData['Land_Folder_End'] = $row['Land_Folder_End'];
			$data[] = $nestedData;
		}		
		$json_data = array(
            "refdoc"            => $data,
            );
		echo json_encode($json_data);
		break;
	// REF DOC
	case "datatanahheader_save" :
		//$timenow=date('Y-m-d H:i:s');
		$flag=$_POST['flagopr'];
		$da_loc='JKT01';
		$idfolder=$_POST['idfolder'];
		$areawide=$_POST['areawide'];
		$docno=$_POST['docno'];
		$nodin=$_POST['nodin'];
		$province=$_POST['province'];
		$citykab=$_POST['citykab'];
		$citykabname=$_POST['citykabname'];
		$kecname=$_POST['kecname'];
		$kelname=$_POST['kelname'];
		$pos = strpos((string)$_POST['rtrw'], "/");
		if ($pos !== false) {
		$rtrw=explode("/", (string)$_POST['rtrw']);
		}
		else{
			$rtrw=array('-','-');
		}
		$jalan=$_POST['jalan'];
		$kampung=$_POST['kampung'];
			$block=isset($_POST['block']) ? $_POST['block'] : '';
		//$ec_owner=$_POST['ecname'];
		$ec_loc=$_POST['ecname'];
		if(isset($_POST['pcname'])){
			//$pc_owner=$_POST['pcname'];
			$pc_loc=$_POST['pcname'];
		}
		else{
			//$pc_owner='-';
			$pc_loc='-';
		}
		$sli=$_POST['sli'];
		$locdoc=$_POST['locdoc'];
		$petabidangno=$_POST['petabidangno'];
		$tglterbit=$_POST['tglterbit'];
		$tglterbit = (strtotime($tglterbit) !== false) ? date("Y-m-d", strtotime($tglterbit)) : '1970-01-01';
		$tglmasaberlaku=$_POST['tglmsber'];
		$tglmasaberlaku = (strtotime($tglmasaberlaku) !== false) ? date("Y-m-d", strtotime($tglmasaberlaku)) : '1970-01-01';
		$issuedby='';
		$remarks=$_POST['remarks'];
		//$user='system';
		$errorheader=0;
		$errordetail=0;
		$errorattach=0;
		if($flag=='addnew'){
			$sqlidfolder="select max(Land_Folder) as idfolder from Trx_Land_Header where Doc_Type='TNH' and Land_Folder like 'T.".$ec_owner.".%'";
			$residfolder=runSQL_srv_amecs($sqlidfolder);
			$rowidfolder =  $residfolder->fetch( PDO::FETCH_ASSOC );
			if($rowidfolder['idfolder']=='') 
			{
				$idfolder = str_pad(1, 5, '0', STR_PAD_LEFT);
				$idfolder = "T.".$ec_owner.".".$idfolder;
			}
			else{
				$vrb = explode(".", (string)$rowidfolder['idfolder']);
				$idfolder = str_pad($vrb[2]+1, 5, '0', STR_PAD_LEFT);
				$idfolder = "T.".$ec_owner.".".$idfolder;
			}
			$dateins=date('Y-m-d H:i:s.u');
			//$sqlheader="insert into dbo.Trx_Land_Header values('TNH','$idfolder','DOC','$da_loc','001','Tanah','$nodin','$ec_owner','$pc_owner','$ec_loc','$pc_loc',";
			$sqlheader="insert into dbo.Trx_Land_Header values('TNH','$idfolder','$userEC','$userPC','$userCC','$userCC_Class','DOC','$da_loc','001','Tanah','$nodin','$ec_loc','$pc_loc',";
			$sqlheader.="'-','-','-','-','-','0','$sli',GETDATE(),'$jalan','$kampung','$kelname','$kecname','$kelname','$citykab','$citykabname','$rtrw[0]','$rtrw[1]','$province','$areawide','$petabidangno','-','$issuedby',";
			$sqlheader.="'$tglterbit','$tglmasaberlaku','$remarks','-','-','-','-','-','-','-','-',";
			$sqlheader.="'Holding','$docno','A','$user',GETDATE(),'$user',GETDATE())";
			//$sqlinsdaloc="insert into dbo.Trx_DA_Collection_Doc values('TNH','$idfolder','$userEC','$userPC','$userCC','$userCC_Class','$idfolder','DOC','JKT01','$dateins','A','$user',GETDATE(),'$user',GETDATE());";
			$sqlinsdaloc="insert into dbo.Trx_DA_Collection_Doc values('TNH','$idfolder','$userEC','$userPC','$userCC','$userCC_Class','DOC','JKT01',GETDATE(),'A','$user',GETDATE(),'$user',GETDATE());";
			//disabled because need at least 1 data pendukung to save Data Tanah
			/* try{
				runSQL_srv_amecs($sqlheader);				
			}
			catch(Exception $e) {
				$errorheader=1;
			}
			if($errorheader==0){
				//$idpooledinserted=insertid();
				//logsave('pooledspace',$idpooledinserted,'insert',$_SESSION['userlogin']);
				$response= 'Data tersimpan! '.";".$flag.";".$idfolder;
			}
			else{
				//$response= 'Error! Save Data Failed. Error Header = '.$errorheader.', Error Detail = '.$errordetail.', Error Attach = '.$errorattach.' sqlattach = '.$sqlattach;
				$response= 'Error! Save Data Failed';
				file_put_contents("uploads/sqlerror.txt", $sqlheader."\n", FILE_APPEND | LOCK_EX);
			} */
			
		}
		else if($flag=='update'){
			$sqlheader="update dbo.Trx_Land_Header set Land_EC_Loc=?,Land_PC_Loc=?,";
			$sqlheader.="Land_SLI=?,Land_Province=?,Land_City_Kab=?,Land_City_Kab_Name=?,Land_RT=?,Land_RW=?,";
			$sqlheader.="Land_Street=?,Land_Kampung=?,Land_Block=?,Land_Area=?,Land_Loc_Doc=?,Land_Field_Map_No=?,Land_DIN=?,";
			$sqlheader.="Land_Doc_No_DKM=?,Land_Issue_Date=?,Land_Expired_Date=?,Land_Cancel_Remarks=?,UU=?,DTU=GETDATE() where Doc_Type='TNH' and Land_Folder=?";
			$sqlheader_params=array($ec_loc,$pc_loc,$sli,$province,$citykab,$citykabname,$rtrw[0],$rtrw[1],$jalan,$kampung,$block,$areawide,$locdoc,$petabidangno,$nodin,$docno,$tglterbit,$tglmasaberlaku,$remarks,$user,$idfolder);
			//runSQL_srv_amecs($sqlheader);
			//$response=$sqlheader;
			try{
				// AUDIT TRAIL HEADER
				$stmt_cek_seqn = "SELECT AT_Seqn FROM [dbo].[Trx_DA_Audit_Trail] WHERE Doc_Type='TNH' AND Flow_Type='DOC' AND Doc_Code='$idfolder' ORDER BY AT_Seqn DESC";
				$query_cek_seqn = runSQL_srv_amecs($stmt_cek_seqn);
				$AT_Seqn = 0; // Default value if not set or null
				if ($result_cek_seqn = $query_cek_seqn->fetch(PDO::FETCH_ASSOC)) {
					$AT_Seqn = $result_cek_seqn['AT_Seqn'];
					if ($AT_Seqn === null) {
						$AT_Seqn = 0;
					}
					$AT_Seqn += 1;
				} else {
					$AT_Seqn = 1; // If no previous sequence, start from 1
				}
				if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
					$AT_Host = $_SERVER['HTTP_X_FORWARDED_FOR'];
				} else if (!empty($_SERVER['REMOTE_ADDR'])) {
					$AT_Host = $_SERVER['REMOTE_ADDR'];
				} else {
					$AT_Host = gethostbyname(gethostname());
				}
				$at_values = array('Doc_Type'=>'TNH','Flow_Type'=>'DOC','Doc_Code'=>$idfolder,'AT_Seqn'=>$AT_Seqn,'EC_Data'=>'ID01','PC_Data'=>'ID01001','CC_Data'=>$userCC,'Class_CC_Data'=>'1','Land_Loc'=>'JKT01','Land_EC_Loc'=>$ec_loc,'Land_PC_Loc'=>$pc_loc,'AT_User'=>$user,'AT_DB_Name'=>$app_name,'AT_Table_Name'=>'Trx_Land_Header','AT_Host'=>$AT_Host,'AT_Desc'=>'Update','AT_Action'=>'U','Sts_Record'=>'A','UE'=>$user,'UU'=>$user);
				// only use columns that exist in this database's Trx_DA_Audit_Trail
				$at_cols = array();
				foreach(runSQL_srv_amecs("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='Trx_DA_Audit_Trail'")->fetchAll(PDO::FETCH_COLUMN) as $cn){ $at_cols[$cn] = true; }
				$at_names = array(); $at_params = array(); $at_marks = array();
				foreach($at_values as $cn => $cv){
					if(isset($at_cols[$cn])){ $at_names[] = $cn; $at_marks[] = '?'; $at_params[] = $cv; }
				}
				foreach(array('AT_Date','DTE','DTU') as $cn){
					if(isset($at_cols[$cn])){ $at_names[] = $cn; $at_marks[] = 'GETDATE()'; }
				}
				$stmt_audit_trail = "INSERT INTO [dbo].[Trx_DA_Audit_Trail] (".implode(',',$at_names).") VALUES (".implode(',',$at_marks).")";
				// $sqlheader = $sqlheader.";".$stmt_audit_trail;
				// AUDIT TRAIL HEADER
					dbconnect_sql_amecs();
					$conn_sql_amecs->beginTransaction();
					$stmt_upd = $conn_sql_amecs->prepare($sqlheader);
					$stmt_upd->execute($sqlheader_params);
					if($stmt_upd->rowCount() < 1){
						throw new Exception('No row updated for '.$idfolder);
					}
					$conn_sql_amecs->prepare($stmt_audit_trail)->execute($at_params);
					$conn_sql_amecs->commit();
			}
			catch(Exception $e) {
				if(isset($conn_sql_amecs) && $conn_sql_amecs->inTransaction()){ $conn_sql_amecs->rollBack(); }
					file_put_contents("uploads/sqlerror.txt", date('c').' '.$e->getMessage().' | folder='.$idfolder.PHP_EOL, FILE_APPEND | LOCK_EX);
					$errorheader=1;
			}			
			//$sqldetail="insert into dbo.Trx_Land_Detail values('TNH','ID01.00116','BPS','008','Image_File',1,'Tmp_Col_Varchar1','Gambar Ukur / Gambar Situasi ',NULL,NULL,NULL,NULL,'-','OR','A','system',GETDATE(),'system',GETDATE())";
			//$sqlattach="insert into dbo.Trx_Land_Attach values('TNH','ID01.00116','PKM','001',1,'Issued_Year',1,'PBB','-','uploads/ID01.00116','PBB-1995','pdf','A','system',GETDATE(),'system',GETDATE())";
			if($errorheader==0){
				//$idpooledinserted=insertid();
				//logsave('pooledspace',$idpooledinserted,'insert',$_SESSION['userlogin']);
				$response= 'Data tersimpan! ';
			}
			else{
				//$response= 'Error! Save Data Failed. Error Header = '.$errorheader.', Error Detail = '.$errordetail.', Error Attach = '.$errorattach.' sqlattach = '.$sqlattach;
				$response= 'Error! Save Data Failed';
				file_put_contents("uploads/sqlerror.txt", $sqlheader."\n", FILE_APPEND | LOCK_EX);
			}
		}
		;break;
	case "datapermit_save" :
		// die;
		//$timenow=date('Y-m-d H:i:s');
		$flag=$_POST['flagopr'];
		$da_loc='JKT01';
		$idfolder=$_POST['idfolder'];
		$Land_Doc_Group=$_POST['dp_detail'];
		// $Land_Doc_Group_Name=$_POST['dp_detail_text'];
		$docno=$_POST['docno'];
		$docname=$_POST['docname'];
		$province=$_POST['province'];
		$citykab=$_POST['citykab'];
		$citykabname=$_POST['citykabname'];
		//$ec_owner=$_POST['ecname'];
		$ec_loc=$_POST['ecname'];
		// $ec_loc='JKT01';
		//$pc_owner=$_POST['pcname'];
		$pc_loc=isset($_POST['pcname'])?$_POST['pcname']:'-';
		$sli=$_POST['sli'];
		$issuedby=$_POST['issuedby'];
		$tglterbit=$_POST['tglterbit'];
		$tglterbit = date("Y-m-d", strtotime($tglterbit));
		$tglmasaberlaku=$_POST['tglmsber'];
		$tglmasaberlaku = date("Y-m-d", strtotime($tglmasaberlaku));
		$remarks=$_POST['remarks'];
		//$user='system';
		$errorheader=0;
		$errordetail=0;
		$errorattach=0;
		$idformat = 'P$E$N';
		$sep = ".";
		if($flag=='addnew'){
			$stmt_get_dp_detail ="	SELECT DP_Name FROM [dbo].[ST_Group_DP_Detail] 
									WHERE Doc_Type='PRB' 
									AND DP_Group_Code='TDC'
									AND DP_Detail_Code='$Land_Doc_Group'
									AND Sts_Record='A'";
			$query_get_dp_detail = runSQL_srv_amecs($stmt_get_dp_detail);
			WHILE($result_get_dp_detail = $query_get_dp_detail->fetch(PDO::FETCH_ASSOC)) {
				$DP_Name = $result_get_dp_detail['DP_Name'];
				
			}
			$sqlidfolder="select max(Land_Folder) as idfolder from Trx_Land_Header where Doc_Type='PRB' and Land_Folder like 'P.".$ec_loc.".%'";
			$residfolder=runSQL_srv_amecs($sqlidfolder);
			$rowidfolder =  $residfolder->fetch( PDO::FETCH_ASSOC );
			if($rowidfolder['idfolder']=='') 
			{
				$idfolder = str_pad(1, 5, '0', STR_PAD_LEFT);
				//$idfolder = "P.".$ec_loc.".".$idfolder;
				$idnum = str_replace('$E',$sep.$ec_loc,$idformat);
				$idnum = str_replace('$N',$sep.$idfolder,$idnum);
				$idfolder = "P.".$ec_loc.".".$idfolder;
				//$idfolder = $idnum;
			}
			else{
				$vrb = explode(".", (string)$rowidfolder['idfolder']);
				$idfolder = str_pad($vrb[2]+1, 5, '0', STR_PAD_LEFT);
				//$idfolder = "P.".$ec_loc.".".$idfolder;
				$idnum = str_replace('$E',$sep.$ec_loc,$idformat);
				$idnum = str_replace('$N',$sep.$idfolder,$idnum);
				$idfolder = "P.".$ec_loc.".".$idfolder;
				//$idfolder = $idnum;
			}
			// All uploads (regardless of module) are unified under the DA share, split per-userCC
			$doc_folder_permit = "P:\\\\ATTACHMENT\\DA";
			$doc_folder_permit_attach = "\\DA";
			if($dir_sep=="/"){
				//$targetDir = $doc_folder.'/DA_TEMP/'.$newDir.'/';
				$targetDir = $doc_folder_permit.$dir_sep.$userCC.$dir_sep.'PRB'.$dir_sep.$idfolder;
				$targetDir_attach = $doc_folder_permit_attach."\\".$userCC."\\PRB\\".$idfolder."\\"; // DB path must always use backslashes, e.g. \DA\ID01001710\PRB\P.XXX.00001\
			}
			else{
				$dir_sep = "\\";
				$targetDir = $doc_folder_permit.$dir_sep.$userCC.$dir_sep.'PRB'.$dir_sep.$idfolder;
				$targetDir_attach = $doc_folder_permit_attach."\\".$userCC."\\PRB\\".$idfolder."\\"; // DB path must always use backslashes, e.g. \DA\ID01001710\PRB\P.XXX.00001\
			}
			
			//$dateins=date('Y-m-d H:i:s.u');
			//$sqlheader="insert into dbo.Trx_Land_Header values('PRB','$idfolder','DOC','$da_loc','$Land_Doc_Group','$Land_Doc_Group_Name','','$ec_owner','$pc_owner','$ec_loc','$pc_loc',";
			//'$userEC','$userPC','$userCC','$userCC_Class'
			$sqlheader="insert into dbo.Trx_Land_Header values('PRB','$idfolder','$userEC','$userPC','$userCC','$userCC_Class','DOC','$da_loc','$Land_Doc_Group','$DP_Name','','$ec_loc','$pc_loc',";
			$sliUp = strtoupper(trim($sli)); // Floor/Cabinet/Drawer/Folder No are FK-constrained (ST_Floor...): derive from SLI like the bulk upload, not '-'
				if($sliUp == '' || $sliUp == '-'){ $floorsli = $cabinetsli = $drawersli = $foldersli = '-'; }
				else{ $floorsli = substr($sliUp, 0, 2); $cabinetsli = substr($sliUp, 2, 3); $drawersli = substr($sliUp, 5, 1); $foldersli = substr($sliUp, 6, 3); }
				$sqlheader.="'-','$da_loc','$floorsli','$cabinetsli','$drawersli','$foldersli','$sli',GETDATE(),'-','-','-','-','-','$citykab','$citykabname','-','-','$province','-','0','-','-','$issuedby',";
			//$sqlheader.="'$tglterbit 00:00:00.000','$tglmasaberlaku 00:00:00.000','-','-','-','-','-','-','-','-','-',";
			$sqlheader.="'$tglterbit','$tglmasaberlaku','$remarks','-','-','-','-','-','-','-','-',";
			$sqlheader.="'Holding','-','A','$user',GETDATE(),'$user',GETDATE())";
			//$sqlinsdaloc="insert into dbo.Trx_DA_Collection_Doc values('PRB','$idfolder','$userEC','$userPC','$userCC','$userCC_Class','$idfolder','DOC','JKT01','$dateins','A','$user',GETDATE(),'$user',GETDATE());";
			$sqlinsdaloc="insert into dbo.Trx_DA_Collection_Doc values('PRB','$idfolder','$userEC','$userPC','$userCC','$userCC_Class','DOC','JKT01',GETDATE(),'A','$user',GETDATE(),'$user',GETDATE());";
			try{
				// echo "Collection : ".$sqlinsdaloc."<br>";
				// echo "Header : ".$sqlheader."<br>";
				runSQL_srv_amecs($sqlinsdaloc);
				runSQL_srv_amecs($sqlheader);				
			}
			catch(Exception $e) {
				$errorheader=1;
				// Remove orphan collection row (it would also block reusing this folder id) and stop before detail/attach
				try{ runSQL_srv_amecs("delete from dbo.Trx_DA_Collection_Doc where Doc_Type='PRB' and Doc_Code='$idfolder'"); }catch(Exception $e2){}
				file_put_contents("uploads/sqlerror.txt", "ERROR: ".$e->getMessage()."\n", FILE_APPEND | LOCK_EX);
				file_put_contents("uploads/sqlerror.txt", $sqlinsdaloc."\n", FILE_APPEND | LOCK_EX);
				file_put_contents("uploads/sqlerror.txt", $sqlheader."\n", FILE_APPEND | LOCK_EX);
				echo "Error! Save Data Failed: ".$e->getMessage();
				break;
			}
			$sqldpcolumn="select Col_Name1,Col_Setup,Col_Desc from ST_DP_Column ";
			$sqldpcolumn.="where Doc_Type='PRB' and DP_Group_Code='TDC' and DP_Detail_Code='$Land_Doc_Group' order by Col_Order";
			$rescol = runSQL_srv_amecs($sqldpcolumn);
			//$targetDir = "P:\\\\ATTACHMENT\\DA\\".$idfolder;
			
			while($rowcol =  $rescol->fetch( PDO::FETCH_ASSOC )) {
				if($rowcol['Col_Setup']=='Tmp_Col_Varchar1')
				{
					//$sqldetail="insert into dbo.Trx_Land_Detail values('PRB','$idfolder','TDC','$Land_Doc_Group','".$rowcol['Col_Name1']."',1,'Tmp_Col_Varchar1','".$rowcol['Col_Desc']."','$docname',NULL,NULL,NULL,'-','OR','A','$user',GETDATE(),'$user',GETDATE())";
					//'$userEC','$userPC','$userCC','$userCC_Class'
					$sqldetail="insert into dbo.Trx_Land_Detail values('PRB','$userEC','$userPC','$userCC','$userCC_Class','$idfolder','TDC','$Land_Doc_Group','".$rowcol['Col_Name1']."',1,'Tmp_Col_Varchar1','".$rowcol['Col_Desc']."','$docname',NULL,NULL,NULL,'-','OR','I', 'A','$user',GETDATE(),'$user',GETDATE())";
					//$sqlattach="insert into dbo.Trx_Land_Attach values('PRB','$idfolder','TDC','$Land_Doc_Group',1,'".$rowcol['Col_Name1']."',1,'".$rowcol['Col_Desc']."','-','uploads/".$idfolder."',";
					//$sqlattach="insert into dbo.Trx_Land_Attach values('PRB','$idfolder','TDC','$Land_Doc_Group',1,'".$rowcol['Col_Name1']."',1,'".$rowcol['Col_Desc']."','-','P:\\\\".$idfolder."',";
					//$sqlattach="insert into dbo.Trx_Land_Attach values('PRB','$idfolder','TDC','$Land_Doc_Group',1,'".$rowcol['Col_Name1']."',1,'".$rowcol['Col_Desc']."','-','".$targetDir_attach."',";
					$sqlattach="insert into dbo.Trx_Land_Attach values('PRB','$idfolder','$userEC','$userPC','$userCC','$userCC_Class','TDC','$Land_Doc_Group',1,'".$rowcol['Col_Name1']."',1,'".$rowcol['Col_Desc']."','-','".$targetDir_attach."',";
				}
				else if($rowcol['Col_Setup']=='Tmp_Col_Varchar2')
				{
					//$sqldetail="insert into dbo.Trx_Land_Detail values('PRB','$idfolder','TDC','$Land_Doc_Group','".$rowcol['Col_Name1']."',1,'Tmp_Col_Varchar2','".$rowcol['Col_Desc']."','$docno',NULL,NULL,NULL,'-','OR','A','$user',GETDATE(),'$user',GETDATE())";
					$sqldetail="insert into dbo.Trx_Land_Detail values('PRB','$userEC','$userPC','$userCC','$userCC_Class','$idfolder','TDC','$Land_Doc_Group','".$rowcol['Col_Name1']."',1,'Tmp_Col_Varchar2','".$rowcol['Col_Desc']."','$docno',NULL,NULL,NULL,'-','OR','I', 'A','$user',GETDATE(),'$user',GETDATE())";
				}
				else if($rowcol['Col_Setup']=='Tmp_Col_Datetime1')
				{
					//$sqldetail="insert into dbo.Trx_Land_Detail values('PRB','$idfolder','TDC','$Land_Doc_Group','".$rowcol['Col_Name1']."',1,'Tmp_Col_Datetime1','".$rowcol['Col_Desc']."',NULL,NULL,NULL,'$tglterbit','-','OR','A','$user',GETDATE(),'$user',GETDATE())";
					$sqldetail="insert into dbo.Trx_Land_Detail values('PRB','$userEC','$userPC','$userCC','$userCC_Class','$idfolder','TDC','$Land_Doc_Group','".$rowcol['Col_Name1']."',1,'Tmp_Col_Datetime1','".$rowcol['Col_Desc']."',NULL,NULL,NULL,'$tglterbit','-','OR','I', 'A','$user',GETDATE(),'$user',GETDATE())";
				}
				try{
					// debug echo removed (it polluted the ajax response)
					runSQL_srv_amecs($sqldetail);										
				}
				catch(Exception $e) {
					$errordetail=1;
					file_put_contents("uploads/sqlerror.txt", $sqldetail."\n", FILE_APPEND | LOCK_EX);
				}
				//file_put_contents("uploads/sqlerror.txt", $sqldetail."\n", FILE_APPEND | LOCK_EX);
			}
			try{
				if($_FILES['permitfileupl']){
					$info = new SplFileInfo($_FILES["permitfileupl"]["name"]);
					$extn = $info->getExtension();
					//$targetDir = $_SERVER['DOCUMENT_ROOT']."/Document_Archive/uploads/".$idfolder;					
					//$targetDir = "uploads/".$idfolder;
					//$targetDir = "P:\\\\ATTACHMENT\\DA\\".$idfolder;
					$docgroupname=str_replace("/","-",$DP_Name);
					
					$filenamenew = $idfolder.'-'.$docgroupname;
					//$targetFilePath = $targetDir."/".$filenamenew.'.'.$extn;
					$targetFilePath = $targetDir.$dir_sep.$filenamenew.'.'.$extn;
					//$targetFile = $targetDir . basename((string)$_FILES["permitfileupl"]["name"]);
					if (!is_dir($targetDir)) {
						//chdir("uploads");
						mkdir($targetDir, 0755, true);
					}
					move_uploaded_file($_FILES["permitfileupl"]["tmp_name"], $targetFilePath);
					$sqlattach.="'$filenamenew','$extn','A','$user',GETDATE(),'$user',GETDATE())";
				
					/* if (file_exists($targetFilePath) && !is_dir($targetFilePath)) {
						$i = 0; 
						while(true){
							// Filename additional text
							$additional_txt = ($i>0) ? " ({$i})" : "";
				 
							// Temporary new filename
							$tempname = $filenamenew.$additional_txt.".".$extn;
							$insfilename = $filenamenew.$additional_txt;
				 
							// Checking Filename Duplicate
							if(is_file($targetDir."/".$tempname)){
								// If has duplicate
								$i++;
							}else{
								// Renew Filename
								$CHANGED_FILE_NAME = $tempname;
								// break the loop
								break;
							}
						}
						$targetFilePath = $targetDir."/".$CHANGED_FILE_NAME;
						$sqlattach.="'$targetDir','$insfilename','$extn','A','$user',GETDATE(),'$user',GETDATE())";
						move_uploaded_file($_FILES["permitfileupl"]["tmp_name"], $targetFilePath);
					}
					else{
						$sqlattach.="'$targetDir','$filenamenew','$extn','A','$user',GETDATE(),'$user',GETDATE())";
						move_uploaded_file($_FILES["permitfileupl"]["tmp_name"], $targetFilePath);
					} */
				}
				// echo "Attach :".$sqlattach."<br>";
				runSQL_srv_amecs($sqlattach);					
			}
			catch(Exception $e) {
				$errorattach=1;
				file_put_contents("uploads/sqlerror.txt", $sqlattach."\n", FILE_APPEND | LOCK_EX);
			}
		}
		else if($flag=='update'){
				// All SQL below runs in ONE transaction: before, the old detail/attach rows were deleted
				// first and the re-insert could fail afterwards (data lost, no rollback).
				$esc = function($v){ return str_replace("'", "''", (string)$v); };
				$sqlattach = '';
				$newFileMoves = null;
				try{
					// Keep the folder's original owner (don't re-own it to whoever edits it)
					$rowown = runSQL_srv_amecs("select Land_EC_Owner,Land_PC_Owner,Land_CC_Owner,Land_Class_CC_Owner from dbo.Trx_Land_Header where Doc_Type='PRB' and Land_Folder='".$esc($idfolder)."'")->fetch(PDO::FETCH_ASSOC);
					if(!$rowown){ throw new Exception("Folder $idfolder tidak ditemukan"); }
					$ownEC=$rowown['Land_EC_Owner']; $ownPC=$rowown['Land_PC_Owner']; $ownCC=$rowown['Land_CC_Owner']; $ownClass=$rowown['Land_Class_CC_Owner'];
					$DP_Name = get_DP_Detail_Name('PRB','TDC',$Land_Doc_Group);
					$tglmsberRaw = trim((string)$_POST['tglmsber']);
					if($tglmsberRaw=='' || $tglmsberRaw=='-'){ $tglmasaberlaku='1900-01-01'; }
					$vDocname=$esc($docname); $vDocno=$esc($docno); $vRemarks=$esc($remarks); $vIssued=$esc($issuedby);
					$vSli=$esc($sli); $vCityName=$esc($citykabname); $vProvince=$esc($province); $vDPName=$esc($DP_Name);

					// Existing attachment of this folder (looked up by folder only, the document type may be changing)
					$existingfile = runSQL_srv_amecs("select File_Path,Attach_File_Name,File_Ext from dbo.Trx_Land_Attach where Doc_Type='PRB' and Land_Folder='".$esc($idfolder)."' and Detail_Seqn=1")->fetch(PDO::FETCH_ASSOC);
					$attach_root = "P:\\ATTACHMENT";
					$db_path = "\\DA\\".$ownCC."\\PRB\\".$idfolder."\\";
					$targetDir = $attach_root.$db_path;
					$hasNewFile = isset($_FILES['permitfileupl']) && $_FILES['permitfileupl']['error']===UPLOAD_ERR_OK && is_uploaded_file($_FILES['permitfileupl']['tmp_name']);
					if($hasNewFile){
						$extn = (new SplFileInfo($_FILES['permitfileupl']['name']))->getExtension();
					}
					else if($existingfile){
						$extn = $existingfile['File_Ext'];
					}
					else{
						$extn = '';
					}
					$filenamenew = $idfolder.'-'.str_replace("/","-",$DP_Name);

					dbconnect_sql_amecs_trans();
					$conn_sql_amecs_trans->beginTransaction();
					$conn_sql_amecs_trans->query("update dbo.Trx_Land_Header set Land_Doc_Group='$Land_Doc_Group',Land_Doc_Group_Name='$vDPName',Land_EC_Loc='$ec_loc',Land_PC_Loc='$pc_loc',Land_SLI='$vSli',Land_Province='$vProvince',Land_City_Kab='$citykab',Land_City_Kab_Name='$vCityName',Land_Issue_By='$vIssued',Land_Issue_Date='$tglterbit',Land_Expired_Date='$tglmasaberlaku',Land_Cancel_Remarks='$vRemarks',UU='$user',DTU=GETDATE() where Doc_Type='PRB' and Land_Folder='$idfolder'");
					$conn_sql_amecs_trans->query("delete from dbo.Trx_Land_Attach where Land_Folder='$idfolder' and Doc_Type='PRB'");
					$conn_sql_amecs_trans->query("delete from dbo.Trx_Land_Detail where Land_Folder='$idfolder' and Doc_Type='PRB'");
					$rescol = $conn_sql_amecs_trans->query("select Col_Name1,Col_Setup,Col_Desc from ST_DP_Column where Doc_Type='PRB' and DP_Group_Code='TDC' and DP_Detail_Code='$Land_Doc_Group' order by Col_Order");
					$attachCol = null;
					while($rowcol = $rescol->fetch(PDO::FETCH_ASSOC)){
						$sqldetail = '';
						$cn = $esc($rowcol['Col_Name1']); $cd = $esc($rowcol['Col_Desc']);
						if($rowcol['Col_Setup']=='Tmp_Col_Varchar1'){
							$attachCol = $rowcol;
							$sqldetail="insert into dbo.Trx_Land_Detail values('PRB','$ownEC','$ownPC','$ownCC','$ownClass','$idfolder','TDC','$Land_Doc_Group','$cn',1,'Tmp_Col_Varchar1','$cd','$vDocname',NULL,NULL,NULL,'-','OR','I','A','$user',GETDATE(),'$user',GETDATE())";
						}
						else if($rowcol['Col_Setup']=='Tmp_Col_Varchar2'){
							$sqldetail="insert into dbo.Trx_Land_Detail values('PRB','$ownEC','$ownPC','$ownCC','$ownClass','$idfolder','TDC','$Land_Doc_Group','$cn',1,'Tmp_Col_Varchar2','$cd','$vDocno',NULL,NULL,NULL,'-','OR','I','A','$user',GETDATE(),'$user',GETDATE())";
						}
						else if($rowcol['Col_Setup']=='Tmp_Col_Datetime1'){
							$sqldetail="insert into dbo.Trx_Land_Detail values('PRB','$ownEC','$ownPC','$ownCC','$ownClass','$idfolder','TDC','$Land_Doc_Group','$cn',1,'Tmp_Col_Datetime1','$cd',NULL,NULL,NULL,'$tglterbit','-','OR','I','A','$user',GETDATE(),'$user',GETDATE())";
						}
						if($sqldetail!==''){ $conn_sql_amecs_trans->query($sqldetail); }
					}
					if($attachCol && $extn!==''){
						$sqlattach="insert into dbo.Trx_Land_Attach values('PRB','$idfolder','$ownEC','$ownPC','$ownCC','$ownClass','TDC','$Land_Doc_Group',1,'".$esc($attachCol['Col_Name1'])."',1,'".$esc($attachCol['Col_Desc'])."','-','$db_path','".$esc($filenamenew)."','$extn','A','$user',GETDATE(),'$user',GETDATE())";
						$conn_sql_amecs_trans->query($sqlattach);
					}
					$conn_sql_amecs_trans->commit();
					dbclose_sql_amecs_trans();

					// Physical file, only after the DB commit succeeded
					if($extn!==''){
						if(!is_dir($targetDir)){ mkdir($targetDir, 0755, true); }
						$targetFilePath = $targetDir.$filenamenew.'.'.$extn;
						$oldFilePath = $existingfile ? $attach_root.$existingfile['File_Path'].$existingfile['Attach_File_Name'].'.'.$existingfile['File_Ext'] : '';
						if($hasNewFile){
							if($oldFilePath!=='' && is_file($oldFilePath)){
								$bak = $oldFilePath.'.bak';
								if(is_file($bak)){ @unlink($bak); }
								@rename($oldFilePath, $bak);
							}
							move_uploaded_file($_FILES['permitfileupl']['tmp_name'], $targetFilePath);
						}
						else if($oldFilePath!=='' && is_file($oldFilePath) && strcasecmp($oldFilePath,$targetFilePath)!==0){
							rename($oldFilePath, $targetFilePath);
						}
					}
				}
				catch(Exception $e){
					global $conn_sql_amecs_trans;
					if(isset($conn_sql_amecs_trans) && $conn_sql_amecs_trans && $conn_sql_amecs_trans->inTransaction()){ $conn_sql_amecs_trans->rollBack(); }
					$errorheader=1;
					$sqlattach = $e->getMessage();
					file_put_contents("uploads/sqlerror.txt", date('Y-m-d H:i:s')." UPDATE ERROR ".$idfolder.": ".$e->getMessage()."\n", FILE_APPEND | LOCK_EX);
				}
			}
						if(($errorheader==0)&&($errordetail==0)&&($errorattach==0)){
			//$idpooledinserted=insertid();
			//logsave('pooledspace',$idpooledinserted,'insert',$_SESSION['userlogin']);
			if($flag=='addnew'){
				$response= 'Data tersimpan! '.";".$flag.";".$idfolder;
			}
			else{
				/* if($_FILES['permitfileupl']){
					$response= 'Data tersimpan dengan file baru! ';
				}
				else{
					$response= 'Data tersimpan! ';
				} */
				$response= 'Data tersimpan! ';
			}
		}
		else{
			$response= 'Error! Save Data Failed. Error Header = '.$errorheader.', Error Detail = '.$errordetail.', Error Attach = '.$errorattach.' sqlattach = '.$sqlattach;
			//$response= 'Error! Save Data Failed';
			//file_put_contents("uploads/sqlerror.txt", $sqlattach."\n", FILE_APPEND | LOCK_EX);
		}
		/* $sqlcheck="select * from pooledspace where pooledspaceno='".$_POST['pooledspaceno_add']."' and lower(trim(pooledspacename))='".$_POST['pooledspacename_add']."' and profitcenterid=".$_POST['profitcenteridadd'];
		$rescheck=runSQL($sqlcheck); */
		/* if(mysqli_num_rows($rescheck)<=0){
			if(runSQL($savedata)){
				$idpooledinserted=insertid();
				logsave('pooledspace',$idpooledinserted,'insert',$_SESSION['userlogin']);
				$response= 'Data tersimpan! ';
			}
			else{
				$response= 'Error! Save Data Failed';
			}
		}
		else{
			$response= 'Error! Data already exist! ';
		} */
		;break;
	case "testdata" :
		$targetDir = "uploads/testfolder";
		//$targetDir = "P:\\\\".$idfolder;
		//$i=0;
		if ( ! is_dir($targetDir)) {
			mkdir($targetDir);
		}
		$myFiles=$_FILES['fileList'];
		for($i=0; $i<count($myFiles['name']); $i++){
			$targetFilePath = $targetDir."/".basename($myFiles["name"][$i]);
			move_uploaded_file($myFiles["tmp_name"][$i], $targetFilePath);
		}
		;break;
	case "saveaddtanah" :
		//$timenow=date('Y-m-d H:i:s');
		$da_loc='JKT01';		
		$areawide = (isset($_POST['areawide']) && $_POST['areawide'] !== '') ? $_POST['areawide'] : 0;
		$docno=$_POST['docno']?$_POST['docno']:'';
		$nodin=$_POST['nodin']?$_POST['nodin']:'';
		$province=isset($_POST['province'])?$_POST['province']:'';
		$citykab=$_POST['citykab']?$_POST['citykab']:'';
		$citykabname=isset($_POST['citykabname'])?$_POST['citykabname']:'';
		$kecname=isset($_POST['kecname'])?$_POST['kecname']:'';
		$kelname=isset($_POST['kelname'])?$_POST['kelname']:'';
		$block=isset($_POST['block'])?$_POST['block']:'';
		$pos = strpos((string)$_POST['rtrw'], "/");
		if ($pos !== false) {
		$rtrw=explode("/", (string)$_POST['rtrw']);
		}
		else{
			$rtrw=array('-','-');
		}
		$jalan=isset($_POST['jalan'])?$_POST['jalan']:'';
		$kampung=isset($_POST['kampung'])?$_POST['kampung']:'';
		//$ec_owner=$_POST['ecnameaddtanah'];
		$ec_loc=$_POST['ecnameaddtanah'];
		if(isset($_POST['pcname'])){
			//$pc_owner=$_POST['pcname'];
			$pc_loc=$_POST['pcname'];
		}
		else{
			//$pc_owner='-';
			$pc_loc='-';
		}
		$sli=isset($_POST['sli'])?$_POST['sli']:'-';
		$locdoc=isset($_POST['locdoc'])?$_POST['locdoc']:'';
		$petabidangno=isset($_POST['petabidangno'])?$_POST['petabidangno']:'';
		$tglterbit=isset($_POST['tglterbit'])?$_POST['tglterbit']:'';
		//$tglterbit = date("Y-m-d", strtotime($tglterbit));
		$tglmasaberlaku=isset($_POST['tglmsber'])?$_POST['tglmsber']:'';
		//$tglmasaberlaku = date("Y-m-d", strtotime($tglmasaberlaku));
		$remarks=$_POST['remarks']?$_POST['remarks']:'';
		$groupcode=isset($_POST['groupcode'])?$_POST['groupcode']:'';
		$detailcode=isset($_POST['detailcode'])?$_POST['detailcode']:'';
		$colvarchar1=isset($_POST['colvarchar1'])?$_POST['colvarchar1']:'';
		$colvarchar2=isset($_POST['colvarchar2'])?$_POST['colvarchar2']:'';
		$coldatetime1=isset($_POST['coldatetime1'])?$_POST['coldatetime1']:'';
		$coldatetime2=isset($_POST['coldatetime2'])?$_POST['coldatetime2']:'';
		if(is_array($coldatetime1)){
			foreach($coldatetime1 as $dpidx=>$dpval){
				if($dpval<>''){
					$dpdt = DateTime::createFromFormat('d-m-Y', $dpval);
					$coldatetime1[$dpidx] = $dpdt ? $dpdt->format('Y-m-d') : '';
				}
			}
		}
		if(is_array($coldatetime2)){
			foreach($coldatetime2 as $dpidx=>$dpval){
				if($dpval<>''){
					$dpdt = DateTime::createFromFormat('d-m-Y', $dpval);
					$coldatetime2[$dpidx] = $dpdt ? $dpdt->format('Y-m-d') : '';
				}
			}
		}
		$colnumeric1=isset($_POST['colnumeric1'])?$_POST['colnumeric1']:'';
		$origdoc=isset($_POST['origdoc'])?$_POST['origdoc']:'';
		$remarksDP=isset($_POST['Remarks'])?$_POST['Remarks']:'';
		$docno=sqlesc($docno);
		$nodin=sqlesc($nodin);
		$province=sqlesc($province);
		$citykab=sqlesc($citykab);
		$citykabname=sqlesc($citykabname);
		$kecname=sqlesc($kecname);
		$kelname=sqlesc($kelname);
		$block=sqlesc($block);
		$rtrw=sqlesc($rtrw);
		$jalan=sqlesc($jalan);
		$kampung=sqlesc($kampung);
		$ec_loc=sqlesc($ec_loc);
		$pc_loc=sqlesc($pc_loc);
		$sli=sqlesc($sli);
		$locdoc=sqlesc($locdoc);
		$petabidangno=sqlesc($petabidangno);
		$remarks=sqlesc($remarks);
		$groupcode=sqlesc($groupcode);
		$detailcode=sqlesc($detailcode);
		$colvarchar1=sqlesc($colvarchar1);
		$colvarchar2=sqlesc($colvarchar2);
		$origdoc=sqlesc($origdoc);
		$remarksDP=sqlesc($remarksDP);
		//file_put_contents("uploads/Remarks.txt", $remarksDP."\n", FILE_APPEND | LOCK_EX);
		/* $groupcode=explode(',',$groupcode);
		$detailcode=explode(',',$detailcode);
		$colvarchar1=explode(',',$colvarchar1);
		$colvarchar2=explode(',',$colvarchar2);
		$coldatetime1=explode(',',$coldatetime1);
		$coldatetime2=explode(',',$coldatetime2);
		$colnumeric1=explode(',',$colnumeric1);
		$origdoc=explode(',',$origdoc);
		$remarksDP=explode(',',$remarksDP); */
		$issuedby='';
		//$user='system';
		$errorheader=0;
		$errordetail=0;
		$errorattach=0;
		$idformat = 'T$E$N';
		$sep = ".";
		$SLI=strtoupper($sli);
		if($SLI<>'-'){
			$da_loc='JKT01';
			$floorsli = substr($SLI, 0, 2);
			$cabinetsli = substr($SLI, 2, 3);
			$drawersli = substr($SLI, 5, 1);
			$foldersli = substr($SLI, 6, 3);
		}
		else{
			$da_loc=$SLI;
			$floorsli = $SLI;
			$cabinetsli = $SLI;
			$drawersli = $SLI;
			$foldersli = $SLI;
		}
		//if($flag=='addnew'){
			$sqlidfolder="select max(Land_Folder) as idfolder from Trx_Land_Header where Doc_Type='TNH' and Land_Folder like 'T.".$ec_loc.".%'";
			$residfolder=runSQL_srv_amecs($sqlidfolder);
			$rowidfolder =  $residfolder->fetch( PDO::FETCH_ASSOC );
			if($rowidfolder['idfolder']=='') 
			{
				$idfolder = str_pad(1, 5, '0', STR_PAD_LEFT);
				//$idfolder = "T.".$ec_loc.".".$idfolder;
				$idnum = str_replace('$E',$sep.$ec_loc,$idformat);
				$idnum = str_replace('$N',$sep.$idfolder,$idnum);
				$idfolder = "T.".$ec_loc.".".$idfolder;
				//$idfolder = $idnum;
			}
			else{
				$vrb = explode(".", (string)$rowidfolder['idfolder']);
				$idfolder = str_pad($vrb[2]+1, 5, '0', STR_PAD_LEFT);
				//$idfolder = "T.".$ec_loc.".".$idfolder;
				$idnum = str_replace('$E',$sep.$ec_loc,$idformat);
				$idnum = str_replace('$N',$sep.$idfolder,$idnum);
				$idfolder = "T.".$ec_loc.".".$idfolder;
				//$idfolder = $idnum;
			}
			if ($tglterbit) {
				$dt = DateTime::createFromFormat('d-m-Y', $tglterbit);
				if (!$dt) {
					$dt = DateTime::createFromFormat('d M Y', $tglterbit);
				}
				if ($dt) {
					$tglterbit = $dt->format('Y-m-d');
				} else {
					$tglterbit = null;
				}
			}
			if ($tglmasaberlaku) {
				$dt = DateTime::createFromFormat('d-m-Y', $tglmasaberlaku);
				if (!$dt) {
					$dt = DateTime::createFromFormat('d M Y', $tglmasaberlaku);
				}
				if ($dt) {
					$tglmasaberlaku = $dt->format('Y-m-d');
				} else {
					$tglmasaberlaku = null;
				}
			}
			$dateins=date('Y-m-d H:i:s.u');
			//$sqlheader="insert into dbo.Trx_Land_Header values('TNH','$idfolder','DOC','$da_loc','001','Tanah','$nodin','$ec_owner','$pc_owner','$ec_loc','$pc_loc',";
			$sqlheader="insert into dbo.Trx_Land_Header values('TNH','$idfolder','$userEC','$userPC','$userCC','$userCC_Class','DOC','$da_loc','001','Tanah','$nodin','$ec_loc','$pc_loc',";
			$sqlheader.="'-','$da_loc','".$floorsli."','".$cabinetsli."','".$drawersli."','".$foldersli."','$SLI',GETDATE(),'$jalan','$kampung','$kelname','$kecname','$kelname','$citykab','$citykabname','$rtrw[0]','$rtrw[1]','$province','$block','$areawide','$petabidangno','-','$issuedby',";
			$sqlheader.="'$tglterbit','$tglmasaberlaku','$remarks','-','-','-','-','-','-','-','-',";
			$sqlheader.="'Holding','$docno','A','$user',GETDATE(),'$user',GETDATE())";
			//$sqlinsdaloc="insert into dbo.Trx_DA_Collection_Doc values('TNH','$idfolder','$userEC','$userPC','$userCC','$userCC_Class','$idfolder','DOC','JKT01','$dateins','A','$user',GETDATE(),'$user',GETDATE());";
			$sqlinsdaloc="insert into dbo.Trx_DA_Collection_Doc values('TNH','$idfolder','$userEC','$userPC','$userCC','$userCC_Class','DOC','JKT01',GETDATE(),'A','$user',GETDATE(),'$user',GETDATE());";
			try{
				dbconnect_sql_amecs();
				$conn_sql_amecs->beginTransaction();
				$conn_sql_amecs->exec($sqlinsdaloc);
				$conn_sql_amecs->exec($sqlheader);
				$conn_sql_amecs->commit();
			}
			catch(Exception $e) {
				if($conn_sql_amecs->inTransaction()){
					$conn_sql_amecs->rollBack();
				}
				$errorheader=1;
				file_put_contents("uploads/sqlerror.txt", date('Y-m-d H:i:s')." HEADER ERROR: ".$e->getMessage()."\n".$sqlinsdaloc."\n".$sqlheader."\n", FILE_APPEND | LOCK_EX);
			}
			if($errorheader==1){
				$response = 'Error! Save Data Failed';
				break;
			}
			
			/* try{
				runSQL_srv_amecs($sqlheader);				
			}
			catch(Exception $e) {
				$errorheader=1;
			}
			if($errorheader==0){
				//$idpooledinserted=insertid();
				//logsave('pooledspace',$idpooledinserted,'insert',$_SESSION['userlogin']);
				$response= 'Data tersimpan! '.";".$flag.";".$idfolder;
			}
			else{
				//$response= 'Error! Save Data Failed. Error Header = '.$errorheader.', Error Detail = '.$errordetail.', Error Attach = '.$errorattach.' sqlattach = '.$sqlattach;
				$response= 'Error! Save Data Failed';
				file_put_contents("uploads/sqlerror.txt", $sqlheader."\n", FILE_APPEND | LOCK_EX);
			} */
			
		//}
		//$targetDir = "uploads/$idfolder";
		//$targetDir = "P:\\\\ATTACHMENT\\DA\\".$idfolder;
		if($dir_sep=="/"){
			//$targetDir = $doc_folder.'/DA_TEMP/'.$newDir.'/';
			$targetDir = $doc_folder.$dir_sep.$userCC.$dir_sep.'TNH'.$dir_sep.$idfolder;
		}
		else{
			$dir_sep = "\\";
			$targetDir = $doc_folder.$dir_sep.$userCC.$dir_sep.'TNH'.$dir_sep.$idfolder;
		}
		//$i=0;
		if ( ! is_dir($targetDir)) {
			mkdir($targetDir, 0777, true);
		}
		$myFiles=$_FILES['fileList'];
		$sqldetail=array();
		//$sqldet="";
		for($i=0; $i<count($myFiles['name']); $i++){
			//$pointer=$i;
			$resdpcol=get_All_DP_Column('TNH',$groupcode[$i],$detailcode[$i]);
			$y=0;
			$seqn=$i+1;
			while($rowdpcol = $resdpcol->fetch( PDO::FETCH_ASSOC )){
				//$response=$rowdpcol['Col_Setup'];
				if($rowdpcol['Col_Setup']=='Tmp_Col_Varchar1'){
					//$sqldetail[$i][$y]="insert into dbo.Trx_Land_Detail values('TNH','$idfolder','$groupcode[$i]','$detailcode[$i]','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."','$colvarchar1[$i]',NULL,NULL,NULL,'-','OR','A','$user',GETDATE(),'$user',GETDATE())";
					//if(($rowdpcol['Col_Detail_Value']=='Y')&&($rowdpcol['Col_Main']=='Y')){
					if($rowdpcol['Col_Main']=='Y'){
						$sqldetail[$i][$y]="insert into dbo.Trx_Land_Detail values('TNH','$userEC','$userPC','$userCC','$userCC_Class','$idfolder','$groupcode[$i]','$detailcode[$i]','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."','$colvarchar1[$i]',NULL,NULL,NULL,'".$remarksDP[$i]."','".$origdoc[$i]."', 'I', 'A','$user',GETDATE(),'$user',GETDATE())";
					}
					else{
						$sqldetail[$i][$y]="insert into dbo.Trx_Land_Detail values('TNH','$userEC','$userPC','$userCC','$userCC_Class','$idfolder','$groupcode[$i]','$detailcode[$i]','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."','$colvarchar1[$i]',NULL,NULL,NULL,'-','".$origdoc[$i]."', 'I', 'A','$user',GETDATE(),'$user',GETDATE())";
						
					}
				}
				else if($rowdpcol['Col_Setup']=='Tmp_Col_Varchar2'){
					//$sqldetail[$i][$y]="insert into dbo.Trx_Land_Detail values('TNH','$idfolder','$groupcode[$i]','$detailcode[$i]','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."','$colvarchar2[$i]',NULL,NULL,NULL,'-','OR', 'I', 'A','$user',GETDATE(),'$user',GETDATE())";
					//if(($rowdpcol['Col_Detail_Value']=='Y')&&($rowdpcol['Col_Main']=='Y')){
					if($rowdpcol['Col_Main']=='Y'){
						$sqldetail[$i][$y]="insert into dbo.Trx_Land_Detail values('TNH','$userEC','$userPC','$userCC','$userCC_Class','$idfolder','$groupcode[$i]','$detailcode[$i]','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."','$colvarchar2[$i]',NULL,NULL,NULL,'".$remarksDP[$i]."','".$origdoc[$i]."', 'I', 'A','$user',GETDATE(),'$user',GETDATE())";
					}
					else{
						$sqldetail[$i][$y]="insert into dbo.Trx_Land_Detail values('TNH','$userEC','$userPC','$userCC','$userCC_Class','$idfolder','$groupcode[$i]','$detailcode[$i]','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."','$colvarchar2[$i]',NULL,NULL,NULL,'-','".$origdoc[$i]."', 'I', 'A','$user',GETDATE(),'$user',GETDATE())";
					}
				}
				else if($rowdpcol['Col_Setup']=='Tmp_Col_Datetime1'){
					//$sqldetail[$i][$y]="insert into dbo.Trx_Land_Detail values('TNH','$idfolder','$groupcode[$i]','$detailcode[$i]','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."',NULL,NULL,NULL,'$coldatetime1[$i]','-','OR', 'I', 'A','$user',GETDATE(),'$user',GETDATE())";
					//if(($rowdpcol['Col_Detail_Value']=='Y')&&($rowdpcol['Col_Main']=='Y')){
					if($rowdpcol['Col_Main']=='Y'){
						$sqldetail[$i][$y]="insert into dbo.Trx_Land_Detail values('TNH','$userEC','$userPC','$userCC','$userCC_Class','$idfolder','$groupcode[$i]','$detailcode[$i]','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."',NULL,NULL,NULL,'$coldatetime1[$i]','".$remarksDP[$i]."','".$origdoc[$i]."', 'I', 'A','$user',GETDATE(),'$user',GETDATE())";
					}
					else{
						$sqldetail[$i][$y]="insert into dbo.Trx_Land_Detail values('TNH','$userEC','$userPC','$userCC','$userCC_Class','$idfolder','$groupcode[$i]','$detailcode[$i]','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."',NULL,NULL,NULL,'$coldatetime1[$i]','-','".$origdoc[$i]."', 'I', 'A','$user',GETDATE(),'$user',GETDATE())";
					}
				}
				else if($rowdpcol['Col_Setup']=='Tmp_Col_Datetime2'){
					//$sqldetail[$i][$y]="insert into dbo.Trx_Land_Detail values('TNH','$idfolder','$groupcode[$i]','$detailcode[$i]','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."',NULL,NULL,NULL,'$coldatetime2[$i]','-','OR', 'I', 'A','$user',GETDATE(),'$user',GETDATE())";
					//if(($rowdpcol['Col_Detail_Value']=='Y')&&($rowdpcol['Col_Main']=='Y')){
					if($rowdpcol['Col_Main']=='Y'){
						$sqldetail[$i][$y]="insert into dbo.Trx_Land_Detail values('TNH','$userEC','$userPC','$userCC','$userCC_Class','$idfolder','$groupcode[$i]','$detailcode[$i]','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."',NULL,NULL,NULL,'$coldatetime2[$i]','".$remarksDP[$i]."','".$origdoc[$i]."', 'I', 'A','$user',GETDATE(),'$user',GETDATE())";
					}
					else{
						$sqldetail[$i][$y]="insert into dbo.Trx_Land_Detail values('TNH','$userEC','$userPC','$userCC','$userCC_Class','$idfolder','$groupcode[$i]','$detailcode[$i]','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."',NULL,NULL,NULL,'$coldatetime2[$i]','-','".$origdoc[$i]."', 'I', 'A','$user',GETDATE(),'$user',GETDATE())";
					}
				}
				else if($rowdpcol['Col_Setup']=='Tmp_Col_Numeric1'){
					//$sqldetail[$i][$y]="insert into dbo.Trx_Land_Detail values('TNH','$idfolder','$groupcode[$i]','$detailcode[$i]','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."',NULL,NULL,$colnumeric1[$i],NULL,'-','OR', 'I', 'A','$user',GETDATE(),'$user',GETDATE())";
					//if(($rowdpcol['Col_Detail_Value']=='Y')&&($rowdpcol['Col_Main']=='Y')){
					if($rowdpcol['Col_Main']=='Y'){
						$sqldetail[$i][$y]="insert into dbo.Trx_Land_Detail values('TNH','$userEC','$userPC','$userCC','$userCC_Class','$idfolder','$groupcode[$i]','$detailcode[$i]','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."',NULL,NULL,$colnumeric1[$i],NULL,'".$remarksDP[$i]."','".$origdoc[$i]."', 'I', 'A','$user',GETDATE(),'$user',GETDATE())";
					}
					else{
						$sqldetail[$i][$y]="insert into dbo.Trx_Land_Detail values('TNH','$userEC','$userPC','$userCC','$userCC_Class','$idfolder','$groupcode[$i]','$detailcode[$i]','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."',NULL,NULL,$colnumeric1[$i],NULL,'-','".$origdoc[$i]."', 'I', 'A','$user',GETDATE(),'$user',GETDATE())";
					}
				}				
				try{
					runSQL_srv_amecs($sqldetail[$i][$y]);
					//file_put_contents("uploads/sqldet.txt", $sqldetail[$i][$y]."\n", FILE_APPEND | LOCK_EX);
				}
				catch(Exception $e) {
					$errordetail=1;
					file_put_contents("uploads/sqlerror.txt", $sqldetail[$i][$y]."\n", FILE_APPEND | LOCK_EX);
				}
				$y++;
			}
			$ref['Tmp_Col_Varchar1']=$colvarchar1[$i];
			$ref['Tmp_Col_Varchar2']=$colvarchar2[$i];
			$ref['Tmp_Col_Datetime1']=$coldatetime1[$i];
			$ref['Tmp_Col_Datetime2']=$coldatetime2[$i];
			$ref['Tmp_Col_Numeric1']=$colnumeric1[$i];
			$cols=get_Attach_ColName('TNH',$groupcode[$i],$detailcode[$i]);
			$colname=$cols['Col_Name1'];
			$ndcgrp=get_DP_Detail_Name('TNH',$groupcode[$i],$detailcode[$i]);
			$ndcgrp=str_replace("/","-",$ndcgrp);
			$filename=basename((string)$myFiles["name"][$i]);
			$filename=str_replace("%20"," ",$filename);
			$info = new SplFileInfo($filename);
			$ext = $info->getExtension();
			$filenamereal = $info->getBasename('.'.$info->getExtension());
			$newfilename=get_rename_format('TNH',$groupcode[$i],$detailcode[$i]);
			if(preg_match_all('/{(.*?)}/', $newfilename, $tmptxt)){
				foreach($tmptxt[1] as $intxt){
					$colref=get_Col_Excel_EQ($intxt);
					$newfilename=findReplaceBrace($newfilename, $intxt, $ref[$colref]);
				}
				$filenamenew=$newfilename;
			}
			else{
				$filenamenew=$newfilename;
			}
			$filenamenew=preg_replace('/[\\\\\/:*?"<>|]/', '-', $filenamenew);
			//$filenamenew=$filenamenew.'.'.$ext;
			//$targetFilePath = $targetDir."/".$filenamenew.'.'.$ext;
			$targetFilePath = $targetDir.$dir_sep.$filenamenew.'.'.$ext;
			if (file_exists($targetFilePath) && !is_dir($targetFilePath)) {
				$x = 0; 
				while(true){
					// Filename additional text
					$additional_txt = ($x>0) ? " ({$x})" : "";
		 
					// Temporary new filename
					$tempname = $filenamenew.$additional_txt.".".$ext;
					$tmpfile = $filenamenew.$additional_txt;
		 
					// Checking Filename Duplicate
					if(is_file($targetDir."/".$tempname)){
						// If has duplicate
						$x++;
					}else{
						// Renew Filename
						$CHANGED_FILE_NAME = $tempname;
						$newfilename = $tmpfile;
						// break the loop
						break;
					}
				}
				//$targetFilePath = $targetDir."/".$CHANGED_FILE_NAME;
				$targetFilePath = $targetDir.$dir_sep.$CHANGED_FILE_NAME;
			}			
			$File_Path_New = "\\DA\\".$userCC."\\TNH\\".$idfolder."\\";
			//$sqlattach[$i]="insert into dbo.Trx_Land_Attach values('TNH','$idfolder','$groupcode[$i]','$detailcode[$i]',$seqn,'$colname',1,'$ndcgrp','-','$targetDir','$newfilename','$ext','A','$user',GETDATE(),'$user',GETDATE())";
			$sqlattach[$i]="insert into dbo.Trx_Land_Attach values('TNH','$idfolder','$userEC','$userPC','$userCC','$userCC_Class','$groupcode[$i]','$detailcode[$i]',$seqn,'$colname',1,'$ndcgrp','-','$File_Path_New','$newfilename','$ext','A','$user',GETDATE(),'$user',GETDATE())";
			try{
				runSQL_srv_amecs($sqlattach[$i]);				
			}
			catch(Exception $e) {
				$errorattach=1;
				// file_put_contents("uploads/sqlerror.txt", $sqlattach[$i]."\n", FILE_APPEND | LOCK_EX);
			}
			//$sqldetail[$i]="insert into dbo.Trx_Land_Detail values('TNH','ID01.00116','BPS','008','Image_File',1,'Tmp_Col_Varchar1','Gambar Ukur / Gambar Situasi ',NULL,NULL,NULL,NULL,'-','OR','A','system',GETDATE(),'system',GETDATE())";
			//$sqldetail="insert into dbo.Trx_Land_Detail values('TNH','ID01.00116','BPS','008','Image_File',1,'Tmp_Col_Varchar1','Gambar Ukur / Gambar Situasi ',NULL,NULL,NULL,NULL,'-','OR','A','system',GETDATE(),'system',GETDATE())";
			//$sqlattach="insert into dbo.Trx_Land_Attach values('TNH','ID01.00116','PKM','001',1,'Issued_Year',1,'PBB','-','uploads/ID01.00116','PBB-1995','pdf','A','system',GETDATE(),'system',GETDATE())";
			//$targetFilePath = $targetDir."/".basename($myFiles["name"][$i]);
			move_uploaded_file($myFiles["tmp_name"][$i], $targetFilePath);
		}
		//$response=$groupcode[1].';'.$detailcode[1];
		$response=$idfolder;
		//$response=$sqlheader;
		;break;
	case "adddptanah_save" :
		//$timenow=date('Y-m-d H:i:s');
		$da_loc='JKT01';		
		$errordetail=0;
		$idfolder=$_POST['idfolder'];
		$docdetail=$_POST['addDocDetail'];
		$origDoc=$_POST['origDoc'];
		$docdetail=explode(";",$docdetail);
		//$dpgroupcode=$_POST['dpgroupcode'];
		//$dpdetailcode=$_POST['dpdetailcode'];
		//$detailseqn=$_POST['detailseqn'];
		$dpgroupcode=$docdetail[0];
		$dpdetailcode=$docdetail[1];
		$Remarks=$_POST['Remarks']?$_POST['Remarks']:'';
		$colvarchar1=isset($_POST['Tmp_Col_Varchar1'])?$_POST['Tmp_Col_Varchar1']:'';
		$colvarchar2=isset($_POST['Tmp_Col_Varchar2'])?$_POST['Tmp_Col_Varchar2']:'';
		$coldatetime1=isset($_POST['Tmp_Col_Datetime1'])?$_POST['Tmp_Col_Datetime1']:'';
		$coldatetime2=isset($_POST['Tmp_Col_Datetime2'])?$_POST['Tmp_Col_Datetime2']:'';
		$colnumeric1=isset($_POST['Tmp_Col_Numeric1'])?$_POST['Tmp_Col_Numeric1']:'';
		if($coldatetime1<>''){
			$coldatetime1=DateTime::createFromFormat('d-m-Y', $coldatetime1);
			$coldatetime1 = $coldatetime1->format('Y-m-d');
		}
		if($coldatetime2<>''){
			$coldatetime2=DateTime::createFromFormat('d-m-Y', $coldatetime2);
			$coldatetime2 = $coldatetime2->format('Y-m-d');
		}
		//$user='system';
		$sqldetseqn="select max(Detail_Seqn) as seqn from Trx_Land_Detail where Doc_Type='TNH' ";
		// $sqldetseqn.="and Land_Folder='T.BKIS.00001' and DP_Group_Code='$dpgroupcode' and DP_Detail_Code='$dpdetailcode'";
		$sqldetseqn.="and Land_Folder='$idfolder' and DP_Group_Code='$dpgroupcode' and DP_Detail_Code='$dpdetailcode'";
		$resdetseqn=runSQL_srv_amecs($sqldetseqn);
		$rowdetseqn =  $resdetseqn->fetch( PDO::FETCH_ASSOC );
		$seqn=(($rowdetseqn['seqn']<>'')||($rowdetseqn['seqn']<>null))?$rowdetseqn['seqn']:0;
		$seqn++;
		$resdpcol=get_All_DP_Column('TNH',$dpgroupcode,$dpdetailcode);
		while($rowdpcol = $resdpcol->fetch( PDO::FETCH_ASSOC )){
			if($rowdpcol['Col_Setup']=='Tmp_Col_Varchar1'){
				//$sqldetail="update dbo.Trx_Land_Detail set Col_Value_Varchar='$colvarchar1',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$idfolder' and DP_Group_Code='$dpgroupcode' and DP_Detail_Code='$dpdetailcode' and Detail_Seqn=$detailseqn and Col_Setup='".$rowdpcol['Col_Setup']."'";
				//$sqldetail="insert into dbo.Trx_Land_Detail values('TNH','$idfolder','$dpgroupcode','$dpdetailcode','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."','$colvarchar1',NULL,NULL,NULL,'-','OR','A','$user',GETDATE(),'$user',GETDATE())";
				//if(($rowdpcol['Col_Detail_Value']=='Y')&&($rowdpcol['Col_Main']=='Y')){
				if($rowdpcol['Col_Main']=='Y'){
					$sqldetail="insert into dbo.Trx_Land_Detail values('TNH','$userEC','$userPC','$userCC','$userCC_Class','$idfolder','$dpgroupcode','$dpdetailcode','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."','$colvarchar1',NULL,NULL,NULL,'$Remarks','$origDoc','I','A','$user',GETDATE(),'$user',GETDATE())";
				}
				else{
					$sqldetail="insert into dbo.Trx_Land_Detail values('TNH','$userEC','$userPC','$userCC','$userCC_Class','$idfolder','$dpgroupcode','$dpdetailcode','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."','$colvarchar1',NULL,NULL,NULL,'-','$origDoc','I','A','$user',GETDATE(),'$user',GETDATE())";
				}
			}
			else if($rowdpcol['Col_Setup']=='Tmp_Col_Varchar2'){
				//$sqldetail="update dbo.Trx_Land_Detail set Col_Value_Varchar='$colvarchar2',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$idfolder' and DP_Group_Code='$dpgroupcode' and DP_Detail_Code='$dpdetailcode' and Detail_Seqn=$detailseqn and Col_Setup='".$rowdpcol['Col_Setup']."'";
				//$sqldetail="insert into dbo.Trx_Land_Detail values('TNH','$idfolder','$dpgroupcode','$dpdetailcode','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."','$colvarchar2',NULL,NULL,NULL,'-','OR','A','$user',GETDATE(),'$user',GETDATE())";
				//if(($rowdpcol['Col_Detail_Value']=='Y')&&($rowdpcol['Col_Main']=='Y')){
				if($rowdpcol['Col_Main']=='Y'){
					$sqldetail="insert into dbo.Trx_Land_Detail values('TNH','$userEC','$userPC','$userCC','$userCC_Class','$idfolder','$dpgroupcode','$dpdetailcode','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."','$colvarchar2',NULL,NULL,NULL,'$Remarks','$origDoc','I','A','$user',GETDATE(),'$user',GETDATE())";
				}
				else{
					$sqldetail="insert into dbo.Trx_Land_Detail values('TNH','$userEC','$userPC','$userCC','$userCC_Class','$idfolder','$dpgroupcode','$dpdetailcode','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."','$colvarchar2',NULL,NULL,NULL,'-','$origDoc','I','A','$user',GETDATE(),'$user',GETDATE())";
				}
			}
			else if($rowdpcol['Col_Setup']=='Tmp_Col_Datetime1'){
				//$sqldetail="insert into dbo.Trx_Land_Detail values('TNH','$idfolder','$dpgroupcode','$dpdetailcode','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."',NULL,NULL,NULL,'$coldatetime1','-','OR','A','$user',GETDATE(),'$user',GETDATE())";
				//if(($rowdpcol['Col_Detail_Value']=='Y')&&($rowdpcol['Col_Main']=='Y')){
				if($rowdpcol['Col_Main']=='Y'){
					$sqldetail="insert into dbo.Trx_Land_Detail values('TNH','$userEC','$userPC','$userCC','$userCC_Class','$idfolder','$dpgroupcode','$dpdetailcode','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."',NULL,NULL,NULL,'$coldatetime1','$Remarks','$origDoc','I','A','$user',GETDATE(),'$user',GETDATE())";
				}
				else{
					$sqldetail="insert into dbo.Trx_Land_Detail values('TNH','$userEC','$userPC','$userCC','$userCC_Class','$idfolder','$dpgroupcode','$dpdetailcode','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."',NULL,NULL,NULL,'$coldatetime1','-','$origDoc','I','A','$user',GETDATE(),'$user',GETDATE())";
				}
			}
			else if($rowdpcol['Col_Setup']=='Tmp_Col_Datetime2'){
				//$sqldetail="insert into dbo.Trx_Land_Detail values('TNH','$idfolder','$dpgroupcode','$dpdetailcode','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."',NULL,NULL,NULL,'$coldatetime2','-','OR','A','$user',GETDATE(),'$user',GETDATE())";
				//if(($rowdpcol['Col_Detail_Value']=='Y')&&($rowdpcol['Col_Main']=='Y')){
				if($rowdpcol['Col_Main']=='Y'){
					$sqldetail="insert into dbo.Trx_Land_Detail values('TNH','$userEC','$userPC','$userCC','$userCC_Class','$idfolder','$dpgroupcode','$dpdetailcode','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."',NULL,NULL,NULL,'$coldatetime2','$Remarks','$origDoc','I','A','$user',GETDATE(),'$user',GETDATE())";
				}
				else{
					$sqldetail="insert into dbo.Trx_Land_Detail values('TNH','$userEC','$userPC','$userCC','$userCC_Class','$idfolder','$dpgroupcode','$dpdetailcode','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."',NULL,NULL,NULL,'$coldatetime2','-','$origDoc','I','A','$user',GETDATE(),'$user',GETDATE())";
				}
			}
			else if($rowdpcol['Col_Setup']=='Tmp_Col_Numeric1'){
				//$sqldetail="insert into dbo.Trx_Land_Detail values('TNH','$idfolder','$dpgroupcode','$dpdetailcode','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."',NULL,NULL,$colnumeric1,NULL,'-','OR','A','$user',GETDATE(),'$user',GETDATE())";
				//if(($rowdpcol['Col_Detail_Value']=='Y')&&($rowdpcol['Col_Main']=='Y')){
				if($rowdpcol['Col_Main']=='Y'){
					$sqldetail="insert into dbo.Trx_Land_Detail values('TNH','$userEC','$userPC','$userCC','$userCC_Class','$idfolder','$dpgroupcode','$dpdetailcode','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."',NULL,NULL,$colnumeric1,NULL,'$Remarks','$origDoc','I','A','$user',GETDATE(),'$user',GETDATE())";
				}
				else{
					$sqldetail="insert into dbo.Trx_Land_Detail values('TNH','$userEC','$userPC','$userCC','$userCC_Class','$idfolder','$dpgroupcode','$dpdetailcode','".$rowdpcol['Col_Name1']."',$seqn,'".$rowdpcol['Col_Setup']."','".$rowdpcol['Col_Desc']."',NULL,NULL,$colnumeric1,NULL,'-','$origDoc','I','A','$user',GETDATE(),'$user',GETDATE())";
				}
			}
			try{
				// AUDIT TRAIL ADD NEW DETAIL
				$stmt_cek_seqn = "SELECT AT_Seqn FROM [dbo].[Trx_DA_Audit_Trail] WHERE Doc_Type='TNH' AND Flow_Type='DOC' AND Doc_Code='$idfolder' ORDER BY AT_Seqn DESC";
				$query_cek_seqn = runSQL_srv_amecs($stmt_cek_seqn);
				$AT_Seqn = 0; // Default value if not set or null
				if ($result_cek_seqn = $query_cek_seqn->fetch(PDO::FETCH_ASSOC)) {
					$AT_Seqn = $result_cek_seqn['AT_Seqn'];
					if ($AT_Seqn === null) {
						$AT_Seqn = 0;
					}
					$AT_Seqn += 1;
				} else {
					$AT_Seqn = 1; // If no previous sequence, start from 1
				}
				if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
					$AT_Host = $_SERVER['HTTP_X_FORWARDED_FOR'];
				} else if (!empty($_SERVER['REMOTE_ADDR'])) {
					$AT_Host = $_SERVER['REMOTE_ADDR'];
				} else {
					$AT_Host = gethostbyname(gethostname());
				}
				// $stmt_audit_trail = "INSERT INTO [dbo].[Trx_DA_Audit_Trail]
				// 								 (Doc_Type, Flow_Type, Doc_Code, 
				// 								  AT_Seqn, EC_Data, PC_Data, 
				// 								  CC_Data, Class_CC_Data, Land_Loc, 
				// 								  Land_EC_Loc, Land_PC_Loc, AT_User, 
				// 								  AT_DB_Name, AT_Table_Name, AT_Host, 
				// 								  AT_Date, AT_Desc, AT_Action, 
				// 								  Sts_Record, UE, DTE, UU, DTU)
				// 						VALUES	 ('TNH', 'DOC', '$idfolder',
				// 								  '$AT_Seqn', 'ID01', 'ID01001',
				// 								  '$userCC', '1', 'JKT01',
				// 								  '$ec_loc', '$pc_loc', '$user',
				// 								  '$app_name', 'Trx_Land_Header', '$AT_Host',
				// 								   GETDATE(), 'Update', 'U',
				// 								  'A', '$user', GETDATE(), '$user', GETDATE())";
				// // AUDIT TRAIL ADD NEW DETAIL
				// runSQL_srv_amecs($stmt_audit_trail);				
				runSQL_srv_amecs($sqldetail);				
				// echo $sqldetail."<br>";
			}
			catch(Exception $e) {
				$errordetail=1;
			}
		}
		$myFiles=$_FILES['detaildpfileupl'];
		//$targetDir = "uploads/$idfolder";
		//$targetDir = "P:\\\\ATTACHMENT\\DA\\".$idfolder;
		if($dir_sep=="/"){
			//$targetDir = $doc_folder.'/DA_TEMP/'.$newDir.'/';
			$targetDir = $doc_folder.$dir_sep.$userCC.$dir_sep.'TNH'.$dir_sep.$idfolder;
		}
		else{
			$dir_sep = "\\";
			$targetDir = $doc_folder.$dir_sep.$userCC.$dir_sep.'TNH'.$dir_sep.$idfolder;
		}


		// MAKE DIRECTORY IF NOT EXIST
		if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
		// MAKE DIRECTORY IF NOT EXIST



		$ref['Tmp_Col_Varchar1']=$colvarchar1;
		$ref['Tmp_Col_Varchar2']=$colvarchar2;
		$ref['Tmp_Col_Datetime1']=$coldatetime1;
		$ref['Tmp_Col_Datetime2']=$coldatetime2;
		$ref['Tmp_Col_Numeric1']=$colnumeric1;
		$cols=get_Attach_ColName('TNH',$dpgroupcode,$dpdetailcode);
		$colname=$cols['Col_Name1'];
		$ndcgrp=get_DP_Detail_Name('TNH',$dpgroupcode,$dpdetailcode);
		$ndcgrp=str_replace("/","-",$ndcgrp);
		$filename=basename((string)$myFiles["name"]);
		$filename=str_replace("%20"," ",$filename);
		$info = new SplFileInfo($filename);
		$ext = $info->getExtension();
		$filenamereal = $info->getBasename('.'.$info->getExtension());
		$newfilename=get_rename_format('TNH',$dpgroupcode,$dpdetailcode);
		if(preg_match_all('/{(.*?)}/', $newfilename, $tmptxt)){
			foreach($tmptxt[1] as $intxt){
				$colref=get_Col_Excel_EQ($intxt);
				$newfilename=findReplaceBrace($newfilename, $intxt, $ref[$colref]);
			}
			$filenamenew=$newfilename;
		}
		else{
			$filenamenew=$newfilename;
		}
		$filenamenew=preg_replace('/[\\\\\/:*?"<>|]/', '-', $filenamenew);
		//$filenamenew=$filenamenew.'.'.$ext;
		//$targetFilePath = $targetDir."/".$filenamenew.'.'.$ext;
		$targetFilePath = $targetDir.$dir_sep.$filenamenew.'.'.$ext;
		if (file_exists($targetFilePath) && !is_dir($targetFilePath)) {
			$x = 0; 
			while(true){
				// Filename additional text
				$additional_txt = ($x>0) ? " ({$x})" : "";
	 
				// Temporary new filename
				$tempname = $filenamenew.$additional_txt.".".$ext;
				$tmpfile = $filenamenew.$additional_txt;
	 
				// Checking Filename Duplicate
				//if(is_file($targetDir."/".$tempname)){
				if(is_file($targetDir.$dir_sep.$tempname)){
					// If has duplicate
					$x++;
				}else{
					// Renew Filename
					$CHANGED_FILE_NAME = $tempname;
					$newfilename = $tmpfile;
					// break the loop
					break;
				}
			}
			//$targetFilePath = $targetDir."/".$CHANGED_FILE_NAME;
			$targetFilePath = $targetDir.$dir_sep.$CHANGED_FILE_NAME;
		}
		$File_Path_New = "\\DA\\".$userCC."\\TNH\\".$idfolder."\\";
		//$sqlattach="insert into dbo.Trx_Land_Attach values('TNH','$idfolder','$dpgroupcode','$dpdetailcode',$seqn,'$colname',1,'$ndcgrp','-','$targetDir','$newfilename','$ext','A','$user',GETDATE(),'$user',GETDATE())";
		$sqlattach="insert into dbo.Trx_Land_Attach values('TNH','$idfolder','$userEC','$userPC','$userCC','$userCC_Class','$dpgroupcode','$dpdetailcode',$seqn,'$colname',1,'$ndcgrp','-','$File_Path_New','$newfilename','$ext','A','$user',GETDATE(),'$user',GETDATE())";
		try{
			runSQL_srv_amecs($sqlattach);				
		}
		catch(Exception $e) {
			$errorattach=1;
		}
		move_uploaded_file($myFiles["tmp_name"], $targetFilePath);
		if($errordetail==1){
			$response = $sqldetail;
		}
		else{
			//$response = 'Data saved!';
			$response = $targetFilePath;
		}
		;break;
	case "editdptanah_save" :
		//$timenow=date('Y-m-d H:i:s');
		$da_loc='JKT01';		
		$errordetail=0;
		$idfolder=$_POST['idfolder'];
		$dpgroupcode=$_POST['dpgroupcode'];
		$dpdetailcode=$_POST['dpdetailcode'];
		$detailseqn=$_POST['detailseqn'];
		$origDoc=$_POST['origDoc_edit'];
		// $attachment=$_POST['attachment'];
		/* if($origDoc=='Y'){
			$origDoc='OR';
		}
		else{
			$origDoc='CP';
		} */
		$statusDoc=$_POST['statusDoc_edit'];
		$Remarks=$_POST['Remarks_edit']?$_POST['Remarks_edit']:'';
		$colvarchar1=isset($_POST['Tmp_Col_Varchar1_edit'])?$_POST['Tmp_Col_Varchar1_edit']:'';
		$colvarchar2=isset($_POST['Tmp_Col_Varchar2_edit'])?$_POST['Tmp_Col_Varchar2_edit']:'';
		$coldatetime1=isset($_POST['Tmp_Col_Datetime1_edit'])?$_POST['Tmp_Col_Datetime1_edit']:'';
		$coldatetime2=isset($_POST['Tmp_Col_Datetime2_edit'])?$_POST['Tmp_Col_Datetime2_edit']:'';
		$colnumeric1=isset($_POST['Tmp_Col_Numeric1_edit'])?$_POST['Tmp_Col_Numeric1_edit']:'';
		if($coldatetime1<>''){
			$coldatetime1=DateTime::createFromFormat('d-m-Y', $coldatetime1);
			$coldatetime1 = $coldatetime1->format('Y-m-d');
		}
		if($coldatetime2<>''){
			$coldatetime2=DateTime::createFromFormat('d-m-Y', $coldatetime2);
			$coldatetime2 = $coldatetime2->format('Y-m-d');
		}
		$resdpcol=get_All_DP_Column('TNH',$dpgroupcode,$dpdetailcode);
		while($rowdpcol = $resdpcol->fetch( PDO::FETCH_ASSOC )){
			if($rowdpcol['Col_Setup']=='Tmp_Col_Varchar1'){
				//if(($rowdpcol['Col_Detail_Value']=='Y')&&($rowdpcol['Col_Main']=='Y')){
				if($rowdpcol['Col_Main']=='Y'){
					$sqldetail="update dbo.Trx_Land_Detail set Col_Value_Varchar='$colvarchar1',Land_Doc_Auth='$origDoc', Land_Doc_Status='$statusDoc', Detail_Desc='$Remarks',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$idfolder' and DP_Group_Code='$dpgroupcode' and DP_Detail_Code='$dpdetailcode' and Detail_Seqn=$detailseqn and Col_Setup='".$rowdpcol['Col_Setup']."'";
				}
				else{
					$sqldetail="update dbo.Trx_Land_Detail set Col_Value_Varchar='$colvarchar1',Land_Doc_Auth='$origDoc', Land_Doc_Status='$statusDoc', UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$idfolder' and DP_Group_Code='$dpgroupcode' and DP_Detail_Code='$dpdetailcode' and Detail_Seqn=$detailseqn and Col_Setup='".$rowdpcol['Col_Setup']."'";
				}
			}
			else if($rowdpcol['Col_Setup']=='Tmp_Col_Varchar2'){
				//if(($rowdpcol['Col_Detail_Value']=='Y')&&($rowdpcol['Col_Main']=='Y')){
				if($rowdpcol['Col_Main']=='Y'){
					$sqldetail="update dbo.Trx_Land_Detail set Col_Value_Varchar='$colvarchar2',Land_Doc_Auth='$origDoc', Land_Doc_Status='$statusDoc', Detail_Desc='$Remarks',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$idfolder' and DP_Group_Code='$dpgroupcode' and DP_Detail_Code='$dpdetailcode' and Detail_Seqn=$detailseqn and Col_Setup='".$rowdpcol['Col_Setup']."'";
				}
				else{
					$sqldetail="update dbo.Trx_Land_Detail set Col_Value_Varchar='$colvarchar2',Land_Doc_Auth='$origDoc', Land_Doc_Status='$statusDoc', UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$idfolder' and DP_Group_Code='$dpgroupcode' and DP_Detail_Code='$dpdetailcode' and Detail_Seqn=$detailseqn and Col_Setup='".$rowdpcol['Col_Setup']."'";
				}
			}
			else if($rowdpcol['Col_Setup']=='Tmp_Col_Datetime1'){
				//if(($rowdpcol['Col_Detail_Value']=='Y')&&($rowdpcol['Col_Main']=='Y')){
				if($rowdpcol['Col_Main']=='Y'){
					$sqldetail="update dbo.Trx_Land_Detail set Col_Value_Datetime=convert(datetime,'$coldatetime1',120),Land_Doc_Auth='$origDoc', Land_Doc_Status='$statusDoc', Detail_Desc='$Remarks',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$idfolder' and DP_Group_Code='$dpgroupcode' and DP_Detail_Code='$dpdetailcode' and Detail_Seqn=$detailseqn and Col_Setup='".$rowdpcol['Col_Setup']."'";
				}
				else{
					$sqldetail="update dbo.Trx_Land_Detail set Col_Value_Datetime=convert(datetime,'$coldatetime1',120),Land_Doc_Auth='$origDoc', Land_Doc_Status='$statusDoc', UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$idfolder' and DP_Group_Code='$dpgroupcode' and DP_Detail_Code='$dpdetailcode' and Detail_Seqn=$detailseqn and Col_Setup='".$rowdpcol['Col_Setup']."'";
				}
			}
			else if($rowdpcol['Col_Setup']=='Tmp_Col_Datetime2'){
				//if(($rowdpcol['Col_Detail_Value']=='Y')&&($rowdpcol['Col_Main']=='Y')){
				if($rowdpcol['Col_Main']=='Y'){
					$sqldetail="update dbo.Trx_Land_Detail set Col_Value_Datetime=convert(datetime,'$coldatetime2',120),Land_Doc_Auth='$origDoc', Land_Doc_Status='$statusDoc', Detail_Desc='$Remarks',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$idfolder' and DP_Group_Code='$dpgroupcode' and DP_Detail_Code='$dpdetailcode' and Detail_Seqn=$detailseqn and Col_Setup='".$rowdpcol['Col_Setup']."'";
				}
				else{
					$sqldetail="update dbo.Trx_Land_Detail set Col_Value_Datetime=convert(datetime,'$coldatetime2',120),Land_Doc_Auth='$origDoc', Land_Doc_Status='$statusDoc', UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$idfolder' and DP_Group_Code='$dpgroupcode' and DP_Detail_Code='$dpdetailcode' and Detail_Seqn=$detailseqn and Col_Setup='".$rowdpcol['Col_Setup']."'";
				}
			}
			else if($rowdpcol['Col_Setup']=='Tmp_Col_Numeric1'){
				//if(($rowdpcol['Col_Detail_Value']=='Y')&&($rowdpcol['Col_Main']=='Y')){
				if($rowdpcol['Col_Main']=='Y'){
					$sqldetail="update dbo.Trx_Land_Detail set Col_Value_Numeric=$colnumeric1,Land_Doc_Auth='$origDoc', Land_Doc_Status='$statusDoc', Detail_Desc='$Remarks',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$idfolder' and DP_Group_Code='$dpgroupcode' and DP_Detail_Code='$dpdetailcode' and Detail_Seqn=$detailseqn and Col_Setup='".$rowdpcol['Col_Setup']."'";
				}
				else{
					$sqldetail="update dbo.Trx_Land_Detail set Col_Value_Numeric=$colnumeric1,Land_Doc_Auth='$origDoc', Land_Doc_Status='$statusDoc', UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$idfolder' and DP_Group_Code='$dpgroupcode' and DP_Detail_Code='$dpdetailcode' and Detail_Seqn=$detailseqn and Col_Setup='".$rowdpcol['Col_Setup']."'";
				}
			}				
			try{
				runSQL_srv_amecs($sqldetail);				
			}
			catch(Exception $e) {
				$errordetail=1;
			}
		}
		$existingfile=get_Existing_FileName('TNH',$dpgroupcode,$dpdetailcode,$detailseqn,$idfolder);
		//$targetDir = "uploads/$idfolder";
		//$targetDir = "P:\\\\ATTACHMENT\\DA\\".$idfolder;
		//$existingfile=$existingfile['File_Path']."/".$existingfile['Attach_File_Name'].".".$existingfile['File_Ext'];
		//$existingfile=$existingfile['File_Path']."/".$existingfile['Attach_File_Name'];
		if($dir_sep=="/"){
			//$targetDir = $doc_folder.'/DA_TEMP/'.$newDir.'/';
			$targetDir = $doc_folder.$dir_sep.$userCC.$dir_sep.'TNH'.$dir_sep.$idfolder;
		}
		else{
			$dir_sep = "\\";
			$targetDir = $doc_folder.$dir_sep.$userCC.$dir_sep.'TNH'.$dir_sep.$idfolder;
		}
		if(isset($_FILES['attachment'])){
			$ref['Tmp_Col_Varchar1']=$colvarchar1;
			$ref['Tmp_Col_Varchar2']=$colvarchar2;
			$ref['Tmp_Col_Datetime1']=$coldatetime1;
			$ref['Tmp_Col_Datetime2']=$coldatetime2;
			$ref['Tmp_Col_Numeric1']=$colnumeric1;
			$cols=get_Attach_ColName('TNH',$dpgroupcode,$dpdetailcode);
			$colname=$cols['Col_Name1'];
			$ndcgrp=get_DP_Detail_Name('TNH',$dpgroupcode,$dpdetailcode);
			if(file_exists($_FILES['attachment']['tmp_name']) || is_uploaded_file($_FILES['attachment']['tmp_name'])) {
				$myFiles=$_FILES['attachment'];
				//$targetDir = "uploads/$idfolder";				
				//$targetDir = "P:\\\\ATTACHMENT\\DA\\".$idfolder;
				$ndcgrp=str_replace("/","-",$ndcgrp);
				$filename=basename((string)$myFiles["name"]);
				$filename=str_replace("%20"," ",$filename);
				$info = new SplFileInfo($filename);
				$ext = $info->getExtension();
				$filenamereal = $info->getBasename('.'.$info->getExtension());
				$newfilename=get_rename_format('TNH',$dpgroupcode,$dpdetailcode);
				if(preg_match_all('/{(.*?)}/', $newfilename, $tmptxt)){
					foreach($tmptxt[1] as $intxt){
						$colref=get_Col_Excel_EQ($intxt);
						$newfilename=findReplaceBrace($newfilename, $intxt, $ref[$colref]);
					}
					$filenamenew=$newfilename;
				}
				else{
					$filenamenew=$newfilename;
				}
				//$filenamenew=$filenamenew.'.'.$ext;
				/* $existingFilePath = $existingfile['File_Path']."/".$existingfile['Attach_File_Name'].".".$existingfile['File_Ext'];
				$renameFilePath = $existingfile['File_Path']."/".$existingfile['Attach_File_Name'].".bak";
				$targetFilePath = $targetDir."/".$filenamenew.'.'.$ext; */
				$existingFilePath = $existingfile['File_Path'].$dir_sep.$existingfile['Attach_File_Name'].".".$existingfile['File_Ext'];
				$renameFilePath = $existingfile['File_Path'].$dir_sep.$existingfile['Attach_File_Name'].".bak";
				$targetFilePath = $targetDir.$dir_sep.$filenamenew.'.'.$ext;
				if (file_exists($existingFilePath) && !is_dir($existingFilePath)) {
					rename($existingFilePath, $renameFilePath);
				}
				move_uploaded_file($myFiles["tmp_name"], $targetFilePath);
				$Filepath_update = $dir_sep."DA".$dir_sep.$userCC.$dir_sep."TNH".$dir_sep.$idfolder;
				$sqlattach="update dbo.Trx_Land_Attach set File_Path='$Filepath_update', Attach_File_Name='$filenamenew',File_Ext='$ext',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$idfolder' and DP_Group_Code='$dpgroupcode' and DP_Detail_Code='$dpdetailcode' and Detail_Seqn=$detailseqn";
				//$response = 'New File Upload!';
			}
			else{
				$newfilename=get_rename_format('TNH',$dpgroupcode,$dpdetailcode);
				if(preg_match_all('/{(.*?)}/', $newfilename, $tmptxt)){
					foreach($tmptxt[1] as $intxt){
						$colref=get_Col_Excel_EQ($intxt);
						$newfilename=findReplaceBrace($newfilename, $intxt, $ref[$colref]);
					}
					$filenamenew=$newfilename;
				}
				else{
					$filenamenew=$newfilename;
				}
				/* $existingFilePath = $existingfile['File_Path']."/".$existingfile['Attach_File_Name'].".".$existingfile['File_Ext'];
				//$renameFilePath = $targetDir."/".$existingfile['File_Path']."/".$existingfile['Attach_File_Name'].".bak";
				$targetFilePath = $targetDir."/".$filenamenew.'.'.$existingfile['File_Ext']; */
				$existingFilePath = $existingfile['File_Path'].$dir_sep.$existingfile['Attach_File_Name'].".".$existingfile['File_Ext'];
				//$renameFilePath = $targetDir."/".$existingfile['File_Path']."/".$existingfile['Attach_File_Name'].".bak";
				$targetFilePath = $targetDir.$dir_sep.$filenamenew.'.'.$existingfile['File_Ext'];
				if (file_exists($existingFilePath) && !is_dir($existingFilePath)) {
					rename($existingFilePath, $targetFilePath);
				}
				$Filepath_update = $dir_sep."DA".$dir_sep.$userCC.$dir_sep."TNH".$dir_sep.$idfolder;
				$sqlattach="update dbo.Trx_Land_Attach set File_Path='$Filepath_update',Attach_File_Name='$filenamenew',File_Ext='".$existingfile['File_Ext']."',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$idfolder' and DP_Group_Code='$dpgroupcode' and DP_Detail_Code='$dpdetailcode' and Detail_Seqn=$detailseqn";
				//$response = 'Rename: '.$existingFilePath.' to: '.$targetFilePath;
			}
		}
		//$sqlattach="update dbo.Trx_Land_Attach values('TNH','$idfolder','$dpgroupcode','$dpdetailcode',$seqn,'$colname',1,'$ndcgrp','-','$targetDir','$newfilename','$ext','A','$user',GETDATE(),'$user',GETDATE())";
		try{
			runSQL_srv_amecs($sqlattach);				
		}
		catch(Exception $e) {
			$errorattach=1;
		}
		//$i=0;		
		/* if($errordetail==1){
			$response = $sqldetail;
		}
		else{
			$response = 'Data saved!';
		} */
		
		;break;
	case "getattachedfile" :
		// GET FILE_PATH DILD_MASTER
			$stmt_get_filepath_general_config = "SELECT    File_Path
												 FROM      [DILD_MASTER].[dbo].[ST_General_Config]
												 WHERE      (App_Code = '$app_name')";
			$query_get_filepath_general_config = runSQL_srv_amecs($stmt_get_filepath_general_config);
			$row_get_filepath_general_config = $query_get_filepath_general_config->fetch(PDO::FETCH_ASSOC);
			$doc_folder_general_config = $row_get_filepath_general_config['File_Path'];
		// GET FILE_PATH DILD_MASTER
			$prm=explode(";",$param);
			$sql="select * from Trx_Land_Attach where Doc_Type='$prm[0]' and Land_Folder='$prm[1]' and DP_Group_Code='$prm[2]' and DP_Detail_Code='$prm[3]' and Detail_Seqn='$prm[4]' and Attach_Seqn='$prm[5]'";
			$res=runSQL_srv_amecs($sql);
			$row = $res->fetch( PDO::FETCH_ASSOC );
			$Attach_File_Name = $row["Attach_File_Name"];
			// $Attach_File_Name = str_replace("/", "-", $Attach_File_Name);
			$filepath=$doc_folder_general_config.$row["File_Path"].'\\'. $Attach_File_Name .".".$row["File_Ext"];
			$userDir='uploads/tempfile/'.$user.'/';
			$targetDir='uploads/tempfile/'.$user.'/'.$prm[1];
			if ( ! is_dir($userDir)) {
				mkdir($userDir,0777, true);
			}
			else if ( ! is_dir($targetDir)) {
				mkdir($targetDir,0777, true);
			}
			$filetemp=$targetDir.'/'. $Attach_File_Name .'.'.$row["File_Ext"];
			@copy($filepath,$filetemp);
			$response=$filetemp;
			break;
	case "deltempfile" :
			$prm=explode(";",$param);
			$sql="select * from Trx_Land_Attach where Doc_Type='$prm[0]' and Land_Folder='$prm[1]' and Detail_Seqn='$prm[2]' and Attach_Seqn='$prm[3]'";
			$res=runSQL_srv_amecs($sql);
			$row =  $res->fetch( PDO::FETCH_ASSOC );
			$Attach_File_Name = $row["Attach_File_Name"];
			$Attach_File_Name = str_replace("/", "-", $Attach_File_Name);
			$filepath=$row["File_Path"].'\\'. $Attach_File_Name .".".$row["File_Ext"];
			$targetDir='uploads/tempfile/'.$user.'/'.$prm[1].'/';
			$filetemp=$targetDir.'/'. $Attach_File_Name .'.'.$row["File_Ext"];
			//copy($filepath,$filetemp);
			if (file_exists($filetemp)) {
				unlink($filetemp);
				rmdir($targetDir);
				$response="Temp file deleted";
			}
			else{
				$response="Temp file not found";
			}
			//$response=$filetemp;
		break;
	case "delheadertanah" :
		$sqldelheadertanah="update Trx_Land_Header set Sts_Record='X',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$param'";		
		$sqldeldacoll="update Trx_DA_Collection_Doc set Sts_Record='X',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Doc_Code='$param'";
		// Whole folder: header, collection, ALL details and ALL attachments -> 'X'; files moved to DELETED_FILE first
		if ($res=runSQL_srv_amecs($sqldelheadertanah)) {
			$filesfailed=moveAttachToDeleted('TNH',$param);
			runSQL_srv_amecs("update Trx_Land_Detail set Sts_Record='X',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$param'");
			runSQL_srv_amecs("update Trx_Land_Attach set Sts_Record='X',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$param'");
			runSQL_srv_amecs($sqldeldacoll);
			$response="Data berhasil dihapus!";
			if($filesfailed>0){ $response.=" ($filesfailed file gagal dipindah, cek error log)"; }
		}
		else{
			$response="Data gagal dihapus!";
		}
		//$response=$filetemp;
		break;
	case "deldptanah" :
		$prm=explode(";",$param);//T.TH01.00730;BPS;006;2
		$coldet=get_ColMainDetail_ColName('TNH',$prm[1],$prm[2]);
		$sqldeldptanah="update Trx_Land_Detail set Sts_Record='X',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$prm[0]' and DP_Group_Code='$prm[1]' ";
		$sqldeldptanah.="and DP_Detail_Code='$prm[2]' and Detail_Seqn=$prm[3] and Col_Name1='".$coldet['Col_Name1']."' and Col_Setup='".$coldet['Col_Setup']."'";
		$sqldeldpattctanah="update Trx_Land_Attach set Sts_Record='X',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$prm[0]' and DP_Group_Code='$prm[1]' ";
		$sqldeldpattctanah.="and DP_Detail_Code='$prm[2]' and Detail_Seqn=$prm[3]";
		if ($res=runSQL_srv_amecs($sqldeldptanah)) {
			// move the file(s) of this detail to DELETED_FILE before its attach rows are set to 'X'
			$filesfailed=moveAttachToDeleted('TNH',$prm[0]," and DP_Group_Code='$prm[1]' and DP_Detail_Code='$prm[2]' and Detail_Seqn=$prm[3]");
			runSQL_srv_amecs($sqldeldpattctanah);
			$sqlupdheader="update Trx_Land_Header set UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$prm[0]'";
			runSQL_srv_amecs($sqlupdheader);
			$response="Data berhasil dihapus!";
			if($filesfailed>0){ $response.=" ($filesfailed file gagal dipindah, cek error log)"; }
		}
		else{
			$response="Data gagal dihapus!";
		}
		//$response=$sqldeldptanah;		
		break;
	case "restoredatatanah" :
		$sqlcek="select Sts_Record from Trx_Land_Header where Doc_Type='TNH' and Land_Folder='$param'";
		$rescek=runSQL_srv_amecs($sqlcek);
		$rowcek=$rescek->fetch( PDO::FETCH_ASSOC );
		if($rowcek["Sts_Record"]=='X'){
			$sqlupddptanah="update Trx_Land_Detail set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$param'";
			$sqlupddpattctanah="update Trx_Land_Attach set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$param'";			
			runSQL_srv_amecs($sqlupddptanah);
			runSQL_srv_amecs($sqlupddpattctanah);
		}
		else{
			$sqldetail="select DP_Group_Code,DP_Detail_Code,Detail_Seqn from Trx_Land_Detail where Doc_Type='TNH' and Land_Folder='$param' and Sts_Record='X'";
			$resdetail=runSQL_srv_amecs($sqldetail);
			while($rowdetail = $resdetail->fetch( PDO::FETCH_ASSOC )){
				$sqlupddptanah="update Trx_Land_Detail set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$param' and DP_Group_Code='".$rowdetail['DP_Group_Code']."' ";
				$sqlupddptanah.="and DP_Detail_Code='".$rowdetail['DP_Detail_Code']."' and Detail_Seqn=".$rowdetail['Detail_Seqn'];
				$sqlupddpattctanah="update Trx_Land_Attach set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$param' and DP_Group_Code='".$rowdetail['DP_Group_Code']."' ";
				$sqlupddpattctanah.="and DP_Detail_Code='".$rowdetail['DP_Detail_Code']."' and Detail_Seqn=".$rowdetail['Detail_Seqn'];
				runSQL_srv_amecs($sqlupddptanah);
				runSQL_srv_amecs($sqlupddpattctanah);
			}
		}
		$sqlupdheader="update Trx_Land_Header set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$param'";
		$sqlupddacoll="update Trx_DA_Collection_Doc set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Doc_Code='$param'";
		if ($res=runSQL_srv_amecs($sqlupdheader)) {					
			runSQL_srv_amecs($sqlupddacoll);
			$response="Data berhasil direstore!";
		}
		else{
			$response="Data gagal direstore!";
		}
		//$response=$sqldeldptanah;		
		break;	
	case "restoredatadptanah" :
		$prm=explode(";",$param);//T.TH01.00730;BPS;006;2
		$coldet=get_ColMainDetail_ColName('TNH',$prm[1],$prm[2]);
		$sqlupddptanah="update Trx_Land_Detail set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$prm[0]' and DP_Group_Code='$prm[1]' ";
		$sqlupddptanah.="and DP_Detail_Code='$prm[2]' and Detail_Seqn=$prm[3] and Col_Name1='".$coldet['Col_Name1']."' and Col_Setup='".$coldet['Col_Setup']."'";
		$sqlupddpattctanah="update Trx_Land_Attach set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$prm[0]' and DP_Group_Code='$prm[1]' ";
		$sqlupddpattctanah.="and DP_Detail_Code='$prm[2]' and Detail_Seqn=$prm[3]";
		if ($res=runSQL_srv_amecs($sqlupddptanah)) {
			runSQL_srv_amecs($sqlupddpattctanah);
			$sqlupdheader="update Trx_Land_Header set UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$prm[0]'";
			runSQL_srv_amecs($sqlupdheader);			
			$response="Data berhasil direstore!";
		}
		else{
			$response="Data gagal direstore!";
		}
		//$response=$sqldeldptanah;		
		break;
	case "restoredatatanahall" :
		$err_restore=0;
		//$params=explode(",",$param);
		foreach($param as $idfolder)
		{
			$sqlcek="select Sts_Record from Trx_Land_Header where Doc_Type='TNH' and Land_Folder='$idfolder'";
			$rescek=runSQL_srv_amecs($sqlcek);
			$rowcek=$rescek->fetch( PDO::FETCH_ASSOC );
			if($rowcek["Sts_Record"]=='X'){
				$sqlupddptanah="update Trx_Land_Detail set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$idfolder'";
				$sqlupddpattctanah="update Trx_Land_Attach set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$idfolder'";			
				if(!runSQL_srv_amecs($sqlupddptanah)){
					$err_restore++;
				}
				if(!runSQL_srv_amecs($sqlupddpattctanah)){
					$err_restore++;
				}
				
			}
			else{
				$sqldetail="select DP_Group_Code,DP_Detail_Code,Detail_Seqn from Trx_Land_Detail where Doc_Type='TNH' and Land_Folder='$idfolder' and Sts_Record='X'";
				$resdetail=runSQL_srv_amecs($sqldetail);
				while($rowdetail = $resdetail->fetch( PDO::FETCH_ASSOC )){
					$sqlupddptanah="update Trx_Land_Detail set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$idfolder' and DP_Group_Code='".$rowdetail['DP_Group_Code']."' ";
					$sqlupddptanah.="and DP_Detail_Code='".$rowdetail['DP_Detail_Code']."' and Detail_Seqn=".$rowdetail['Detail_Seqn'];
					$sqlupddpattctanah="update Trx_Land_Attach set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$idfolder' and DP_Group_Code='".$rowdetail['DP_Group_Code']."' ";
					$sqlupddpattctanah.="and DP_Detail_Code='".$rowdetail['DP_Detail_Code']."' and Detail_Seqn=".$rowdetail['Detail_Seqn'];
					if(!runSQL_srv_amecs($sqlupddptanah)){
						$err_restore++;
					}
					if(!runSQL_srv_amecs($sqlupddpattctanah)){
						$err_restore++;
					}
				}
			}
			$sqlupdheader="update Trx_Land_Header set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$idfolder'";
			$sqlupddacoll="update Trx_DA_Collection_Doc set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Doc_Code='$idfolder'";
			if ($res=runSQL_srv_amecs($sqlupdheader)) {					
				runSQL_srv_amecs($sqlupddacoll);
			}
			else{
				$err_restore++;
			}
		}
		if ($err_restore<=0) {					
			$response="Data berhasil direstore!";
		}
		else{
			$response="Data gagal direstore!";
		}
		//$response=$sqldeldptanah;		
		break;	
	case "deltanahperm" :
		$sqlcek="select Sts_Record from Trx_Land_Header where Doc_Type='TNH' and Land_Folder='$param'";
		$rescek=runSQL_srv_amecs($sqlcek);
		$rowcek=$rescek->fetch( PDO::FETCH_ASSOC );
		if($rowcek["Sts_Record"]=='X'){
			$sqlupddptanah="update Trx_Land_Detail set Sts_Record='Z',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$param'";
			$sqlupddpattctanah="update Trx_Land_Attach set Sts_Record='Z',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$param'";
			$sqlupdheader="update Trx_Land_Header set Sts_Record='Z',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$param'";
			$sqlupddacoll="update Trx_DA_Collection_Doc set Sts_Record='Z',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Doc_Code='$param'";
			runSQL_srv_amecs($sqlupddptanah);
			runSQL_srv_amecs($sqlupddpattctanah);
			runSQL_srv_amecs($sqlupdheader);
			runSQL_srv_amecs($sqlupddacoll);
		}
		else{
			$sqldetail="select DP_Group_Code,DP_Detail_Code,Detail_Seqn from Trx_Land_Detail where Doc_Type='TNH' and Land_Folder='$param' and Sts_Record='X'";
			$resdetail=runSQL_srv_amecs($sqldetail);
			while($rowdetail = $resdetail->fetch( PDO::FETCH_ASSOC )){
				$sqlupddptanah="update Trx_Land_Detail set Sts_Record='Z',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$param' and DP_Group_Code='".$rowdetail['DP_Group_Code']."' ";
				$sqlupddptanah.="and DP_Detail_Code='".$rowdetail['DP_Detail_Code']."' and Detail_Seqn=".$rowdetail['Detail_Seqn'];
				$sqlupddpattctanah="update Trx_Land_Attach set Sts_Record='Z',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$param' and DP_Group_Code='".$rowdetail['DP_Group_Code']."' ";
				$sqlupddpattctanah.="and DP_Detail_Code='".$rowdetail['DP_Detail_Code']."' and Detail_Seqn=".$rowdetail['Detail_Seqn'];
				runSQL_srv_amecs($sqlupddptanah);
				runSQL_srv_amecs($sqlupddpattctanah);
			}
		}
		$response="Data berhasil dihapus!";		
		break;
	case "deltanahpermall" :
		$err_delete=0;
		//$params=explode(",",$param);
		foreach($param as $idfolder)
		{
			$sqlcek="select Sts_Record from Trx_Land_Header where Doc_Type='TNH' and Land_Folder='$idfolder'";
			$rescek=runSQL_srv_amecs($sqlcek);
			$rowcek=$rescek->fetch( PDO::FETCH_ASSOC );
			if($rowcek["Sts_Record"]=='X'){
				$sqlupddptanah="update Trx_Land_Detail set Sts_Record='Z',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$idfolder'";
				$sqlupddpattctanah="update Trx_Land_Attach set Sts_Record='Z',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$idfolder'";
				$sqlupdheader="update Trx_Land_Header set Sts_Record='Z',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$idfolder'";
				$sqlupddacoll="update Trx_DA_Collection_Doc set Sts_Record='Z',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Doc_Code='$idfolder'";
				if(!runSQL_srv_amecs($sqlupddptanah)){
					$err_delete++;
				}
				if(!runSQL_srv_amecs($sqlupddpattctanah)){
					$err_delete++;
				}
				if(!runSQL_srv_amecs($sqlupdheader)){
					$err_delete++;
				}
				if(!runSQL_srv_amecs($sqlupddacoll)){
					$err_delete++;
				}
			}
			else{
				$sqldetail="select DP_Group_Code,DP_Detail_Code,Detail_Seqn from Trx_Land_Detail where Doc_Type='TNH' and Land_Folder='$idfolder' and Sts_Record='X'";
				$resdetail=runSQL_srv_amecs($sqldetail);
				while($rowdetail = $resdetail->fetch( PDO::FETCH_ASSOC )){
					$sqlupddptanah="update Trx_Land_Detail set Sts_Record='Z',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$idfolder' and DP_Group_Code='".$rowdetail['DP_Group_Code']."' ";
					$sqlupddptanah.="and DP_Detail_Code='".$rowdetail['DP_Detail_Code']."' and Detail_Seqn=".$rowdetail['Detail_Seqn'];
					$sqlupddpattctanah="update Trx_Land_Attach set Sts_Record='Z',UU='$user',DTU=GETDATE() where Doc_Type='TNH' and Land_Folder='$idfolder' and DP_Group_Code='".$rowdetail['DP_Group_Code']."' ";
					$sqlupddpattctanah.="and DP_Detail_Code='".$rowdetail['DP_Detail_Code']."' and Detail_Seqn=".$rowdetail['Detail_Seqn'];
					if(!runSQL_srv_amecs($sqlupddptanah)){
					$err_delete++;
					}
					if(!runSQL_srv_amecs($sqlupddpattctanah)){
						$err_delete++;
					}
				}
			}
		}
		if ($err_delete<=0) {	
			$response="Data berhasil dihapus!";
		}
		else{
			$response="Data gagal dihapus!";
		}		
		break;
	case "delpermitbp" :
		$sqldelpermitbp="update Trx_Land_Header set Sts_Record='X',UU='$user',DTU=GETDATE() where Doc_Type='PRB' and Land_Folder='$param'";		
		$sqldeldacoll="update Trx_DA_Collection_Doc set Sts_Record='X',UU='$user',DTU=GETDATE() where Doc_Type='PRB' and Doc_Code='$param'";
		if ($res=runSQL_srv_amecs($sqldelpermitbp)) {
			// header done: now also detail + attachment -> 'X', file moved to DELETED_FILE first
			$filesfailed=moveAttachToDeleted('PRB',$param);
			runSQL_srv_amecs("update Trx_Land_Detail set Sts_Record='X',UU='$user',DTU=GETDATE() where Doc_Type='PRB' and Land_Folder='$param'");
			runSQL_srv_amecs("update Trx_Land_Attach set Sts_Record='X',UU='$user',DTU=GETDATE() where Doc_Type='PRB' and Land_Folder='$param'");
			runSQL_srv_amecs($sqldeldacoll);
			$response="Data berhasil dihapus!";
			if($filesfailed>0){ $response.=" ($filesfailed file gagal dipindah, cek error log)"; }
		}
		else{
			$response="Data gagal dihapus!";
		}
		//$response=$filetemp;
		break;
	case "restorepermitbp" :
		$sqlupdpermitbp="update Trx_Land_Header set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='PRB' and Land_Folder='$param'";		
		$sqlupddacoll="update Trx_DA_Collection_Doc set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='PRB' and Doc_Code='$param'";
		if ($res=runSQL_srv_amecs($sqlupdpermitbp)) {
			runSQL_srv_amecs($sqlupddacoll);
			// delete now also sets detail/attach to 'X' -> bring them back (DB only; moving the files back is still TODO)
			runSQL_srv_amecs("update Trx_Land_Detail set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='PRB' and Land_Folder='$param' and Sts_Record='X'");
			runSQL_srv_amecs("update Trx_Land_Attach set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='PRB' and Land_Folder='$param' and Sts_Record='X'");
			$response="Data berhasil direstore!";
		}
		else{
			$response="Data gagal direstore!";
		}
		break;
	case "delpermitbpperm" :
		$sqldelpermitbp="update Trx_Land_Header set Sts_Record='Z',UU='$user',DTU=GETDATE() where Doc_Type='PRB' and Land_Folder='$param'";		
		$sqldeldacoll="update Trx_DA_Collection_Doc set Sts_Record='Z',UU='$user',DTU=GETDATE() where Doc_Type='PRB' and Doc_Code='$param'";
		if ($res=runSQL_srv_amecs($sqldelpermitbp)) {
			runSQL_srv_amecs($sqldeldacoll);
			$response="Data berhasil dihapus!";
		}
		else{
			$response="Data gagal dihapus!";
		}
		//$response=$filetemp;
		break;
	case "restorepermitbpall" :
		$err_restore=0;
		foreach($param as $idfolder)
		{
			$sqlupdpermitbp="update Trx_Land_Header set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='PRB' and Land_Folder='$idfolder'";		
			$sqlupddacoll="update Trx_DA_Collection_Doc set Sts_Record='A',UU='$user',DTU=GETDATE() where Doc_Type='PRB' and Doc_Code='$idfolder'";
			if (!runSQL_srv_amecs($sqlupdpermitbp)) {
				$err_restore++;
			}
			if (!runSQL_srv_amecs($sqlupddacoll)) {
				$err_restore++;
			}
		}
		if ($err_restore<=0) {
			$response="Data berhasil direstore!";
		}
		else{
			$response="Data gagal direstore!";
		}
		break;
	case "delpermitbppermall" :
		$err_delete=0;
		//$params=explode(",",$param);
		foreach($param as $idfolder)
		{
			$sqldelpermitbp="update Trx_Land_Header set Sts_Record='Z',UU='$user',DTU=GETDATE() where Doc_Type='PRB' and Land_Folder='$idfolder'";		
			$sqldeldacoll="update Trx_DA_Collection_Doc set Sts_Record='Z',UU='$user',DTU=GETDATE() where Doc_Type='PRB' and Doc_Code='$idfolder'";
			if (!runSQL_srv_amecs($sqldelpermitbp)) {
				$err_delete++;
			}
			if (!runSQL_srv_amecs($sqldeldacoll)) {
				$err_delete++;
			}
		}
		if ($err_delete<=0) {
			$response="Data berhasil dihapus!";
		}
		else{
			$response="Data gagal dihapus!";
		}
		break;
	case "errortable" :
		/* $sqlerr="select a.*,b.* from Template_Log_Status a, Template_Log_Error b ";
		$sqlerr.="where a.Doc_Type=b.Doc_Type and a.Tmp_File_Name=b.Tmp_File_Name ";
		$sqlerr.="and a.File_Seqn=b.File_Seqn and a.Tmp_Sheet_Name=b.Sheet_Name ";
		$sqlerr.="and a.Tmp_File_Name='".$filename."' ";
		$sqlerr.="and a.File_Seqn=(select max(File_Seqn) from Template_Log_Status ";
		$sqlerr.="where Tmp_File_Name='".$filename."' "; */
		//$filename = isset($_POST['filename'])?$_POST['filename']:'';
		$sql="select * from Template_Log_Error where Tmp_File_Name='".$filename."' ";
		$sql.="and File_Seqn=(select max(File_Seqn) from Template_Log_Status where Tmp_File_Name='".$filename."')";

		$columns = array( 
							0 =>'Sheet_Name', 
							1 =>'Data_Type',
							2=> 'Folder_No',
							3=> 'Row_Number',
							4=> 'Cell_Name',
							5=> 'Error_Desc',
						);
		$sqlcount="select count(*) as jum from Template_Log_Error where Tmp_File_Name='".$filename."' ";
		$sqlcount.="and File_Seqn=(select max(File_Seqn) from Template_Log_Status where Tmp_File_Name='".$filename."')";
		$rescount=runSQL_srv_amecs($sqlcount);
		$rowcount=$rescount->fetch( PDO::FETCH_ASSOC );
		$totalData = $rowcount['jum'];
		$totalFiltered = $totalData; 

        /* $limit = $_POST['length'];
        $start = $_POST['start'];
        $order = $columns[$_POST['order']['0']['column']];
        $dir = $_POST['order']['0']['dir']; */
				
		/* if(empty($_POST['search']['value']))
        {            
        	//$sql="select * from discount where discstatus=1 and discapprovalstatus=3 and transtypeid in (select transtypeid from transtype where transtypecode='".$rateparam."')";
			$sql="select * from discount where discstatus=1 and discapprovalstatus=3 and transtype='BOOKING' and profitcenterid=$rateparam ";
			//$sql.=" and discvalidfrom <= '$today' order by $order $dir LIMIT $limit OFFSET $start";
			$sql.=" and discvalidfrom <= '$today' and discvalidto >= '$today' order by $order $dir LIMIT $limit OFFSET $start";
        }
		else{
			$search = $_POST['search']['value'];			
			//$sql="select * from discount where (disccode LIKE '%$search%' or discname LIKE '%$search%') and discstatus=1 and discapprovalstatus=3 and transtypeid in (select transtypeid from transtype where transtypecode='".$rateparam."')";
			$sql="select * from discount where (disccode LIKE '%$search%' or discname LIKE '%$search%') and discstatus=1 and discapprovalstatus=3 and transtype='BOOKING' and profitcenterid=$rateparam ";
			//$sql.=" and discvalidfrom <= '$today' order by $order $dir LIMIT $limit OFFSET $start";
			$sql.=" and discvalidfrom <= '$today' and discvalidto >= '$today' order by $order $dir LIMIT $limit OFFSET $start";						
			$rescount = runSQL($sqlcount);
			$datacount = mysqli_fetch_assoc($rescount);
			$totalFiltered = $datacount['jum'];			
		} */
		$data = array();
		if(!empty($sql)){
			$res=runSQL_srv_amecs($sql);
			while( $row=$res->fetch( PDO::FETCH_ASSOC ) ){
			//$response='Profit Center : <b>'.$rowheader['profitcentername'].'</b><br>';
				//echo $row['unitid'];
				if($row["Error_Type"]=='H'){
					$nestedData['Data_Type'] = "Header";
				}
				else if($row["Error_Type"]=='D'){
					$nestedData['Data_Type'] = "Data Pendukung";
				}
				$nestedData['Sheet_Name'] = $row['Sheet_Name'];
                $nestedData['Folder_No'] = $row['Folder_No'];
                $nestedData['Row_Number'] = $row['Row_Number'];
				$nestedData['Cell_Name'] = $row['Cell_Name'];
				$nestedData['Error_Desc'] = $row['Error_Desc'];
                $data[] = $nestedData;
			}
		}
		$draw = isset($_GET['draw'])?$_GET['draw']:intval($totalData);
		$json_data = array(
                    "draw"            => $draw,  
                    "recordsTotal"    => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
                    "data"            => $data,
					"sql"            => $sql
                    );
            
        echo json_encode($json_data); 
		break;

		// MASTER ACCESS
		case "getaccessuserlist" :
		if(isset($_GET['accessuser'])){
			$accessuser=$_GET['accessuser'];
		}
		else{
			$accessuser="";
		}
		if($accessuser<>''){
			$sql="SELECT * FROM [dbo].[DA_Fn_User_Access_Folder]('$app_name', '$userCC')";
			// $sql="SELECT DISTINCT Emp_ID, Emp_Name FROM [DILD_MASTER].[dbo].[DILD_VW_Employee]";
			// $sql.="WHERE Emp_Name LIKE '%$accessuser%' AND Sts_Record='A' AND User_Type='I' ORDER BY Emp_Name";
		}
		else{
			$sql="SELECT * FROM [dbo].[DA_Fn_User_Access_Folder]('$app_name', '$userCC')";
		}
		$res=runSQL_srv_amecs($sql);
		$data = array();
		$nestedData['id'] = "";
		$nestedData['name'] = "All";
		$data[] = $nestedData;
		while( $row = $res->fetch( PDO::FETCH_ASSOC ) ){
			$nestedData['id'] = $row['App_User_Id'];
			$nestedData['name'] = $row['App_User_Name'];
			$data[] = $nestedData;
		}		
		$json_data = array(
            "items"            => $data,
            );
		echo json_encode($json_data);
		break;

		case "getdoctypeaccess" :
		if(isset($_GET['doctypeaccess'])){
			$doctypeaccess=$_GET['doctypeaccess'];
		}
		else{
			$doctypeaccess="";
		}
		if($doctypeaccess<>''){
			$sql="SELECT * FROM [dbo].[ST_Doc_Type] WHERE Sts_Record='A'";
			// $sql="SELECT DISTINCT Emp_ID, Emp_Name FROM [DILD_MASTER].[dbo].[DILD_VW_Employee]";
			// $sql.="WHERE Emp_Name LIKE '%$accessuser%' AND Sts_Record='A' AND User_Type='I' ORDER BY Emp_Name";
		}
		else{
			$sql="SELECT * FROM [dbo].[ST_Doc_Type] WHERE Sts_Record='A'";
		}
		$res=runSQL_srv_amecs($sql);
		$data = array();
		$nestedData['id'] = "";
		$nestedData['name'] = "All";
		$data[] = $nestedData;
		while( $row = $res->fetch( PDO::FETCH_ASSOC ) ){
			$nestedData['id'] = $row['Doc_Type'];
			$nestedData['name'] = $row['Doc_Type'];
			$data[] = $nestedData;
		}		
		$json_data = array(
            "items"            => $data,
            );
		echo json_encode($json_data);
		break;
		// MASTER ACCESS
		
	default : break;
}

echo $response;
exit;
?>
