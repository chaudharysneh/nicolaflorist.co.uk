<?php
include_once 'header.php';
$dbobj = new ConnectDb();
if (empty($_SESSION['cart']['products'])) {
    header("location:index.php");
}
if (empty($_SESSION['key'])) {
    header("location:login");
}
if ($obj->countProduct() == 0) {
    header("location:my-account");
}

$urls = "https://www.paypal.com/cgi-bin/webscr";
// $urls = "https://www.sandbox.paypal.com/cgi-bin/webscr";
$ip = $_SERVER['REMOTE_ADDR'];

$PAYPAL_BUSINESS_EMAIL= PAYPAL_BUSINESS_EMAIL;

/*
if($ip=="193.237.6.16")
{
    $urls = "https://www.sandbox.paypal.com/cgi-bin/webscr";
    $PAYPAL_BUSINESS_EMAIL="sb-jlwut29944385@business.example.com";
}
*/
// $PAYPAL_BUSINESS_EMAIL="sb-jlwut29944385@business.example.com";

$baseUrl = SITE_URL;
$request_pid = $obj->DecryptClientId($_REQUEST['orderid']);
$orderID = intval($request_pid);
$orderData = $dbobj->checkOrderIDSiteID($orderID, SITE_ID);
$total_price = round($_SESSION['grand_total']);

?>

    <div class="lodingpage loader1" id="loader1" style="display: block;">
        <h1>Please wait while redirecting to paypal...</h1>
        <svg class="loader" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 340 340">
            <circle cx="170" cy="170" r="160" stroke="#f45656"/>
            <circle cx="170" cy="170" r="135" stroke="#fff"/>
            <circle cx="170" cy="170" r="110" stroke="#f45656"/>
            <circle cx="170" cy="170" r="85" stroke="#fff"/>
        </svg>
    </div>

    <section>
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="aboutSec">
                        <div class="aboutContent loader-section">
                            <div class="overlay">
                                <!--                            <div class="loader"></div>-->
                                <!--                            <h1>Please wait while we redirect...</h1>-->

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php
    $custom_data="$orderID|$total_price|GBP";
    $encoded_custom_data = base64_encode($custom_data);
    ?>

    <form id="paypal_form" action="<?php echo $urls; ?>" method="post" name="frm">
        <input type="hidden" name="cmd" value="_xclick">
        <input type="hidden" name="business" value="<?php echo $PAYPAL_BUSINESS_EMAIL; ?>">
        <input type="hidden" name="item_name" value="Flowers">
        <input type="hidden" name="amount" value="<?php echo $total_price; ?>">
        <input type="hidden" name="notify_url" value="<?php echo SITE_URL; ?>/ipnListener/ipn-Listener.php"/>
        <input type="hidden" name="item_number" value="<?php echo $orderID; ?>">
        <input type="hidden" name="return" value="<?php echo $baseUrl; ?>success.php?custom=<?php echo $encoded_custom_data; ?>"/>
        <input type="hidden" name="currency_code" value="GBP">
        <input type="hidden" name="rm" value="2"/>
    </form>

    <script type='text/javascript'>document.getElementById('paypal_form').submit(); </script>
<?php include_once 'footer.php'; ?>