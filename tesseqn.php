<?php
	include "assets/func.php";
	$tmpfolder='ID01.00037';
	$sqlcntseqn="select Tmp_Folder,DP_Group_Code,DP_Detail_Code,count(*) as jumseqn from dbo.Template_Upload_Detail_Bridge";
	$sqlcntseqn.=" where Tmp_Folder='".$tmpfolder."' and Doc_Type='TNH' group by Tmp_Folder,DP_Group_Code,DP_Detail_Code";
	$rescntseqn=runSQL_srv_local($sqlcntseqn);
	
	while($rowcntseqn=$rescntseqn->fetch( PDO::FETCH_ASSOC )){
		$cntseqn=$rowcntseqn['jumseqn']; 		
		//$i=0;
		//echo $rowcntseqn['DP_Group_Code'].'-'.$rowcntseqn['DP_Detail_Code'].'-'.$i.'<br>';
		/* $sqltmpbridge="select * from dbo.Template_Upload_Detail_Bridge where Doc_Type='TNH' and Tmp_Folder='".$tmpfolder."' ";
		$sqltmpbridge.="and DP_Group_Code='".$rowcntseqn['DP_Group_Code']."' and DP_Detail_Code='".$rowcntseqn['DP_Detail_Code']."'";
		$restmpbridge=runSQL_srv_local($sqltmpbridge);
		echo $sqltmpbridge.'<br>'; */
		//while($rowtmpbridge=$restmpbridge->fetch( PDO::FETCH_ASSOC )){
			/* $sqlchkmaxseqndet="select max(Detail_Seqn) as maxseqn from dbo.Template_Upload_Detail where Doc_Type='TNH' and Tmp_Folder='".$tmpfolder."' ";
			$sqlchkmaxseqndet.="and DP_Group_Code='".$rowcntseqn['DP_Group_Code']."' and DP_Detail_Code='".$rowcntseqn['DP_Detail_Code']."'";
			$reschkmaxseqndet=runSQL_srv_local($sqlchkmaxseqndet);
			$rowchkmaxseqndet=$reschkmaxseqndet->fetch( PDO::FETCH_ASSOC );
			if(($rowchkmaxseqndet)&&($rowchkmaxseqndet['maxseqn']>$cntseqn)){
				$i=$rowchkmaxseqndet['maxseqn'];
			}
			else{
				$i=0;
			}
			$i++; */
			//echo $tmpfolder.'-'.$rowcntseqn['DP_Group_Code'].'-'.$rowcntseqn['DP_Detail_Code'].'-'.$i.'<br>';
			/* echo $sqlchkmaxseqndet.'<br>';
			if($i==$cntseqn&&$i>1){
				$i=0;
			} */			
		//}
		$sqlchkmaxseqndet="select max(Detail_Seqn) as maxseqn from dbo.Template_Upload_Detail where Doc_Type='TNH' and Tmp_Folder='".$tmpfolder."' ";
		$sqlchkmaxseqndet.="and DP_Group_Code='".$rowcntseqn['DP_Group_Code']."' and DP_Detail_Code='".$rowcntseqn['DP_Detail_Code']."'";
		$reschkmaxseqndet=runSQL_srv_local($sqlchkmaxseqndet);
		$rowchkmaxseqndet=$reschkmaxseqndet->fetch( PDO::FETCH_ASSOC );
		//echo $sqlchkmaxseqndet.'<br>';
		if(($rowchkmaxseqndet)&&($rowchkmaxseqndet['maxseqn']>=$cntseqn)){
			$i=$rowchkmaxseqndet['maxseqn'];
		}
		else{
			$i=0;
		}
		$i++;
		echo $tmpfolder.'-'.$rowcntseqn['DP_Group_Code'].'-'.$rowcntseqn['DP_Detail_Code'].'-'.$i.'<br>';
	}
?>