<?php include 'header.php';?>
<script src='https://www.google.com/recaptcha/api.js' async defer></script>
<style>

.form-control{
	color:gray;
}

</style>
 <!-- ======= Hero Section ======= -->
  <section id="survey" class="d-flex align-items-center">
    <div class="container" data-aos="zoom-out" data-aos-delay="100">
      <div class="row">
      		<div class="col-md-12 text-center">
      			<h1>WHISTLEBLOWER POLICY FORM</h1>
      		</div>
      </div>
    </div>
  </section><!-- End Hero -->

  <main id="main">

    <!-- ======= Featured Services Section ======= -->
    
    <section id="bursa" class="welcome-text">
      <div class="container" data-aos="fade-up">
      	<div class="row">
      		<div class="col-md-12 mb-4 ">
      			
      			<form name="myform" id="myform" action="whistle_form_process.php"  method="post">
      			<table class="formTable">
      				<tr style="border-bottom:2px solid lightgray;">
      					<td><h1>Whistleblower Policy Form</h1>
      					</td>
      				</tr>
      				
      				<tr>
      					<td><h5>Incident Details</h5>
      					</td>
      				</tr>
      				<tr>
      					<td>
      						<div class="form-group">
      							  <p>Date</p>
					              <input type="text" name="date" class="form-control" id="date"  required />
					            </div>
      					
      					</td>
      				</tr>
      				<tr>
      					<td>
      						<div class="form-group">
      							  <p>Time</p>
					              <input type="text" name="time" class="form-control" id="time"  required />
					            </div>
      					
      					</td>
      				</tr>
      				<tr style="border-bottom:2px solid lightgray;padding-bottom:20px;">
      					<td style="padding-bottom:20px;">
      						<div class="form-group">
      							  <p>Location</p>
					              <input type="text" name="location" class="form-control" id="location" required />
					            </div>
      					
      					</td>
      				</tr>
      				
      				
      				<tr>
      					<td><h5>Alleged Details</h5>
      					</td>
      				</tr>
      				<tr>
      					<td>
      						<div class="form-group">
      							  <p>Name</p>
					              <input type="text" name="name_alleged" class="form-control" id="name_alleged"  required />
					            </div>
      					
      					</td>
      				</tr>
      				<tr>
      					<td>
      						<div class="form-group" style="padding-bottom:20px;">
      							  <p>Division</p>
					              <input type="text" name="division" class="form-control" id="division"  required/>
					            </div>
      					
      					</td>
      				</tr>
      				<tr style="border-bottom:2px solid lightgray;">
      					<td>
      						<div class="form-group" style="padding-bottom:20px;">
      							  <p>Department</p>
					              <input type="text" name="department" class="form-control" id="department"  data-rule="minlen:4" data-msg="Please enter at least 4 chars" />
					            </div>
      					
      					</td>
      				</tr>
      				
      				<tr>
      					<td><h5>Description / Circumstances of alleged incident <br/> Please provide evidence to support the claim</h5>
      					</td>
      				</tr>
      				<tr>
      					<td>
      						<div class="form-group">
      							  <p>What</p>
					              <textarea class="form-control" name="what" rows="3" data-rule="required" data-msg="Please write something for us" ></textarea>
					            </div>
      					
      					</td>
      				</tr>
      				<tr>
      					<td>
      						<div class="form-group">
      							  <p>Who</p>
					              <input type="text" name="who" class="form-control" id="who"  data-rule="minlen:4" data-msg="Please enter at least 4 chars" />
					            </div>
      					
      					</td>
      				</tr>
      				<tr>
      					<td>
      						<div class="form-group">
      							  <p>When</p>
					              <input type="text" name="when" class="form-control" id="when"  data-rule="minlen:4" data-msg="Please enter at least 4 chars" />
					            </div>
      					
      					</td>
      				</tr>
      				<tr>
      					<td>
      						<div class="form-group">
      							  <p>How</p>
					              <textarea class="form-control" name="how" rows="4" data-rule="required" data-msg="Please write something for us" ></textarea>
					            </div>
      					
      					</td>
      				</tr>
      				<tr>
      					<td>
      						<div class="form-group">
      							  <p>Witness</p>
					              <input type="text" name="witness" class="form-control" id="witness"  data-rule="minlen:4" data-msg="Please enter at least 4 chars" />
					            </div>
      					
      					</td>
      				</tr>
      				<tr>
      					<td>
      						<div class="text-center col-md-12">
			               		<div class="g-recaptcha" data-sitekey="6LdskrUUAAAAAArAoNZmhkx7vcs404S4xAngxuzx"></div>
			                </div>
      					</td>
      				</tr>
      				<tr style="border-bottom:2px solid lightgray">
      					<td>
      						<div class="buttonform" style="max-width:250px;margin-bottom:30px;padding-right:15px;">
								<input type="submit" class="buttonDefault"  value="Submit" style="background: transparent;border: 0;">
				          	</div>
      					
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
