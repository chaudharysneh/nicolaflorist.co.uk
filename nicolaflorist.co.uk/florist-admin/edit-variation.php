<?php
require_once('header.php');

$obj = new ConnectDb();
$cFunc = new CustomFunctions();

$all_domain = $obj->fetchAll('op2mro9899_add_domain');
// echo $_REQUEST['v_id'];
$id = $cFunc->DecryptClientId($_REQUEST['v_id']);

$res = $obj->get_row_by_id('op2mro9899_variations', 'vid', intval($id));

if(isset($_POST['variation'])){
	
	$v_name = $cFunc->xss_clean($_POST['variation']);
	$check = $obj->check_v_exist_value('op2mro9899_variations','variation', $v_name, $id);
	
    if ($check > 0) {
        $_SESSION['error'] = "Variation name already exists with this variation name!";
    } else {
        
    // 	$domainId = $cFunc->xss_clean($_POST['domain_id']);
    	
    // 	$data = array('variation' => $v_name, 'domain_id' => $domainId);
    	$data = array('variation' => $v_name);
    	$q = $obj->update_row('op2mro9899_variations', $data,"WHERE vid = '$id'");
    	if($q == true){
    		 header("Location: all-variations.php");
    		 exit;
    	}
    }
}



foreach($res as $val){
// 	print_r($val);
}

$v_name = $val['variation'];
// $domain_id = $val['domain_id'];
// $v_status = $val['status'];
?>


<div class="row">
    <div class="box col-md-12">
        <div class="box-inner">
            <div class="box-header well" data-original-title="">
                <h2><i class="glyphicon glyphicon-edit"></i>Edit Variation</h2>
            </div>
            
            <div class="box-content">
				<div class="alert alert-info" style="display:none;">Domain added successfully</div>
				    

					<form name="user-frm" id="user-frm" action="" role="form" method="post">
						<div class="form-group">
							<label for="variation">Variation Name</label>
							<input class="form-control validate" id="variation" name="variation" value="<?php echo $v_name; ?>"  placeholder="Enter Variation Name" type="text">
							<ul class="err" style="display:none;"><li>Please enter variation name.</li></ul>
						</div>
						
						<!--<div class="form-group">-->
						<!--	<select name="domain_id" id="domain_id" class="form-control">-->
						<!--		<option value="">Select Shop Name</option>-->
								<?php 
								// 	foreach($all_domain as $site_name){
								// 		$domain_name = $site_name['domain_name'];
								// 		$site_id = $site_name['site_id'];
								// 		$selected = ($domain_id == $site_id) ? 'selected' : '';
								// 		echo '<option '.$selected.' value="'.$site_id.'">'.$domain_name.'</option>';
								// 	}
								?>
						<!--	</select>-->
						<!--</div>-->
						
						<button type="submit" class="btn btn-default" >Submit</button>
						<ul class="ajax-loaders" style="display:none;"><li><img src="img/ajax-loaders/ajax-loader-1.gif" title="img/ajax-loaders/ajax-loader-1.gif"></li></ul>
					</form>
					<?php if (!empty($_SESSION['error'])): ?>
                        <div style="color: red;"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
                    <?php endif; ?>
            </div>
        </div>
    </div>
    <!--/span-->
</div>


<?php require_once('footer.php'); ?>
