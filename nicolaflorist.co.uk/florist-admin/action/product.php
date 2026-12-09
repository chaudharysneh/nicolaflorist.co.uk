<?php
include_once '../includes/db.php';
include_once '../includes/custom-functions.php';

$obj = new ConnectDb();
$cFunc = new CustomFunctions();

if($cFunc->is_ajax()){
	
	$action = $cFunc->xss_clean($_POST['action']);
   
    
    switch($action){
		case 'delete_image' :
								
			$imgID = intval($_POST['img_id']);
			$p_img = $obj->get_row_by_id('op2mro9899_products_image', 'img_id', $imgID);

			$full_path = str_replace('./', '/', $p_img[0]['full_path']);
			$medium_path = str_replace('./', '/', $p_img[0]['medium_path']);
			$thumbnail_path = str_replace('./', '/', $p_img[0]['thumbnail_path']);
		
			$del_timg = unlink('/home/alloro1234/public_html/fleurdelisflorist.co.uk/florist-admin/'.$thumbnail_path.'');
			$del_mimg = unlink('/home/alloro1234/public_html/fleurdelisflorist.co.uk/florist-admin/'.$medium_path.'');
			$del_fimg = unlink('/home/alloro1234/public_html/fleurdelisflorist.co.uk/florist-admin/'.$full_path.'');
        
			$del_stmt = $obj->deleteRow('op2mro9899_products_image', 'img_id', $imgID);
			if($del_stmt){
				echo json_encode(array('msg' => 'Image deleted successfully', 'status' => true));
			}else{
				echo json_encode(array('msg' => 'Something went wrong', 'status' => false));
			}
			
		break;
		
		
		case "parent_cat":
			$cat_id = intval($_POST['cat_id']);
			$child_cats = $obj->child_category_byID($cat_id);
			echo $child_cats;
		break;
		
		case "sort_product":
			$data_val = json_decode($_POST['data_val']);
			$count = 1;
			foreach($data_val as $key => $porder){
				$pargs = array('product_order' => $count);
				$update_stmt =  $obj->update_row('op2mro9899_products_relation', $pargs,"WHERE id = '$porder'");
				$count++; 
			}
			echo "saved";
		break;
		
		case "delete_product":
			$pids = intval($_POST['pids']);
			$get_img = $obj->get_row_by_id('op2mro9899_products_image', 'pid', $pids);
			if(!empty($get_img)){
				foreach($get_img as $img_val){
					//print_r($img_val);
					$full_img_path = str_replace('./', '/', $img_val['full_path']);
					$medium_img_path = str_replace('./', '/', $img_val['medium_path']);
					$thumbnail_img_path = str_replace('./', '/', $img_val['thumbnail_path']);
					
					$unlink_timg = unlink('/home/alloro1234/public_html/fleurdelisflorist.co.uk/florist-admin/'.$thumbnail_img_path.'');
					$unlink_mimg = unlink('/home/alloro1234/public_html/fleurdelisflorist.co.uk/florist-admin/'.$medium_img_path.'');
					$unlink_fimg = unlink('/home/alloro1234/public_html/fleurdelisflorist.co.uk/florist-admin/'.$full_img_path.'');
					
				}			
			} 
			$del_stmt = $obj->deleteRow('op2mro9899_products_image', 'pid', $pids);
			$del_products = $obj->deleteRow('op2mro9899_products', 'pid', $pids);
			$del_product_relation = $obj->deleteRow('op2mro9899_products_relation', 'pid', $pids);
			$del_site_relation = $obj->deleteRow('op2mro9899_product_site_relation', 'pid', $pids);
			if($del_site_relation){
				echo json_encode(array('msg' => 'successfully deleted', 'status' => true));
			}else{
				echo json_encode(array('msg' => 'Something went wrong', 'status' => false));
			}
			
		break;
		
		case "imageorder":
			$order_data = json_decode($_POST['data']);
			$i = 1;
			foreach($order_data as $key => $orderid){
				$img_args = array('image_order' => $i);
				$imgStmt =  $obj->update_row('op2mro9899_products_image', $img_args,"WHERE img_id = '$orderid'");
			$i++;}
			echo 'image saved';
		break;
		
	}
	
}
?>
