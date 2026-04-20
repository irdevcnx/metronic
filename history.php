<?php include 'header.php';?>
<style>

.example-title {
  text-align: center;
  margin-bottom: 60px;
  padding: 3em 0;
  border-bottom: 1px solid #E4EAEC;
}
.example-title p {
  margin: 0 auto;
  font-size: 16px;
  max-width: 400px;
}

/*==================================
    TIMELINE
==================================*/
/*-- GENERAL STYLES
------------------------------*/
.timeline {
  line-height: 1.4em;
  list-style: none;
  margin: 0;
  padding: 0;
  width: 100%;
}
.timeline h1, .timeline h2, .timeline h3, .timeline h4, .timeline h5, .timeline h6 {
  line-height: inherit;
}

/*----- TIMELINE ITEM -----*/
.timeline-item {
  padding-left: 40px;
  position: relative;
}
.timeline-item:last-child {
  padding-bottom: 0;
}

/*----- TIMELINE INFO -----*/
.timeline-info {
  font-size: 12px;
  font-weight: 700;
  letter-spacing: 3px;
  margin: 0 0 .5em 0;
  text-transform: uppercase;
  white-space: nowrap;
}

.timeline-info span{font-size:16px;}

/*----- TIMELINE MARKER -----*/
.timeline-marker {
  position: absolute;
  top: 0;
  bottom: 0;
  left: 0;
  width: 15px;
}
.timeline-marker:before {
  background: #FF6B6B;
  border: 3px solid transparent;
  border-radius: 100%;
  content: "";
  display: block;
  height: 15px;
  position: absolute;
  top: 4px;
  left: 0;
  width: 15px;
  transition: background 0.3s ease-in-out, border 0.3s ease-in-out;
}
.timeline-marker:after {
  content: "";
  width: 3px;
  background: #CCD5DB;
  display: block;
  position: absolute;
  top: 24px;
  bottom: 0;
  left: 6px;
}
.timeline-item:last-child .timeline-marker:after {
  content: none;
}

.timeline-item:not(.period):hover .timeline-marker:before {
  background: transparent;
  border: 3px solid #FF6B6B;
}

/*----- TIMELINE CONTENT -----*/
.timeline-content {
  padding-bottom: 40px;
}
.timeline-content p:last-child {
  margin-bottom: 0;
}

/*----- TIMELINE PERIOD -----*/
.period {
  padding: 0;
}
.period .timeline-info {
  display: none;
}
.period .timeline-marker:before {
  background: transparent;
  content: "";
  width: 15px;
  height: auto;
  border: none;
  border-radius: 0;
  top: 0;
  bottom: 30px;
  position: absolute;
  border-top: 3px solid #CCD5DB;
  border-bottom: 3px solid #CCD5DB;
}
.period .timeline-marker:after {
  content: "";
  height: 32px;
  top: auto;
}
.period .timeline-content {
  padding: 40px 0 70px;
}
.period .timeline-title {
  margin: 0;
  color:#ED8123;
  text-align:left;
  line-height:1;
}

/*----------------------------------------------
    MOD: TIMELINE SPLIT
----------------------------------------------*/
@media (min-width: 768px) {
  .timeline-split .timeline, .timeline-centered .timeline {
    display: table;
  }
  .timeline-split .timeline-item, .timeline-centered .timeline-item {
    display: table-row;
    padding: 0;
  }
  .timeline-split .timeline-info, .timeline-centered .timeline-info,
  .timeline-split .timeline-marker,
  .timeline-centered .timeline-marker,
  .timeline-split .timeline-content,
  .timeline-centered .timeline-content,
  .timeline-split .period .timeline-info,
  .timeline-centered .period .timeline-info {
    display: table-cell;
    vertical-align: top;
  }
  .timeline-split .timeline-marker, .timeline-centered .timeline-marker {
    position: relative;
  }
  .timeline-split .timeline-content, .timeline-centered .timeline-content {
    padding-left: 30px;
  }
  .timeline-split .timeline-info, .timeline-centered .timeline-info {
    padding-right: 30px;
  }
  .timeline-split .period .timeline-title, .timeline-centered .period .timeline-title {
    position: relative;
    left: -45px;
  }
}

/*----------------------------------------------
    MOD: TIMELINE CENTERED
----------------------------------------------*/
@media (min-width: 992px) {
  .timeline-centered,
  .timeline-centered .timeline-item,
  .timeline-centered .timeline-info,
  .timeline-centered .timeline-marker,
  .timeline-centered .timeline-content {
    display: block;
    margin: 0;
    padding: 0;
  }
  .timeline-centered .timeline-item {
    padding-bottom: 40px;
    overflow: hidden;
  }
  .timeline-centered .timeline-marker {
    position: absolute;
    left: 50%;
    margin-left: -7.5px;
  }
  .timeline-centered .timeline-info,
  .timeline-centered .timeline-content {
    width: 50%;
  }
  .timeline-centered > .timeline-item:nth-child(odd) .timeline-info {
    float: left;
    text-align: right;
    padding-right: 30px;
  }
  .timeline-centered > .timeline-item:nth-child(odd) .timeline-content {
    float: right;
    text-align: left;
    padding-left: 30px;
  }
  .timeline-centered > .timeline-item:nth-child(even) .timeline-info {
    float: right;
    text-align: left;
    padding-left: 30px;
  }
  .timeline-centered > .timeline-item:nth-child(even) .timeline-content {
    float: left;
    text-align: right;
    padding-right: 30px;
  }
  .timeline-centered > .timeline-item.period .timeline-content {
    float: none;
    padding: 0;
    width: 100%;
    text-align: center;
  }
  .timeline-centered .timeline-item.period {
    padding: 50px 0 90px;
  }
  .timeline-centered .period .timeline-marker:after {
    height: 30px;
    bottom: 0;
    top: auto;
  }
  .timeline-centered .period .timeline-title {
    left: auto;
  }
}

/*----------------------------------------------
    MOD: MARKER OUTLINE
----------------------------------------------*/
.marker-outline .timeline-marker:before {
  background: transparent;
  border-color: #FF6B6B;
}
.marker-outline .timeline-item:hover .timeline-marker:before {
  background: #FF6B6B;
}


</style>

 <!-- ======= Hero Section ======= -->
  <section id="aboutUs" class="d-flex align-items-center">
    <div class="container" data-aos="zoom-out" data-aos-delay="100">
      <div class="row">
      		<div class="col-md-12 text-center">
      			<h1>Company History</h1>
      		</div>
      </div>
    </div>
  </section><!-- End Hero -->

  <main id="main">

    <!-- ======= Featured Services Section ======= -->
    
    <section id="welcome-text" class="welcome-text">
      <div class="container" data-aos="fade-up">
      	<div class="row">
		<div class="container mb-5">
	    <div class="row example-basic">
	        <div class="col-md-12 col-xs-offset-1 text-justify col-sm-offset-2">
	            <ul class="timeline">
	                
	                 <li class="timeline-item period">
	                    <div class="timeline-info"></div>
	                    <div class="timeline-marker"></div>
	                    <div class="timeline-content">
	                        <h2 class="timeline-title">Background of Company</h2>
	                    </div>
	                </li>
	                <li class="timeline-item">
	                    <div class="timeline-info">
	                        <span>October 22, 2003</span>
	                    </div>
	                    <div class="timeline-marker"></div>
	                    <div class="timeline-content">
	                        <p>Metronic Global Berhad (&ldquo;The Company&rdquo; or &ldquo;MGB&rdquo;) was incorporated in Malaysia under the Companies Act, 1965 on 22 October 2003.</p>
	                    </div>
	                </li>
	                <li class="timeline-item">
	                    <div class="timeline-info">
	                        <span>May 24, 2004</span>
	                    </div>
	                    <div class="timeline-marker"></div>
	                    <div class="timeline-content">
	                        <p>The Company was listed on MESDAQ Market of Bursa Malaysia Securities Berhad (&ldquo;Bursa Securities&rdquo;) on 24 May 2004. </p>
	                    </div>
	                </li>
	                <li class="timeline-item">
	                    <div class="timeline-info">
	                        <span>July 12, 2007</span>
	                    </div>
	                    <div class="timeline-marker"></div>
	                    <div class="timeline-content">
	                        <p>	subsequently transferred to the Main Board (now known as Main Market) of Bursa Securities on 12 July 2007. The subsidiaries of the Company specialise in system integration of intelligent building management systems (&ldquo;IBMS&rdquo;) and integrated security management systems (&ldquo;ISMS&rdquo;), e-project management (&ldquo;e-PM&rdquo;) of mechanical and electrical service and
								provision of online administration service for the healthcare sector. Fundamental to this success is the mission of the
								Company and its subsidiaries (&ldquo;the Group&rdquo; or &ldquo;MGB Group&rdquo;) to continually exceed customers&rsquo; increasing expectations.
								The MGB Group focuses on building and integrating world-class technology to the market and is committed to continuously improve its quality, service and productivity. </p>
	                    </div>
	                </li>
	                
	                
	                <li class="timeline-item period">
	                    <div class="timeline-info"></div>
	                    <div class="timeline-marker"></div>
	                    <div class="timeline-content">
	                        <h2 class="timeline-title">The Evolution of the MGB Group</h2>
	                    </div>
	                </li>
	                <li class="timeline-item">
	                    <div class="timeline-info">
	                        <span>August 1984</span>
	                    </div>
	                    <div class="timeline-marker"></div>
	                    <div class="timeline-content">
	                        <p>Metronic Engineering Sdn Bhd (&ldquo;MESB&rdquo;) was incorporated to provide building automation service specializing in the field
							of IBMS and ISMS. MESB subsequently expanded its business activities to include e-PM of mechanical and electrical service and supply of engineering systems. MESB carries products by principals such as TAC Controls Pte Ltd and Honeywell
							Integrated Security, USA which are amongst the world&rsquo;s leading companies in IBMS and ISMS.</p>
							<p>During the early years, MESB played a pivotal role in nation building by providing state-of-the-art e-project management
							and system integration services for hospitals, office building, shopping complexes, airports, oil refineries and manufacturing plants. Over the years, the Group has leveraged its expertise to develop unique and innovative IBMS and ISMS
							products, solution and services, mainly in the areas of &ldquo;intelligent buildings&rdquo;.</p>
							<p>As technology progresses, intelligent buildings have evolved from mere stand-alone entities into interconnected hubs
							within the citywide infrastructure, known as &ldquo;intelligent cities&rdquo;. With the convergence of technology, stand-alone buildings are slowly forming into smaller, ecosystems comprising a tightly integrated network of buildings that better enable
							the management and optimization of systems and resources. The driving force of the evolution of intelligent cities is the
							ability to reduce cost, optimise manpower utilisation and enhance service levels through aggregation, service integration and process automation.</p>
							<p>Over the years, the Group has strengthened its position in the value chain towards becoming an ICMS provider. By converging newer technologies with the JBCM<sup><strong>TM</strong></sup> (Java Based Control & Monitoring Software) platform, the Group is able to
							provide a value-added proposition for its customers by enhancing and expanding its product applications. In line with the
							Group&rsquo;s plan to migrate as a provider of ICMS, these technologies will significantly enhance application security, manageability, reliability and availability of any application while lowering the cost of operations for its customers.</p>
	                    </div>
	                </li>
	                <li class="timeline-item">
	                    <div class="timeline-info">
	                        <span>2008</span>
	                    </div>
	                    <div class="timeline-marker"></div>
	                    <div class="timeline-content">
	                        <p>In a move to diversify and complement its existing core business, in 2008, the Group via Metronic iCares Sdn Bhd
							(&ldquo;Micares&rdquo;) ventured into Third Party Administration and Managed Care Organisation businesses for the healthcare
							sector via the connectivity applications and infrastructure for the exchange of transactional information through internet.</p>
	                    </div>
	                </li>
	                
	                <li class="timeline-item">
	                    <div class="timeline-info">
	                        <span>2013</span>
	                    </div>
	                    <div class="timeline-marker"></div>
	                    <div class="timeline-content">
	                    	<p>the Group has disposed off the ICT Support Services Division. The disposal of Micares provides an opportunity for the
								Group to realize its investment at an attractive return, generate funds for working capital and investment in other potential businesses and repayment of borrowings. The rationale for disposal is also due to the financial and business prospect
								is uncertain with the recent consolidation within the insurance industry and the various mergers and acquisition of some
								of Micare&rsquo;s major clients which may affect Micare&rsquo;s business</p>
								
							<p>For geographical expansion, MGB Group has embarked on a series of acquisition strategies over the last few years to
complement the local market. As at today, the Group has reached China, India, Vietnam and Middle East countries.</p>
	                    </div>
	                </li>
	            </ul>
	        </div>
	    </div>
	</div> 
          
          
      </div>
    </section>


<?php include 'footer.php';?>
<script src="https://use.typekit.net/bkt6ydm.js"></script>
<script>try{Typekit.load({ async: true });}catch(e){}</script>
