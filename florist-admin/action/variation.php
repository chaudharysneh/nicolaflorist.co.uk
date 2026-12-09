<?php
include_once '../includes/db.php';
include_once '../includes/custom-functions.php';

$obj = new ConnectDb();
$customObj = new CustomFunctions();

if($customObj->is_ajax()){

	   $action = $customObj->xss_clean($_POST['action']);
	   
	   switch($action){
		   
		   case "delete_variation":
				$delete_id = $customObj->DecryptClientId($_POST['delid']);
				$del_stmt =  $obj->deleteRow('op2mro9899_variations', 'vid', intval($delete_id));
				if($del_stmt){
				    $del_stmt1 =  $obj->deleteRow('op2mro9899_product_variations', 'vid', intval($delete_id));
					echo json_encode(array('msg' => 'delete successfully', 'status' => true));
				}else{
					echo json_encode(array('msg' => 'something went wrong', 'status' => false));
				}
		   break;
		   
	   }
}
?>
