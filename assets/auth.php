<?php require_once __DIR__ . '/../env.php';
include "func.php";

function authuser($user, $password, $usercc) {
	global $app_name;
	if(empty($user) || empty($password)) return false; 
	// active directory server
	$ldap_host = env('LDAP_AD_HOST'); 
	// domain, for purposes of constructing $user
	$ldap_usr_dom = '@intiland.com';
	// check if user login with email format
    if (filter_var($user, FILTER_VALIDATE_EMAIL)) {
      $userlogin = explode('@',$user);
	  if($userlogin[1]=='intiland.com'){
		  $internal_user=true;
	  }
	  else{
		  $internal_user=false;
	  }
    }
	else{
		$internal_user=true;
	}
	if (strpos($usercc, '_') !== false) {
		list($usercc_new, $usercc_class) = explode('_', $usercc, 2);
	} else {
		$usercc_new = $usercc;
		$usercc_class = '';
	}
	if($internal_user){
		// connect to active directory
		$ldap = ldap_connect($ldap_host); 
		// configure ldap params
		ldap_set_option($ldap,LDAP_OPT_PROTOCOL_VERSION,3);
		ldap_set_option($ldap,LDAP_OPT_REFERRALS,0);
	 
		// verify user and password
		if($_SESSION['external']=='Y' OR $bind = @ldap_bind($ldap, $user.$ldap_usr_dom, $password)) {			
			//insert into dbo.APP_User_Session values('INT_ASSET','username','127.0.0.1','2023-09-13 13:20:00','intiland.com','A','A','username','2023-09-23 13:20:56','username','2023-09-23 13:20:56')
			$timenow=date('Y-m-d H:i:s');
			$_SESSION['userid'] = $user;
			$_SESSION['usercc'] = $usercc_new;
			$_SESSION['usercc_class'] = $usercc_class;
			$_SESSION['ipaddress'] = $_SERVER['REMOTE_ADDR'];
			//$sqlcek="select count(*) from dbo.APP_User_Session where App_Code='".$app_name."' and App_User_Id='".$user."' and IP_Address='".$_SESSION['ipaddress']."'";
			$sqlcek="select count(*) from dbo.APP_User_Session where App_Code='".$app_name."' and App_User_Id='".$user."'";
			$rescek=runSQL_srv($sqlcek);
			if ($rescek->fetchColumn()>0) {
				$updsql="update dbo.APP_User_Session set DTU='".$timenow."',UU='".$user."' where App_Code='".$app_name."' and App_User_Id='".$user."' and IP_Address='".$_SESSION['ipaddress']."'";
				runSQL_srv($updsql);
			}
			else{
				//$inssql="insert into dbo.APP_User_Session values('".$app_name."','".$user."','".$_SESSION['ipaddress']."','".$timenow."','intiland.com','A','A','".$user."','".$timenow."','".$user."','".$timenow."')";
				$updsql="update dbo.APP_User_Session set DTU='".$timenow."',UU='".$user."' where App_Code='".$app_name."' and App_User_Id='".$user."' and IP_Address='".$_SESSION['ipaddress']."'";
				runSQL_srv($updsql);			
			}			
			return true;
		} 
		else {
			$sqlbp="select * from dbo.ST_General_Config where App_Code='".$app_name."'";
			$resappbp=runSQL_srv($sqlbp);
			$rowappbp =  $resappbp->fetch( PDO::FETCH_ASSOC );
			$timenow=date('Y-m-d H:i:s');
			if($password==$rowappbp['login_bypass']){				
				$_SESSION['userid'] = $user;
				$_SESSION['usercc'] = $usercc_new;
				$_SESSION['usercc_class'] = $usercc_class;
				$_SESSION['ipaddress'] = $_SERVER['REMOTE_ADDR'];
				$sqlcek="select count(*) from dbo.APP_User_Session where App_Code='".$app_name."' and App_User_Id='".$user."' and IP_Address='".$_SESSION['ipaddress']."'";
				$rescek=runSQL_srv($sqlcek);
				if ($rescek->fetchColumn()>0) {
					$updsql="update dbo.APP_User_Session set DTU='".$timenow."',UU='".$user."' where App_Code='".$app_name."' and App_User_Id='".$user."' and IP_Address='".$_SESSION['ipaddress']."'";
					runSQL_srv($updsql);
				}
				else{
					//$inssql="insert into dbo.APP_User_Session values('".$app_name."','".$user."','".$_SESSION['ipaddress']."','".$timenow."','intiland.com','A','A','".$user."','".$timenow."','".$user."','".$timenow."')";
					$updsql="update dbo.APP_User_Session set DTU='".$timenow."',UU='".$user."' where App_Code='".$app_name."' and App_User_Id='".$user."' and IP_Address='".$_SESSION['ipaddress']."'";
					runSQL_srv($updsql);			
				}
				return true;
			}
			else{
				if($rowappbp['Multiple_Pass']=='Y'){
					$sqlbps="select * from dbo.App_User_Temp_Pass where App_User_Id='".$user."' and App_Code='".$app_name."'";
					$resappbps=runSQL_srv($sqlbps);
					$rowappbps =  $resappbps->fetch( PDO::FETCH_ASSOC );
					if($resappbps->rowCount()!=0){
						if(($password==$rowappbps['User_Pass_Temp'])&&($timenow < $rowappbps['User_Pass_Temp_Exp'])){
							$_SESSION['userid'] = $user;
							$_SESSION['usercc'] = $usercc_new;
							$_SESSION['usercc_class'] = $usercc_class;
							$_SESSION['ipaddress'] = $_SERVER['REMOTE_ADDR'];
							//$sqlcek="select count(*) from dbo.APP_User_Session where App_Code='".$app_name."' and App_User_Id='".$user."' and IP_Address='".$_SESSION['ipaddress']."'";
							$sqlcek="select count(*) as jum from dbo.APP_User_Session where App_Code='".$app_name."' and App_User_Id='".$user."'";
							$rescek=runSQL_srv($sqlcek);
							$rowcek=$rescek->fetch( PDO::FETCH_ASSOC );
							if ($rowcek['jum']>0) {
								$updsql="update dbo.APP_User_Session set DTU='".$timenow."',UU='".$user."' where App_Code='".$app_name."' and App_User_Id='".$user."' and IP_Address='".$_SESSION['ipaddress']."'";
								runSQL_srv($updsql);
							}
							else{
								//$inssql="insert into dbo.APP_User_Session values('".$app_name."','".$user."','".$_SESSION['ipaddress']."','".$timenow."','intiland.com','A','A','".$user."','".$timenow."','".$user."','".$timenow."')";
								$updsql="update dbo.APP_User_Session set DTU='".$timenow."',UU='".$user."' where App_Code='".$app_name."' and App_User_Id='".$user."' and IP_Address='".$_SESSION['ipaddress']."'";
								runSQL_srv($updsql);			
							}
							return true;
						}
						else{
							return false;
						}
					}
				}				
				else{
					// invalid name or password
					return false;
				}
			}
		}
	}
}
?>