<?php include 'header.php';?>
<script src='https://www.google.com/recaptcha/api.js' async defer></script>
 <!-- ======= Hero Section ======= -->
  <section id="M1banner2" class="d-flex align-items-center">
    <div class="container" data-aos="zoom-out" data-aos-delay="100">
      <div class="row">
      		<div class="col-md-12 text-center">
<!--       			<h1>Contact Us</h1> -->
      		</div>
      </div>
    </div>
  </section><!-- End Hero -->

  <main id="main">

    <!-- ======= Featured Services Section ======= -->
    
    <section id="bursa" class="welcome-text">
      <div class="container" data-aos="fade-up">
      	<div class="row">
      		<div class="col-md-12 mb-4"  >
      			<form  name="myform" id="myform" action="contact_form_process.php"  method="post">
      			<table class="formTable">
      				<tr style="border-bottom:2px solid lightgray;">
      					<td><p>Thank You for visiting our website. For any enquiries, please leave your message here.</p>
      					</td>
      				</tr>
      				<tr>
      					<td>
      						<div class="form-group">
      							  <p>Name*</p>
					              <input type="text" name="name" class="form-control" id="name"  data-rule="minlen:4" required/>
					            </div>
      					
      					</td>
      				</tr>
      				<tr>
      					<td>
      						<div class="form-group">
      							  <p>Company Name</p>
					              <input type="text" name="company_name" class="form-control" id="company_name"  data-rule="minlen:4" required />
					            </div>
      					
      					</td>
      				</tr>
      				<tr>
      					<td>
      						<div class="form-group">
      							  <p>Email*</p>
					              <input type="email" name="email" class="form-control" id="email"  data-rule="minlen:4" required />
					            </div>
      					
      					</td>
      				</tr>
      				<tr>
      					<td>
      						<div class="form-group">
      							  <p>Contact No.*</p>
					              <input type="text" name="contact" class="form-control" id="contact"  data-rule="minlen:4" required/>
					            </div>
      					
      					</td>
      				</tr>
      				<tr>
      					<td>
      						<div class="form-group">
      							  <p>Enquiry*</p>
					              <input type="text" name="enquiry" class="form-control" id="enquiry"  data-rule="minlen:4" required />
					            </div>
      					
      					</td>
      				</tr>
      				<tr>
      					<td>
      						<div class="text-center col-md-12 mb-4">
			               		<div class="g-recaptcha" data-sitekey="6Le3Ev4ZAAAAAJicYGp1T0FBVmBf-NhfFGlvXLvf"></div>
			                </div>
      					</td>
      				</tr>
      				<tr style="border-bottom:2px solid lightgray;">
      					<td>
      						<div class="buttonform" style="max-width:250px;margin-bottom:30px;padding-right:15px;">
								<input type="submit" class="buttonDefault"  value="Submit" style="background: transparent;border: 0;">
				          	</div>
      					
      					</td>
      				</tr>
      				<tr style="border-bottom:2px solid lightgray">
      					<td>
      						<section id="welcome-text" class="welcome-text" style="padding-top:0">
						      <div class="container aos-init aos-animate" data-aos="fade-up">
						      	<div class="row">
							          <div class="col-md-12 text-justify">
							          <p>You can contact us here.</p>
							          <p><strong>MGL Development Sdn Bhd</strong></p>
							          <p>Galeri Jualan Bandar Metronic Lot 377, Batu 34, Telekong, 18000, Kuala Krai, Kelantan, Malaysia.</p>
							          <p>Tel: +609-9751449<br/>
										 Fax: +6012-7083880<br/>
										 Fax: +6012-3997375<br/>
										 Email: info@mgl.metronic-group.com</p>
							          </div>
						         </div>
						      </div>
						    </section>
      					
      					</td>
      				</tr>
      			</table>
      			</form>
      		</div>
      	</div>
      	
      	</div>
    </section>
    
    


<?php include 'footer.php';?>
</script>
