<?php require_once __DIR__ . '/env.php'; 
include 'conn.php';
$username = $_POST['username'];
$password = $_POST['password'];
$encrypted_pass = md5($password);
error_reporting(1);

//External
$stmt_cek_user = "SELECT COUNT(*) AS ADA FROM [DILD_MASTER].[dbo].[DILD_VW_Employee] WHERE Emp_ID='$username' AND User_Pass='$encrypted_pass' AND Sts_Record='A' AND User_Type='E'";
$query_cek_user = sqlsrv_query($conn, $stmt_cek_user);
$result_cek_user = sqlsrv_fetch_array($query_cek_user);
$isiannya = $result_cek_user['ADA'];
$_SESSION['external']='Y';
if($isiannya == 0){
	$_SESSION['external']='N';

/**************** CEK LDAP - ATAS *************************/
	$ldaphost = env('LDAP_HOST'); // your ldap servers
	$ldapport = 389;
	$ldapconn = ldap_connect($ldaphost, $ldapport)
	or die("Could not connect to $ldaphost");
	$ldap_password = $_POST["password"];
	$ldap_user = $username;
	if(strpos($ldap_user, '@')==false) $ldap_user = $ldap_user ."@intiland.com";
	$ldapbind = ldap_bind($ldapconn, $ldap_user, $ldap_password);
	ldap_set_option($ldapconn, LDAP_OPT_PROTOCOL_VERSION, 3);
}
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
if($password == $login_bypass OR $isiannya <> 0){
	$disabled = "";
}else{
	$username = "";
    if(!$ldapbind){
	    $disabled = "disabled";
		$username = "";
        echo "<script>
	            Swal.fire({
		            title: 'Information',
			        html: 'Username or Password not found',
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
                      $stmt_access = "SELECT * FROM [DILD_MASTER].[dbo].[BOF_Fn_Get_Access_CC_Login] ('$App_Code','$username')";
                      $query_access = sqlsrv_query($conn, $stmt_access);
                      WHILE($result_access = sqlsrv_fetch_array($query_access)){
                        // $Loc_Code = $result_access['Loc_Code'];
                        $Cost_Center = $result_access['CC'];
                        $Cost_Center_Class = $result_access['Class_CC'];
                        $Cost_Center_Name = $result_access['CC_Name'];
                        $cleanedInput = preg_replace('/[^\x20-\x7E]/', '', $Cost_Center_Name);
                    ?>
                <option value="<?=$Cost_Center?>_<?=$Cost_Center_Class?>"><?=$cleanedInput?></option>
                <?php } ?>
            </select>
            <!-- <input id="userpassword" name="userpassword" type="password" class="form-control mt-2" placeholder="Cost Center" style="border-top-right-radius: 15px;border-bottom-right-radius: 15px;"> -->
        </div>
    </div>
    <div class="col-md-2">
    </div>
</div>