<div class="clearfix"></div>
<footer>
	<div class="container-fluid">
    	<div class="row">
        	<div class="col-lg-6 col-md-6 col-sm-6" style="border-right: 1px solid #4B4B4B;">
            	<div class="facebook">
                	<h3>Connect with us</h3>
                    <?php

// Fetch the content from the remote URL
$content = file_get_contents('https://fleurdelisflorist.co.uk/florist-admin/api-social-media.php?shop_id=3');

// Output the fetched content
echo $content;
?>
                </div>
                <div class="poweredBy">
                	<h3>Powered by Worldpay</h3>
                    <img src="images/paypal.png" alt="pay pal"/>
                </div>
                <div class="footerAdds">
                    <ul>
                    	<li><img src="images/ft1.jpg" alt="" /></li>
                        <li><img src="images/bb.png" alt="" /></li>
                        <li><img src="images/ft2.jpg" alt="" /></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-3" style="border-right: 1px solid #4B4B4B;">
            	<div class="footerNav">
                    <h3>Our Company </h3>
                    <ul>
                        <li><a href="https://fleurdelisflorist.co.uk/">Home</a></li>
                        <li><a href="about-us">About Us</a></li>
                        <li><a href="contact-us">Contact Us</a></li>
                    </ul> 
                </div>               
            </div>
            <div class="col-lg-3  col-md-3 col-sm-3">
            	<div class="footerNav">
                    <h3>Information</h3>
                    <ul>
                        <li><a href="faq">FAQs</a></li>
                        <li><a href="term-condition">Terms & Conditions</a></li>
                        <li><a href="privacy">Privacy</a></li>
                        <li><a href="site-map">Sitemap</a></li>
                    </ul> 
                </div>
            </div>
        </div>
    </div>
    <div class="f-footer">
    	<p>Nicola Florist, 33 Church Street, Basingstoke, Hampshire, RG21 7QQ &copy; copyright Nicola Florist.</p>
		<p>Ecommerce Solution Powered By : <a href="https://webtech.buiz.uk/" target="_blank" style="color:#FFEB3B">WebTech</a></p>
    </div>
</footer>
</body>
</html>
