<?php
$link="http://chart2.chartnexus.com/stockdata/get_historical_quote.jsp?market_id=$marketID&stockcode=$companyImage";
// 			       		echo $link;
$json = file_get_contents("$link");
	
$arr = json_decode($json, true);
$EODdate= $arr["date"];
$LastPrice= $arr["c"];
$Change= $arr["chg"];
$PChange= $arr["chgp"];
$Open= $arr["o"];
$IntradayHigh= $arr["h"];
$IntradayLow= $arr["l"];
$Volume= $arr["v"];

if($Change<0){
	$color="rgb(255,0,0)";
	$arrow_image="img/icon/arrow_down.png";
	$symbol="";
}
if($Change>0){
	$color="#B9D324";
	$arrow_image="img/icon/arrow_up.png";
	$symbol="+";
}
if($Change==0){
	$color="rgb(61,148,0)";
	$arrow_image="img/icon/remain.png";
	$symbol="+";
}

$timestamp = strtotime($EODdate);
$new_date_format = (date('d F Y', $timestamp));
$new_time_format = strtoupper(date("H:i "));


$new_time_mobile_format = strtoupper(date("H:i "));
	
$issuedShares = 6800839377;//Kian Ann : Please find the value from AR
$trueasuryShares = 0;//Kian Ann : Please check with Vincent on this
$num = ($LastPrice*($issuedShares-$trueasuryShares)/1000000000);
$marketCap = number_format($num, 2);
$LastPrice = number_format($LastPrice, 3);
$Open = number_format($Open, 3);
$IntradayLow = number_format($IntradayLow, 3);
$IntradayHigh = number_format($IntradayHigh, 3);


function dot_num($n) {
	// first strip any formatting;
	$n = (0+str_replace(",", "", $n));

	// is this a number?
	if (!is_numeric($n)) return false;

	// now filter it;
	if ($n > 1000000000000) return round(($n/1000000000000), 2).' tri';
	elseif ($n > 1000000000) return round(($n/1000000000), 2).' bil';
	elseif ($n > 1000000) return round(($n/1000000), 2).' mil';
	elseif ($n > 1000) return round(($n/1000), 2).' k';

	return number_format($n);
}
$Volume2 = dot_num($Volume);
?>

<div class="container">
	<div class="row">
		<div class="col-md-3 stockInfo text-center">
			<h2><?=$LastPrice?></h2>
			<p>Last Price</p>
		</div>
		<div class="col-md-3 stockInfo text-center">
			<h2><?=$Change?></h2>
			<p>Change</p>
		</div>
		<div class="col-md-3 stockInfo text-center">
			<h2><?=$PChange?></h2>
			<p>% Change</p>
		</div>
		<div class="col-md-3 stockInfo text-center">
			<h2><?=$Volume2?></h2>
			<p>Volume</p>
		</div>
	</div>
</div>

