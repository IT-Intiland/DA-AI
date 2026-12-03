<?php 
    include '../conn.php';
    date_default_timezone_set('Asia/Jakarta');
    $username = $_SESSION['userid'];
    $userCC=$_SESSION["usercc"];
    $userCC_Class=1;
    $userPC=substr($userCC, 0, 7);
    $userEC=substr($userCC, 0, 4);
    $today = date('Y-m-d H:i:s');
    // echo '<pre>';
    // print_r($_POST['summary']);
    // echo '</pre>';die;
    if (isset($_POST['summary']) && is_array($_POST['summary'])) {
    foreach ($_POST['summary'] as $index => $row) {
        $Land_Folder = isset($row['Land_Folder']) ? $row['Land_Folder'] : '';
        $Jenis = isset($row['Jenis']) ? $row['Jenis'] : '';
        $Detail = isset($row['Detail']) ? $row['Detail'] : '';
        $Document_Number = isset($row['Document_Number']) ? $row['Document_Number'] : '';
        $Keterangan = isset($row['Keterangan']) ? $row['Keterangan'] : '';
        $Tanggal_Terbit = isset($row['Tanggal_Terbit']) ? $row['Tanggal_Terbit'] : '';
        $Tanggal_Expired = isset($row['Tanggal_Expired']) ? $row['Tanggal_Expired'] : '';
        $Luasan = isset($row['Luasan']) ? $row['Luasan'] : '';
        $DP_Group_Code = isset($row['DP_Group_Code_partial']) ? $row['DP_Group_Code_partial'] : '';
        $Col_Name1 = isset($row['Col_Name1_partial']) ? $row['Col_Name1_partial'] : '';
        $DP_Detail_Code = isset($row['DP_Detail_Code_partial']) ? $row['DP_Detail_Code_partial'] : '';
        $Detail_Seqn = isset($row['Detail_Seqn_partial']) ? $row['Detail_Seqn_partial'] : '';
        $Attachment = isset($row['Attachment']) ? $row['Attachment'] : '';

        // Use these variables as needed
        // echo "Row $index: Land_Folder = $Land_Folder, Jenis = $Jenis, Detail = $Detail, Document_Number = $Document_Number, Keterangan = $Keterangan, Tanggal_Terbit = $Tanggal_Terbit, Tanggal_Expired = $Tanggal_Expired, Luasan = $Luasan, Attachment = $Attachment<br>";
    }
}
$Doc_Type = $_POST['Doc_Type'];
// $FlowCrit = $_POST['FlowCrit'];
// $Criteria_Type = substr($FlowCrit, 4);
$Criteria_Type = "CC";
// $Flow_Type_DA = $FlowCrit;
// $Flow_Type_DA = substr($FlowCrit, 0, 3);
$Flow_Type_DA = "LND"  ;
// $Land_Folder = $_POST['Land_Folder'];
// $DP_Group_Code = $_POST['DP_Group_Code'];
// $DP_Detail_Code = $_POST['DP_Detail_Code'];
// $Col_Name1 = $_POST['Col_Name1'];
// $Detail_Seqn = $_POST['Detail_Seqn'];
// $Col_Desc = $_POST['Col_Desc'];
$Leret_Type = '-';

$res_Leret_Desc = $_POST['Leret_Desc'];
$res_res_Leret_Desc = str_replace("'",  "''", $res_Leret_Desc);
$Leret_Desc = trim(preg_replace('/\s+/', ' ', $res_res_Leret_Desc));

$Leret_Date = $_POST['Leret_Date'];
$DA_Loc_Code = "JKT01";
// $DP_Name = $_POST['DP_Name'];

// echo "Doc_Type: $Doc_Type<br>";
// echo "FlowCrit: $FlowCrit<br>";
// echo "Criteria_Type: $Criteria_Type<br>";
// echo "Flow_Type_DA: $Flow_Type_DA<br>";
// // echo "Land_Folder: $Land_Folder<br>"; -- gakepake
// echo "DP_Group_Code: $DP_Group_Code<br>";
// echo "DP_Detail_Code: $DP_Detail_Code<br>";
// echo "Col_Name1: $Col_Name1<br>";
// echo "Detail_Seqn: $Detail_Seqn<br>";
// // echo "Col_Desc: $Col_Desc<br>"; -- gakepake
// echo "Leret_Type: $Leret_Type<br>";
// echo "Leret_Desc: $Leret_Desc<br>";
// echo "Leret_Date: $Leret_Date<br>";
// echo "DA_Loc_Code: $DA_Loc_Code<br>";
// die;
    
    $stmt_get_empno = "SELECT Emp_No FROM [DILD_MASTER].[dbo].[DILD_VW_Employee] WHERE Emp_ID='$username'";
    // echo $stmt_get_empno."<br>";
    $query_get_empno = sqlsrv_query($conn, $stmt_get_empno);
    WHILE($result_get_empno = sqlsrv_fetch_array($query_get_empno)){
        $Emp_No_get = TRIM((string)$result_get_empno['Emp_No']);
    }

    $stmt_get_data_user_owner =  "SELECT Emp_No, Entity_Code, Profit_Center, Cost_Center
                            FROM [DILD_MASTER].[dbo].[DILD_VW_Employee_Cost_Center] 
                            WHERE Emp_No='$Emp_No_get'";
    $query_get_data_user_owner = sqlsrv_query($conn, $stmt_get_data_user_owner);
    if( $query_get_data_user_owner == "" ) {
        $Emp_No = '-';
        $Entity_Code = '-';
        $Profit_Center = '-';
        $Cost_Center = '-';
    }else{
        WHILE($result_get_data_user = sqlsrv_fetch_array($query_get_data_user_owner)){
            $Emp_No_owner = $result_get_data_user['Emp_No'];
            $Entity_Code_owner = $result_get_data_user['Entity_Code'];
            $Profit_Center_owner = $result_get_data_user['Profit_Center'];
            $Cost_Center_owner = $result_get_data_user['Cost_Center'];
        }
    }

    $stmt_get_ecpccc_req = "SELECT DISTINCT Company_Code, Profit_Center, Cost_Center 
                            FROM [DILD_MASTER].[dbo].[ST_Cost_Center] 
                            WHERE Cost_Center='$userCC'";
    $query_get_ecpccc_req = sqlsrv_query($conn, $stmt_get_ecpccc_req);
    WHILE($result_get_ecpccc = sqlsrv_fetch_array($query_get_ecpccc_req)){
        $Entity_Code_req = $result_get_ecpccc['Company_Code'];
        $Profit_Center_req = $result_get_ecpccc['Profit_Center'];
        $Cost_Center_req = $result_get_ecpccc['Cost_Center'];
    }

    $stmt_get_structure = " SELECT *
                            FROM [dbo].[DA_Fn_Structure_List]
                            ('$DA_Loc_Code', '$Entity_Code_req', '$Profit_Center_req', 'ID01001550', '1', '$Doc_Type', '$Flow_Type_DA')";
                            // WHERE Nomor=1 AND Apv_Title='ADMPR' AND Apv_User='$username'
                            // echo $stmt_get_structure."<br>";
                            // die;
    $query_get_structure = sqlsrv_query($conn, $stmt_get_structure);
    // WHILE($result_get_structure = sqlsrv_fetch_array($query_get_structure)){
    //     $Apv_Title_structure = $result_get_structure['Apv_Title'];
    //     $Apv_User_structure = $result_get_structure['Apv_User'];
    // }
    $query_get_count_structure = sqlsrv_query($conn, $stmt_get_structure, array(), array( "Scrollable" => 'static' ));
    $numrows_get_count_structure = sqlsrv_num_rows($query_get_count_structure);
    if($numrows_get_count_structure == ""){
        echo "<br>";
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    //     echo "
	// 	<script>
	// 		Swal.fire({
	// 			title: 'Information',
	// 			html: 'You have no access to current cost center',
	// 			icon: 'info',
	// 			showCancelButton: false,
	// 			confirmButtonColor: '#3FC3EE',
	// 			confirmButtonText: 'OK',
    //             allowOutsideClick: false
	// 		}).then((result) => {
	// 			if (result.value) {
	// 				window.location.href = 'index.php?pg=doccheckoutadd5';
	// 			}
	// 		})
	// 	</script>
	// ";
    die;
    }else{
    WHILE($result_get_structure = sqlsrv_fetch_array($query_get_structure)){
        $Nomor_structure = $result_get_structure['Nomor'];
        $DA_Loc_Code_structure = $result_get_structure['DA_Loc_Code'];
        $EC_Owner_structure = $result_get_structure['EC_Owner'];
        $PC_Owner_structure = $result_get_structure['PC_Owner'];
        $CC_Owner_structure = $result_get_structure['CC_Owner'];
        $Class_CC_Owner_structure = $result_get_structure['Class_CC_Owner'];
        $EC_Req_structure = $result_get_structure['EC_Req'];
        $PC_Req_structure = $result_get_structure['PC_Req'];
        $CC_Req_structure = $result_get_structure['CC_Req'];
        $Class_CC_Req_structure = $result_get_structure['Class_CC_Req'];
        $Doc_Type_structure = $result_get_structure['Doc_Type'];
        $Flow_Type_structure = $result_get_structure['Flow_Type'];
        $Criteria_Order_structure = $result_get_structure['Criteria_Order'];
        $Criteria_Type_structure = $result_get_structure['Criteria_Type'];
        $Apv_Seqn_structure = $result_get_structure['Apv_Seqn'];
        $Apv_Model_structure = $result_get_structure['Apv_Model'];
        $Apv_Order_structure = $result_get_structure['Apv_Order'];
        $Apv_Type_structure = $result_get_structure['Apv_Type'];
        $Apv_Group_structure = $result_get_structure['Apv_Group'];
        $Apv_Version_structure = $result_get_structure['Apv_Version'];
        $Apv_Default_structure = $result_get_structure['Apv_Default'];
        $Apv_Title_structure = $result_get_structure['Apv_Title'];
        $Apv_Flag_structure = $result_get_structure['Apv_Flag'];
        $Apv_User_structure = $result_get_structure['Apv_User'];
        $Apv_Cancel_Doc_structure = $result_get_structure['Apv_Cancel_Doc'];
        $Apv_Close_Doc_structure = $result_get_structure['Apv_Close_Doc'];
        $Apv_Doc_Review_structure = $result_get_structure['Apv_Doc_Review'];
        $Apv_ByPass_structure = $result_get_structure['Apv_ByPass'];
        $Apv_Valid_Until_structure = $result_get_structure['Apv_Valid_Until'];
    }
    //     echo "=========================== STRUCTURE LIST ===========================<br>";
    //     echo "Nomor_structure : <b>".$Nomor_structure."</b><br>";
    //     echo "DA_Loc_Code_structure : <b>".$DA_Loc_Code_structure."</b><br>";
    //     echo "EC_Owner_structure : <b>".$EC_Owner_structure."</b><br>";
    //     echo "PC_Owner_structure : <b>".$PC_Owner_structure."</b><br>";
    //     echo "CC_Owner_structure : <b>".$CC_Owner_structure."</b><br>";
    //     echo "Class_CC_Owner_structure : <b>".$Class_CC_Owner_structure."</b><br>";
    //     echo "EC_Req_structure : <b>".$EC_Req_structure."</b><br>";
    //     echo "PC_Req_structure : <b>".$PC_Req_structure."</b><br>";
    //     echo "CC_Req_structure : <b>".$CC_Req_structure."</b><br>";
    //     echo "Class_CC_Req_structure : <b>".$Class_CC_Req_structure."</b><br>";
    //     echo "Doc_Type_structure : <b>".$Doc_Type_structure."</b><br>";
    //     echo "Flow_Type_structure : <b>".$Flow_Type_structure."</b><br>";
    //     echo "Criteria_Order_structure : <b>".$Criteria_Order_structure."</b><br>";
    //     echo "Criteria_Type_structure : <b>".$Criteria_Type_structure."</b><br>";
    //     echo "Apv_Seqn_structure : <b>".$Apv_Seqn_structure."</b><br>";
    //     echo "Apv_Model_structure : <b>".$Apv_Model_structure."</b><br>";
    //     echo "Apv_Order_structure : <b>".$Apv_Order_structure."</b><br>";
    //     echo "Apv_Type_structure : <b>".$Apv_Type_structure."</b><br>";
    //     echo "Apv_Group_structure : <b>".$Apv_Group_structure."</b><br>";
    //     echo "Apv_Version_structure : <b>".$Apv_Version_structure."</b><br>";
    //     echo "Apv_Default_structure : <b>".$Apv_Default_structure."</b><br>";
    //     echo "Apv_Title_structure : <b>".$Apv_Title_structure."</b><br>";
    //     echo "Apv_Flag_structure : <b>".$Apv_Flag_structure."</b><br>";
    //     echo "Apv_User_structure : <b>".$Apv_User_structure."</b><br>";
    //     echo "Apv_Cancel_Doc_structure : <b>".$Apv_Cancel_Doc_structure."</b><br>";
    //     echo "Apv_Close_Doc_structure : <b>".$Apv_Close_Doc_structure."</b><br>";
    //     echo "Apv_Doc_Review_structure : <b>".$Apv_Doc_Review_structure."</b><br>";
    //     echo "Apv_ByPass_structure : <b>".$Apv_ByPass_structure."</b><br>";
    //     echo "Apv_Valid_Until_structure : <b>".$Apv_Valid_Until_structure->format('Y-m-d')."</b><br>";
    //     echo "=========================== STRUCTURE LIST ===========================<br><br>";
    // die;

    include 'runnumber-LND.php';
    // die;
    // echo $stmt_get_data_user_owner."<br>";
    // die;
    
    $Doc_Type = 'TNH';
        // ============================== INSERT TRX_DA_COLLECTION_DOC ==============================
    $stmt_insert_collection = "INSERT INTO [dbo].[Trx_DA_Collection_Doc]
                                           (Doc_Type, Doc_Code, EC_Owner, 
                                            PC_Owner, CC_Owner, Class_CC_Owner, 
                                            Flow_Type, DA_Loc_Code, 
                                            Doc_Code_Date, Sts_Record, 
                                            UE, DTE, UU, DTU)
                                VALUES      ('$Doc_Type','$Flow_Type_EventRunNumber', '$EC_Owner_structure', 
                                             '$PC_Owner_structure', '$CC_Owner_structure', '1', 
                                             'LND', '-', 
                                             '$today', 'A', 
                                             '$username', '$today', '$username', '$today')";
    // echo "=================== COLLECTION ===================<br>";
    // echo $stmt_insert_collection."<br>";
    // echo "=================== COLLECTION ===================<br><br>";
    // die;
    sqlsrv_query($conn, $stmt_insert_collection);
        // ============================== INSERT TRX_DA_COLLECTION_DOC ==============================
   
        // ============================== INSERT TRX_LAND_HEADER ==============================
    $Leret_Class_CC_owner = 1;
    $Leret_Class_CC_Req = 1;
    $Leret_PIC_Req = $username;
    $Leret_Cancel_Remarks = '-';
    $Leret_Cat = '-';
    $Leret_Trx_For = '-';
    $Leret_Level = '-';
    $Leret_Type = '-';
    $Leret_Class = '-';
    $Sts_Apv_header = 'T';
    $Sts_Record_header = 'A';
    // $stmt_insert_header = "INSERT INTO [dbo].[Trx_Leret_Header]
    //                                    (Doc_Type, Leret_Code, 
    //                                     Leret_EC_Owner, Leret_PC_Owner, Leret_CC_Owner, 
    //                                     Leret_Class_CC_Owner, DA_Loc_Code, Flow_Type, 
    //                                     Leret_EC_Req, Leret_PC_Req, Leret_CC_Req, 
    //                                     Leret_Class_CC_Req, Leret_Date, Leret_PIC_Req, Leret_Desc, 
    //                                     Leret_Cancel_Remarks, Leret_Cat, Leret_Trx_For, 
    //                                     Leret_Level, Leret_Type, Leret_Class, 
    //                                     Sts_Apv, Sts_Record, 
    //                                     UE, DTE, UU, DTU)
    //                         VALUES     ('$Doc_Type', '$Flow_Type_EventRunNumber',
    //                                     '$EC_Owner_structure', '$PC_Owner_structure', '$CC_Owner_structure', 
    //                                     '$Leret_Class_CC_owner', '$DA_Loc_Code', '$Flow_Type_DA', 
    //                                     '$Entity_Code_req', '$Profit_Center_req', '$Cost_Center_req', 
    //                                     '$Leret_Class_CC_Req', '$Leret_Date', '$Leret_PIC_Req', '$Leret_Desc', 
    //                                     '$Leret_Cancel_Remarks', '$Leret_Cat', '$Leret_Trx_For', 
    //                                     '$Leret_Level', '$Leret_Type', '$Leret_Class', 
    //                                     '$Sts_Apv_header', '$Sts_Record_header', 
    //                                     '$username', '$today', '$username', '$today')";
    // echo "=================== HEADER ===================<br>";
    // echo $stmt_insert_header."<br>";
    // echo "=================== HEADER ===================<br><br>";
    // sqlsrv_query($conn, $stmt_insert_header);


    $stmt_insert_header = "INSERT INTO [dbo].[Trx_LD_Header]
                                        (Doc_Type, LD_Code, LD_EC_Owner, 
                                         LD_PC_Owner, LD_CC_Owner, LD_Class_CC_Owner, 
                                         DA_Loc_Code, Flow_Type, LD_EC_Req, 
                                         LD_PC_Req, LD_CC_Req, LD_Class_CC_Req, 
                                         LD_Submission_Date, LD_Req_Date, LD_PIC_Req, 
                                         LD_Desc, LD_Cancel_Remarks, LD_Cat, 
                                         LD_Type, LD_Source, Sts_Apv, 
                                         Sts_Record, UE, DTE, UU, DTU)
                            VALUES     ('$Doc_Type', '$Flow_Type_EventRunNumber', '$EC_Owner_structure', 
                                        '$PC_Owner_structure', '$CC_Owner_structure', '$Leret_Class_CC_owner', 
                                        '$DA_Loc_Code', '$Flow_Type_DA', '$Entity_Code_req', 
                                        '$Profit_Center_req', '$Cost_Center_req', '$Leret_Class_CC_Req', 
                                        '$today', '$Leret_Date', '$Leret_PIC_Req', 
                                        '$Leret_Desc', '$Leret_Cancel_Remarks', '$Leret_Cat', 
                                        '-', 'I', 'T', 
                                        'A', '$username', '$today', '$username', '$today')";
        // echo "=================== HEADER ===================<br>";
        // echo $stmt_insert_header."<br>";
        // echo "=================== HEADER ===================<br><br>";
        sqlsrv_query($conn, $stmt_insert_header);
        // ============================== INSERT TRX_LAND_HEADER ==============================

    // die;

        // ============================== INSERT TRX_LAND_DETAIL ==============================
    // $total = count($Land_Folder);
    // $Leret_Seqn=0;
    // for($x=0; $x<$total; $x++){
        // $Leret_Seqn++;
        // $stmt_get_data_owner = "SELECT DISTINCT Doc_Type, Land_EC_Owner, Land_PC_Owner, Land_CC_Owner
        //                         FROM   [dbo].[Trx_Land_Detail]
        //                         WHERE  Land_Folder='$Land_Folder[$x]'
        //                         AND    Col_Name1='$Col_Name1[$x]'
        //                         AND    Detail_Seqn='$Detail_Seqn[$x]'
        //                         AND    Sts_Record='A'";
        //                         // echo $stmt_get_data_owner."<br><br>";
        // $query_get_data_owner = sqlsrv_query($conn, $stmt_get_data_owner);
        // WHILE(  $result_get_data_owner = sqlsrv_fetch_array($query_get_data_owner)){
        //         $Doc_Type = $result_get_data_owner['Doc_Type'];
        //         $Land_EC_Owner = $result_get_data_owner['Land_EC_Owner'];
        //         $Land_PC_Owner = $result_get_data_owner['Land_PC_Owner'];
        //         $Land_CC_Owner = $result_get_data_owner['Land_CC_Owner'];
        // }

        // echo "Land Folder $x: ".$Land_Folder[$x]."<br>";
        // echo "Land Col_Name1 $x: ".$Col_Name1[$x]."<br>";
        // echo "Land Detail_Seqn $x: ".$Detail_Seqn[$x]."<br>";
        // echo "Land Desc   $x: ".$Col_Desc[$x]."<br><br>";

        $Leret_Detail_Desc_detail = '-';
        $Leret_Date_Return_detail = date('Y-m-d H:i:s');
        $Land_Class_CC_Owner = '1';
        $Leret_Cat_detail = '-';
        $Leret_Trx_For_detail = '-';
        $Leret_Level_detail = '-';
        $Leret_Type_detail = '-';
        $Leret_Class_detail = '-';
        $Sts_Record_detail = 'A';
        // $stmt_insert_detail = "INSERT INTO [dbo].[Trx_Leret_Detail]
        //                                    (Doc_Type, Leret_EC_Owner, Leret_PC_Owner, 
        //                                    Leret_CC_Owner, Leret_Class_CC_Owner, Leret_Code, 
        //                                    Land_Folder, DP_Group_Code, DP_Detail_Code, 
        //                                    Land_Detail_Seqn, Leret_Seqn, DP_Name, Col_Name1,
        //                                    Leret_Detail_Desc, Leret_Date_Return, Leret_Cat, 
        //                                    Leret_Trx_For, Leret_Level, Leret_Type, 
        //                                    Leret_Class, 
        //                                    Sts_Record, UE, DTE, UU, DTU)
        //                         VALUES     ('$Doc_Type', '$EC_Owner_structure', '$PC_Owner_structure', 
        //                                     '$CC_Owner_structure', '$Land_Class_CC_Owner', '$Flow_Type_EventRunNumber', 
        //                                     '$Land_Folder[$x]', '$DP_Group_Code[$x]', '$DP_Detail_Code[$x]', 
        //                                     '$Detail_Seqn[$x]', '$Leret_Seqn', '$DP_Name[$x]', '$Col_Name1[$x]',
        //                                     '$Leret_Detail_Desc_detail', '$Leret_Date_Return_detail', '$Leret_Cat_detail', 
        //                                     '$Leret_Trx_For_detail', '$Leret_Level_detail', '$Leret_Type_detail', 
        //                                     '$Leret_Class_detail', 
        //                                     '$Sts_Record_detail', '$username', '$today', '$username', '$today')";
        // echo "=================== DETAIL [$x] ===================<br>";
        // echo $stmt_insert_detail."<br>";
        // echo "=================== DETAIL ========================<br><br>";
        // sqlsrv_query($conn, $stmt_insert_detail);


            if (isset($_POST['summary']) && is_array($_POST['summary'])) {
                foreach ($_POST['summary'] as $index => $row) {
                    $Land_Folder = isset($row['Land_Folder']) ? $row['Land_Folder'] : '';
                    $Jenis = isset($row['Jenis']) ? trim((string)$row['Jenis']) : '';
                    $Detail = isset($row['Detail']) ? trim((string)$row['Detail']) : '';
                    $Document_Number = isset($row['Document_Number']) ? $row['Document_Number'] : '';
                    $Keterangan = isset($row['Keterangan']) ? $row['Keterangan'] : '';
                    $Tanggal_Terbit = isset($row['Tanggal_Terbit']) ? $row['Tanggal_Terbit'] : '';
                    $Tanggal_Expired = isset($row['Tanggal_Expired']) ? $row['Tanggal_Expired'] : '';
                    $Luasan = isset($row['Luasan']) ? $row['Luasan'] : '';
                    $DP_Group_Code = isset($row['DP_Group_Code_partial']) ? $row['DP_Group_Code_partial'] : '';
                    $Col_Name1 = isset($row['Col_Name1_partial']) ? $row['Col_Name1_partial'] : '';
                    $DP_Detail_Code = isset($row['DP_Detail_Code_partial']) ? $row['DP_Detail_Code_partial'] : '';
                    $Detail_Seqn = isset($row['Detail_Seqn_partial']) ? $row['Detail_Seqn_partial'] : '';
                    $Attachment = isset($row['Attachment']) ? $row['Attachment'] : '';

                    $Leret_Seqn = $index + 1;
                    $Land_Class_CC_Owner = '1';
                    $Leret_Detail_Desc_detail = '-';
                    $Leret_Date_Return_detail = date('Y-m-d H:i:s');
                    $Leret_Cat_detail = '-';
                    $Leret_Type_detail = '-';
                    $Leret_Extend = '-';
                    $BAST_Status = 'I';
                    $Reff_Code = '-';
                    $Reff_Seqn = '0';
                    $Sts_Record_detail = 'A';

                    // QUERY GET DP_Group_Code
                    $stmt_get_dp_group_code = "SELECT DP_Group_Code FROM [dbo].[ST_Group_DP_Header] WHERE Doc_Type='$Doc_Type' AND DP_Group_Desc='$Jenis'";
                    // echo $stmt_get_dp_group_code;
                    $query_get_dp_group_code = sqlsrv_query($conn, $stmt_get_dp_group_code);
                    WHILE($result_get_dp_group_code = sqlsrv_fetch_array($query_get_dp_group_code)){
                        $DP_Group_Code_get = $result_get_dp_group_code['DP_Group_Code'];
                    }
                    // QUERY GET DP_Group_Code

                    // QUERY GET DP_Detail_Code
                    $stmt_get_dp_detail_code = "SELECT DP_Detail_Code FROM [dbo].[ST_Group_DP_Detail] WHERE Doc_Type='$Doc_Type' AND DP_Group_Code='$DP_Group_Code_get' AND DP_Name='$Detail'";
                    // echo $stmt_get_dp_detail_code;
                    $query_get_dp_detail_code = sqlsrv_query($conn, $stmt_get_dp_detail_code);
                    WHILE($result_get_dp_detail_code = sqlsrv_fetch_array($query_get_dp_detail_code)){
                        $DP_Detail_Code_get = $result_get_dp_detail_code['DP_Detail_Code'];
                    }
                    // QUERY GET DP_Detail_Code

                    // QUERY GET Col_Name1
                    $stmt_get_col_name1 = "SELECT DP_Group_Code, DP_Detail_Code, Col_Name1, Col_Order FROM [dbo].[ST_DP_Column] WHERE Doc_Type='$Doc_Type' AND DP_Group_Code='$DP_Group_Code_get' AND DP_Detail_Code='$DP_Detail_Code_get'";
                    $query_get_col_name1 = sqlsrv_query($conn, $stmt_get_col_name1);
                    WHILE($result_get_col_name1 = sqlsrv_fetch_array($query_get_col_name1)){
                        $DP_Group_Code_res = $result_get_col_name1['DP_Group_Code'];
                        $DP_Detail_Code_res = $result_get_col_name1['DP_Detail_Code'];
                        $Col_Name1_res = $result_get_col_name1['Col_Name1'];
                        $Col_Order_res = $result_get_col_name1['Col_Order'];
                    }
                    // QUERY GET Col_Name1

                    $stmt_insert_detail = "INSERT INTO [dbo].[Trx_LD_Detail]
                                            (Doc_Type, LD_EC_Owner, LD_PC_Owner, 
                                             LD_CC_Owner, LD_Class_CC_Owner, LD_Code, 
                                             LD_Seqn, Land_Folder, DP_Group_Code, 
                                             DP_Detail_Code, Col_Name1, Land_Detail_Seqn, 
                                             LD_Detail_Desc, LD_Release_Date, LD_Cat, 
                                             LD_Type, LD_Extend, BAST_Status, 
                                             Reff_Code, Reff_Seqn, Sts_Record, 
                                             UE, DTE, UU, DTU)
                                            VALUES
                                            ('$Doc_Type', '$EC_Owner_structure', '$PC_Owner_structure', 
                                             '$CC_Owner_structure', '$Land_Class_CC_Owner', '$Flow_Type_EventRunNumber', 
                                             '$Leret_Seqn', '$Land_Folder', '$DP_Group_Code_res', 
                                             '$DP_Detail_Code_res', '$Col_Name1_res', '$Col_Order_res', 
                                             '$Leret_Detail_Desc_detail', '$Leret_Date_Return_detail', '$Leret_Cat_detail', 
                                             '$Leret_Type_detail', '$Leret_Extend', '$BAST_Status', 
                                             '$Reff_Code', '$Reff_Seqn', '$Sts_Record_detail', 
                                             '$username', '$today', '$username', '$today')";
                    sqlsrv_query($conn, $stmt_insert_detail);                                    
                    // echo "=================== DETAIL [$Leret_Seqn] ===================<br>";
                    // echo $stmt_insert_detail."<br>";
                    // echo "=================== DETAIL ========================<br><br>";

                }
            }
       
    // }
        // ============================== INSERT TRX_LAND_DETAIL ==============================

    // die;
        // ============================== INSERT TRX_DA_APV ==============================
    // $stmt_get_ST_DA_Owner_Apv = "SELECT * 
    //                              FROM [dbo].[ST_DA_Owner_Apv]
    //                              WHERE Apv_User";
    // $query_get_ST_DA_Owner_Apv = sqlsrv_query($conn, $stmt_get_ST_DA_Owner_Apv);
    // WHILE($result_get_ST_DA_Owner_Apv = sqlsrv_fetch_array($query_get_ST_DA_Owner_Apv)){

    // }
    $Class_CC_Req = 1;
    $Apv_Seqn = 1;
    $Apv_Model = 1;
    $Apv_Order = 1;
    $Apv_Type = 1;
    $Apv_Group = 1;
    $Apv_Version = 1;
    $Apv_Flag = "NN";
    $Apv_Default = 'N';
    $Apv_Title = 'ADMPR';
    $Apv_ByPass = 'N';
    $Apv_Action = 'A';
    $Apv_Action_Log = 'C';
    $stmt_get_Apv_Action_Log = "SELECT Action_Desc FROM [dbo].[ST_Action_Status] WHERE Status_Action='$Apv_Action_Log'";
    $query_get_Apv_Action_Log = sqlsrv_query($conn, $stmt_get_Apv_Action_Log);
    WHILE($result_get_Apv_Action_Log = sqlsrv_fetch_array($query_get_Apv_Action_Log)){
        $Action_Desc_Log = $result_get_Apv_Action_Log['Action_Desc'];
    }
    $Apv_Desc = '-';
    $Apv_Desc_Log = 'Create';
    $Apv_Status = 'T';
    $stmt_insert_apv = "INSERT INTO [dbo].[Trx_DA_Apv]
                                    (Doc_Type, Doc_Code, 
                                     EC_Owner, PC_Owner, CC_Owner, 
                                     Class_CC_Owner, Criteria_Type, Flow_Type, 
                                     DA_Loc_Code, EC_Req, PC_Req, 
                                     CC_Req, Class_CC_Req, Apv_Seqn, 
                                     Apv_Model, Apv_Order, Apv_Type, 
                                     Apv_Group, Apv_Version, Apv_Flag, 
                                     Apv_Default, Apv_Date, Apv_Title, 
                                     Apv_User, Apv_ByPass, 
                                     Apv_Action, Apv_Desc, Apv_Status, 
                                     Sts_Record, UE, DTE, UU, DTU)
                        VALUES      ('$Doc_Type', '$Flow_Type_EventRunNumber', 
                                     '$EC_Owner_structure', '$PC_Owner_structure', '$CC_Owner_structure', 
                                     '$Class_CC_Owner_structure', '$Criteria_Type', '$Flow_Type', 
                                     '$DA_Loc_Code', '$Entity_Code_req', '$Profit_Center_req', 
                                     '$Cost_Center_req', '$Class_CC_Req', '$Apv_Seqn', 
                                     '$Apv_Model', '$Apv_Order', '$Apv_Type', 
                                     '$Apv_Group', '$Apv_Version', '$Apv_Flag', 
                                     '$Apv_Default', '$today', '$Apv_Title', 
                                     '$username', '$Apv_ByPass', 
                                     '$Apv_Action', '$Apv_Desc', '$Apv_Status', 
                                     '$Sts_Record', '$username', '$today', '$username', '$today')";
    // echo "=================== APV ===================<br>";
    // echo $stmt_insert_apv."<br>";
    // echo "=================== APV ===================<br><br>";
    
    sqlsrv_query($conn, $stmt_insert_apv);
        // ============================== INSERT TRX_DA_APV ==============================

        // ============================== INSERT TRX_DA_LOG ==============================
    $Log_Seqn = 1;
    $stmt_insert_log = "INSERT INTO [dbo].[Trx_DA_Log]
                                    (Doc_Type, Doc_Code,
                                     EC_Owner, PC_Owner, CC_Owner, 
                                     Class_CC_Owner, Criteria_Type, Flow_Type, Log_Seqn,
                                     DA_Loc_Code, Log_EC_Req, Log_PC_Req, Log_CC_Req,
                                     Apv_Seqn, Apv_Model, Apv_Order, 
                                     Apv_Type, Apv_Group, Apv_Version, 
                                     Apv_Flag, Apv_Default, Apv_Date, 
                                     Apv_Title, Apv_User,
                                     Apv_ByPass, Log_Action, Log_Desc, 
                                     Apv_Status, 
                                     Sts_Record, UE, DTE, UU, DTU)
                        VALUES      ('$Doc_Type', '$Flow_Type_EventRunNumber', 
                                     '$EC_Owner_structure', '$PC_Owner_structure', '$CC_Owner_structure', 
                                     '$Class_CC_Owner_structure', '$Criteria_Type', '$Flow_Type', '$Log_Seqn', 
                                     '$DA_Loc_Code', '$Entity_Code_req', '$Profit_Center_req', '$Cost_Center_req', 
                                     '$Apv_Seqn', '$Apv_Model', '$Apv_Order', 
                                     '$Apv_Type', '$Apv_Group', '$Apv_Version', 
                                     '$Apv_Flag', '$Apv_Default', '$today', 
                                     '$Apv_Title', '$username',
                                     '$Apv_ByPass', '$Apv_Action_Log', '$Action_Desc_Log', 
                                     '$Apv_Status', 
                                     '$Sts_Record', '$username', '$today', '$username', '$today')";
    // echo "=================== LOG ===================<br>";
    // echo $stmt_insert_log."<br>";
    // echo "=================== LOG ===================<br><br>";
    // die;
    sqlsrv_query($conn, $stmt_insert_log);
    // die;
        // ============================== INSERT TRX_DA_LOG ==============================
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    echo "<br>";
    echo "
        <script>
            Swal.fire({
                title: 'Success',
                html: 'Data successfully created',
                icon: 'success',
                showCancelButton: false,
                confirmButtonColor: '#A5DC86',
                confirmButtonText: 'OK',
                allowOutsideClick: false
            }).then((result) => {
                if (result.value) {
                    window.location.href = '../index.php?pg=Lend_List';
                }
            })
        </script>
    ";
}

?>