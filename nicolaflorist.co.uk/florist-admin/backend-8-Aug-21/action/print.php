<?php
include_once '../includes/db.php';
include_once '../includes/custom-functions.php';

$obj = new ConnectDb();
$customObj = new CustomFunctions();

if($customObj->is_ajax()){
	
	 $action = $customObj->xss_clean($_POST['action']);
	 
	 switch($action){
		 case "print_action":
			$pid = intval($_POST['pid']);
			$pval = 1;
			$payemtID = intval($_POST['payemtID']);
			$data = array('print_status' => $pval);
			$q = $obj->update_row('op2mro9899_payments', $data,"WHERE payment_id = '$payemtID'");
			if($q){
				echo json_encode(array('msg' => 'true', 'status' => 'sucessfully updated'));
			}else{
				echo json_encode(array('msg' => 'false', 'status' => 'something went wrong'));
			}
		 break;
	 }
}

?>
