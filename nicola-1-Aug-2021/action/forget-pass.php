<?php
$path = realpath(dirname(__FILE__));

include_once '../include/init.php';

$dbobj = new ConnectDb();
$cobj = new CustomFunctions();
$user = new Login();
if($cobj->is_ajax()){
	
	$json = json_decode(file_get_contents("php://input"));
	$forget_email = filter_var($json->forget_email, FILTER_SANITIZE_EMAIL);
	
	$chk_exist_email = $user->chk_exist_email($forget_email, SITE_ID);
	if(!empty($chk_exist_email)){
		
		$pass = $cobj->randomPassword();
		$pasword = hash('sha256', $pass);
		$uids = $chk_exist_email[0]->id;
		$usalt = $cobj->unique_salt();
		$unique_salt = $uids.$usalt;
		$msg  = 'Please use this password to login: '.trim($pass).'<br /><br /> From <br /> Nicola Florist';
		$subj = 'Reset your Password - Nicola Florist';
		$to   = $forget_email;
		$from = 'info@nicolaflorist.co.uk';
		$name = 'Nicola';
		$cobj->password_smtpmailer($to,$from, $name ,$subj, $msg);
		$cust_args = array('user_password' => $pasword, 'unique_key' => $unique_salt, 'pwd_status' => 1);
		$condition = array('id' => $uids);
		$update_stmt = $dbobj->update_record('op2mro9899_customers_login', $cust_args, $condition);
		if($update_stmt){
			echo json_encode(array('status' => 'true', 'msg' => 'Please use the password sent on your email id to login'));
		}else{
			echo json_encode(array('status' => 'false', 'msg' => 'Sorry, something went wrong please try again later'));
		}
	}else{
		echo json_encode(array('status' => 'false', 'msg' => 'Email not found in our database.'));
	}
	
	/*function forget_password(){
		$request = Slim::getInstance()->request();
		$post_string = json_decode($request->getBody());
		try{
			$chk_valid_email = chk_exist_email($post_string->forget_email);
			if(!empty($chk_valid_email)){
				$pass = randomPassword();
				$pasword = hash('sha256', $pass);
				$uids = $chk_valid_email[0]->id;
				$unique_salt = $uids.unique_salt();
				$msg  = 'Please use this password to login: '.trim($pass).'<br /><br /> From <br /> Fleur De Lis, Maidenhead';
				$subj = 'Reset your Password - Fleur de Lis, Maidenehad';
				$to   = $post_string->forget_email;
				$from = 'info@fleurdelisflorist.co.uk';
				$name = 'Fleurdelis';
				password_smtpmailer($to,$from, $name ,$subj, $msg);
				//Update Password
				$cust_args = array('user_password' => $pasword, 'unique_key' => $unique_salt, 'pwd_status' => 1);
				$condition = array('id' => $uids);
				$update_stmt = update_record('op2mro9899_customers_login', $cust_args, $condition);
				if($update_stmt){
					echo json_encode(array('status' => 'true', 'msg' => 'Please use the password sent on your email id to login'));
				}else{
					echo json_encode(array('status' => 'false', 'msg' => 'Sorry, something went wrong please try again later'));
				}
			}else{
				echo json_encode(array('status' => 'false', 'msg' => 'Email cannot be found.'));
			}
		}catch(PDOException $e){
			echo '{"error":{"text":'.$e->getMessage().'}}';
			return false;
		}
	}*/
}

?>
