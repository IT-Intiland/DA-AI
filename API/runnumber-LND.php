<?php require_once __DIR__ . '/../env.php'; 
include '../conn.php';
date_default_timezone_set('Asia/Jakarta');

$username = $_SESSION['userid'];
$App_Code = 'ZINT_AMECS';
$Doc_Type = 'TNH';
$Flow_Type = 'LND';
$Sts_Record='A';
$ModuleCd='TANAH';


$today = date("Y-m-d H:i:s");
$tahun = substr($today, 0, 4);
$bulan = substr($today, 5, -12);
$hari = substr($today, 8, -9);
$stmt_run = "SELECT  App_Code, Doc_Type, Flow_Type, ModuleCd, MenuCd, 
                     EventCd, Event_Run_Cd, SubEventCd, SubEvent_Run_Cd, Run_Criteria_1, 
                     EventName, RunEvery, Run_Include_Doc_Type, Run_Include_Flow_Type, Run_Include_Criteria_1, 
                     Barrier_Doc_Type, Barrier_Flow_Type, Run_Include_EPC, Barrier_EPC, Run_Include_Year, 
                     Barrier_Year, Run_Include_Month, Barrier_Month, Run_Include_Date, Barrier_Date, 
                     RunDigitYear, RunDigitNum, RunFormat, Run_Start_Number, RunDescription, 
                     Sts_Record, UE, DTE, UU, DTU
             FROM [DILD_MASTER].[dbo].[APP_EventRunSetup] 
             WHERE App_Code='$App_Code'
             AND   Doc_Type='$Doc_Type' 
             AND   Flow_Type='$Flow_Type'
             AND   ModuleCd='$ModuleCd' 
             AND   Sts_Record='".$Sts_Record."'";
$queryrun = sqlsrv_query($conn, $stmt_run);
// echo $stmt_run;die;
$cek_run_setup = sqlsrv_fetch_array($queryrun);
if(!isset($cek_run_setup['ModuleCd'])){
    echo"
    <script>alert(\"Sorry, Doc Type: '".$Doc_Type."' Tidak ada\\nSilakan Input dahulu di Table RunSetup\");</script>
    ";
}else{
    $App_Code = $cek_run_setup['App_Code'];
    $Doc_Type = $cek_run_setup['Doc_Type'];
    $Flow_Type = $cek_run_setup['Flow_Type'];
    $ModuleCd = $cek_run_setup['ModuleCd'];
    $MenuCd = $cek_run_setup['MenuCd'];
    $EventCd = $cek_run_setup['EventCd'];
    $Event_Run_Cd = $cek_run_setup['Event_Run_Cd'];
    $SubEventCd = $cek_run_setup['SubEventCd'];
    $SubEvent_Run_Cd = $cek_run_setup['SubEvent_Run_Cd'];
    $Run_Criteria_1 = $cek_run_setup['Run_Criteria_1'];
    $EventName = $cek_run_setup['EventName'];
    $RunEvery = $cek_run_setup['RunEvery'];
    $Run_Include_Doc_Type = $cek_run_setup['Run_Include_Doc_Type'];
    $Run_Include_Flow_Type = $cek_run_setup['Run_Include_Flow_Type'];
    $Run_Include_Criteria_1 = $cek_run_setup['Run_Include_Criteria_1'];
    $Barrier_Doc_Type = $cek_run_setup['Barrier_Doc_Type'];
    $Barrier_Flow_Type = $cek_run_setup['Barrier_Flow_Type'];
    $Run_Include_EPC = $cek_run_setup['Run_Include_EPC'];
    $Barrier_EPC = $cek_run_setup['Barrier_EPC'];
    $Run_Include_Year = $cek_run_setup['Run_Include_Year'];
    $Barrier_Year = $cek_run_setup['Barrier_Year'];
    $Run_Include_Month = $cek_run_setup['Run_Include_Month'];
    $Barrier_Month = $cek_run_setup['Barrier_Month'];
    $Run_Include_Date = $cek_run_setup['Run_Include_Date'];
    $Barrier_Date = $cek_run_setup['Barrier_Date'];
    $RunDigitYear = $cek_run_setup['RunDigitYear'];
    $RunDigitNum = $cek_run_setup['RunDigitNum'];
    $RunFormat = $cek_run_setup['RunFormat'];
    $Run_Start_Number = $cek_run_setup['Run_Start_Number'];
    $RunDescription = $cek_run_setup['RunDescription'];

    $Name_Flow_Type = $Flow_Type;
    $Name_Year = 0;

    $Cek_Year="";
    if($RunEvery=="Y" OR $RunEvery=="M"){
        if($Run_Include_Year=="Y" AND $RunDigitYear=='4'){
           $Name_Year=$tahun;
           $Cek_Year=" AND RunYear='$Name_Year'";
    }elseif($Run_Include_Year=="Y" AND $RunDigitYear=='2'){
            $Name_Year.=substr($tahun,2,2);
            $Cek_Year=" AND RunYear='$Name_Year'";
    }
}
    $Name_Month=$Cek_Month="";
    if($RunEvery=="M"){
       $Name_Month=$bulan;
       $Cek_Month=" AND RunMonth='$Name_Month'";
}
$stmt_run_setup = " SELECT * FROM [DILD_MASTER].[dbo].[App_EventRunNumber] 
                    WHERE  App_Code='$App_Code'
                    AND Sts_Record='A' 
                    AND EventCd='$EventCd' 
                    AND Doc_Type= '$Doc_Type' 
                    AND Flow_Type = '".$Flow_Type."' ".$Cek_Year." ".$Cek_Month." ";
                    // echo$stmt_run_setup;die;
$queryrunsetup = sqlsrv_query($conn, $stmt_run_setup);
$cek_run_number = sqlsrv_fetch_array($queryrunsetup);

if($Run_Include_Year=="Y"){
    $Run_Year='$Y';
}
$Name_Month=0;
if($Run_Include_Month=="Y"){
    $Name_Month=$bulan;
    $Run_Month='$M';
}
$Name_Date="";
if($Run_Include_Date=="Y"){
    $Name_Date=$hari;
    $Run_Date='$D';
}
$Name_Year_X=$Name_Year;
if($Name_Year=='0'){
    $Name_Year_X='';
}
$Name_Month_X=$Name_Month;
if($Name_Month=='0'){
    $Name_Month_X='';
}
$Cek_Code=$Name_Flow_Type.trim($Barrier_Flow_Type).$Name_Year_X.trim($Barrier_Year).$Name_Month_X.trim($Barrier_Month).$Name_Date.trim($Barrier_Date);
$Run_Format=$Name_Flow_Type.$Run_Year.trim($Barrier_Year).$Run_Month.trim($Barrier_Month).$Run_Date.trim($Barrier_Date).'$N';
$User_Entry=$User_Update=env('DEFAULT_AUDIT_USER');
$Date_Time_Entry=$Date_Time_Update=date("Y-m-d H:i:s");

if(empty($cek_run_number['EventCd'])){
    $Name_DigitNumber="";
    for($i=1;$i<=$RunDigitNum-1;$i++)$Name_DigitNumber.="0";
    $Flow_Type_EventRunNumber=$Cek_Code.$Name_DigitNumber."1";
    $Sts_Record_EventRunNumber='A';
    $Sts_Record='A';
    $Entity_Code = '-';
    $Profit_Center = '-';
    $Cost_Center = '-';
    $Class_CC = '-';
    // $EC_Req_structure = $result_get_structure['EC_Req'];
    // $PC_Req_structure = $result_get_structure['PC_Req'];
    // $CC_Req_structure = $result_get_structure['CC_Req'];
    // $Class_CC_Req_structure = $result_get_structure['Class_CC_Req'];

    // $EC_Req_structure = 'TEST';
    // $PC_Req_structure = 'TEST';
    // $CC_Req_structure = 'TEST';
    // $Class_CC_Req_structure = '1';
    $stmt_insert = "INSERT INTO [DILD_MASTER].[dbo].[App_EventRunNumber]
                                (App_Code, Entity_Code, Profit_Center, Cost_Center, Class_CC, Doc_Type, ModuleCd, MenuCd,
                                EventCd, SubEventCd, RunYear, RunMonth, Event_Run_Cd, SubEvent_Run_Cd, Flow_Type, 
                                RunNumber, Sts_Record, UE, DTE, UU, DTU) 
                    VALUES 
                                ('$App_Code', '$EC_Req_structure', '$PC_Req_structure', '$CC_Req_structure', '$Class_CC_Req_structure', '$Doc_Type', '$ModuleCd', '$MenuCd',
                                '$EventCd', '$SubEventCd', '$Name_Year_X', '$Name_Month_X', '$Event_Run_Cd', '$SubEvent_Run_Cd', '$Flow_Type', 
                                '1', '$Sts_Record', '$username', '$today', '$username', '$today')";
    // echo $stmt_insert;die;
    $queryinsert = sqlsrv_query($conn, $stmt_insert);
    // echo $Flow_Type_EventRunNumber;
    // header("refresh:5;url=../Front/IDP/assessmentlist.php");
    // echo"<script>alert(\"Nomor RunNumber: '$Flow_Type_EventRunNumber'\\nRunProses INSERT\");</script>";
    // die;
}else{
    $RunNumber = $cek_run_number['RunNumber'];
    $Result_RunNumber = $RunNumber+1;
    $Len_RunNumber=strlen($Result_RunNumber);
    if($RunDigitNum<$Len_RunNumber){
        echo"
            <script>alert(\"Sorry, Nomor kebanyakan...\");</script>
        ";
    }
    $Name_DigitNumber="";
    for($i=1;$i<=$RunDigitNum-$Len_RunNumber;$i++){
        $Name_DigitNumber.="0";
    }
    $Flow_Type_EventRunNumber=$Cek_Code.$Name_DigitNumber.$Result_RunNumber;
    $query_sql_runnumber = "UPDATE [DILD_MASTER].[dbo].[App_EventRunNumber]
                            SET    RunNumber='$Result_RunNumber', UU='$User_Update', DTU='$Date_Time_Update' 
                            WHERE  App_Code='$App_Code'
                            AND    Sts_Record='A' 
                            AND    EventCd='$EventCd' 
                            AND    Doc_Type= '$Doc_Type' 
                            AND    Flow_Type = '$Flow_Type' 
                            $Cek_Year $Cek_Month";
    // echo $query_sql_runnumber;die;
    $queryinsert = sqlsrv_query($conn, $query_sql_runnumber);
    // header("refresh:5;url=../Front/IDP/assessmentlist.php");
    // echo"<script>alert(\"Nomor RunNumber: '".$Flow_Type_EventRunNumber."'\\nPROSES UPDATE\");</script>";
    // $_SESSION['RunNumber'] = $Flow_Type_EventRunNumber;
    // echo $Flow_Type_EventRunNumber;
}
}

?>