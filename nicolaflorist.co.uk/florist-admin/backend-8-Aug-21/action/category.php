<?php

include_once '../includes/db.php';
include_once '../includes/custom-functions.php';

$obj = new ConnectDb();
$cFunc = new CustomFunctions();

if ($cFunc->is_ajax()) {
    $action = $cFunc->xss_clean($_POST['action']);

    switch ($action) {
        case "chkCatName":
            $cat_name = $cFunc->xss_clean($_POST['cat_name']);

            $chk_stmt = $obj->check_exist_value('op2mro9899_category', 'category_name', $cat_name);
            if ($chk_stmt > 0) {
                echo json_encode(array('msg' => 'Category already exist.', 'status' => false));
            } else {
                echo json_encode(array('msg' => 'Category Added', 'status' => false));
            }

            break;

        case "delete_image":


            $imgPath = $cFunc->xss_clean(str_replace('./', '/', $_POST['img']));
            $siteID = intval($_POST['siteID']);
            $catID = intval($_POST['catID']);

            $full_img = str_replace('/thumbnail/', '/full/', $imgPath);
            $med_img = str_replace('/thumbnail/', '/medium/', $imgPath);

            $del_img = unlink('/var/www/html/new_demo/html/florist-admin/' . $imgPath . '');
            $del_med_imgs = unlink('/var/www/html/new_demo/html/florist-admin/' . $med_img . '');
            $del_full_imgss = unlink('/var/www/html/new_demo/html/florist-admin/' . $full_img . '');

            $del_img = $obj->deleteImage($siteID, $catID);
            if ($del_img) {
                echo json_encode(array('msg' => 'Image delete successfully', 'status' => true));
            } else {
                echo json_encode(array('msg' => 'Something went wrong', 'status' => false));
            }

            break;

        case "active_status":
            $active_val = intval($_POST['active_val']);
            $datacat_id = $cFunc->DecryptClientId($_POST['datacat_id']);
            $data = array('active' => $active_val);
            $q = $obj->update_row('op2mro9899_category', $data, "WHERE cat_id = '$datacat_id'");
            if ($q) {
                echo json_encode(array('msg' => 'updated successfully', 'status' => 'true'));
            } else {
                echo json_encode(array('msg' => 'something went wrong please try again later', 'status' => 'false'));
            }
            break;

        case "active_menu":

            $data_catid = intval($_POST['data_catid']);
            $menu_id = $_POST['menu_id'];
            $menu_args = array('menu' => $menu_id);
            $upStmt = $obj->update_row('op2mro9899_category', $menu_args, "WHERE cat_id = '$data_catid'");
            if ($upStmt) {
                echo json_encode(array('status' => 'true', 'msg' => 'successfully updated'));
            } else {
                echo json_encode(array('status' => 'false', 'msg' => 'something went wrong'));
            }
            break;


        case "sort_category":

            $data = json_decode($_POST['data']);
            $counter = 1;
            foreach ($data as $key => $val) {
                $dataArr = array('cat_order' => $counter);
                $update_stmt = $obj->update_row('op2mro9899_category', $dataArr, "WHERE cat_id = '$val'");
                $counter++;
            }
            echo "saved";

            break;

        case "sort_parent_category":
            $data_val = json_decode($_POST['data']);
            $count = 1;
            foreach ($data_val as $k => $v) {
                $arr_args = array('cat_order' => $count);
                $stmts = $obj->update_row('op2mro9899_category', $arr_args, "WHERE cat_id = '$v'");
                $count++;
            }
            echo 'saved';
            break;

        case "delete_category":
            $delid = intval($_POST['delid']);
            $parentids = intval($_POST['parentids']);
            $get_rows = $obj->get_row_by_id('op2mro9899_category', 'parent_category', $delid);
            if (!empty($get_rows)) {
                $delete_rows = $obj->deleteRow('op2mro9899_category', 'cat_id', $delid);
                $cat_args = array('menu' => 0, 'parent_category' => 0);
                $upstmt = $obj->update_row('op2mro9899_category', $cat_args, "WHERE parent_category = '$delid'");
                if ($upstmt) {
                    echo json_encode(array('status' => 'true', 'msg' => 'successfully deleted'));
                } else {
                    echo json_encode(array('status' => 'false', 'msg' => 'something went wrong.'));
                }
            } else {
                $delete_cat = $obj->deleteRow('op2mro9899_category', 'cat_id', $delid);
                if ($delete_cat) {
                    echo json_encode(array('status' => 'true', 'msg' => 'successfully deleted'));
                } else {
                    echo json_encode(array('status' => 'false', 'msg' => 'something went wrong.'));
                }
            }

            break;

        case "sort_home_category":
            $post_vals = json_decode($_POST['data']);
            $k = 1;
            foreach ($post_vals as $k => $v) {
                $arrArgs = array('order_on_home' => $k);
                $stmts = $obj->update_row('op2mro9899_category', $arrArgs, "WHERE cat_id = '$v'");
                $k++;
            }
            echo 'saved';
            break;

        case "delete_home_image":
            $img_ids = intval($_POST['img_id']);
            $get_img = $obj->get_row_by_id('op2mro9899_category', 'cat_id', $img_ids);

            $full_img = str_replace('./', '/', $get_img[0]['full_path']);
            $medium_img = str_replace('./', '/', $get_img[0]['medium_path']);
            $thumbnail_img = str_replace('./', '/', $get_img[0]['thumbnail_path']);

            $del_fullImg = unlink('/var/www/html/new_demo/html/florist-admin/' . $full_img . '');
            $del_mediumImg = unlink('/var/www/html/new_demo/html/florist-admin/' . $medium_img . '');
            $del_thumbImg = unlink('/var/www/html/new_demo/html/florist-admin/' . $thumbnail_img . '');
            $row_arr = array('full_path' => '', 'medium_path' => '', 'thumbnail_path' => '');
            $update_stmt = $obj->update_row('op2mro9899_category', $row_arr, "WHERE cat_id = '$img_ids'");
            if ($update_stmt) {
                echo json_encode(array('msg' => 'successfully deleted', 'status' => true));
            } else {
                echo json_encode(array('msg' => 'something went wrong', 'status' => false));
            }
            break;

        case "giftstatus":
            $status_val = $_POST["status_val"];
            $datacid = $cFunc->DecryptClientId($_POST["datacid"]);
            $cat_args = array('gift_status' => $status_val);
            $updateStmt = $obj->update_row('op2mro9899_category', $cat_args, "WHERE cat_id = '$datacid'");
            if ($updateStmt) {
                echo json_encode(array('status' => 'true', 'message' => 'Sucessfully added'));
            } else {
                echo json_encode(array('status' => 'false', 'message' => 'Somrthing went wrong'));
            }
            break;

        default:
            break;
    }

}

