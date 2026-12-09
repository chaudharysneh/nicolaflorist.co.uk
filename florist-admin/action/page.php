<?php
include_once '../includes/db.php';
include_once '../includes/custom-functions.php';

$obj = new ConnectDb();
$cFunc = new CustomFunctions();

if($cFunc->is_ajax()){
	
	$action = $_POST['action'];
	
	switch($action){
		case "status":
			
			 $pid = intval($_POST['pid']);
			 $status = intval($_POST['status']);
			 
			 $data = array('status' => $status);
			 $update_stmt = $obj->update_row('op2mro9899_pages', $data,"WHERE id = '$pid'");
			 if($update_stmt){
				 echo json_encode(array('msg' => 'Status update successfully', 'status' => true));
			 }else{
				 echo json_encode(array('msg' => 'Something went wrong', 'status' => false));
			 }
			
		break;
		
		case "delete":
			
			$delID = intval($_POST['delID']); 
			$del_stmt =  $obj->deleteRow('op2mro9899_pages', 'id', $delID);
			$delr_stmt =  $obj->deleteRow('op2mro9899_pages_relation', 'page_id', $delID);
			if($delr_stmt){
				echo $req = json_encode(array('msg' => 'Delete successfully', 'status' => true));
			}else{
				echo json_encode(array('msg' => 'something went wrong', 'status' => false));
			}
		
		break;
		
		
		case "home_status":
			
				$pageID = intval($_POST['pids']);
				$statuss = intval($_POST['statuss']);
				
				$data_args = array('show_home_page' => $statuss);
				$stmt = $obj->update_row('op2mro9899_pages', $data_args,"WHERE id = '$pageID'");
				if($stmt){
					echo json_encode(array('msg' => 'Status update successfully', 'status' => true));
				}else{
					echo json_encode(array('msg' => 'Something went wrong', 'status' => false));
				}
			
		break;
		
		case "delete_header_image":
			
			$img_id = $cFunc->DecryptClientId($_POST['img_id']);
			$get_img = $obj->get_row_by_id('op2mro9899_pages', 'id', intval($img_id));
			
			$header_banner = str_replace('./', '/', $get_img[0]['header_banner']);
			
			$del_fullImg = unlink('/home/alloro1234/public_html/fleurdelisflorist.co.uk/florist-admin/'.$header_banner.'');
			$row_array = array('header_banner' => '');
	        $update_stmt = $obj->update_row('op2mro9899_pages', $row_array,"WHERE id = '$img_id'");
	        if($update_stmt){
				echo json_encode(array('msg' => 'successfully deleted', 'status' => true));
			}else{
				echo json_encode(array('msg' => 'something went wrong', 'status' => false));
			}
			
		break; 
		
		case "delete_footer_image":
			
			$img_ids = $cFunc->DecryptClientId($_POST['img_ids']);
			$get_imgs = $obj->get_row_by_id('op2mro9899_pages', 'id', intval($img_ids));
			
			$footer_banner = str_replace('./', '/', $get_imgs[0]['footer_banner']);
			
			$del_fullImg = unlink('/home/alloro1234/public_html/fleurdelisflorist.co.uk/florist-admin/'.$footer_banner.'');
			$row_array = array('footer_banner' => '');
	        $update_stmts = $obj->update_row('op2mro9899_pages', $row_array,"WHERE id = '$img_ids'");
	        if($update_stmts){
				echo json_encode(array('msg' => 'successfully deleted', 'status' => true));
			}else{
				echo json_encode(array('msg' => 'something went wrong', 'status' => false));
			}
			
		break; 
		
		case "delete_pn_image":
		
			$pnimg_id = $cFunc->DecryptClientId($_POST['pnimg_id']);
			$getimgpath = $obj->get_row_by_id('op2mro9899_pages', 'id', intval($pnimg_id));
			$pnpath = str_replace('./', '/', $getimgpath[0]['pc_image']);
			$unlink_path = unlink('/home/alloro1234/public_html/fleurdelisflorist.co.uk/florist-admin/'.$pnpath.'');
			$pn_args = array('pc_image' => '');
			$pn_stmts = $obj->update_row('op2mro9899_pages', $pn_args,"WHERE id = '$pnimg_id'");
			if($pn_stmts){
				echo json_encode(array('msg' => 'successfully deleted', 'status' => true));
			}else{
				echo json_encode(array('msg' => 'something went wrong', 'status' => false));
			}
		break;
		
		
		case "delete_sn_image":
			$sn_img_ids = $cFunc->DecryptClientId($_POST['sn_img_ids']);
			$sngetimgpath = $obj->get_row_by_id('op2mro9899_pages', 'id', intval($sn_img_ids));
			$snpath = str_replace('./', '/', $sngetimgpath[0]['sd_image']);
			$unlink_snpath = unlink('/home/alloro1234/public_html/fleurdelisflorist.co.uk/florist-admin/'.$snpath.'');
			$sn_args = array('sd_image' => '');
			$sn_stmts = $obj->update_row('op2mro9899_pages', $sn_args,"WHERE id = '$sn_img_ids'");
			if($sn_stmts){
				echo json_encode(array('msg' => 'successfully deleted', 'status' => true));
			}else{
				echo json_encode(array('msg' => 'something went wrong', 'status' => false));
			}
			
		break;
		
		
	}
	
   
	
}




?>
