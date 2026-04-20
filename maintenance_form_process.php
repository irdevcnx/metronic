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
            
            
            
            // 	Section 1: Sales and Marketing Support (where applicable)
            $Maintenance_support_follow_up_service = $_POST['q5_jobPerformance_0'];
            $Keeping_appointments_and_schedules = $_POST['q5_jobPerformance_1'];
            $Breakdown_response_time = $_POST['q5_jobPerformance_2'];
            $Availability_of_spare_parts = $_POST['q5_jobPerformance_3'];
            $Product_and_technical_knowledge = $_POST['q5_jobPerformance_4'];
            $Service_representative_attitude = $_POST['q5_jobPerformance_5'];
            $Quality_of_service = $_POST['q5_jobPerformance_6'];
            
            
            // 	Section 2: Overall Assessment
            $Our_overall_performance = $_POST['q6_jobPerformance_0'];
            $Our_overall_product_quality = $_POST['q6_jobPerformance_1'];
            $Value_for_the_money = $_POST['q6_jobPerformance_2'];
            $Willingness_to_work_with_us_in_future = $_POST['q6_jobPerformance_3'];
            $Would_you_recommend_us_to_other_organizations = $_POST['q6_jobPerformance_4'];
            
            
            // 	Section 3: Details
            
            $Additional_Comments = $_POST['message'];
            $Company_Name = $_POST['company_name'];
            $Name = $_POST['name'];
            $Position = $_POST['position'];
            $Contact_No = $_POST['contact'];
            $Address = $_POST['address'];
            
            
            
            $headers .= "Reply-To: IRCNX <sender@ir.chartnexus.com>\r\n";
            $headers .= "Return-Path: IRCNX <sender@ir.chartnexus.com>\r\n";
            $headers .= "From: IRCNX <sender@ir.chartnexus.com>\r\n";
            // 	$headers .= "Bcc:IRCNX <ahmad.kamelia@chartnexus.com>\r\n";
            
            
            $subject="Customer Survey Form - Maintenance Service";
            
            
            $emailBody="Customer Survey Form - Maintenance Service"."\n"."\n";
            // 		reporter details
            $emailBody.="Section 1: Maintenance Service (where applicable)"."\n"."\n";
            $emailBody.="Maintenance support follow up service : ".$Maintenance_support_follow_up_service."\n"."\n";
            $emailBody.="Keeping appointments and schedules : ".$Keeping_appointments_and_schedules."\n"."\n";
            $emailBody.="Breakdown response time : ".$Breakdown_response_time."\n"."\n";
            $emailBody.="Availability of spare parts : ".$Availability_of_spare_parts."\n"."\n";
            $emailBody.="Product and technical knowledge : ".$Product_and_technical_knowledge."\n"."\n";
            $emailBody.="Service representative attitude : ".$Service_representative_attitude."\n"."\n";
            $emailBody.="Quality of service : ".$Quality_of_service."\n"."\n";
            $emailBody.="\n"."\n";
            
            
            // 		suspect details
            $emailBody.="Section 2: Overall Assessment"."\n"."\n";
            $emailBody.="Our overall performance : ".$Our_overall_performance ."\n"."\n";
            $emailBody.="Our overall product quality : ".$Our_overall_product_quality."\n"."\n";
            $emailBody.="Value for the money : ".$Value_for_the_money."\n"."\n";
            $emailBody.="Willingness to work with us in future? : ".$Willingness_to_work_with_us_in_future."\n"."\n";
            $emailBody.="Would you recommend us to other organizations? : ".$Would_you_recommend_us_to_other_organizations."\n"."\n";
            $emailBody.="\n"."\n";
            
            
            // 		Witness details
            $emailBody.="Section 3: Details"."\n"."\n";
            $emailBody.="Additional Comments : ".$Additional_Comments ."\n"."\n";
            $emailBody.="Company Name : ".$Company_Name."\n"."\n";
            $emailBody.="Name : ".$Name."\n"."\n";
            $emailBody.="Position : ".$Position."\n"."\n";
            $emailBody.="Contact No : ".$Contact_No."\n"."\n";
            $emailBody.="Address : ".$Address."\n"."\n";
            $emailBody.="\n"."\n";
            
            
            
            // 		$to="miezakamelia@gmail.com,ahmad.kamelia@chartnexus.com";
            $to="service@metronic-group.com,,qaqc@metronic-group.com";
            $sent = cnxsendmail($to, $subject, $emailBody, $headers);
            
        	echo '<script type="text/javascript">alert("Your particulars have been sent successfully! Thank you");window.location = "maintenance_form.php"</script>';
        } else {
        	echo "<script type='text/javascript'>alert('You are spammer !');window.history.go(-1);</script>";
        }
?>

<?
	
		
		function cnxsendmail($receiverMail, $subject, $content, $isHtmlMail){
		    
		    $url = "http://cnmail.chartnexus.com:9192/util/emailv2.php?apikey=12345678abc&to=".urlencode($receiverMail)."&subject=".urlencode($subject)."&message=".urlencode($content)."&html_email=".urlencode($isHtmlMail);
		    $contents = file_get_contents($url);
		    return $contents;
		    
		}

?>