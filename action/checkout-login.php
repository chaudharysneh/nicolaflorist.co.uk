<?php
include_once '../include/class-library.php';
include_once '../include/init.php';
$obj = new CustomFunctions();
$dbobj = new ConnectDb();
session_start();
if ($obj->is_ajax()) {
    $json = json_decode(file_get_contents("php://input"));
    if(empty($json->delivery_date)){
        echo json_encode(["status" => "false", "message" => "Delivery date is missing"]);
        die;
    }
    if (empty($_SESSION['user_id']) || empty($_SESSION['customer_id'])) {
        echo json_encode(array('error' => 'true', 'message' => 'OOPS!!!! Your session has expired please sign-in again'));
        die();
    }
    $site_id = SITE_ID;
    // $pcode = strtoupper($json->user_pcode);
    $addressid = $obj->DecryptClientId($json->addressid);
    // $shipping_cahrge = $dbobj->get_shipping_charge($pcode, $site_id);
    
    $delivery_args = array('post_code' => strtoupper($json->post_code ?: $json->user_pcode),
        'user_prefix' => $json->user_prefix ?: "",
        'user_fname' => $json->user_fname,
        'user_lname' => $json->user_lname,
        'user_mobile' => $json->user_mobile ?: "",
        'user_telephone' => $json->user_mobile ?: "",
        'user_fax' => $json->user_mobile ?: "",
        'delivery_email' => $json->delivery_email ?: "",
        'user_city' => $json->user_city ?: "",
        'primary_address' => $json->user_address1,
        'secondary_address' => $json->user_address2 ?: "",
        'user_county' => 'United Kingdom',
        'country' => 'United Kingdom',
        'user_pcode' => strtoupper($json->user_pcode),
        'delivery_date' => $json->delivery_date,
        'user_card_msg' => str_replace(array("\r", "\n"), '', $json->user_card_msg ?: ""),
        'user_notes' => str_replace(array("\r", "\n"), '', $json->user_notes ?: ""),
        'user_id' => $_SESSION['user_id'],
        'customer_id' => $_SESSION['customer_id'],
        'email' => $_SESSION['email'],
        'first_name' => $_SESSION['first_name'],
        'last_name' => $_SESSION['last_name'],
        'key' => $_SESSION['key']);

    if ($addressid) {

        //Update delivery address
        $order_args = array('delivery_address' => json_encode($delivery_args), 'delivery_date' => $json->delivery_date);
        $order_args['event_val'] = $json->event ?? "event";
        $order_args['is_remind'] = $json->chkRemind ?? 1;
        $condition = array('id' => $addressid);
        $update_stmt = $dbobj->updateRow('op2mro9899_tmp_order', $order_args, $condition);
        if (isset($update_stmt['status']) && $update_stmt['status'] == true) {
            echo json_encode(array('status' => 'true', 'message' => 'redirect review page'));
        } else {
            echo json_encode(array('status' => 'false', 'message' => 'OOPS!! something went wrong'));
        }
        die();
    } else {
        //Insert new address
        $tab_args = array('delivery_address' => json_encode($delivery_args),
            'site_id' => $site_id,
            'user_id' => $_SESSION['user_id'],
            'customer_id' => $_SESSION['customer_id'],
            'order_date' => date("Y-m-d"),
            'created_date' => date("Y-m-d H:i:s"),
            'created_ip' => $obj->getUserIP(),
            'delivery_date' => $json->delivery_date);
        $insStmt = $dbobj->insertRecords('op2mro9899_tmp_order', $tab_args);
        if ($insStmt) {
            $uorder_id = rand(10, 999);
            $user_orderID = $uorder_id . $insStmt;
            $orderIDargs = array('order_id' => $user_orderID);
            $orderIDargs['event_val'] = $json->event ?? "event";
            $orderIDargs['is_remind'] = $json->chkRemind ?? 1;
            $rowID = array('id' => $insStmt);
            // $update_stmt = $dbobj->update_record('op2mro9899_tmp_order', $orderIDargs, $rowID);
            $update_stmt = $dbobj->update_record_new('op2mro9899_tmp_order', $orderIDargs, $rowID);
            if ($update_stmt['status'] == true) {
                echo json_encode(array('status' => 'true', 'message' => 'redirect review page'));
                die();
            }
        } else {
            echo json_encode(array('status' => 'false', 'message' => 'OOPS!! something went wrong.'));
            die();
        }
    }

}