<?php
        $captcha;
        if(isset($_POST['g-recaptcha-response'])){
          $captcha=$_POST['g-recaptcha-response'];
        }
        if(!$captcha){
          echo "<script type='text/javascript'>alert('Please check the the captcha form.');window.history.go(-1);</script>";
          exit;
        }
        $secretKey = "6LdskrUUAAAAALSu4iU62PJmDkTMzuRomLeLVn5D";
        $ip = $_SERVER['REMOTE_ADDR'];
        // post request to server
        $url = 'https://www.google.com/recaptcha/api/siteverify?secret=' . urlencode($secretKey) .  '&response=' . urlencode($captcha);
        $response = file_get_contents($url);
        $responseKeys = json_decode($response,true);
        // should return JSON with success as true
        if($responseKeys["success"]) {
        	echo '<script type="text/javascript">alert("Your particulars have been sent successfully! Thank you");window.location = "whistle_form.php"</script>';
        } else {
        	echo "<script type='text/javascript'>alert('You are spammer !');window.history.go(-1);</script>";
        }
?>

<?
// 	Incident Details
	$date = $_POST['date'];
	$time = $_POST['time'];
	$location = $_POST['location'];
	
// 	Alleged Details
	$name_alleged = $_POST['name_alleged'];
	$division = $_POST['division'];
	$department = $_POST['department'];
	
	// 	Description / Circumstances of alleged incident
	$what = $_POST['what'];
	$who = $_POST['who'];
	$when = $_POST['when'];
	$how = $_POST['how'];
	$witness = $_POST['witness'];
	
	
	
	
	$headers .= "Reply-To: IRCNX <sender@ir.chartnexus.com>\r\n";
	$headers .= "Return-Path: IRCNX <sender@ir.chartnexus.com>\r\n";
	$headers .= "From: IRCNX <sender@ir.chartnexus.com>\r\n";
	$headers .= "Bcc:IRCNX <ahmad.kamelia@chartnexus.com>\r\n";
	
		
		$subject="METRONIC GLOBAL BERHAD WHISTLEBLOWER REPORT FORM";
		
		
		$emailBody="METRONIC GLOBAL BERHAD WHISTLEBLOWER REPORT FORM"."\n"."\n";
		// 		reporter details
		$emailBody.="Incident Details"."\n"."\n";
		$emailBody.="Date : ".$date ."\n"."\n";
		$emailBody.="Time : ".$time."\n"."\n";
		$emailBody.="Location : ".$location."\n"."\n";
		$emailBody.="\n"."\n";
		
		
		// 		suspect details
		$emailBody.="Alleged Details"."\n"."\n";
		$emailBody.="Name : ".$name_alleged ."\n"."\n";
		$emailBody.="Division : ".$division."\n"."\n";
		$emailBody.="Department : ".$department."\n"."\n";
		$emailBody.="\n"."\n";
		
		
		// 		Witness details
		$emailBody.="Description / Circumstances of alleged incident"."\n"."\n";
		$emailBody.="What : ".$what ."\n"."\n";
		$emailBody.="Who : ".$who."\n"."\n";
		$emailBody.="When : ".$when."\n"."\n";
		$emailBody.="How : ".$how."\n"."\n";
		$emailBody.="Witness : ".$witness."\n"."\n";
		$emailBody.="\n"."\n";
		
		$to="mizakamelia@gmail.com";
// 		$to="mizakamelia@gmail.com,ahmad.kamelia@chartnexus.com,ho.weixun@chartnexus.com,weixun0520@gmail.com,choo.se.eng@gmail.com";
		$sent = mail($to, $subject, $emailBody, $headers);

?>