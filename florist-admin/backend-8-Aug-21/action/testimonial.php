<?php
include_once '../includes/db.php';
include_once '../includes/custom-functions.php';

$obj = new ConnectDb();
$customObj = new CustomFunctions();

if($customObj->is_ajax()){ 
	
	$action = $_POST['action'];
	switch($action){
		case "status":
			$pid = $_POST['pid'];
			$status = $_POST['status'];
			$data = array('status' => $status);
			 $update_stmt = $obj->update_row('op2mro9899_testimonial', $data,"WHERE id = '$pid'");
			 if($update_stmt){
				 echo json_encode(array('msg' => 'Status update successfully', 'status' => true));
			 }else{
				 echo json_encode(array('msg' => 'Something went wrong', 'status' => false));
			 }
		break;
		
		
		case "delete":
			$delID = intval($_POST['delID']); 
			$del_stmt =  $obj->deleteRow('op2mro9899_testimonial', 'id', $delID);
			if($del_stmt){
				echo $req = json_encode(array('msg' => 'Delete successfully', 'status' => true));
			}else{
				echo json_encode(array('msg' => 'something went wrong', 'status' => false));
			}
		break;
		
	}
	
}
