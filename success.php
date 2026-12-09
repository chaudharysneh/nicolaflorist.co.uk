<?php
include_once 'header.php'; ?>

<br/><br/>
<section>
    <?php
    require_once './include/Bookings.php';
    $dbobj = new ConnectDb();
    $custObj = new CustomFunctions();
    $paymentObj = new Bookings();

    $item_number = $_REQUEST["order_id"];
    $payment_amount = $_REQUEST["total_amount"];
    $payment_currency = $_REQUEST["currency"];

    $encoded_custom_data = $_GET['custom'];
    if($encoded_custom_data!="")
    {
        $custom_data = base64_decode($encoded_custom_data);
        // Split the custom data into individual parameters
       // parse_str($custom_data, $custom_params);   
        $custom_params=explode("|",$custom_data);
        // Access individual parameters
        $item_number = $custom_params[0];
        $payment_amount = $custom_params[1];
        $payment_currency = $custom_params[2];

    ;}

    $paymentObj->mailTemplate($item_number, $payment_amount, $payment_currency);
    ?>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="aboutSec">
                    <div class="aboutContent">
                        <span style="font-size:24px; font-weight:bold">Thank you for your order # <?php echo $item_number; ?>.</span>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<?php include_once 'footer.php'; ?>
