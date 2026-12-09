<?php
include_once 'header.php';

$obj = new ConnectDb();
$cFunc = new CustomFunctions();

// $cat_list = $obj->get_allVariations();
$all_variations = $obj->get_allVariations();
$v_view = $all_variations;
?>

<script>
$(document).ready(function(){
	
	$(".delete-variation").on('click', function(){
		var did = $(this).data('vid');
		
		var checkstr =  confirm('are you sure you want to remove this?');
		if(checkstr == true){
			if(did!=''){
				$.ajax({
					url:'action/variation.php',
					type:'post',
					data:{action:'delete_variation', delid:did},
					cache:false,
					beforeSend:function(){
					},
					complete:function(){
					},
					success:function(responce_value){
						var parsejsonData = jQuery.parseJSON(responce_value);
						if(parsejsonData.status){
							window.location.href='';
						}else{
							alert('Something went wrong');
						}
					}
				})
				
			}
		}
	});
	
	
});
</script>

<div class="row">
        <div class="box col-md-12">
            <div class="box-inner">
                <div class="box-header well" data-original-title="">
                    <h2><i class="glyphicon glyphicon-asterisk"></i> All Variations</h2>
                </div>
                <div class="box-content">
                    <table class="table table-striped table-bordered responsive">
                        <thead>
                            <tr>
                                <th>Variation Name</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody class="slots">

						<?php 
						  foreach($v_view as $post_val){
							   $v_id = $post_val['vid'];
							   $v_name = $post_val['variation'];
							   $v_status = $post_val['status'];
						?>
								<tr>
									<td><?php echo $v_name; ?></td>
									<td class="center">
										<a href="edit-variation.php?v_id=<?php echo $cFunc->EncryptClientId($v_id);?>"><span class="label-warning label label-default">Edit</span></a>
										<a class="delete-variation" href="javascript:void(0);" data-vid="<?php echo $cFunc->EncryptClientId($v_id);?>">
											<span class="label-default label label-danger">Delete</span>
										</a>
									</td>
								</tr>
							<?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!--/span-->
    </div>

<?php include_once 'footer.php'; ?>
