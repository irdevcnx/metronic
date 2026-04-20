<?php
        $captcha;
        if(isset($_POST['g-recaptcha-response'])){
          $captcha=$_POST['g-recaptcha-response'];
        }
        if(!$captcha){
          echo "<script type='text/javascript'>alert('Please check the the captcha form.');window.history.go(-1);</script>";
          exit;
        }
        $secretKey = "6Le3Ev4ZAAAAAAObVBH84c-zVFRZ6qtc6IDGjD1l";
        $ip = $_SERVER['REMOTE_ADDR'];
        // post request to server
        $url = 'https://www.google.com/recaptcha/api/siteverify?secret=' . urlencode($secretKey) .  '&response=' . urlencode($captcha);
        $response = file_get_contents($url);
        $responseKeys = json_decode($response,true);
        // should return JSON with success as true
        if($responseKeys["success"]) {
        	echo '<script type="text/javascript">alert("Your particulars have been sent successfully! Thank you");window.location = "form_test.php"</script>';
        } else {
        	echo "<script type='text/javascript'>alert('You are spammer !');window.history.go(-1);</script>";
        }
?>

<?
	
	
	
	
	
	
// 	Section 3: Details
	
	$name = $_POST['name'];
	$company_name = $_POST['company_name'];
	$email = $_POST['email'];
	$contact = $_POST['contact'];
	$enquiry = $_POST['enquiry'];
	
	
	
	$headers .= "Reply-To: IRCNX <sender@ir.chartnexus.com>\r\n";
	$headers .= "Return-Path: IRCNX <sender@ir.chartnexus.com>\r\n";
	$headers .= "From: IRCNX <sender@ir.chartnexus.com>\r\n";
	$headers .= "Bcc:IRCNX <ahmad.kamelia@chartnexus.com>\r\n";
	
		
		$subject="MGL Development Sdn Bhd Enquiries";
		
		$emailBody="MGL Development Sdn Bhd Enquiries"."\n"."\n";
		$emailBody.="Name : ".$name ."\n"."\n";
		$emailBody.="Company Name : ".$company_name."\n"."\n";
		$emailBody.="Contact No : ".$contact."\n"."\n";
		$emailBody.="Enquiry : ".$enquiry."\n"."\n";
		$emailBody.="\n"."\n";
		
		
		
// 		$to="mizakamelia@gmail.com";
		$to="owow87@gmail.com,weixun0520@gmail.com,mizakamelia@gmail.com,muhd.izuddin@metronic-group.com";
		$sent = mail($to, $subject, $emailBody, $headers);

?>