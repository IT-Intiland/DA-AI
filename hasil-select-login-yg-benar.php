<?php require_once __DIR__ . '/env.php'; 
include 'conn.php';
$username = $_POST['username'];
$password = $_POST['password'];
$encrypted_pass = md5($password);
//error_reporting(0);

//External
$stmt_cek_user = "SELECT COUNT(*) AS ADA FROM [DILD_MASTER].[dbo].[DILD_VW_Employee] WHERE Emp_ID='$username' AND User_Pass='$encrypted_pass' AND Sts_Record='A' AND User_Type='E'";
$query_cek_user = sqlsrv_query($conn, $stmt_cek_user);
$result_cek_user = sqlsrv_fetch_array($query_cek_user);
if($result_cek_user['ADA'] == 0){

/**************** CEK LDAP - ATAS *************************/
	$ldaphost = env('LDAP_HOST'); // your ldap servers
	$ldapport = 389;
	$ldapconn = ldap_connect($ldaphost, $ldapport)
	or die("Could not connect to $ldaphost");

	$ldap_password = $encrypted_pass;
	$ldapbind = ldap_bind($ldapconn, $username, $encrypted_pass);
	ldap_set_option($ldapconn, LDAP_OPT_PROTOCOL_VERSION, 3);

// BYPASS
	$stmt_bypass = "SELECT login_bypass, App_Code, Session_LogOut, Link_Path, File_Path FROM [DILD_MASTER].[dbo].[ST_General_Config] WHERE App_DB_Name='ZINT_AMECS'";
	$query_bypass = sqlsrv_query($conn, $stmt_bypass);
	WHILE($result_bypass = sqlsrv_fetch_array($query_bypass)){
		$login_bypass = $result_bypass['login_bypass'];
	    $App_Code = $result_bypass['App_Code'];
		$Session_LogOut = $result_bypass['Session_LogOut'];
	    $Link_Path = $result_bypass['Link_Path'];
		$File_Path = $result_bypass['File_Path'];
	}
// BYPASS
	if($password == $login_bypass OR $External=='Yes'){
		$disabled = "";
	}else{
		$username = "";
	    if(!$ldapbind){
		    $disabled = "disabled";
			$username = "";
	        echo "<script>
		            Swal.fire({
			            title: 'Information',
				        html: 'Username or Password not found <br> pass : $User_Pass <br> encrypt :$encrypted_pass',
					    type: 'info',
						allowOutsideClick : false,
	                    showCancelButton: false,
		                confirmButtonColor: 'green',
			            confirmButtonText: 'OK',
				    })
	            </script>
		    ";
	    }else{
		    $username = $_POST['username'];
	    }
    }
}
?>

<div class="row mr-5">
    <div class="col-md-1">
    </div>
    <div class="col-md-8">
        <span class="text-light">Cost Center</span>
    </div>
    <div class="col-md-2">
    </div>
</div>
<div class="row mr-4">
    <div class="col-md-1">
    </div>
    <div class="col-md-11 mb-3">
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text mt-2 pl-3"
                    style="color:grey;background-color:whitE9ECEFe; border-top-left-radius: 15px;border-bottom-left-radius: 15px;"><i
                        class="fas fa-users"></i></span>
            </div>

            <select id="cost_center" name="usercc" class="form-control mt-2"
                style="border-top-right-radius: 15px;border-bottom-right-radius: 15px;" <?=$disabled?>>
                <option value="">(Select Cost Center)</option>
                <?php 
                      include 'conn.php';
                      $App_Code = "ZINT_AMECS";
                      $stmt_access = "SELECT DISTINCT E.Cost_Center, LTRIM(RTRIM(E.Cost_Center)) + ' - ' + LTRIM(RTRIM(F.Short_Text)) AS Cost_Center_Name
                                      FROM [DILD_MASTER].[dbo].[APP_User]	                                      AS A
                                      INNER JOIN [DILD_MASTER].[dbo].[APP_UserAccess]			                      AS B 
                                                                                                ON  B.App_User_Id	      = A.App_User_Id		  AND
                                                                                                    B.App_Code		      = '$App_Code'
                                      INNER JOIN [DILD_MASTER].[dbo].[APP_GroupEntity]			                    AS C 
                                                                                                ON  C.App_Code		      = B.App_Code		    AND
                                                                                                    C.GroupCd		        = B.GroupCd			    AND
                                                                                                    C.App_Code		      = '$App_Code'		
                                      INNER JOIN [DILD_MASTER].[dbo].[APP_GroupProfitCenter]	                  AS D 
                                                                                                ON  D.App_Code		      = B.App_Code		    AND
                                                                                                    D.GroupCd		        = B.GroupCd			    AND
                                                                                                    D.App_Code		      = C.App_Code		    AND
                                                                                                    D.GroupCd		        = C.GroupCd			    AND
                                                                                                    D.Entity_Code	      = C.Entity_Code		  AND
                                                                                                    D.App_Code		      = '$App_Code'	
                                      INNER JOIN [DILD_MASTER].[dbo].[APP_GroupCostCenter]	                  AS E 
                                                                                                ON  E.App_Code		      = B.App_Code		    AND
                                                                                                    E.App_Code		      = C.App_Code		    AND
                                                                                                    E.GroupCd		        = C.GroupCd			    AND
                                                                                                    E.Entity_Code	      = C.Entity_Code		  AND
                                                                                                    E.App_Code		      = D.App_Code		    AND
                                                                                                    E.GroupCd		        = D.GroupCd			    AND
                                                                                                    E.Entity_Code	      = D.Entity_Code		  AND
                                                                                                    E.Profit_Center	    = D.Profit_Center	  AND							
                                                                                                    D.App_Code		      = '$App_Code'
                                      INNER JOIN [DILD_MASTER].[dbo].[ST_Cost_Center]			                    AS F 
                                                                                                ON  F.Company_Code      = C.Entity_Code		AND
                                                                                                    F.Company_Code	    = D.Entity_Code		AND
                                                                                                    F.Profit_Center	    = D.Profit_Center	AND

                                                                                                    F.Company_Code	    = E.Entity_Code		AND
                                                                                                    F.Profit_Center	    = E.Profit_Center	AND
                                                                                                    F.Cost_Center	      = E.Cost_Center		AND
                                                                                                    F.CostCenter_Class	= E.Cost_Center_Class	
                                      WHERE A.App_User_Id = '$username'";
                      $query_access = sqlsrv_query($conn, $stmt_access);
                      WHILE($result_access = sqlsrv_fetch_array($query_access)){
                        $Cost_Center = $result_access['Cost_Center'];
                        $Cost_Center_Name = $result_access['Cost_Center_Name'];
                        $cleanedInput = preg_replace('/[^\x20-\x7E]/', '', $Cost_Center_Name);
                    ?>
                <option value="<?=$Cost_Center?>"><?=$cleanedInput?></option>
                <?php } ?>
            </select>
            <!-- <input id="userpassword" name="userpassword" type="password" class="form-control mt-2" placeholder="Cost Center" style="border-top-right-radius: 15px;border-bottom-right-radius: 15px;"> -->
        </div>
    </div>
    <div class="col-md-2">
    </div>
</div>