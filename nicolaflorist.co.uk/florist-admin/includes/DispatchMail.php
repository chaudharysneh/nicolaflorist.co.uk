<?php
include_once 'db.php';
include_once 'custom-functions.php';

class DispatchMail
{
    private $storeid = '';
    private $conn;
    private $customObj;

    const strores = [
        '1' => 'Florist Windsor',
        '2' => 'The Flower Corner',
        '3' => 'Nicolaflorist',
        '4' => 'Donvaleflowergallery',
    ];

    public function __construct($store_id)
    {
        $this->storeid = $store_id;
        $this->customObj = new CustomFunctions();
        $db = ConnectDb::getInstance();
        $conn = $db->getConnection();
        $this->conn = $conn;
    }

    public function invoice_order_detail($order_id)
    {
        $sql = "SELECT * FROM op2mro9899_ordered_product WHERE order_id = :order_id";
        try {
            $invoice_stmt = $this->conn->prepare($sql);
            $invoice_stmt->bindparam("order_id", $order_id);
            $invoice_stmt->execute();
            return $invoice_stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

    public function getOrderDeliveryDetail(int $order_id)
    {
        $sql_query = "SELECT * FROM op2mro9899_delivery_address WHERE order_id = :order_id";
        try {
            $stmt = $this->conn->prepare($sql_query);
            $stmt->bindParam("order_id", $order_id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            echo '{"error":{"text": ' . $e->getMessage() . '}}';
            return false;
        }
    }

    public function user_billing_address($user_id, $site_id)
    {
        $sql_stmt = "SELECT * FROM op2mro9899_customers_billing_address WHERE user_id = :user_id AND site_id = :site_id AND default_address = 1";
        try {
            $billing_stmt = $this->conn->prepare($sql_stmt);
            $billing_stmt->bindParam("user_id", $user_id);
            $billing_stmt->bindParam("site_id", $site_id);
            $billing_stmt->execute();
            $billing_address = $billing_stmt->fetch(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }
    
    public function user_billing_address_new($user_id)
    {
        $sql_stmt = "SELECT * FROM op2mro9899_customers_billing_address WHERE user_id = :user_id AND default_address = 1";
        try {
            $billing_stmt = $this->conn->prepare($sql_stmt);
            $billing_stmt->bindParam("user_id", $user_id);
            // $billing_stmt->bindParam("site_id", $site_id);
            $billing_stmt->execute();
            $billing_address = $billing_stmt->fetch(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

    public function user_billing_address_cust_ID($cust_id, $site_id)
    {
        $sql_stmt = "SELECT * FROM op2mro9899_customers_billing_address WHERE customer_id = :cust_id AND site_id = :site_id AND default_address = 1";
        try {
            $billing_stmt = $this->conn->prepare($sql_stmt);
            $billing_stmt->bindParam("cust_id", $cust_id);
            $billing_stmt->bindParam("site_id", $site_id);
            $billing_stmt->execute();
            return $billing_stmt->fetch(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

    public function user_payment_detail($oid)
    {
        $sql = "SELECT * FROM op2mro9899_payments WHERE order_id = :oid";
        try {
            $oid_stmt = $this->conn->prepare($sql);
            $oid_stmt->bindparam("oid", $oid);
            $oid_stmt->execute();
            return $oid_stmt->fetch(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

    public function mailTemplate($orderid)
    {

        $invoice_order_details = $this->invoice_order_detail($orderid);
        //$chk_oid = $this->getOrderDeliveryDetail($orderid);
        //$ord_delivery_address = $chk_oid->delivery_address;
        //Delivery Address
        $delivery_address = $this->getOrderDeliveryDetail($orderid);
        //User Billing Address
        $user_billing_addresss = $this->user_billing_address_new($delivery_address->user_id);
        if (empty($user_billing_addresss)) {
            $user_billing_addresss = $this->user_billing_address_cust_ID($delivery_address->customer_id, $this->storeid);
        }
        $post_bill = $user_billing_addresss;
        // print_r($post_bill);
        $ordered_date = date("Y-m-d");
        //Payment Detail
        $user_payment_details = $this->user_payment_detail($orderid);
        $payment_amount = $user_payment_details->mc_gross;
        $payment_currency = $user_payment_details->mc_currency;
        $payment_id = $user_payment_details->payment_id;
        $item_number = $user_payment_details->item_number;
        $payment_status = $user_payment_details->payment_status;
        $order_status = $user_payment_details->order_status;
        $mc_gross = $user_payment_details->mc_gross;
        $mc_currency = $user_payment_details->mc_currency;
        $txn_id = $user_payment_details->txn_id;
        $delivery_charges = $user_payment_details->delivery_charges;
        $discount_offer = $user_payment_details->discount_offer;
        //$default_email = $delivery_address->email;
        $default_email = $post_bill->user_emailid;

        $msg = '<!DOCTYPE html>
				<html>
				<head>
				<meta charset="utf-8">
				<title>Print Invoice</title>
				</head>
				<body style="width: 100%; margin: 0;padding: 0;">
				<table width="700" border="0" cellspacing="0" cellpadding="0" align="center" style="font:10pt Arial;">
				<tr>
				<td align="left" valign="top">
				<table width="100%" border="0" cellpadding="0" cellspacing="0">
				<tr>
				<td colspan="2" style="border-bottom: 1px solid #ccc; border-right: medium none; padding: 2mm 0;"><p style="text-align:center; font-weight:bold; margin:0;">Your order has just been dispatched. You will get the order shortly. Order Number : ' . $orderid . '</p></td>
				</tr>';
        $msg .= '<tr>
				<td width="50%" align="left" valign="top"><table width="95%" border="0" cellspacing="10" cellpadding="10" style="border:1px solid #ccc; text-align:left; font-weight:100; margin-top:10px;">
				<tr>
				<th> <h1 style="font-size:14pt; color: #000; font-weight: normal; margin:0 0 10px;">Billing Address</h1>
				<p style="margin:0; padding:0; line-height:22px; font-size:12px; font-weight:100;">Name: ' . $post_bill->user_first_name . ' <br />
				Last Name: ' . $post_bill->user_last_name . ' <br />
				Address Line 1: ' . $post_bill->primary_address . ' <br />
				Address Line 2: ' . $post_bill->secondary_address . ' <br />
				Town / City: ' . $post_bill->user_city . ' <br />
				Country: ' . $post_bill->user_country . ' <br />
				Post Code: ' . $post_bill->user_postcode . ' <br />
				Telephone Number: ' . $post_bill->user_phone . ' <br />
				Email Address: ' . $post_bill->user_emailid . '</p>
				</th>
				</tr>
				</table></td>';
        $msg .= '<td width="50%" align="right" valign="top"><table width="100%" border="0" cellspacing="10" cellpadding="10" style="border:1px solid #ccc; text-align:left; font-weight:100; margin-top:10px;">
				<tr>
				<th> <h1 style="font-size:14pt; color: #000; font-weight: normal; margin:0 0 10px;">Delivery Address</h1>
				<p style="margin:0; padding:0; line-height:22px; font-size:12px; font-weight:100;">Name: ' . $delivery_address->user_fname . '<br />
				Last Name: ' . $delivery_address->user_lname . '<br />
				Address Line 1: ' . $delivery_address->primary_address . '<br />
				Address Line 2: ' . $delivery_address->secondary_address . '<br />
				Town / City: ' . $delivery_address->user_city . '<br />
				Country: ' . $delivery_address->country . '<br />
				Post Code: ' . $delivery_address->post_code . '<br />
				Telephone Number: ' . $delivery_address->user_mobile . '<br />
				Email Address: ' . $delivery_address->delivery_email . '<br />
				</p>
				</th>
				</tr>
				</table></td>
				</tr>
				<tr>
				<td colspan="2" valign="top" align="right" style="padding:0;"><table width="100%" border="0" cellpadding="0" cellspacing="0" bgcolor="#f8f8f8" style=" margin-top:10px; border-top:1px solid #ccc; border-bottom:1px solid #ccc;">
				<tr>
				<td style="padding:10px; border:none;" width="33.33%">Order Date : ' . date("d-M-Y", strtotime($ordered_date)) . '</td>
				<td style="padding:10px; border:none;" align="center" width="33.33%">Delivery Date : ' . date("d-M-Y", strtotime($delivery_address->delivery_date)) . '</td>
				<td style="padding:10px; border:none;" align="right" width="33.33%">Currency : GBP</td>
				</tr>
				</table></td>
				</tr>
				</table>
				<table width="100%" border="0" cellspacing="0" cellpadding="5" style="margin-top:10px;">
				<tr bgcolor="#eeeeee" style="background:#eeeeee;">
				<th style="border: 1px solid #ccc; padding: 2mm; width:10%;" scope="col">Sl. No.</th>
				<th style="border: 1px solid #ccc; padding: 2mm; width:35%;" scope="col">Product</th>
				<th style="border: 1px solid #ccc; padding: 2mm; width:15%;" scope="col">Quantity</th>
				<th style="border: 1px solid #ccc; padding: 2mm; width:15%;" scope="col">Product Rate</th>
				<th style="border: 1px solid #ccc; padding: 2mm; width:15%;" scope="col">Gift Rate</th>
				<th style="border: 1px solid #ccc; padding: 2mm; width:10%;" scope="col">Total</th>
				</tr>';
        $count = 1;
        foreach ($invoice_order_details as $post_values) {

            $product_names = $post_values->product_name;
            $product_prices = $post_values->product_price;
            $product_qty_prices = $post_values->product_qty_price;
            $product_qtys = $post_values->product_qty;
            $product_ids = $post_values->product_id;
            $product_sizes = $post_values->product_size;
            $product_codes = $post_values->product_code;
            $gift_names = $post_values->gift_name;
            $gift_prices = $post_values->gift_price;
            $gift_qty_prices = $post_values->gift_qty_price;
            $gift_quantitys = $post_values->gift_quantity;
            $gift_ids = $post_values->gift_id;
            $flags = $post_values->flag;
            if ($flags == 'product') {
                $msg .= '<tr>
                    <td style="border: 1px solid #ccc; padding: 2mm;">' . $count . '</td>
                    <td style="border: 1px solid #ccc; padding: 2mm;">' . $product_names . '<br />
                    Size : ' . $product_sizes . '</td>
                    <td style="border: 1px solid #ccc; padding: 2mm;">' . $product_qtys . '</td>
                    <td style="border: 1px solid #ccc; padding: 2mm;">£' . $product_prices . '</td>
                    <td style="border: 1px solid #ccc; padding: 2mm;">£' . $product_prices . '</td>
                    <td style="border: 1px solid #ccc; padding: 2mm;">£' . $product_qty_prices . '</td>
                </tr>';

            }
            if ($flags == 'gift') {
                $msg .= '<tr>
                <td style="width:10%;">' . $count . '</td>
                <td style="width:35%; text-align:left; padding-left:10px;">' . $gift_names . '<br /></td>
                <td class="mono" style="width:15%;">' . $gift_quantitys . '</td>
                <td style="width:15%;" class="mono"></td>
                <td style="width:15%;" class="mono">£' . $gift_prices . '</td>
                <td style="width:10%;" class="mono">£' . $gift_qty_prices . '</td>
                </tr>';
            }
            $count++;
        }

        $msg .= '<tr>
				<td style="border: 1px solid #ccc; padding: 2mm;" colspan="4"></td>
				<td style="border: 1px solid #ccc; padding: 2mm;">Shipping :</td>
				<td style="border: 1px solid #ccc; padding: 2mm;" class="mono">£' . $delivery_charges . '</td>
				</tr>
				<tr>
				<td style="border: 1px solid #ccc; padding: 2mm;" colspan="4"></td>
				<td style="border: 1px solid #ccc; padding: 2mm;">Discount :</td>
				<td style="border: 1px solid #ccc; padding: 2mm;" class="mono">' . $discount_offer . '</td>
				</tr>
				<tr>
				<td style="border: 1px solid #ccc; padding: 2mm;" colspan="4"></td>
				<td style="border: 1px solid #ccc; padding: 2mm;">Total :</td>
				<td style="border: 1px solid #ccc; padding: 2mm;" class="mono">£' . $payment_amount . '</td>
				</tr>';


        $msg .= '</table>
				<table width="100%" border="0" cellpadding="0" cellspacing="0" style="margin-top:25px;">
				<caption style="text-align:left; margin-bottom:5px;">
				<strong>Total Amount :</strong>
				</caption>
				<tr>
				<td style="width:15%; border: 1px solid #ccc; padding: 2mm;">' . $payment_currency . '</td>
				<td style="width:15%; border: 1px solid #ccc; padding: 2mm;" class="mono">£' . $payment_amount . '</td>
				</tr>
				<tr>
				<td colspan="3">&nbsp;</td>
				</tr>
				<tr>
				<td style=" border: 1px solid #ccc; padding: 2mm;" colspan="3">Card Message : ' . $delivery_address->user_card_msg . '</td>
				</tr>
				<tr>
				<td colspan="3">&nbsp;</td>
				</tr>
				<tr>
				<td style=" border: 1px solid #ccc; padding: 2mm;" colspan="3">Note to Florist : ' . $delivery_address->user_notes . '</td>
				</tr>
				</table>
				</td>
				</tr>
				</table>
				</body>
				</html>';
        return ['email' => $default_email, 'message_body' => $msg];
    }

}