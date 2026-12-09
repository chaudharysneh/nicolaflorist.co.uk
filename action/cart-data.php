<?php
require_once '../vendor/autoload.php';
include_once '../include/class-library.php';

include_once '../include/init.php';

include_once '../include/BookingOrder.php';
$Browser = new foroco\BrowserDetection();
$obj = new CustomFunctions();
$dbobj = new ConnectDb();

session_start();


if ($obj->is_ajax()) {

    $useragent = $_SERVER['HTTP_USER_AGENT'];
    $deviceInfo = $Browser->getAll($useragent, 'JSON');
    //All Products
    if (empty($_SESSION['cart'])) {
        echo json_encode(['status' => 'false', "message" => "OOPS!!!! Your session has expired please sign-in again"]);
        die;
    }
    if (empty($_SESSION['user_id']) || empty($_SESSION['key'])) {
        echo json_encode(['status' => 'false', "message" => "OOPS!!!! Your session has expired please sign-in again"]);
        die;
    }
    $product_array = array();
    foreach ($_SESSION['cart']['products'] as $size => $values) {
        foreach ($values as $data) {
            $pvID = $data['p_v_id'] ?? 0;
            $product_attributes = array('size' => $size, 'product_id' => $data['product_id'], 'product_v_id' => $pvID, 'quantity' => $data['quantity']);
            // $product_attributes = array('size' => $size, 'product_id' => $data['product_id'], 'quantity' => $data['quantity']);
            array_push($product_array, $product_attributes);
        }
    }

    //All Gifts
    $array_val = array_count_values($_SESSION['cart']['gift']);
    ksort($array_val);
    $json = json_decode(file_get_contents("php://input"));
    if (empty($json->payment_type)) {
        echo json_encode(['status' => 'false', "message" => "OOPS!!!! Something went wrong."]);
        die;
    }
    $action = $json->payment_type;
    $current_date = date("Y-m-d");

    $tmp_address = $dbobj->check_ordered_process($_SESSION['user_id'], SITE_ID, $current_date);
    if (!isset($tmp_address->delivery_address)) {
        $tmp_address = $dbobj->ordered_process($_SESSION['user_id'], 3, $current_date);
    }

    //User Activity
    $error_args = [
        "error_message" => empty($tmp_address) ? "Empty record from temp table" : "Temp Data Found",
        "error_code" => "Cart Data Temp",
        "shop_id" => SITE_ID,
        "user_id" => $_SESSION['user_id'] ?? 0,
        "order_id" => $tmp_address->order_id ?: "",
        "delivery_address" => $tmp_address->delivery_address ?: "NOT Found",
        "product_infio" => json_encode($_SESSION['cart']['products'] ?? "not found"),
        "device_type" => $deviceInfo
    ];
    $dbobj->errorLogInfo($error_args);

    //$delivery_address = json_decode($tmp_address->delivery_address);

    $string = preg_replace("/[\r\n]+/", " ", $tmp_address->delivery_address);
    $json = utf8_encode($string);
    $delivery_address = json_decode($json);

    if (empty($delivery_address)) {
        $tmp_address = $dbobj->ordered_process($_SESSION['user_id'], 3, $current_date);
        //$delivery_address = json_decode($tmp_address->delivery_address);
        $string = preg_replace("/[\r\n]+/", " ", $tmp_address->delivery_address);
        $json = utf8_encode($string);
        $delivery_address = json_decode($json);
    }
    if (empty($delivery_address)) {
        echo json_encode(["error" => "true", "message" => "OOPS!!! Something went wrong."]);
        die();
    }
    // $orderID = $tmp_address->order_id;
    $tmpID = $tmp_address->id;
    $ramount = round($_SESSION['grand_total']);
    $discount_offer = $_SESSION['discount_offer'] ?? '5555';
    
    if(empty($tmp_address->order_id)){
        $orderID = substr(time(), -8);
        $update_data = [
            'order_id' => $orderID,
            'order_date' => $current_date,
            'order_process' => 0,
            'submit_process' => 0
        ];
        $condition = ['id' => $tmpID];
        $update_result = $dbobj->updateRow('op2mro9899_tmp_order', $update_data, $condition);
    }else{
        $orderID = $tmp_address->order_id;
    }

    //User Billing Address
    //$key = $_SESSION['key'];
    $billing_address = $dbobj->getUserRecord($_SESSION['key'], SITE_ID);
    $res = $billing_address;
    $_SESSION['user_billing_email_id'] = $res->user_emailid ?: "";
    $_SESSION['default_email'] = $res->user_emailid ?: "";


    $post_data = [
        'product' => json_encode($product_array),
        'gift' => json_encode($array_val),
        'delivery_charges' => json_encode($_SESSION['delivery_charges']),
        'discount' => json_encode($discount_offer),
        'submit_process' => '1'
    ];

    $condition = array('id' => $tmpID);


    try {
        $update_stmt = $dbobj->updateRow('op2mro9899_tmp_order', $post_data, $condition);

        if (isset($update_stmt['status']) && $update_stmt['status'] == true) {
            //delivery address
            $usr_del_address = [
                'post_code' => $delivery_address->post_code ?: "",
                'user_prefix' => $delivery_address->user_prefix ?: "",
                'user_name' => $delivery_address->user_fname,
                'user_lname' => $delivery_address->user_lname,
                'mobile_number' => $delivery_address->user_mobile ?: "",
                'telephone_number' => $delivery_address->user_mobile ?: "",
                'fax_number' => $delivery_address->user_mobile ?: "",
                'email_address' => $delivery_address->delivery_email ?: "",
                'city' => $delivery_address->user_city ?: "",
                'primary_address' => $delivery_address->primary_address,
                'secondary_address' => $delivery_address->secondary_address ?: "",
                'country' => $delivery_address->country ?: "United Kingdom",
                'user_pcode' => $delivery_address->post_code ?: "",
                'delivery_date' => $delivery_address->delivery_date,
                'card_message' => $delivery_address->user_card_msg ?: "",
                'florist_instruction' => $delivery_address->user_notes ?: "",
                'order_id' => $orderID,
                'user_id' => $_SESSION['user_id'],
                'customer_id' => $_SESSION['customer_id'],
                'user_key' => $_SESSION['key'],
                'ordered_date' => date("Y-m-d"),
                'site_id' => SITE_ID,
                'created_ip' => $obj->getUserIP(),
                'created_date' => date("Y-m-d H:i:s")
            ];

            //===Delivery Info====
            $delivery_address_args = [
                "error_message" => empty($usr_del_address) ? "Delivery Address Error" : "Delivery Address Exists",
                "error_code" => "Cart Data Delivery Address",
                "shop_id" => SITE_ID,
                "user_id" => $_SESSION['user_id'] ?? 0,
                "order_id" => $tmp_address->order_id ?: "",
                "delivery_address" => json_encode($usr_del_address ?? "Not Found") ?: "NOT Found",
                "product_infio" => json_encode($_SESSION['cart']['products'] ?? "not found"),
                "device_type" => $deviceInfo
            ];
            $dbobj->errorLogInfo($delivery_address_args);
            //====End===//


            $insStmt = $dbobj->insertRecords('op2mro9899_delivery_address', $usr_del_address);
            if (!$insStmt) {
                $args = ['order_process' => '0', 'submit_process' => '0'];
                $dbobj->updateRow('op2mro9899_tmp_order', $args, $condition);
                echo json_encode(array('status' => 'false', 'message' => 'OOPS!!! Something went wrong.'));
                die();
            }
            if ($insStmt) {
                $chk_oid = $dbobj->checkOrderID($orderID);
                $ord_product = $chk_oid->product;
                $ord_gift = $chk_oid->gift;
                $ord_delivery_address = $chk_oid->delivery_address;
                $ord_orderID = $chk_oid->order_id;
                $ord_delivery_charges = $chk_oid->delivery_charges;
                $ord_discount = $chk_oid->discount;
                $ord_siteID = $chk_oid->site_id;
                if ($ord_orderID == $orderID) {
                    $product_records = json_decode($ord_product);
                    foreach ($product_records as $pkey => $pval) {
                        $product_size = $pval->size;
                        $product_ids = $obj->DecryptClientId($pval->product_id);
                        $product_v_id = $pval->product_v_id ?? 0;
                        $product_qty = $pval->quantity;
                        //Product detail
                        $product_detail_byid = $dbobj->product_detail_byid($product_ids);
                        //Product Price
                        $product_price_bysiteid = $dbobj->product_detail_by_siteid($product_ids, SITE_ID);
                        $prt_price = $product_price_bysiteid->price;
                        if (empty($prt_price) || $prt_price == '0.00') {
                            $prt_price = $product_detail_byid->regular_price;
                        }
                        $product_name = $product_detail_byid->product_name;
                        $regular_price = $product_detail_byid->regular_price;
                        $large_price = $product_detail_byid->large_price;
                        $disscount_price = $product_detail_byid->disscount_price;
                        $product_code = $product_detail_byid->product_code;
                        $chk_reg_price_val = (($prt_price == '0.00') ? $regular_price : (($prt_price == '') ? $regular_price : $prt_price));
                        $price = (($disscount_price <> '') ? $disscount_price : $chk_reg_price_val);
                        $final_price = ((strtolower($product_size) == 'large') ? $price + $large_price : $price);
                        $quantity_price = $final_price * $product_qty;
                        
                        $variationData = $dbobj->get_row_by_id('op2mro9899_product_variations', 'id', $product_v_id);
                        if(!empty($variationData)){
                            $pdt_price = (float)$variationData[0]['v_regular_price'];
                            $disscount_price = (float)$variationData[0]['v_discounted_price'];
                            $final_price = (($disscount_price <> '') ? $disscount_price : $pdt_price);
                            $quantity_price = $final_price * $product_qty;
                        }
                        
                        //Product details
                        $pro_array_args = [
                            'product_name' => $product_name,
                            'product_qty' => $product_qty,
                            'product_price' => $final_price,
                            'product_qty_price' => $quantity_price,
                            'product_id' => $product_ids,
                            'variation_id' => $product_v_id,
                            'product_size' => $product_size,
                            'product_code' => $product_code,
                            'user_id' => $_SESSION['user_id'],
                            'user_key' => $_SESSION['key'],
                            'order_id' => $orderID,
                            'ordered_date' => date("Y-m-d"),
                            'created_date' => date("Y-m-d H:i:s"),
                            'created_ip' => $obj->getUserIP(),
                            'flag' => 'product',
                            'site_id' => SITE_ID
                        ];

                        //===Product Info====//
                        $ordered_product_args = [
                            "error_message" => empty($pro_array_args) ? "Product Address Error" : "Product Address Exists",
                            "error_code" => "Cart Data Ordered Product",
                            "shop_id" => SITE_ID,
                            "user_id" => $_SESSION['user_id'] ?? 0,
                            "order_id" => $tmp_address->order_id ?: "",
                            "delivery_address" => empty($pro_array_args) ? "Product Info Error" : json_encode($pro_array_args),
                            "product_infio" => empty($pro_array_args) ? "Product Address Error" : json_encode($pro_array_args),
                            "device_type" => $deviceInfo
                        ];
                        $dbobj->errorLogInfo($ordered_product_args);
                        //===End====//

                        $order_stmt = $dbobj->insertRecords('op2mro9899_ordered_product', $pro_array_args);
                        if (!$order_stmt) {
                            $args = ['order_process' => '0', 'submit_process' => '0'];
                            $dbobj->updateRow('op2mro9899_tmp_order', $args, $condition);
                            echo json_encode(array('status' => 'false', 'message' => 'OOPS!!! Something went wrong.'));
                            die();
                        }else{
                            $variationInfo = [];
                            if(!empty($variationData)){
                                $variationInfo['p_v'] = json_encode($variationData[0]);
                                $variationNameData = $dbobj->get_row_by_id('op2mro9899_variations', 'vid', $variationData[0]['vid']);
                                if(!empty($variationNameData)){
                                    $variationInfo['variation'] = json_encode($variationNameData[0]);
                                }
                            }
                            $pro_v_args = [
                                'order_product_id' => (int)$order_stmt,
                                'variation_data' => json_encode($variationInfo)
                                ];
                            $ordered_prod_v_stmt = $dbobj->insertRecords('op2mro9899_ordered_product_variation', $pro_v_args);
                        }
                    }

                    //Gift details
                    $gft_detail = json_decode($ord_gift);
                    if (!empty($gft_detail)) {
                        foreach ($gft_detail as $k => $gftvals) {
                            $gift_qty = $gftvals;
                            $gift_item_byid = $dbobj->gift_item_byid($k);
                            $gft_id = $gift_item_byid->id;
                            $gift_cat_id = $gift_item_byid->gift_cat_id;
                            $gifts_name = $gift_item_byid->gifts_name;
                            $gifts_price = $gift_item_byid->gifts_price;
                            $total_qty = $gift_qty * $gifts_price;
                            $gift_args = [
                                'gift_name' => $gifts_name,
                                'gift_price' => $gifts_price,
                                'gift_qty_price' => $total_qty,
                                'gift_quantity' => $gift_qty,
                                'gift_id' => $gft_id,
                                'gift_code' => 'GIFT',
                                'user_id' => $_SESSION['user_id'],
                                'user_key' => $_SESSION['key'],
                                'order_id' => $orderID,
                                'ordered_date' => date("Y-m-d"),
                                'created_date' => date("Y-m-d H:i:s"),
                                'created_ip' => $obj->getUserIP(),
                                'flag' => 'gift',
                                'site_id' => SITE_ID
                            ];

                            //===Gift Info====//
                            $payment_product_args = [
                                "error_message" => empty($gift_args) ? "GIft Not Found" : "GIft Exists",
                                "error_code" => "Cart Data GIft",
                                "shop_id" => SITE_ID,
                                "user_id" => $_SESSION['user_id'] ?? 0,
                                "order_id" => $tmp_address->order_id ?: "",
                                "delivery_address" => empty($gift_args) ? "Gift Info Error" : json_encode($gift_args),
                                "product_infio" => empty($gift_args) ? "Gift Info Error" : json_encode($gift_args),
                                "device_type" => $deviceInfo
                            ];
                            $dbobj->errorLogInfo($payment_product_args);
                            //===End====//

                            $gift_order_stmt = $dbobj->insertRecords('op2mro9899_ordered_product', $gift_args);
                            if (!$gift_order_stmt) {
                                echo json_encode(array('status' => 'false', 'message' => 'OOPS!!! Something went wrong.'));
                                die();
                            }
                        }
                    }

                    //Payment Detail
                    $payer_id = ($action == 'shp') ? 'shp' : 'GP8NP5BVATYML';
                    $offer = ($discount_offer == '5555') ? '0' : $discount_offer;
                    $payment_args = [
                        'item_name' => 'Flowers',
                        'item_number' => $orderID,
                        'payment_status' => 'Pending',
                        'mc_gross' => round($_SESSION['grand_total']),
                        'mc_currency' => 'GBP',
                        'txn_id' => $orderID,
                        'receiver_email' => $_SESSION['default_email'],
                        'payer_email' => $_SESSION['default_email'],
                        'order_id' => $orderID,
                        'payment_date' => date("Y-m-d"),
                        'payer_id' => $payer_id,
                        'payment_type' => $action,
                        'user_id' => $_SESSION['user_id'],
                        'user_key' => $_SESSION['key'],
                        'delivery_charges' => $_SESSION['delivery_charges'],
                        'discount_offer' => $offer,
                        'site_id' => SITE_ID,
                        'ordered_date' => date("Y-m-d"),
                        'created_date' => date("Y-m-d H:i:s"),
                        'created_ip' => $obj->getUserIP()
                    ];

                    //===Payment Info====//
                    $payment_product_args = [
                        "error_message" => empty($payment_args) ? "Payment Error" : "Payment Exists",
                        "error_code" => "Cart Data Payment",
                        "shop_id" => SITE_ID,
                        "user_id" => $_SESSION['user_id'] ?? 0,
                        "order_id" => $tmp_address->order_id ?: "",
                        "delivery_address" => empty($payment_args) ? "Gift Info Error" : json_encode($payment_args),
                        "product_infio" => empty($payment_args) ? "Gift Info Error" : json_encode($payment_args),
                        "device_type" => $deviceInfo
                    ];
                    $dbobj->errorLogInfo($payment_product_args);
                    //===End====//

                    $ord_payement_detail = $dbobj->insertRecords('op2mro9899_payments', $payment_args);
                    if (!$ord_payement_detail) {
                        $dbobj->rollbackOrder($orderID);
                        echo json_encode(array('status' => 'false', 'message' => 'Something went wrong'));
                        die;
                    }
                    if ($ord_payement_detail) {
                        echo json_encode(array('status' => 'true', 'message' => 'Please wit while we redirect payment gateway', 'payment_type' => $action, 'oid' => $obj->EncryptClientId($orderID)));
                    }

                }
            }

        } else {

            $payment_product_args = [
                "error_message" => "tmp table Updation fail",
                "error_code" => "ERROR 404",
                "shop_id" => SITE_ID,
                "user_id" => $_SESSION['user_id'] ?? 0,
                "order_id" => $tmp_address->order_id ?: "",
                "delivery_address" => "NULL",
                "product_infio" => "NULL",
                "device_type" => $deviceInfo
            ];
            $dbobj->errorLogInfo($payment_product_args);

            echo json_encode(array('status' => 'false', 'message' => 'Something went wrong'));
            die();
        }

    } catch (Exception $e) {

        $payment_product_args = [
            "error_message" => $e->getMessage(),
            "error_code" => $e->getCode(),
            "error_file" => $e->getFile(),
            "shop_id" => SITE_ID,
            "user_id" => $_SESSION['user_id'] ?? 0,
            "order_id" => $tmp_address->order_id ?: "",
            "delivery_address" => "NULL",
            "product_infio" => "NULL",
            "device_type" => $deviceInfo
        ];
        $dbobj->errorLogInfo($payment_product_args);

        echo json_encode(array('status' => 'false', 'message' => $e->getMessage()));
        die();
    }
}