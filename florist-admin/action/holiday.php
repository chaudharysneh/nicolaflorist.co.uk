<?php
include '../includes/db.php';
include_once '../includes/custom-functions.php';

$dbObj = new ConnectDb();
$cFunc = new CustomFunctions();

$action = $_POST['action'];
if($cFunc->is_ajax()){
	if (isset($_POST["action"]) && !empty($_POST["action"])) {
		
		switch($action){
			
			case "delete_holiday":
			
				$del_id = intval($_POST['del_id']);
				$del_stmt =  $dbObj->deleteRow('op2mro9899_holiday', 'id', $del_id);
				if($del_stmt){
					echo $req = json_encode(array('msg' => 'Delete successfully', 'status' => 'true'));
				}else{
					echo json_encode(array('msg' => 'Something went wrong', 'status' => 'false'));
				}
			
			break;
			
			
			case "allowes_charge":
		
				$alcid = intval($_POST['alcid']);
				$alid = $_POST['alid'];
				$args = array('allowed_date' => $alid);
				$update_stmt =  $dbObj->update_row('op2mro9899_holiday', $args,"WHERE id = '$alcid'");
				if($update_stmt){
					echo json_encode(array('status' => 'true', 'msg' => 'updated'));
				}else{
					echo json_encode(array('status' => 'false', 'msg' => 'Something went wrong'));
				}
			break;
			
		}
		
	}
}
?>
