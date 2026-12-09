<?php
include_once 'header.php';

$root_url = SITE_URL;
if (empty($_SESSION['cart'])) {
    header("location:$root_url");
    exit();
}

if (empty($_SESSION['cart']['products'])) {
    header("location:$root_url");
    exit();
}

// if (empty($_SESSION['cart']['products']['Standard']) && empty($_SESSION['cart']['products']['Large'])) {
//     header("location:$root_url");
//     exit();
// }

$cartProducts = 0;

$variations = $modelObj->get_allVariations();

if(!empty($variations)){
    foreach($variations as $variation){
        $v_name = $variation['variation'];
        if(!empty($_SESSION['cart']['products'][$v_name])){
            $cartProducts++;
        }
    }
}else if(empty($_SESSION['cart']['products']['Standard']) and empty($_SESSION['cart']['products']['Large'])) {
    header("location:$root_url");
}
// end new changes
if(!empty($_SESSION['cart']['products']['Standard'])){
    $cartProducts++;
}
if(!empty($_SESSION['cart']['products']['Large'])){
    $cartProducts++;
}
// new changes condtion
if($cartProducts <= 0){
    header("location:$root_url");
}

$array_val = array_count_values($_SESSION['cart']['gift']);
ksort($array_val);


$product_array = array();
foreach ($_SESSION['cart']['products'] as $size => $valarr) {
    foreach ($valarr as $data) {
        $pvID = $data['p_v_id'] ?? 0;
        $product_attributes = array('size' => $size, 'product_id' => $data['product_id'], 'product_v_id' => $pvID, 'quantity' => $data['quantity']);
        // $product_attributes = array('size' => $size, 'product_id' => $data['product_id'], 'quantity' => $data['quantity']);
        array_push($product_array, $product_attributes);
    }
}


if (!empty($_GET["action"])) {
    $action = $_GET['action'];
    switch ($action) {
        case "empty":
            unset($_SESSION["cart"]["products"]);
            unset($_SESSION["cart"]["gift"]);
            unset($_SESSION['c_code']);
            header("location:$root_url");
            break;
    }
}

//Gift item
//$gift_api = API_PATH . 'gift_item/' . SITE_ID;
//$json_data_val = $obj->getCurl($gift_api);
//$gift_array = $json_data_val->gift_item;
$gift_array = $modelObj->getGiftsBySiteID(SITE_ID);


if (empty($_SESSION['key'])) {
    $chkout_url = 'login';
} else {
    $chkout_url = 'checkout-delivery';
}


?>

<script>
    $(document).ready(function () {

        $(".remove_product").on('click', function () {
            var pid = this.id;
            var trid = $(this).closest('tr').data('key');
            var pkey = $(this).closest('tr').data('product-key');
            var ptype = $(this).closest('tr').data('type');
            var checkstr = confirm('are you sure you want to remove this?');
            if (checkstr == true) {
                $.ajax({
                    url: 'action/cart?action=remove_item',
                    type: 'POST',
                    data: {action: 'remove_item', item_id: trid, pkey: pkey, ptype: ptype},
                    cache: false,
                    beforeSend: function () {
                    },
                    complete: function () {
                    },
                    success: function (resp) {
                        window.location.href = '';
                    }
                });
            }
        });


        $(".remove_gift").on('click', function () {
            var id = $(this).data('gift-key');
            var check = confirm('are you sure you want to remove this?');
            if (check == true) {
                $.ajax({
                    url: 'action/cart',
                    type: 'POST',
                    data: {action: 'remove_gift', gift_id: id},
                    cache: false,
                    beforeSend: function () {
                    },
                    complete: function () {
                    },
                    success: function (req) {
                        window.location.href = '';
                    }
                });
            }
        });


        $(".product_quantity").on('change', function () {
            var qty = $(this).val();
            var type = $(this).closest('tr').data('type');
            var pro_key = $(this).closest('tr').data('product-key');
            var pro_type = $(this).closest('tr').data('type');

            if (qty != '') {
                $.ajax({
                    url: 'action/cart',
                    type: 'POST',
                    data: {action: 'update_qty', pqty: qty, proKey: pro_key, proType: pro_type},
                    cache: false,
                    beforeSend: function () {
                    },
                    complete: function () {
                    },
                    success: function (res_qty) {
                        window.location.href = '';
                    }
                });
            }
        });


        $(".gift_quantity").on('change', function () {

            var giftQty = $(this).val();
            var gift_id = $(this).data('id');

            if (giftQty != '') {
                $.ajax({
                    url: 'action/cart',
                    type: 'POST',
                    data: {action: 'giftqty', gift_quantity: giftQty, giftID: gift_id},
                    cache: false,
                    beforeSend: function () {
                    },
                    complete: function () {
                    },
                    success: function (responce) {
                        window.location.href = '';
                    }
                });
            }
        });


    });
</script>

<section class="responsPnone">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h2>Your Shopping Cart</h2>
                <div class="cardImg"><img src="images/paymoney.png" alt=""/></div>
                <div class="cartTable">
                    <table width="100%" border="0" cellspacing="0" cellpadding="0" class="table-bordered table-striped">
                        <tr>
                            <th width="10%" scope="col">Product</th>
                            <th width="30%" scope="col">Product Name</th>
                            <th width="15%" scope="col">Item Code</th>
                            <th width="10%" scope="col">Qty.</th>
                            <th width="10%" scope="col">Unit Price</th>
                            <th width="15%" scope="col">Total</th>
                            <th width="10%" scope="col">&nbsp;</th>
                        </tr>

                        <?php
                        $product_price = array();
                        $gift_price = array();
                        foreach ($product_array as $key => $val) {
                            $product_size = strtolower($val['size']);
                            $pid = $obj->DecryptClientId($val['product_id']);
                            $pvid = $val['product_v_id'] ?? 0;
                            $qty = $val['quantity'];

                            //Product Api
                            //$product_api = API_PATH . 'product_cart/' . $pid . '';
                            //$post_product = $obj->getCurl($product_api);
                            $post_product = $modelObj->getProductDetailByPid($pid);

                            //$product_cart_price_bysiteid = API_PATH . 'product_cart_price_bysiteid/' . $pid . '/' . SITE_ID . '';
                            //$post_pdct = $obj->getCurl($product_cart_price_bysiteid);
                            //$pdt_price = $post_pdct->product_cart_price->price;
                            $post_pdct = $modelObj->get_product_bypid_andsiteid($pid, SITE_ID);
                            $pdt_price = $post_pdct->price;

                            $productPid = $post_product->pid;
                            $product_name = $post_product->product_name;
                            $regular_price = $post_product->regular_price;
                            $large_price = empty($post_product->large_price) ? 0 : $post_product->large_price;
                            $disscount_price = $post_product->disscount_price;
                            $product_code = $post_product->product_code;
                            $img_id = $post_product->img_id;
                            $thumbnail_path = $post_product->thumbnail_path;

                            $chk_reg_price = (($pdt_price == '0.00') ? $regular_price : (($pdt_price == '') ? $regular_price : $pdt_price));
                            $price = (($disscount_price <> '') ? $disscount_price : $chk_reg_price);
                            $final_price = (($product_size == 'large') ? $price + $large_price : $price);
                            $quantity_price = $final_price * $qty;
                            
                            // echo $pvid;
                            $variationData = $modelObj->get_row_by_id('op2mro9899_product_variations', 'id', $pvid);
                            if(!empty($variationData)){
                                $pdt_price = (float)$variationData[0]['v_regular_price'];
                                $disscount_price = (float)$variationData[0]['v_discounted_price'];
                                $final_price = (($disscount_price <> '') ? $disscount_price : $pdt_price);
                                $quantity_price = $final_price * $qty;
                            }
                            
                            array_push($product_price, $quantity_price);
                            ?>
                            <tr data-key="<?php echo $key; ?>" data-product-key="<?php echo $val['product_id']; ?>"
                                data-type="<?php echo $product_size; ?>">
                                <td>
                                    <a href="product-detail?product_id=<?php echo $obj->EncryptClientId($productPid); ?>"><?php if($thumbnail_path){ ?><img
                                                src="<?php echo IMG_PATH . $thumbnail_path; ?>" width="606" height="487"
                                                class="products"/><?php }else{ echo "No Image"; } ?></a></td>
                                <td><strong><?php echo $product_name; ?></strong><br/>
                                    <strong>Size:</strong> <?php echo $product_size; ?><br/>
                                </td>
                                <td><?php echo $product_code; ?></td>
                                <td>
                                    <select name="product_quantity" class="product_quantity" id="product_quantity">
                                        <?php echo $obj->product_quantity($qty); ?>
                                    </select>
                                </td>
                                <td>£ <?php echo $final_price; ?></td>
                                <td>£<?php echo $quantity_price; ?></td>
                                <td>
                                    <button class="remove_product" id="remove_product">Remove</button>
                                </td>
                            </tr>
                        <?php }

                        foreach ($array_val as $key => $val) {
                            //$gft_url = API_PATH . 'gift-attribs-prices/' . $key . '';
                            //$gft_json = $obj->getCurl($gft_url);
                            $gft_json = $modelObj->get_attributes_price($key);
                            foreach ($gft_json as $k => $gift_val) {
                                $idss = $gift_val->id;
                                $gift_cat_id = $gift_val->gift_cat_id;
                                $gifts_name = $gift_val->gifts_name;
                                $gifts_price = $gift_val->gifts_price;

                                //$gift_url = API_PATH . 'gifts/' . $gift_cat_id . '';
                                //$json = $obj->getCurl($gift_url);
                                //$gift_thumb = $json->post_gift[0]->thumbnail_path;
                                $json = $modelObj->gifDetailByID($gift_cat_id);
                                $gift_thumb = $json->thumbnail_path;

                                $total_qty = $val * $gifts_price;
                                array_push($gift_price, $total_qty);
                                ?>

                                <tr>
                                    <td><img src="<?php echo IMG_PATH . $gift_thumb; ?>" width="606" height="487"
                                             class="products"/></td>
                                    <td><strong>Gift Name: <?php echo $gifts_name; ?></strong></td>
                                    <td></td>
                                    <td>
                                        <select name="gift_quantity" id="gift_quantity" class="gift_quantity"
                                                data-id="<?php echo $key; ?>">
                                            <?php echo $obj->product_quantity($val); ?>
                                        </select>
                                    </td>
                                    <td>£<?php echo $gifts_price; ?></td>
                                    <td>£<?php echo $total_qty; ?></td>
                                    <td>
                                        <button class="remove_gift" id="remove_gift"
                                                data-gift-key="<?php echo $key; ?>">Remove
                                        </button>
                                    </td>
                                </tr>
                            <?php }
                        }

                        $product_cart = array_sum($product_price);
                        $gift_cart = array_sum($gift_price);
                        $total_price = $product_cart + $gift_cart;
                        ?>

                        <tr class="tatalPrice">
                            <td colspan="4">&nbsp;</td>
                            <td>Sub. Total (excluding delivery charges)</td>
                            <td><strong>£<?php echo $total_price; ?></strong></td>
                            <td></td>
                        </tr>

                    </table>
                </div>
                <a href="<?php echo $chkout_url; ?>" class="btn btn-col btnDirection marg">Checkout</a>
                <a href="<?php echo SITE_URL; ?>" class="btn btn-col2 btnDirection marg">Continue shopping </a>
                <a href="cart?action=empty" class="btn btn-col2 btnDirection marg">Delete Cart</a>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <h2 class="addgft">Add a Gift to make it personal</h2>
                <ul class="content-slider foo">
                    <?php
                    $count = 1;
                    foreach ($gift_array as $post_val) {
                        $giftIds = $obj->EncryptClientId($post_val->gift_id);
                        $giftName = $post_val->gift_name;
                        $regularPrice = $post_val->regular_price;
                        $gidtDescription = $post_val->description;
                        $shortNote = $post_val->short_note;
                        $thumbnail_img = $post_val->medium_path;
                        $selected = (($count == 1) ? 'selected' : '');
                        $array = explode(" ", $giftName);
                        end($array);
                        $string_key = key($array);
                        $gftnames = $array[$string_key];

                        //$all_gft_attr = API_PATH . 'gift-attribs/' . $post_val->gift_id . '';
                        //$json_gft_attr = $obj->getCurl($all_gft_attr);
                        $json_gft_attr = $modelObj->get_gifts_attributes($post_val->gift_id);
                        ?>
                        <li>
                            <label>
                                <div class="productItem"><span class=" <?php echo $selected; ?>"><img
                                                src="<?php echo IMG_PATH . $thumbnail_img; ?>" alt=""/></span></div>
                                <div class="chose-opt">
                                    <?php echo $giftName; ?></div>
                                <strong id="gftpr<?php echo $k ?? ''; ?>" class="gftpr<?php echo $k ?? ''; ?>"></strong>
                            </label>
                            <select name="gift_items[]" class="gftattrs">
                                <option value="">Select <?php echo $gftnames; ?></option>
                                <?php
                                foreach ($json_gft_attr as $gftvals) {
                                    $gift_cat_id = $gftvals->gift_cat_id;
                                    $ids = $gftvals->id;
                                    $gifts_name = $gftvals->gifts_name;
                                    $gifts_price = $gftvals->gifts_price;
                                    echo '<option value="' . $obj->EncryptClientId($ids) . '">' . $gifts_name . '-' . $gifts_price . '</option>';
                                }
                                ?>
                            </select>

                        </li>
                        <?php $count++;
                    } ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<script>
    $(document).ready(function () {

        $(".gftattrs").on('change', function () {
            var gftval = $(this).val();
            if (gftval != '') {
                $.ajax({
                    url: 'action/cart',
                    type: 'POST',
                    data: {action: 'add_gift', giftKey: gftval},
                    cache: false,
                    beforeSend: function () {
                    },
                    complete: function () {
                    },
                    success: function (responce) {
                        window.location.href = '';
                    }
                });
            }

        });
    });
</script>

<?php include_once 'footer.php'; ?>
