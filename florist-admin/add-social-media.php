<?php
include_once 'header.php';

$obj = new ConnectDb();
$customObj = new CustomFunctions();

$record = $obj->fetchSocialMedia($_SESSION['shop_id']);
if(isset($_POST['user_title'])){
    $user_title = $customObj->xss_clean($_POST['user_title']);
    $user_content = addslashes($_POST['user_content']);
    $user_content = str_replace("\"","'",  $user_content);
    $created_ip = $customObj->get_client_ip();
    $date = date("Y-m-d H:i:s");
    $obj->deleteRow('op2mro9899_social_media', 'id', $record->id);
    $args = array('user_title' => $user_title, 'user_content' => $user_content, 'site_id' => $_SESSION['shop_id'] );
    $ins_stmt =  $obj->insert_records('op2mro9899_social_media', $args);
    header("location:add-social-media.php");
}

?>


<div class="row">
    <div class="box col-md-12">
        <div class="box-inner">
            <div class="box-header well" data-original-title="">
                <h2><i class="glyphicon glyphicon-edit"></i> Add Social Media</h2>
            </div>
            <div class="box-content">
                <form name="pfrm" id="pfrm" action="" method="post" role="form">
                    <div class="form-group">
                        <label for="text">Title</label>
                        <input class="form-control validate" id="user_title" name="user_title"
                               value="<?php echo $record->user_title ?? '' ?>" placeholder="Enter Title" type="text">
                        <ul class="error" style="display:none;"><li>Please enter name</li></ul>
                    </div>
                    <div class="form-group">
                        <label for="pageContent">Content</label>
                        <textarea class="form-control" name="user_content"><?php echo $record->user_content ?? ''?></textarea>
                    </div>

                    <button type="submit" name="submit" class="btn btn-default">Submit</button>
                </form>

                <?php echo $record->user_content ?? ''?>

            </div>
        </div>
    </div>
    <!--/span-->

</div>
<!-- content ends -->
</div><!--/#content.col-md-0-->
</div><!--/fluid-row-->
<hr>


<?php include_once 'footer.php'; ?>
