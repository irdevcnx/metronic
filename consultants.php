<?php include 'header.php';?>


<section id="metro" class="d-flex align-items-center">
    <div class="container" data-aos="zoom-out" data-aos-delay="100">
      <div class="row">
      		<div class="col-md-12 text-center">
      			<h1>PROJECT MANAGEMENT CONSULTANTS</h1>
      			<p>A Total Solution Project Management Consultant Team</p>
      		</div>
      </div>
    </div>
  </section><!-- End Hero -->
  
  
   <main id="main">

    <!-- ======= Featured Services Section ======= -->
    <?php include 'metrohihmenu.php';?>
    
    <section id="bursa" class="portfolio">
      <div class="container" data-aos="fade-up">
        
        <div class="row">
        	<div class="col-md-12 mb-4 text-justify cons">
        		<h2>Metronic Global Bhd</h2>
        		<img alt="" src="images/logo/metronic.png" class="iconlogo" style="margin-bottom:30px;">
        		<h4>STRATEGIC PARTNER OF MASTER DEVELOPER & PROJECT LEAD CONSULTANT</h4>
        		<p>Metronic Engineering Sdn. Bhd. (MESB) incorporated in 1984, has since developed into a leading Engineering and Technology Solution Provider in the Building and Construction Industry. MESB is a subsidiary of Metronic Global Bhd. (MGB) which is listed in the Main Board on Bursa Malaysia, specialising in the design, supply, installation and maintenance of Building Management, Energy Management, Building Security, Car Park Management, Extra Low Voltage and ICT Systems. To date MESB has completed more than 600 projects with a total value in excess of RM 1 billion.</p>
        	</div>
        	<div class="col-md-12 mb-4 text-justify cons">
        		<h2>Perunding Eagles Engineers Sdn Bhd</h2>
        		<img alt="" src="images/logo/mb-longji.png" class="iconlogo mt-2" style="margin-bottom:30px;">
        		<h4>YOUR TECHNICAL CONSULTANT</h4>
        		<p>Perunding Eagles Engineers Sdn. Bhd. (EAGLES) was established in 1997. Presently, the Consultancy has more than 150 Mechanical and Electrical (M&E) engineers, experienced site supervisors and supportive staffs. It is the largest M&E Engineering consultancy firm in Malaysia. PEE operates in 14 countries including China with more than 200 projects to date.</p>
        	</div>
        	<div class="col-md-12 mb-4 text-justify cons">
        		<h2>Schneider Electric</h2>
        		<img alt="" src="images/logo/schneider-electric.png" class="iconlogo mt-2" style="margin-bottom:30px;">
        		<h4>YOUR TECHNICAL PARTNER</h4>
        		<p>Schneider Electric innovates for customers, partners and our planet. Schneider&rsquo;s EcoStruxure improves energy and operational efficiency, enabling Schneider to be a global specialist in energy management with operations in more than 100 countries including China. The Group has 170,000 employees worldwide.</p>
        	</div>
        	
        </div>
        
        </div>
    </section>
    
  </main><!-- End #main -->

<?php include 'footer.php';?>

<script type="text/javascript">
	    $(function() {
	        // this will get the full URL at the address bar
	        var url = window.location.href;
	
	        // passes on every "a" tag
	        $("#navbarTogglerDemo01 a").each(function() {
	            // checks if its the same on the address bar
	            if (url == (this.href)) {
	                $(this).closest("li").addClass("active");
	                //for making parent of submenu active
	               $(this).closest("li").parent().parent().addClass("active");
	               	//for making parent of parent of submenu active
	               $(this).closest("li").parent().parent().parent().parent().addClass("active");
	               
	            }
	        });
	    });        
	
	</script>