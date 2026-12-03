<?php
	include "assets/func.php";
	/* $tmpfolder='ID01.00037';
	//$sqldet="select * from dbo.Template_Upload_Detail_Bridge";
	//$sqldet.=" where Tmp_Folder='".$tmpfolder."' and Doc_Type='TNH' and Tmp_Upload_Flag='N'";
	$sqldet="select a.Tmp_Folder,a.Doc_Type,a.DP_Group_Code,a.DP_Detail_Code,a.Detail_Seqn from Template_Upload_Detail a, Template_Upload_Detail_Bridge b";
	$sqldet.=" where a.Doc_Type=b.Doc_Type and a.Flow_Type=b.Flow_Type";
	$sqldet.=" and a.DP_Group_Code=b.DP_Group_Code and a.DP_Detail_Code=b.DP_Detail_Code";
	$sqldet.=" and a.Tmp_Link_Path=b.Tmp_Link_Path";
	$sqldet.=" and a.Tmp_Folder='".$tmpfolder."' and a.Doc_Type='TNH' and b.Tmp_Upload_Flag='N'";
	$sqldet.=" order by a.Tmp_Folder,a.Doc_Type,a.DP_Group_Code,a.DP_Detail_Code,a.Detail_Seqn";
	$resdet=runSQL_srv_local($sqldet);	
	while($rowdet=$resdet->fetch( PDO::FETCH_ASSOC )){		
		//echo $tmpfolder.'-'.$rowcntseqn['DP_Group_Code'].'-'.$rowcntseqn['DP_Detail_Code'].'-'.$i.'<br>';
		$sqldpcol="select * from ST_DP_Column where Doc_Type='TNH' and DP_Group_Code='".$rowdet['DP_Group_Code']."' and DP_Detail_Code='".$rowdet['DP_Detail_Code']."'";
		$resdpcol=runSQL_srv_local($sqldpcol);
		//echo $sqldpcol.'<br>';
		while($rowdpcol=$resdpcol->fetch( PDO::FETCH_ASSOC )){
			echo $tmpfolder.'-'.$rowdet['DP_Group_Code'].'-'.$rowdet['DP_Detail_Code'].'-'.$rowdet['Detail_Seqn'].'-'.$rowdpcol['Col_Name1'].'-'.$rowdpcol['Col_Setup'].'-'.$rowdpcol['Col_Desc'].'<br>';
		}
	} */
	$rowtmpbridge['DP_Group_Code']='BPS';
	$rowtmpbridge['DP_Detail_Code']='006';
	//$dcgrp=get_Doc_Group('PRB',$rowtmpbridge['DP_Detail_Code']);
	$dcgrp=get_DP_Detail_Name('TNH',$rowtmpbridge['DP_Group_Code'],$rowtmpbridge['DP_Detail_Code']);
	echo $dcgrp;
	//print_r($dcgrp)
?>