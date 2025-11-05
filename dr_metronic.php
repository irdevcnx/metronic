<?php include 'header.php';?>
<link rel="stylesheet" href="//maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css" type="text/css">
<style>

----------------------------------------------------------------------------------------------------*/
#main_wrapper {
	max-width: 1200px;
	margin-bottom: 1.5rem;
}
#main_wrapper #main_content_wrapper {
	margin-bottom: 1rem;
}
#main_wrapper #main_content_wrapper > h1 {
	border-bottom: 1px solid #EFEFEF;
    margin: 0 0 0.6rem;
    padding-bottom: 0.4rem;
    text-transform: uppercase;
    font-size: 1.3rem;
}

/* Banner FRAMES
----------------------------------------------------------------------------------------------------*/
#banner_wrapper {
	position: relative;
	width: 100%;
}
#banner_wrapper .banner_image {
	width: 100%;
}
#banner_wrapper .promo_orange {
	position: relative;
	bottom: 2rem;
	width: 55%;
}
#banner_wrapper .promo {
	position: absolute;
	bottom: 11rem;
	left: 4rem;
}
#banner_wrapper .banner_content_image {
	position: absolute;
	bottom: 2rem;
	width: 100%;
}
#banner_wrapper .buy_free {
	text-align: right;
	bottom: 25rem; /*11rem;*/
}
#banner_wrapper .buy_free h4 {
	color: #333333;
	font-weight: normal;
	text-decoration: line-through;
	text-shadow: 2px 2px 8px #ffffff;
	font-size: 3rem;
    line-height: 0.5;

}
#banner_wrapper .buy_free h3 {
	color: #333333;
	font-weight: bold;
	font-size: 4rem;
}
#banner_wrapper .buy_free h1 {
	color: #413818;
	font-weight: bold;
	text-shadow: 2px 2px 8px #ffffff;
	font-size: 5rem;
}
#banner_wrapper .buy_free p {
	color: #333333;
	font-weight: bold;
	text-shadow: 2px 2px 8px #ffffff;
	text-align: right;
	font-size: 1.3rem;
	line-height: 0.5;
}
#banner_wrapper .buy_free .free_delivery {
	color: #333333;
	font-weight: 300;
	text-shadow: 2px 2px 8px #ffffff;
	text-align: right;
	font-size: 1.3rem;
	line-height: 0.5;
}
#banner_wrapper .banner_content {
	position: absolute;
	background-color: rgba(0,0,0,0.8);
	padding: 20px 10px;
	bottom: 0;
	width: 100%;
}
#banner_wrapper .banner_content h1 {
	color: #c5b36a;
	font-weight: bold;
	text-align: center;
	line-height: 0.8;
}
#banner_wrapper .banner_content span {
	color: #fff;
	font-size: 1.5rem;
	text-align: right;
	margin-right: -22rem;
	font-weight: normal;
}
@media only screen and (max-width: 64em) {
	#banner_wrapper .banner_content_image {
		bottom: 2rem !important;
	}
	#banner_wrapper .promo {
		bottom: 4rem !important;
	}
	#banner_wrapper .promo_orange {
		bottom: 2rem !important;
	}
	#banner_wrapper .buy_free {
		bottom: 4rem;
	}
	#banner_wrapper .banner_image {
		/*height: 550px;*/
	}
	#banner_wrapper .banner_content span {
		margin-right: 0 !important;
		font-size: 1rem !important;
	}
	#banner_wrapper .banner_content h1 {
		font-size: 1rem !important;
		line-height: 1 !important;
	}
	#banner_wrapper .buy_free h4 {
		font-size: 2rem !important;
	}
	#banner_wrapper .buy_free h3 {
		font-size: 3rem !important;
	}
	#banner_wrapper .buy_free h1 {
		font-size: 3rem !important;
	}
	#banner_wrapper .buy_free p {
		font-size: 1rem !important;
	}
	#banner_wrapper .buy_free .free_delivery {
		font-size: 1rem !important;
	}
}
@media only screen and (max-width: 40em) {
	#banner_wrapper .banner_content {
		padding: 10px !important;
	}
	#banner_wrapper .banner_content_image {
		bottom: 2rem !important;
	}
	#banner_wrapper .promo {
		bottom: 2rem !important;
	}
	#banner_wrapper .promo_orange {
		bottom: 1rem !important;
	}
	#banner_wrapper .buy_free {
		bottom: 2rem !important;
		padding-left: 0 !important;
	}
	#banner_wrapper .banner_image {
		/*height: 340px !important;*/
	}
	#banner_wrapper .buy_free h4 {
		font-size: 0.8rem !important;
	}
	#banner_wrapper .buy_free h3 {
		font-size: 1.3rem !important;
	}
	#banner_wrapper .buy_free h1 {
		font-size: 1.3rem !important;
	}
	#banner_wrapper .buy_free p {
		font-size: 0.55rem !important;
		line-height: 1 !important;
		margin-bottom: 0.1rem !important;
	}
	#banner_wrapper .buy_free .free_delivery {
		font-size: 0.55rem !important;
		line-height: 1 !important;
	}
}

/* Letter FRAMES
----------------------------------------------------------------------------------------------------*/
#letter_wrapper {
	margin-top: 2rem;
}
#letter_wrapper img {
	float: left;
}
#letter_wrapper .letter_content {
	margin-left: 10px;
}
#letter_wrapper .letter_content h3 {
	font-weight: bold;
	font-size: 1rem;
}
#letter_wrapper .read_letter h1 {
	border-left: 1px solid #ddd;
	font-size: 1.5rem;
}
#letter_wrapper .read_letter a {
	color: #c5b36a;
	padding-left: 20px;
}
#letter_wrapper .fa-angle-right {
	color: #c5b36a;
}
#letter_wrapper hr {
	color: #ddd;
}
.reveal-modal > :first-child {
	margin-top: 1rem !important;
}
@media only screen and (max-width: 40em) {
	#letter_wrapper .read_letter h1 {
		border-left: none !important;
	}
	#letter_wrapper .letter_image {
		float: initial !important;
		margin-bottom: 1.5rem;
	}
	#letter_wrapper .letter_content {
		margin-left: 0 !important;
	}
	#letter_wrapper .read_letter a {
		padding-left: 0 !important;
	}
}

/* List FRAMES
----------------------------------------------------------------------------------------------------*/
#list_wrapper {

}
#list_wrapper h1 {
	color: #ad9f69;
	font-size: 1.5rem;
	font-weight: bold;
	margin-bottom: 0.5rem;
}
#list_wrapper .list_content {
	margin-bottom: 1rem;
}
#list_wrapper .fa-check {
	color: #c5b36a;
}

#list_wrapper .left {
	width: 5%;
	float: left;
}
#list_wrapper .right {
	width: 95%;
	float: right;
}
#list_wrapper a {
	color: #c5b36a;
	font-weight: bold;
	text-decoration: underline;
}
#list_wrapper .fa-angle-right {
	font-weight: bold;
	text-decoration: underline;
}
@media only screen and (max-width: 40em) {
	#list_wrapper .product_brochure h1 {
		margin-top: 1rem;
	}
	#list_wrapper .left {
		width: 10% !important;
	}
	#list_wrapper .right {
		width: 90% !important;
	}
}

.promo img{max-width:330px}
@media (max-width: 920px) {
	.promo img{max-width:200px;}
}
#banner_wrapper {
    margin-top: 30px;
}

@media (min-width: 576px){
.modal-dialog {
    max-width: 800px;
    margin: 1.75rem auto;
}

}
</style>


<div id="banner_wrapper">
		<img class="banner_image" src="images/subs/67211952_ml1.jpg" width="100%">
		<div class="container  banner_content_image">
			<div class="row" style="max-width:900px;margin:auto;">
				<div class="col-md-5 text-center">
					<div class="promo">
						<img src="images/subs/image_product.png" width="100%">
					</div>
				</div>
				<div class="col-md-7 columns buy_free">
					<h3>RM3,999</h3>
					<p class="free_delivery">(FREE Delivery Within West Malaysia)</p>
				</div>
			</div>
		</div>
		<!--<div class="banner_content">
			<h1>FIRST COME FIRST SERVE<br><span>While stocks last!</span></h1>

		</div>-->
</div>

<div class="container">
<div class="row mb-5" id="main_wrapper">
    <main class="col-sm-12 col-md-12 col-lg-12 ">
        <div id="main_content_wrapper container-fluid">
		    
			<div id="letter_wrapper" class="container">
				<div class="row">
					<div class="col-md-1"><img class="letter_image" src="images/icon/icon_letter.png"></div>
					<div class="col-md-8">
						<div class="letter_content">
							<h3>Metronic Global BHD gives Token of Appreciation for Shareholders and special promotion</h3>
							<p>IHI-168 METRONIC INTELLIGENT HEALTHCARE INSTRUMENT BUY 1 FREE 1</p>
						</div>
					</div>
					<div class="col-md-3 read_letter"><h1><a href="#" data-toggle="modal" data-target="#myModal">Read Letter <i class="fa fa-angle-right" aria-hidden="true"></i></a></h1><br/><br/></div>
					
					<div class="modal fade" id="myModal" role="dialog">
				    <div class="modal-dialog">
				    
				      <!-- Modal content-->
				      <div class="modal-content">
				        <div class="modal-header">
				          <button type="button" class="close" data-dismiss="modal">&times;</button>
				        </div>
				        <div class="modal-body">
				         	<p>June 7, 2017 - Metronic Global Bhd. (MGB:0043) announced today that it was offering to its shareholders buy one (1) free one (1) of <strong>IHI-168 METRONIC INTELLIGENT HEALTHCARE INSTRUMENT</strong>. In addition, all those shareholders will receive a special discount of RM2000 from its original retail price of RM3999.00.</p>
							<p>"It is important for Metronic Global Bhd to acknowledge the shareholders who have supported us throughout the years. This token of appreciation is so that they may see the incredible asset they own in their shareholding and as our way of saying thank you. We are on our way to recovery and look forward to performing very soon," Vincent Set, CEO of Metronic Global Bhd reported.</p>
							<p>The IHI-168 Metronic Intelligent Healthcare Instrument is a breakthrough in healthcare technology. The technology uses electrical pulse that complements the traditional Chinese medical theory of acupuncture therapy, where safe current is passed through a computer controlled simulator that directly affect the human nerves located at the base of the feet. There are 50 electromagnetic pulse that useful to the body to be transmitted to the whole body. More information about IHI-168 can be found on http://drmetronic.metronic-group.com</p>
							<p>Shareholders are invited to use Promo code: MGB6171999 to claim their special offer.</p>
							<p>About Metronic Global Bhd. Metronic Global Bhd We've been established of more than 29 years of vast experiences in Integrated Building Management System (IBMS), Building Automation System (BAS) and Card Access Management System (CAMS) with over more than 1 billion of contract value.</p>
							<p>Our expertise have expanded beyond to includes Electrical Services (HT &amp; LV), Structure Cabling System, Extra Low Voltage (ELV) Services; Closed Circuit Television (CCTV), Public Address (PA), Satellite Master Antenna Television (SMATV), Fireman Intercom, Perimeter Intrusion Detection System (PIDS), Parking Management &amp; Parking Guidance System, ICT, Intercom (Voice &amp; Video), PABX &amp; IP-PABX, Master Clock, Fire Protection System, Addressable Fire Alarm System and Fire Water Tank.</p>
							<p>We focus on introducing the best technology to the market and are committed to continuous improvement in quality, service and productivity. Thus, we have our wings spread to Asia region, India and Middle East.</p>
							<p>More information about Intelligent Living can be found on the Company's website located at http://www.metronic-group.com</p>
				        </div>
				      
				    </div>
				  </div>
				</div>
			</div>
			<hr>
			<div class="container" id="list_wrapper">
				<div class="row">
					<div class="col-sm-12 col-md-6 col-lg-6 columns">
						<h1>Order Process</h1>
						<div class="row">
							<div class="col-sm-12 col-md-12 col-lg-12 columns list_content"><div class="left"><i class="fa fa-check" aria-hidden="true"></i></div><div class="right">Bank-in the number of unit amount RM.....<br>
								into <strong>Metronic Engineering Sdn Bhd,<br>
								Maybank Account 5123 61202132</strong></div>
							</div>
							<div class="col-sm-12 col-md-12 col-lg-12 columns list_content"><div class="left"><i class="fa fa-check" aria-hidden="true"></i></div><div class="right">Scan the bank-in slip and WhatApp to <strong>012-3993 418</strong></div></div>
							<div class="col-sm-12 col-md-12 col-lg-12 columns list_content"><div class="left"><i class="fa fa-check" aria-hidden="true"></i></div><div class="right">Send your delivery address to <strong>012-3993 418</strong></div></div>
							<div class="col-sm-12 col-md-12 col-lg-12 columns list_content"><div class="left"><i class="fa fa-check" aria-hidden="true"></i></div><div class="right">Within 14 days you should be getting your product.<br>
								If you have not received it within this time,<br>
								please call Customer Care line <strong>03-78472111 ext 107.</strong></div>
							</div>
						</div>
					</div>
					<div class="col-sm-12 col-md-6 col-lg-6 columns product_brochure">
						<h1>Product Brochure</h1>
						<div class="row show-for-medium-up">
							<div class="col-sm-12 col-md-12 col-lg-12 columns list_content"><div class="left"><i class="fa fa-check" aria-hidden="true"></i></div><div class="right">English (<a href="docs/en_brochure.pdf" target="_blank">click to view <i class="fa fa-angle-right" aria-hidden="true"></i></a>)</div></div>
							<div class="col-sm-12 col-md-12 col-lg-12 columns list_content"><div class="left"><i class="fa fa-check" aria-hidden="true"></i></div><div class="right">Bahasa Malaysia (<a href="docs/bm_brochure.pdf" target="_blank">click to view <i class="fa fa-angle-right" aria-hidden="true"></i></a>)</div></div>
							<div class="col-sm-12 col-md-12 col-lg-12 columns list_content"><div class="left"><i class="fa fa-check" aria-hidden="true"></i></div><div class="right">中文 (<a href="docs/cn_brochure.pdf" target="_blank">click to view <i class="fa fa-angle-right" aria-hidden="true"></i></a>)</div></div>
						</div>
					</div>
				</div>
			</div>
		    <!-- Main Content END -->
        </div>
    </main>
</div>


</div>


<?php include 'footer.php';?>