<?php include 'ini.inc.php';?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Metronic Global Berhad</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
   <link href="images/icon/fav.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Roboto:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/icofont/icofont.min.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/owl.carousel/assets/owl.carousel.min.css" rel="stylesheet">
  <link href="assets/vendor/venobox/venobox.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="css/custom.css" rel="stylesheet">
  <link href="css/form.css" rel="stylesheet">
  
  <!--   font -->
  <link href="fonts/stylesheet.css" rel="stylesheet">
	<?php include 'google_analytic.php';?>
</head>
<style>


@media (max-width: 1199px){
.menumetro {display:none!important;}
.mobile-nav-toggle, .mobile-nav{display:block!important}
#header {background: white;}
}

.mobile-nav {
    position: fixed;
    top: 55px;
    right: 15px;
    bottom: 15px;
    left: 15px;
    z-index: 9999;
    overflow-y: auto;
    background: white;
    transition: ease-in-out 0.2s;
    opacity: 0;
    visibility: hidden;
    border-radius: 0px;
    padding: 0;
}
.mobile-nav li{border: 5px solid transparent;}

.drop-down span{color:white;cursor:pointer;}

.nav-menu span {
    display: block;
    position: relative;
    transition: 0.3s;
    font-size: 15px;
    font-weight: 600;
    padding: 0 3px;
    font-family: 'ubuntumedium';
}
.drop-down .drop-down span{
	padding: 10px 20px;
    font-size: 14px;
    font-weight: 500;
    text-transform: none;
	color:#062b5b;
	cursor:pointer;
}
@media only screen and (min-width:1200px){
.nav-menu span {
color: #FFF;
}
.drop-down span{color:white;}
.mobile-nav a{
	background: white;
    border-bottom: 2px solid #E1A82C;
    color:#115280;
}
}
.pointerd{cursor:pointer;}
</style>
<body>

  <!-- ======= Header ======= -->
  <header id="header" class="fixed-top">
    <div class="container-fluid menuheader d-flex align-items-center justify-content-center">

<!--       <h1 class="logo mr-auto"><a href="index.html">BizLand<span>.</span></a></h1> -->
      <!-- Uncomment below if you prefer to use an image logo -->
      <div class="menuheader1 d-flex align-items-center">
      	<a href="<?=$co_link?>index.php" class="logo mr-auto" target="_parent"><img src="images/logo/logo.png" alt=""></a>
	  </div>
	  <div class="menuheader2 d-flex align-items-center ">
      <nav class="nav-menu   d-none d-lg-block menumetro">
        <ul>
          <li><a href="<?=$co_link?>index.php" target="_parent">Home</a></li>
          <li class="drop-down"><a class="pointerd" disabled="disabled">About Us</a>
            <ul>
              <li><a href="<?=$co_link?>history.php" target="_parent">History</a></li>
              <li><a href="<?=$co_link?>principal_business.php" target="_parent">Principal Business Activities, Products &amp; Services</a></li>
              <li><a href="<?=$co_link?>license_certificate.php" target="_parent">License &amp; Certificates</a></li>
              <li><a href="<?=$co_link?>office.php" target="_parent">Our Offices</a></li>
              <li><a href="<?=$co_link?>cust_survey.php" target="_parent">Customer Survey Form</a></li>
            </ul>
          </li>
          <li class="drop-down"><a class="pointerd" disabled="disabled">Corporate Information</a>
            <ul>
              <li><a href="<?=$co_link?>vision-mission.php" target="_parent">Vision &amp; Mission</a></li>
              <li><a href="<?=$co_link?>bod.php" target="_parent">Board of Directors</a></li>
              <li><a href="<?=$co_link?>register_address.php" target="_parent">Registered Office</a></li>
            <!--  <li><a href="<?=$co_link?>chairman-statement.php" target="_parent">Chief Executive Officer&rsquo;s statement</a></li>-->
              <li><a href="<?=$co_link?>corporate-structure.php" target="_parent">Corporate Structure</a></li>
              <!-- <li><a href="<?=$co_link?>management-discussion-analysis.php" target="_parent">Management Discussion &amp; Analysis</a></li>-->
            </ul>
          </li>
          <li><a href="<?=$co_link?>major_project.php" target="_parent">Major Projects</a></li>
          <li><a href="<?=$co_link?>subsidiaries.php" target="_parent">Subsidiaries</a></li>
          <!-- <li class="drop-down"><a class="pointerd" disabled="disabled">Subsidiaries</a>
            <ul>
              <li><a href="<?=$co_link?>dr_metronic.php" target="_parent">Dr Metronic</a></li>
              <li class="drop-down"><a class="pointerd" disabled="disabled">Metronic HIH</a>
                <ul>
                  <li><a href="<?=$co_link?>metronichih.php" target="_parent">Overview</a></li>
                  <li><a href="<?=$co_link?>consultants.php" target="_parent">Project Consultants</a></li>
                  <li><a href="<?=$co_link?>2017-signing-ceremony.php" target="_parent">Events</a></li>
                  <li><a href="<?=$co_link?>metronews.php" target="_parent">News Corner</a></li>
                </ul>
              </li>
              <li class="drop-down"><a class="pointerd" disabled="disabled">MGL Development</a>
                <ul>
                  <li><a href="<?=$co_link?>MGL_Development/index.php"  target="_parent">Overview</a></li>
                  <li><a href="<?=$co_link?>MGL_Development/about.php"  target="_parent">About Us</a></li>
                  <li><a href="<?=$co_link?>MGL_Development/project.php"  target="_parent">Project</a></li>
                  <li><a href="<?=$co_link?>MGL_Development/contact.php"  target="_parent">Contact Us</a></li>
                </ul>
              </li>
            </ul>
          </li> -->
          <li class="drop-down"><a class="pointerd" disabled="disabled">Investor Relations</a>
            <ul>
              <li><a href="<?=$co_link?>investor/ir-home.php" target="_parent">IR home</a></li>
              <li><a href="<?=$co_link?>investor/csr.php" target="_parent">Corporate Social Responsibiilty</a></li>
              <li><a href="<?=$co_link?>investor/announcement.php" target="_parent">Bursa Announcements</a></li>
              <li><a href="<?=$co_link?>investor/stock-information.php" target="_parent">Stock Information</a></li>
              <li><a href="<?=$co_link?>investor/corporate-governance.php" target="_parent">Corporate Governance</a></li>
              <li class="drop-down"><a class="pointerd" disabled="disabled">Investor Centre &amp; Report </a>
                <ul>
                  <li><a href="<?=$co_link?>investor/annual-report.php" target="_parent">Annual Reports</a></li>
                  <li><a href="<?=$co_link?>investor/quarterly-report.php" target="_parent">Quarterly Reports</a></li>
                  <li><a href="<?=$co_link?>investor/agm.php" target="_parent">Minutes of AGM/EGM</a></li>
				  <li><a href="<?=$co_link?>investor/shareholder-meeting.php" target="_parent">Shareholders Meeting</a></li>
                </ul>
              </li>
              <li><a href="<?=$co_link?>investor/whistleblower-policy.php" target="_parent">Whistleblower Policy Form</a></li>
              <li><a href="<?=$co_link?>investor/email-alert.php" target="_parent">Email Alerts</a></li>
            </ul>
          </li>
        </ul>
      </nav><!-- .nav-menu -->
	</div>
    </div>
  </header><!-- End Header -->