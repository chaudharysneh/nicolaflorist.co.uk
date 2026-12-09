<?php
include '../includes/db.php';
include_once '../includes/custom-functions.php';

$dbObj = new ConnectDb();
$cFunc = new CustomFunctions();

$action = $_POST['action'];
if($cFunc->is_ajax()){
    if (isset($_POST["action"]) && !empty($_POST["action"])) {
        switch($action){

            case "processdata":
                $pids = intval($_POST['pids']);
                $orderid = intval($_POST['orderid']);
                $shopid = intval($_POST['shopid']);
                $chk_order = $dbObj->check_order_exist($orderid, $shopid);
                if(!empty($chk_order)){
                    $args = array('payment_status' => 'Paid');
                    $tmpstatus = array('order_process' => '1', 'order_process' => '1');
                    $update_stmt =  $dbObj->update_row('op2mro9899_payments', $args,"WHERE order_id = '$orderid'");
                    $update_status =  $dbObj->update_row('op2mro9899_tmp_order', $tmpstatus,"WHERE order_id = '$orderid'");
                    if ($update_status){
                    	echo json_encode(["status" => "true", "message" => "Order processed"]);
                    	die();
                    }

                }else{
                    echo '7777777777'; die;
                }


            break;

        }
    }
}

?>