<?php
	if(preg_match("/^.*irchartnexus\.com.*$/",$_SERVER["HTTP_HOST"]))
{	
	$host = explode(".", $_SERVER["HTTP_HOST"]);
	if(count($host) == 3)
	{
		//for DEV & UAT
		include($_SERVER["DOCUMENT_ROOT"]."/../html/s/ircnx.php");
	}
	else
	{
		include($_SERVER["DOCUMENT_ROOT"]."/../../irchart/public_html/s/ircnx.php");
	}
	
	
}
else 
{
	$co_link = "https://www.metronic-group.com";
	$ir_link = "https://ir2.chartnexus.com";
}

$co_link .= "/";
$ir_link .= "/metronic/";


if($_SERVER["HTTP_HOST"] == "localhost")
{
	$co_link = "/IRv3/IR_Client_Site_Metronic/";
	$ir_link = "/IRv3/ir.chartnexus.com_Metronic/";
}


?>
<?php 
$companyID=146;
	$companyname="Metronic Global Berhad";
	$companyImage="0043";
	$countryListed="klse";
	$marketID="2";
?>

