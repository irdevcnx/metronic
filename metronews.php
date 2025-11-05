<?php include 'header.php';?>
<link rel="stylesheet" href="//maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css" type="text/css">
<style>

.eventTable{width:100%;margin-bottom:20px;border-left: 4px solid #ED8123;background:#F2F2F2;}
.eventTable td:first-child{width:60px;}
.eventTable td:nth-child(2){width:10px;}
.eventTable td{padding:20px}
.agmtable td:first-child {
    width: 200px;
    text-align: center;
}
</style>
<?php $news = array(
		array("file"=>"https://www.theedgemarkets.com/article/metronic-global-venture-halal-industrial-park-development-sichuan","date"=>"15th December 2017", "title"=>"Metronic Global to venture into halal industrial park development in Sichuan","img"=>"images/subs/news/the-edge.png"),
		array("file"=>"https://asia.nikkei.com/Markets/Nikkei-Markets/Malaysia-s-Metronic-Global-MB-Longji-To-Collaborate-For-Halal-Industrial-Park","date"=>"15th December 2017", "title"=>"Malaysia's Metronic Global, MB Longji To Collaborate For Halal Industrial Park","img"=>"images/subs/news/nikkei.png"),
		array("file"=>"https://www.pressreader.com/malaysia/berita-harian5831/20171216/282226601076306","date"=>"16th December 2017", "title"=>"Hab Halal peluang tembusi pasaran China","img"=>"images/subs/news/berita-harian.png"),
		array("file"=>"https://www.pressreader.com/malaysia/berita-harian5831/20171222/282793536771111","date"=>"22nd December 2017", "title"=>"Hab Industri Halal Metronic sasar 10 syarikat tempatan","img"=>"images/subs/news/berita-harian.png"),
);


?>
<section id="metro" class="d-flex align-items-center">
    <div class="container" data-aos="zoom-out" data-aos-delay="100">
      <div class="row">
      		<div class="col-md-12 text-center">
      			<h1>NEWS CORNER</h1>
      			<p>MGHIH in the Press</p>
      		</div>
      </div>
    </div>
  </section><!-- End Hero -->
  
  
   <main id="main">

    <!-- ======= Featured Services Section ======= -->
    <?php //include 'metrohihmenu.php';?>
    
    <section id="welcome-text" class="portfolio">
      <div class="container" data-aos="fade-up">
        <div class="row">
        	<?php foreach($news as $key => $value){?> 
	            	<div class="col-md-12 col-sm-12 Ar agm text-left">
	            		<a href="<?=$value['file'];?>" target="_blank">
		            		<table class="agmtable">
		            			<tr>
		            				<td><img alt="" src="<?=$value['img'];?>" width="100%" style="max-width: 200px;margin:auto;"></td>
		            				<td>
		            				<p><strong><?=$value['date'];?></strong></p>
		            				<p><?=$value['title'];?></p></td>
		            			</tr>
		            		</table>
	            		</a>
	            	</div>
	        <?php }?>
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