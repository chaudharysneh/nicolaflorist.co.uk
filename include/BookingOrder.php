<?php

include_once 'dbinfo.php';
include_once 'class-library.php';

class BookingOrder extends ConnectDb
{
    private object $data;
    private $obj = NULL;

    public function __construct($args)
    {
        $this->data = $args;
        $this->obj = new CustomFunctions();
    }

    public function saveDeliveryAddress()
    {
        try {

            $delivery_address = json_decode($this->data->delivery_address);
            $args = [
                'post_code' => $delivery_address->post_code,
                'user_prefix' => $delivery_address->user_prefix,
                'user_name' => $delivery_address->user_fname,
                'user_lname' => $delivery_address->user_lname,
                'mobile_number' => $delivery_address->user_mobile,
                'telephone_number' => $delivery_address->user_mobile,
                'fax_number' => $delivery_address->user_mobile,
                'email_address' => $delivery_address->delivery_email,
                'city' => $delivery_address->user_city,
                'primary_address' => $delivery_address->primary_address,
                'secondary_address' => $delivery_address->secondary_address,
                'country' => $delivery_address->country,
                'user_pcode' => $delivery_address->post_code,
                'delivery_date' => $delivery_address->delivery_date,
                'card_message' => $delivery_address->user_card_msg,
                'florist_instruction' => $delivery_address->user_notes,
                'order_id' => $this->data->order_id,
                'user_id' => $_SESSION['user_id'],
                'customer_id' => $_SESSION['customer_id'],
                'user_key' => $_SESSION['key'],
                'ordered_date' => date("Y-m-d"),
                'site_id' => SITE_ID,
                'created_ip' => $this->obj->getUserIP(),
                'created_date' => date("Y-m-d H:i:s")
            ];
            return $this->insertRecords('op2mro9899_delivery_address', $args);
        } catch (Exception $e) {
            return ['status' => 'fail', 'message' => $e->getMessage()];
        }
    }

    public function updateProcessedOrder()
    {
        try {

            $post_data = [
                'product' => json_encode($this->data->product_array),
                'gift' => json_encode($this->data->gifts),
                'delivery_charges' => json_encode($_SESSION['delivery_charges']),
                'discount' => json_encode($this->data->discount),
                'submit_process' => '1'
            ];
            $condition = ['id' => $this->data->id];
            print_r($post_data);
            die('ddwwwwwwwwwwww');
            $this->updateRow('op2mro9899_tmp_order', '', '');
        } catch (Exception $e) {
            return ['status' => 'fail', 'message' => $e->getMessage()];
        }
    }

}