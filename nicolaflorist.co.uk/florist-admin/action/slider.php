<?php
include_once '../includes/db.php';
include_once '../includes/custom-functions.php';

$obj = new ConnectDb();
$customObj = new CustomFunctions();

if($customObj->is_ajax()){ 
	
	$action = $_POST['action'];
	
	switch($action){
		
		case "delete_image":
			
			$img_id = $customObj->DecryptClientId($_POST['img_id']);
			$get_img = $obj->get_row_by_id('op2mro9899_slider', 'id', intval($img_id));
			
			$full_img = str_replace('./', '/', $get_img[0]['full_path']);
			$medium_img = str_replace('./', '/', $get_img[0]['medium_path']);
			$thumbnail_img = str_replace('./', '/', $get_img[0]['thumbnail_path']);
			
			$del_fullImg = unlink('/home/alloro1234/public_html/fleurdelisflorist.co.uk/florist-admin/'.$full_img.'');
			$del_mediumImg = unlink('/home/alloro1234/public_html/fleurdelisflorist.co.uk/florist-admin/'.$medium_img.'');
			$del_thumbImg = unlink('/home/alloro1234/public_html/fleurdelisflorist.co.uk/florist-admin/'.$thumbnail_img.'');
			
			$row_arr = array('full_path' => '', 'medium_path' => '', 'thumbnail_path' => '');
	        $update_stmt = $obj->update_row('op2mro9899_slider', $row_arr,"WHERE id = '$img_id'");
	        if($update_stmt){
				echo json_encode(array('msg' => 'successfully deleted', 'status' => true));
			}else{
				echo json_encode(array('msg' => 'something went wrong', 'status' => false));
			}
			
		break;
		
		case "delete_buy_now_image":
			
			$img_ids = $customObj->DecryptClientId($_POST['img_ids']);
			$get_imgs = $obj->get_row_by_id('op2mro9899_slider', 'id', intval($img_ids));
			
			$buy_now_image = str_replace('./', '/', $get_imgs[0]['buy_now_image']);
			$del_fullImg = unlink('/home/alloro1234/public_html/fleurdelisflorist.co.uk/florist-admin/'.$buy_now_image.'');
			
			$row_arrs = array('buy_now_image' => '');
	        $update_stmts = $obj->update_row('op2mro9899_slider', $row_arrs,"WHERE id = '$img_ids'");
	        if($update_stmts){
				echo json_encode(array('msg' => 'successfully deleted', 'status' => true));
			}else{
				echo json_encode(array('msg' => 'something went wrong', 'status' => false));
			}
			
		break;
		
		
		case "delete_slider":
			$slider_id = $customObj->DecryptClientId($_POST['slider_id']);
			$get_img = $obj->get_row_by_id('op2mro9899_slider', 'id', intval($slider_id));
			
			$full_img = str_replace('./', '/', $get_img[0]['full_path']);
			$medium_img = str_replace('./', '/', $get_img[0]['medium_path']);
			$thumbnail_img = str_replace('./', '/', $get_img[0]['thumbnail_path']);
			
			$del_fullImg = unlink('/home/alloro1234/public_html/fleurdelisflorist.co.uk/florist-admin/'.$full_img.'');
			$del_mediumImg = unlink('/home/alloro1234/public_html/fleurdelisflorist.co.uk/florist-admin/'.$medium_img.'');
			$del_thumbImg = unlink('/home/alloro1234/public_html/fleurdelisflorist.co.uk/florist-admin/'.$thumbnail_img.'');
			
			$delete_stmt = $obj->deleteRow('op2mro9899_slider', 'id', $slider_id);
			if($delete_stmt){
				echo json_encode(array('status' => 'true', 'msg' => 'Successfully deleted'));
			}else{
				echo json_encode(array('status' => 'false', 'msg' => 'OOPS !!Something went wrong.'));
			}
		break;
		
	}
	
}
?>
