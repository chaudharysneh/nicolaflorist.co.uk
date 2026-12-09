<?php ob_start();
$timeout = 1800;
ini_set("session.gc_maxlifetime", $timeout);
ini_set("session.cookie_lifetime", $timeout);
@session_start();
$sessionName = session_name();
if (isset($_COOKIE[$sessionName])) {
    setcookie($sessionName, $_COOKIE[$sessionName], time() + $timeout, '/');
}
include_once 'include/init.php'; ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
        "https://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="https://www.w3.org/1999/xhtml">
<meta http-equiv="cache-control" content="max-age=0" />
<meta http-equiv="cache-control" content="no-cache" />
<meta http-equiv="expires" content="0" />
<meta http-equiv="expires" content="Tue, 01 Jan 1980 1:00:00 GMT" />
<meta http-equiv="pragma" content="no-cache" />
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Send Online Flowers to UK England | Best Florist Windsor Berkshire Maidenhead Slough</title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css"/>
    <link rel="stylesheet" type="text/css" href="css/font-awesome.css"/>
    <link rel="stylesheet" href="css/superslides.css">
    <link rel="stylesheet" type="text/css" href="css/animate.css"/>
    <link rel="stylesheet" type="text/css" href="css/style.css"/>
    <link rel="stylesheet" type="text/css" href="css/responsive.css"/>
    <!--    <script src="javascripts/jquery.min.js"></script>-->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-migrate/3.3.2/jquery-migrate.min.js"></script>
    <script src="javascripts/bootstrap.js"></script>
    <link href="css/lightslider.css" rel="stylesheet" type="text/css"/>
    <script src="javascripts/lightslider.js"></script>

    <!-- slider code -->
    <!--[if IE 7]>
    <link href="css/style_ie7.css" rel="stylesheet" type="text/css"/>
    <![endif]-->
    <link href="css/topBarPromoter.css" rel="stylesheet" type="text/css"/>
    <!-- must have -->
    <link href="css/bannerscollection_zoominout.css" rel="stylesheet" type="text/css">
    <script src="javascripts/jquery-ui.min.js"></script>
    <script src="javascripts/jquery.ui.touch-punch.min.js" type="text/javascript"></script>
    <script src="javascripts/bannerscollection_zoominout.js" type="text/javascript"></script>
    <script src="javascripts/jquery.superslides.js" type="text/javascript" charset="utf-8"></script>
    <script src="javascripts/wow.min.js"></script>
    <script src="javascripts/theme.js" type="text/javascript"></script>
    <script src="javascripts/custom-functions.js" type="text/javascript"></script>
    <!-- must have -->

    <link type="text/css" rel="stylesheet" href="lightbox/simplelightbox.css">
    <script type="text/javascript" src="lightbox/simple-lightbox.js"></script>
    <script>
        $(document).ready(function () {
            var gallery = $('body .pgallery a').simpleLightbox();

        });
    </script>

    <link href="css/lightslider.css" rel="stylesheet" type="text/css"/>
    <link href="css/responsive-tabs.css" rel="stylesheet" type="text/css"/>
</head>
<body id="scroll">
<header class="headerSection">
    <div class="container-fluid">
        <div class="row topHeader">
            <div class="col-lg-5 col-sm-7 col-md-5"><span
                        class="topMsg">Earliest Delivery Date -: <?php echo $obj->delivery_date_time(); ?></span></div>
            <div class="col-lg-7 col-sm-5 col-md-7 Login">
                <ul>
                    <?php
                    $basename = basename($_SERVER['SCRIPT_NAME']);
                    $info = pathinfo($basename);
                    $name = $info['filename'];
                    $ext = $info['extension'];
                    //$cat_menu = API_PATH . 'cat-menu/' . SITE_ID . '';
                    //$jdata = $obj->getCurl($cat_menu);
                    $jdata = $modelObj->category_on_menu(SITE_ID);
                    if (isset($_SESSION['key']) && !empty($_SESSION['key'])) {
                        echo '<li><a href="logout" title="Logout">Logout</a></li>';
                    } else {
                        echo '<li><a href="login" title="Login">Login</a></li>';
                    }
                    if (isset($_SESSION['key']) && !empty($_SESSION['key'])) {
                        echo '<li><a href="my-account" title="My account"><i class="fa fa-user"></i></a></li>';
                    }
                    echo '<li><a href="cart" title="Shopping cart"><i class="fa fa-shopping-cart"></i> ' . $obj->countProduct() . '</a></li>';
                    ?>
                </ul>

                <ul class="callDetail mt">
                    <li><strong>(Mon - Sat :9am to 5.30pm)</strong></li>
                </ul>

            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="fixed-header">
                    <div class="col-lg-2 col-lg-2 col-md-2 col-sm-2 col-xs-6">
                        <div class="logo"><a href="<?php echo SITE_URL; ?>"><img src="images/logo.png" alt="Logo"
                                                                                 class="img-responsive"/></a></div>
                    </div>
                    <div class="col-lg-5 col-md-4 col-sm-5">
                        <?php echo $modelObj->fetchHeaderTitle(SITE_ID); ?></div>
                    <div class="col-lg-5 col-md-6 col-sm-5 col-xs-6">
                        <ul class="callDetail">
                            <!--<li><i class="fa fa-phone-square"></i>+44 08003165184</li>-->
                            <li><i class="fa fa-phone-square"></i>01256 354 771</li>
                            <li></li>
                            <li><a href="advance-search" title="Product search"><i class="fa fa-search"></i>Product
                                    Search</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <nav class=" navbar navbar-inverse">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar"><span
                                class="icon-bar"></span> <span class="icon-bar"></span> <span class="icon-bar"></span>
                    </button>
                </div>
                <div class=" navi collapse navbar-collapse" id="myNavbar">
                    <ul class="nav navbar-nav">
                        <li <?php echo ($name == "index") ? "class='active'" : ""; ?>><a href="<?php echo SITE_URL; ?>"><b>Home</b></a>
                        </li>
                        <?php
                        $res = $_REQUEST['category_id'] ?? '';
                        foreach ($jdata as $cat_val) {
                            $cat_ids = $obj->EncryptClientId($cat_val->cat_id);
                            $chk_active = (($cat_ids == $res) ? 'active' : '');
                            $category_name = $cat_val->category_name;

                            //$child_cat_menu = API_PATH . 'child-cat-menu/' . $cat_val->cat_id . '';
                            //$jqdata = $obj->getCurl($child_cat_menu);
                            //$count_child_category = count($jqdata->child_categories);
                            $jqdata = $modelObj->child_category_menu($cat_val->cat_id);
                            $count_child_category = count($jqdata);
                            $product_page = (($count_child_category == 0) ? 'category-products' : 'categories');

                            //$count_child_category = API_PATH . 'child-category/' . $cat_val->cat_id . '';
                            //$get_curl = $obj->getCurl($count_child_category);
                            //$count_cat = count($get_curl->child_categories);
                            $childCat = $modelObj->childCategoryByID($cat_val->cat_id);
                            $count_cat = count($childCat);
                            $product_pages = (($count_cat == 0) ? 'category-products' : 'categories');
                            ?>
                            <li class="<?php echo $chk_active; ?>"><a
                                        href="<?php echo $product_pages; ?>?category_id=<?php echo $cat_ids; ?>"><?php echo $category_name; ?></a>
                                <?php if (!empty($jqdata)) { ?>
                                    <span class="arrowso"></span>
                                    <ul class="dropdown-menu">
                                        <?php
                                        foreach ($jqdata as $childval) {
                                            $child_cat_id = $obj->EncryptClientId($childval->cat_id);
                                            $child_category_name = htmlspecialchars($childval->category_name);
                                            ?>
                                            <li>
                                                <a href="cat-product?cat_id=<?php echo $child_cat_id; ?>"><?php echo $child_category_name; ?></a>
                                            </li>
                                        <?php } ?>
                                    </ul>
                                <?php } ?>
                            </li>
                        <?php } ?>
                        <li <?php echo ($name == "about-us") ? "class='active'" : ""; ?>><a href="about-us"><b>About&nbsp;Us</b></a>
                        </li>
                        <li <?php echo ($name == "gallery") ? "class='active'" : ""; ?>><a href="gallery"><b>Gallery</b></a>
                        </li>
                        <li <?php echo ($name == "contact-us") ? "class='active'" : ""; ?>><a href="contact-us"><b>Contact&nbsp;Us</b></a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
    </div>
</header>
<div class="clearfix"></div>
