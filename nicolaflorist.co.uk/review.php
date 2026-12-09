<?php include_once 'header.php';

$dbobj = new ConnectDb();
$customObj = new CustomFunctions();

$root_url = SITE_URL;
if (empty($_SESSION['cart'])) {
    header("location:$root_url");
    exit();
}
if (empty($_SESSION['key']) || empty($_SESSION['user_id'])) {
    header("location:login");
    exit();
}
if ($customObj->countProduct() == 0) {
    header("location:my-account");
    exit();
}

$current_date = date("Y-m-d");
$tmp_address = $dbobj->check_ordered_process($_SESSION['user_id'], 3, $current_date);
if (empty($tmp_address)) {
    $tmp_address = $dbobj->ordered_process($_SESSION['user_id'], SITE_ID, $current_date);
}
if(!isset($tmp_address->delivery_address)){
    $tmp_address = $dbobj->ordered_process($_SESSION['user_id'], SITE_ID, $current_date);
}

//====User Activity====//
$log_args = [
    "error_message" => empty($tmp_address) ? "Empty record from temp table" : "Temp Data Found",
    "error_code" => "Review Page",
    "shop_id" => SITE_ID,
    "user_id" => $_SESSION['user_id'] ?? 0,
    "delivery_address" => $tmp_address->delivery_address ?: "NOT Found",
    "product_infio" => json_encode($_SESSION['cart']['products'] ?? "not found"),
    "device_type" => $_SERVER['HTTP_USER_AGENT']
];
$dbobj->errorLogInfo($log_args);
//====End====//

//$delivery_address = json_decode($tmp_address->delivery_address ?: "");
$string = preg_replace("/[\r\n]+/", " ", $tmp_address->delivery_address ?: "");
$json = utf8_encode($string);
$delivery_address = json_decode($json);

if (empty($delivery_address)) {
    header("location:checkout-delivery");
    exit();
}
$orderID = $tmp_address->order_id;
$tmpID = $tmp_address->id;


$msg = '';
//Check Coupon
if (isset($_POST['c_code'])) {
    $c_code = $_POST['c_code'];
    $_SESSION['c_code'] = $c_code;
}

$c_cat_id = '';
$diffrence = 0;
$c_product_code = '';
$c_min_order = '';
$c_discount_offer = '';
$couponCodes = $_SESSION['c_code'] ?? "";
if (empty($couponCodes)) {
    $msg = "";
    $_SESSION['discount_offer'] = 0;
    unset($_SESSION['c_code']);
}
if (!empty($couponCodes)) {
    $coupon_data = $dbobj->check_valid_coupon($couponCodes, SITE_ID);
    if (!empty($coupon_data)) {
        $c_cat_id = $coupon_data->cat_id ?? '';
        $c_discount_offer = $coupon_data->discount_offer;
        $c_min_order = $coupon_data->min_order;
        $c_product_code = $coupon_data->product_code;
        $valid_from = $coupon_data->valid_from;
        $valid_upto = $coupon_data->valid_upto;
        $total_coupons = $coupon_data->total_coupons;
        $coupon_code = $coupon_data->coupon_code;
    }
}

$discount_offer = $_SESSION['discount_offer'] ?? '5555';
//User Billing Address
//$key = $_SESSION['key'];
$billing_address = $dbobj->getUserRecord($_SESSION['key'], SITE_ID);
$res = $billing_address;

$_SESSION['user_billing_email_id'] = $res->user_emailid ?: "";
$_SESSION['default_email'] = $res->user_emailid ?: "";

//All Gifts
$array_val = array_count_values($_SESSION['cart']['gift']);
ksort($array_val);

//All Products
$product_array = array();
foreach ($_SESSION['cart']['products'] as $size => $valarr) {
    foreach ($valarr as $data) {
        $pvID = $data['p_v_id'] ?? 0;
        $product_attributes = array('size' => $size, 'product_id' => $data['product_id'], 'product_v_id' => $pvID, 'quantity' => $data['quantity']);
        // $product_attributes = array('size' => $size, 'product_id' => $data['product_id'], 'quantity' => $data['quantity']);
        array_push($product_array, $product_attributes);
    }
}

//$post_codes = $_SESSION['user_pcode'];
$post_codes = $delivery_address->post_code ?: "";
//if(empty($post_codes)){
//    header("location:checkout-delivery");
//}
$sid = SITE_ID;
//Holiday Charges
$holiday_charges = $dbobj->holiday_charges($delivery_address->delivery_date);
//Shipping charge
$shp_charges = $dbobj->get_shipping_charge($post_codes, (int)SITE_ID);
$shp_msg = '';
if (empty($shp_charges)) {
    $shp_msg = 'Location not serviceable please check post code.';
}
$delivery_charges = $holiday_charges->special_charges ?? $shp_charges->delivery_charges ?? 0;
$_SESSION['delivery_charges'] = $delivery_charges;

$delivery_email = $_SESSION['delivery_email'] ?? ' ';
$first_last_name = implode(' ', [$res->user_first_name, $res->user_last_name]);
?>

<style>
    .container-fluid table:first-of-type{
        margin-top:15px;
    }
</style>

<div class="lodingpage loader1" id="loader1" style="display: none;">
    <h1>Please wait while redirecting to paypal...</h1>
    <svg class="loader" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 340 340">
        <circle cx="170" cy="170" r="160" stroke="#f45656"/>
        <circle cx="170" cy="170" r="135" stroke="#fff"/>
        <circle cx="170" cy="170" r="110" stroke="#f45656"/>
        <circle cx="170" cy="170" r="85" stroke="#fff"/>
    </svg>
</div>

<div class="lodingpage loader1" id="loader" style="display: none;">
    <svg class="loader" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 340 340">
        <circle cx="170" cy="170" r="160" stroke="#f45656"/>
        <circle cx="170" cy="170" r="135" stroke="#fff"/>
        <circle cx="170" cy="170" r="110" stroke="#f45656"/>
        <circle cx="170" cy="170" r="85" stroke="#fff"/>
    </svg>
</div>

<section class="responsPnone">

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-4">
                <table width="100%" border="0" cellpadding="5" cellspacing="10">
                    <tr class="ttHaed ttc">
                        <th scope="col"> Product Detail</th>
                    </tr>
                </table>
                <div class="reviewDetail">
                    <div class="flowerRevDetail">
                        <section>
                            <ul>
                                <li class="TotalPrice"><strong>Product</strong>
                                    <?php
                                    $product_price = array();
                                    $gift_price = array();
                                    $discount_price = array();
                                    $panme = array();
                                    foreach ($product_array as $key => $val) {

                                        $product_size = strtolower($val['size']);
                                        $pid = $customObj->DecryptClientId($val['product_id']);
                                        $pvid = $val['product_v_id'] ?? 0;
                                        $qty = $val['quantity'];

                                        //Product Api
                                        $post_product = $dbobj->getProductDetailByPid($pid);
                                        $post_pdct = $dbobj->get_product_bypid_andsiteid($pid, SITE_ID);
                                        //$product_api = API_PATH . 'product_cart/' . $pid . '';
                                        //$post_product = $customObj->getCurl($product_api);
                                        $productPid = $post_product->pid;
                                        //$product_cart_price_bysiteid = API_PATH . 'product_cart_price_bysiteid/' . $pid . '/' . SITE_ID . '';
                                        //$post_pdct = $customObj->getCurl($product_cart_price_bysiteid);
                                        $pdt_price = $post_pdct->price;
                                        if (empty($pdt_price) || $pdt_price == '0.00') {
                                            $pdt_price = $post_product->regular_price;
                                        }
                                        $product_name = $post_product->product_name;
                                        $regular_price = $post_product->regular_price;
                                        $large_price = empty($post_product->large_price) ? 0 : $post_product->large_price;
                                        $disscount_price = $post_product->disscount_price;
                                        $product_code = $post_product->product_code;
                                        $img_id = $post_product->img_id;
                                        $thumbnail_path = $post_product->thumbnail_path;

                                        //Check Coupon Exist
                                        $product_cat_id = explode(',', $post_product->cat_id);
                                        if (in_array($c_cat_id, $product_cat_id)) {

                                            $cprice = (($disscount_price <> '') ? $disscount_price : $pdt_price);
                                            $final_prices = (($product_size == 'large') ? $cprice + $large_price : $cprice);
                                            $quantity_prices = $final_prices * $qty;
                                            $pro_name = $post_product->product_name;
                                            
                                            $variationData = $modelObj->get_row_by_id('op2mro9899_product_variations', 'id', $pvid);
                                            if(!empty($variationData)){
                                                $pdt_price = (float)$variationData[0]['v_regular_price'];
                                                $disscount_price = (float)$variationData[0]['v_discounted_price'];
                                                $final_prices = (($disscount_price <> '') ? $disscount_price : $pdt_price);
                                                $quantity_prices = $final_prices * $qty;
                                            }
                                            
                                            array_push($discount_price, $quantity_prices);
                                            array_push($panme, $pro_name);

                                        } elseif ($product_code == $c_product_code) {
                                            $cprice = (($disscount_price <> '') ? $disscount_price : $pdt_price);
                                            $final_prices = (($product_size == 'large') ? $cprice + $large_price : $cprice);
                                            $quantity_prices = $final_prices * $qty;
                                            $pro_name = $post_product->product_name;
                                            
                                            $variationData = $modelObj->get_row_by_id('op2mro9899_product_variations', 'id', $pvid);
                                            if(!empty($variationData)){
                                                $pdt_price = (float)$variationData[0]['v_regular_price'];
                                                $disscount_price = (float)$variationData[0]['v_discounted_price'];
                                                $final_prices = (($disscount_price <> '') ? $disscount_price : $pdt_price);
                                                $quantity_prices = $final_prices * $qty;
                                            }
                                            
                                            array_push($discount_price, $quantity_prices);
                                            array_push($panme, $pro_name);
                                        } else if ($c_cat_id == '0') {
                                            $cprice = (($disscount_price <> '') ? $disscount_price : $pdt_price);
                                            $final_prices = (($product_size == 'large') ? $cprice + $large_price : $cprice);
                                            $quantity_prices = $final_prices * $qty;
                                            $pro_name = $post_product->product_name;
                                            
                                            $variationData = $modelObj->get_row_by_id('op2mro9899_product_variations', 'id', $pvid);
                                            if(!empty($variationData)){
                                                $pdt_price = (float)$variationData[0]['v_regular_price'];
                                                $disscount_price = (float)$variationData[0]['v_discounted_price'];
                                                $final_prices = (($disscount_price <> '') ? $disscount_price : $pdt_price);
                                                $quantity_prices = $final_prices * $qty;
                                            }
                                            
                                            array_push($discount_price, $quantity_prices);
                                            array_push($panme, $pro_name);
                                        } else {
                                        }

                                        $chk_reg_price = (($pdt_price == '0.00') ? $regular_price : (($pdt_price == '') ? $regular_price : $pdt_price));
                                        $price = (($disscount_price <> '') ? $disscount_price : $chk_reg_price);
                                        $final_price = (($product_size == 'large') ? $price + $large_price : $price);
                                        $quantity_price = $final_price * $qty;
                                        
                                        $variationData = $modelObj->get_row_by_id('op2mro9899_product_variations', 'id', $pvid);
                                        if(!empty($variationData)){
                                            $pdt_price = (float)$variationData[0]['v_regular_price'];
                                            $disscount_price = (float)$variationData[0]['v_discounted_price'];
                                            $final_price = (($disscount_price <> '') ? $disscount_price : $pdt_price);
                                            $quantity_price = $final_price * $qty;
                                        }
                                        
                                        array_push($product_price, $quantity_price);

                                        echo '<span>' . $product_name . '(' . ucfirst($product_size) . '-' . $qty . ')</span><br />';
                                    }

                                    //Calculate Discount Price
                                    $discount_sum = array_sum($discount_price);
                                    if (!empty($discount_price)) {
                                        if ($c_min_order <= $discount_sum) {
                                            $discount = $c_discount_offer ?? '';
                                            $discounted_total = $discount_sum - ($discount_sum * ($discount / 100));
                                            $diffrence = $discount_sum - $discounted_total;
                                            $_SESSION['discount_offer'] = $discount;
                                            if ($discounted_total != 0) {
                                                $msg = "<font style='color:#228B22;'>Coupon has been applied on:<b>" . $customObj->implodeArrayKeys($panme) . "</b><br />
											Discount availed is £" . $diffrence . "</font>";
                                            }
                                        } else {
                                            unset($_SESSION['c_code']);
                                            $_SESSION['discount_offer'] = 0;
                                            $msg = "<font style='color:#ff6347;'>The minimum order of these products <strong>" . $customObj->implodeArrayKeys($panme) . "</strong> 
										should be " . $c_min_order . " to apply the coupon</font>";
                                        }
                                    }

                                    ?>
                                </li>

                                <li class="TotalPrice"><strong>Gift: </strong>
                                    <?php
                                    if (empty($array_val)) {
                                        echo '<span>N/A</span>';
                                    } else {
                                        //All Gifts
                                        foreach ($array_val as $keys => $value) {

                                            //$gft_url = API_PATH . 'gift-attribs-prices/' . $keys . '';
                                            //$gft_json = $customObj->getCurl($gft_url);
                                            //$gft_vals = $gft_json->prices[0];
                                            $gft_json = $modelObj->get_attributes_price($keys);
                                            $gft_vals = $gft_json[0];
                                            $gftids = $gft_vals->id;
                                            $gift_cat_id = $gft_vals->gift_cat_id;
                                            $gifts_name = $gft_vals->gifts_name;
                                            $gifts_price = $gft_vals->gifts_price;
                                            $total_qty = $value * $gifts_price;
                                            array_push($gift_price, $total_qty);

                                            echo '<span>' . $gifts_name . '</span><span class="qunt">(' . $value . ')</span><br />';
                                        }
                                    }
                                    $product_cart = array_sum($product_price);
                                    $gift_cart = array_sum($gift_price);
                                    $total_price = $product_cart + $gift_cart;

                                    ?>
                                </li>

                                <li class="TotalPrice"><strong>Delivery Date
                                        <span><?php echo str_replace('-', '/', $delivery_address->delivery_date); ?></span></strong>
                                </li>
                                <li class="TotalPrice"><strong>Sub. Total
                                        <span>£<?php echo $total_price; ?></span></strong></li>
                                <?php
                                if ($delivery_charges <> '') {
                                    echo '<li class="TotalPrice"><strong>Delivery Charge <span>£' . $delivery_charges . '</span></strong></li>';
                                }

                                if (isset($discounted_total)) {
                                    ?>
                                    <li class="TotalPrice"><strong>Discount(%)
                                            <span>£<?php echo $c_discount_offer; ?></span></strong></li>
                                <?php } ?>
                                <li class="TotalPrice"><strong>Grand Total
                                        <span>£
                                            <?php
                                            $grand_totals = $total_price + $delivery_charges;
                                            $grand_total = $grand_totals - $diffrence;
                                            echo round($grand_total, 2);
                                            $_SESSION['grand_total'] = $grand_total;
                                            ?>
                  </span> </strong></li>
                                <li class="TotalPrice"><strong>Coupon Code</strong> <span>
                  <form name="apply_coupon" id="coupons" action="" method="post">
                    <input type="text" name="c_code" class="c_code" id="coupon" placeholder="Coupon Code">
                    <div class="clearfix"></div>
                    <button type="submit" name="submit" value="Add" class="btn btn-col">Apply Coupon</button>
                  </form>
                  <div class="coupon-err-msg"><?php echo $msg; ?></div>
                  </span></li>
                            </ul>
                        </section>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 ftSize tableDesign">
                <table width="100%" border="0" cellpadding="5" cellspacing="10">
                    <tr class="ttHaed">
                        <th width="100%" scope="col">Customer Details <span><a href="my-account.php">Edit Customer Details</a></span>
                        </th>
                    </tr>
                </table>
                <table width="100%" border="0" cellspacing="0" cellpadding="0"
                       class="table table-bordered table-responsive">
                    <tr>
                        <td width="30%"><strong>Name</strong></td>
                        <td width="70%"><?php echo $res->user_prefix . '.&nbsp;' . $res->user_first_name . '&nbsp;' . $res->user_last_name; ?></td>
                    </tr>

                    <tr>
                        <td><strong>Address Line</strong></td>
                        <td><?php echo $res->primary_address; ?></td>
                    </tr>

                    <tr>
                        <td><strong>Town / City</strong></td>
                        <td><?php echo $res->user_city; ?></td>
                    </tr>

                    <tr>
                        <td><strong>Country</strong></td>
                        <td><?php echo $res->user_country; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Post Code</strong></td>
                        <td><?php echo strtoupper($res->user_pcode); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Mobile/Telephone</strong></td>
                        <td><?php echo $res->user_phone; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Email Address</strong></td>
                        <td><?php echo $res->user_emailid; ?></td>
                    </tr>
                </table>
            </div>
            <div class="col-lg-4 ftSize tableDesign">
                <table width="100%" border="0" cellpadding="5" cellspacing="10">
                    <tr class="ttHaed">
                        <th width="100%">Delivery Details &nbsp;&nbsp;&nbsp;<a href="checkout-delivery.php">Edit
                                Delivery Details</a></th>
                    </tr>
                </table>
                <table width="100%" border="0" cellspacing="0" cellpadding="0"
                       class="table table-bordered table-responsive">
                    <tr>
                        <td width="30%"><strong>Name</strong></td>
                        <td width="70%"><?php echo $delivery_address->user_prefix . '.&nbsp;' . $delivery_address->user_fname . '&nbsp;' . $delivery_address->user_lname; ?></td>
                    </tr>

                    <tr>
                        <td><strong>Address Line</strong></td>
                        <td><?php echo $delivery_address->primary_address; ?></td>
                    </tr>

                    <tr>
                        <td><strong>Town / City</strong></td>
                        <td><?php echo $delivery_address->user_city; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Country</strong></td>
                        <td><?php echo $delivery_address->country; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Post Code</strong></td>
                        <td><?php echo strtoupper($delivery_address->post_code); ?></td>
                    </tr>

                    <tr>
                        <td><strong>Mobile/Telephone</strong></td>
                        <td><?php echo $delivery_address->user_mobile ?? ''; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Email Address</strong></td>
                        <td><?php echo $delivery_address->delivery_email ?? ''; ?></td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 text-center cardPayment">
                <?php
                if (empty($shp_charges)) {
                    echo '<h2>' . $shp_msg . '</h2>';
                } else {
                    ?>
                    <p><b>If you are unable to make online payment for any reasons, please call shop number 01256 354 771</b></p>
                    <form name="paymentfrm" id="paymentfrm" action="" method="post">
                        <input type="hidden" name="total_amount" value="<?php echo $_SESSION['grand_total']; ?>">
                        <input type="hidden" name="order_id"
                               value="<?php echo $customObj->EncryptClientId($orderID); ?>">
                        <ul>
                            <li>
                                <label>
                                    <input type="radio" name="paypal" value="paypal"
                                           onclick="checkPaymentType('paypal')"/>Pay Via PayPal</label></li>
                            <li><label><input type="radio" name="paypal" value="shp" onclick="checkPaymentType('shp')"
                                              checked/>Debit/Credit
                                    card</label></li>
                        </ul>
                        <div class="clearfix"></div>
                        <button type="submit" name="submit" value="paySubmit" id="paySubmit" class="btn btn-col"
                                style="display: none;">Make
                            Payment
                        </button>
                    </form>
                <?php } ?>

                <form action="charge.php" method="post" id="payment-form" style="display: block;">
                    <?php if($_GET['test']){ ?>
                        <input type="hidden" name='test' value='1'>
                    <?php } ?>
                    <div class="form-row">
                        <label for="card-element" style="text-align: left; display: block; font-weight: 600;">Credit or
                            debit card</label>
                        <div id="card-element">
                        </div>
                        <div id="card-errors"></div>
                    </div>
                    <button class="btn btn-col" style="margin-bottom:0px;">Make Payment</button>
                </form>
            </div>
        </div>
    </div>
</section>
<?php 
    $stripekey = Publishablekey;
    if($_GET['test']){
        $stripekey = Publishablekeytest1;
    }
?>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="https://js.stripe.com/v3/"></script>
<script type="text/javascript">
    const stripe = Stripe('<?php echo $stripekey; ?>');
    const SITE_URL = '<?php echo SITE_URL; ?>';
</script>
<script src="javascripts/cart-data.js?v=<?php echo time(); ?>" type="text/javascript"></script>
<?php include_once 'footer.php'; ?>
