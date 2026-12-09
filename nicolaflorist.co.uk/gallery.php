<?php
include_once 'header.php';

//$url = API_PATH.'gallery-image/'.SITE_ID;
//$cat_img = $obj->getCurl($url);
//$cat_images = $cat_img->cat_images;
$cat_images = $modelObj->getGalleryCategory(SITE_ID);
?>
<section class="galleryPage">
    <div class="container">
        <div class="row marginTop20">
            <div class="col-sm-12 text-center"><h2>Gallery</h2></div>
        </div>
        <div class="row marginTop20 text-center tt">
            <?php
            foreach ($cat_images as $value) {
                $id = $obj->EncryptClientId($value->id);
                $category_name = $value->category_name;
                $medium_path = $value->medium_path;
                $category_name = $value->category_name;

                echo '<div class="col-sm-4">
					<div class="gallery">        	               	
					<a href="gallery-subcategory?gallery_id=' . $id . '&cat_name=' . $category_name . '"><img src="' . IMG_PATH . $medium_path . '" alt="" /></a>
					<div class="cat-name">' . $category_name . '</div>
					</div>
					</div>';
            }
            ?>
        </div>
    </div>
</section>

<?php include_once 'footer.php'; ?>
