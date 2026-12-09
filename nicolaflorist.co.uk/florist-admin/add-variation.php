<?php
include_once('header.php');

$obj = new ConnectDb();
$cFunc = new CustomFunctions();

$db_rows = $obj->fetchAll('op2mro9899_add_domain');
$all_variations = $obj->get_allVariations();

if(isset($_POST['variation'])){

	$variation = $cFunc->xss_clean($_POST['variation']);
	
	$check = $obj->check_exist_value('op2mro9899_variations','variation', $variation);
	
    if ($check > 0) {
        $_SESSION['error'] = "Variation name already exists with this variation name!";
    } else {
        $v_array = array('variation' => $variation, 'status' => 1);
    	$cat_stmt = $obj->insert_records('op2mro9899_variations', $v_array);
    	header("location:all-variations.php");
    }
}
?>
<style>
.collectionOfFOrmGroup .form-group {
    background: #f4f4f4 none repeat scroll 0 0;
    border-bottom: 2px solid #e8e8e8;
    float: left;
    margin: 0 5px;
    padding: 10px 20px;
    width: 49.3%;
}
.collectionOfFOrmGroup {
    float: left;
    margin-bottom: 20px;
    width: 100%;
}
</style>

<script>
$(document).ready(function(){
	
	$("#vfrm").on('submit', function(e){
		
		var errFlag = false;
		
		$(".required").each(function(){
			if($(this).val() == ''){ 
				$(this).css('border-color', 'red');
				errFlag = true;
			}else{
			}
		});
		
		var chk_length = $(".check-tiggle:checked").length;
		if(chk_length < 1){
			$(".error").show();
		}
		if(chk_length >0){
			$(".error").hide();
		}
		
		$(".required").on('keypress change',function(){
			if($(this).val() ==''){
				$(this).css('border-color', 'red');
			}

			if($(this).val()!=''){
				$(this).css('border-color', '');
			}
		});
		
		if(errFlag){
			e.preventDefault();
		}
	});
	
	
	/*$(".chk_availability").on('change', function(){
		var chk_val = $(".chk_availability").val();
		if(chk_val){
			$.ajax({
				url:'action/category.php',
				type:'POST',
				data:{
					action:'chkCatName',
					cat_name:chk_val
				},
				cache:false,
				beforeSend:function(){
				},
				complete:function(){
				},
				success:function(responce){
					var data = $.parseJSON(responce);
					var msg = data.msg;
					if(msg == 'Category already exist.'){
						$(".avalibility").html(msg);
						$("#btn").prop('disabled', true);
					}
					
					if(msg == 'Category Added'){
						$(".avalibility").html('');
						$("#btn").prop('disabled', false);
					}
				}
			});
		}
		
	});*/
	
});
</script>

<div class="row">
    <div class="box col-md-12">
        <div class="box-inner">
            <div class="box-header well" data-original-title="">
                <h2><i class="glyphicon glyphicon-edit"></i> Variation Elements</h2>
            </div>
            <div class="box-content">
                <form name="vfrm" id="vfrm" action="" method="post" role="form" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="exampleInputEmail1">Variation Name</label>
                        <input class="form-control chk_availability required" id="variation" name="variation" placeholder="Add Variation Name" type="text">
                        <div class="avalibility" style="color:red;"></div>
                    </div>
                    
                    <!--<div class="form-group">-->
                    <!--    <label for="exampleInputEmail1">Variation Description</label>-->
                    <!--   <textarea class="form-control validate" id="cat_desc" name="cat_desc"></textarea>-->
                    <!--    <div class="avalibility" style="color:red;"></div>-->
                    <!--</div>-->
                    
                    
                    <button type="submit" class="btn btn-default btn-submit" id="btn">Submit</button>
                </form>
                <?php if (!empty($_SESSION['error'])): ?>
                    <div style="color: red;"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
                <?php endif; ?>

            </div>
        </div>
    </div>
    <!--/span-->

</div>

<script src="ckeditor/ckeditor.js"></script>
<script> 
	CKEDITOR.replace( 'cat_desc' );
</script>

<?php include_once('footer.php'); ?>
