<?php include 'header.php';

$university = array(

		array("img"=>"images/certs/CIDB.png","title"=>"CIDB Malaysia"),
		array("img"=>"images/certs/GBI.png","title"=>"Green Building Index"),
		array("img"=>"images/certs/kementerian-kewangan.png","title"=>"Kementerian Kewangan Malaysia"),
		array("img"=>"images/certs/LR.png","title"=>"Lloyd&rsquo;s Register"),
		array("img"=>"images/certs/suruhanjaya-tenaga.png","title"=>"Suruhanjaya Tenaga"),
		array("img"=>"images/certs/TM.png","title"=>"Telekom Malaysia"),
		array("img"=>"images/certs/TNB.png","title"=>"Tenaga Nasional Berhad"),
);

?>
<link rel="stylesheet" href="//maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css" type="text/css">

 <!-- ======= Hero Section ======= -->
  <section id="corp" class="d-flex align-items-center">
    <div class="container" data-aos="zoom-out" data-aos-delay="100">
      <div class="row">
      		<div class="col-md-12 text-center">
      			<h1>CERTIFICATES</h1>
      		</div>
      </div>
    </div>
  </section><!-- End Hero -->

  <main id="main">

    <!-- ======= Featured Services Section ======= -->
    
     <section class="testimonials">
				<div class="container">
					<div class="section-title text-left">
			        </div>
			      <div class="row">
			      <?php foreach($university as $key => $value){?> 
			        <div id="customers-testimonials" class="col-sm-4 mb-4">
			            <!--TESTIMONIAL 1 -->
			            <div class="item">
			              <div class="shadow-effect">
			                <img class="img-responsive" src="<?=$value['img'];?>" alt="">
			                <div class="item-details text-center">
								<h5><?=$value['title'];?></h5>
							</div>
			              </div>
			            </div>
			            <!--END OF TESTIMONIAL 1 -->
			          </div>
			          <?php }?>
			        </div>
			      </div>
			      </div>
			    </section>
    
    
    


<?php include 'footer.php';?>


<script>

jQuery(document).ready(function($) {
	"use strict";
	$('#customers-testimonials8').owlCarousel( {
		loop: true,
		center: true,
		items: 3,
		margin: 30,
		autoplay: true,
		dots:true,
    nav:true,
		autoplayTimeout: 8500,
		smartSpeed: 450,
  	navText: ['<i class="fa fa-angle-left"></i>','<i class="fa fa-angle-right"></i>'],
		responsive: {
			0: {
				items: 1
			},
			768: {
				items: 2
			},
			1170: {
				items: 3
			}
		}
	});
	});

</script>