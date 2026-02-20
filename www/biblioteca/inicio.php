<?php
//echo $_SERVER['SERVER_NAME'];
/*$Ip = "";
function getRealIpAddr(){
	$ip = ""; 
  	if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
    	$ip=$_SERVER['HTTP_CLIENT_IP']; // share internet
  	} elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    	$ip=$_SERVER['HTTP_X_FORWARDED_FOR']; // pass from proxy
  	} else {$ip=$_SERVER['REMOTE_ADDR']; }  	
	//return $ip; 	
  	if($ip!=""){
  		$Ip = explode('.', $ip);
  		if($Ip[0]==10){return $ip; }
		else{return ""; }
	}else{return ""; }
}

$Ip=getRealIpAddr(); // echo $Ip; //exit;
*/
$Ip="yo";
?>

<!DOCTYPE html>
<html>
<head>
<title>INICIO</title>
<meta charset="UTF-8">

<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/diario.js"></script>
<script language="javascript" type="text/javascript" src="funciones/eventos.js"></script>


<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="css/base.css" type="text/css" media="all">
<style>
/*
https://meyerweb.com/eric/tools/css/diagnostics/index.html
div:empty, span:empty,
li:empty, p:empty,
td:empty, th:empty {padding: 0.5em; background: yellow;}


*[style], font, center {outline: 5px solid red;}
*[class=""], *[id=""] {outline: 5px dotted red;}


img[alt=""] {border: 3px dotted red;}
img:not([alt]) {border: 5px solid red;}
img[title=""] {outline: 3px dotted fuchsia;}
img:not([title]) {outline: 5px solid fuchsia;}

table:not([summary]) {outline: 5px solid red;}
table[summary=""] {outline: 3px dotted red;}
th {border: 2px solid red;}
th[scope="col"], th[scope="row"] {border: none;}

a[href]:not([title]) {border: 5px solid red;}
a[title=""] {outline: 3px dotted red;}
a[href="#"] {background: lime;}
a[href=""] {background: fuchsia;}*/
@media screen and (max-width: 700px){
	body {width:100%; margin:0 auto;}
	.main{padding:10px 5px; }
    .row, .navbar {flex-direction:column; }
	.header{text-align:center; }
	.logo, .poju{display:none; }	
}




</style>


</head>
<body>
<!-- Header -->
<div class="header">
	<div class="clearfix"></div>
	<a href="http://www.jus.mendoza.gov.ar" title="Poder Judicial" target="_blank"><img class="logo" src="images/logo.png" alt="logo Poder Judicial" title="Poder Judicial" ></a>
	<span class="bib">BIBLIOTECA MART&Iacute;N ZAPATA</span><br>
	<span class="poju">PODER JUDICIAL DE MENDOZA</span>
</div>

<!-- Navigation Bar -->
<div class="navbar">
  <a href="#">Link</a>
  <a href="#">Link</a>
  <a href="#">Link</a>
  <a href="#">Link</a>
</div>

<!-- The flexible grid (content) -->
<div class="row">
  <div class="side">
  
      <div class="vertical-menu">
		  <a href="#ifr" onClick="setIframeSrc('bibli')" title="Bibliotecas del Poder Judicial">BIBLIOTECAS</a>
		  <a href="#ifr" onClick="setIframeSrc('servi')">SERVICIOS</a>
	  	  <a href="#">ENLACES</a>
		  <a href="#ifr" onClick="setIframeSrc('histo')">RESE&Ntilde;A HIST&Oacute;RICA </a>
		  <a href="#ifr" onClick="setIframeSrc('neoc')">NUEVO C&Oacute;DIGO CIVIL </a>
		  <a href="#">DOCTRINA</a>
		  <?php 
			if($Ip!=""){		  		
				echo '<a href="#" ';
				echo 'onclick="verBoletines()">BOLETINES DIARIOS</a>';
			    echo '<div id="diario"><a href=".">Cargando...</a></div>';					
			}
		  ?>	
	 </div><!--vertical-menu-->
  </div><!--side-->

  <div class="main"> 
	  	<div id="mover"></div>
		<iframe id="ifr" src="bibliotecas.php" frameborder="0" allowfullscreen scrolling="auto"></iframe>
	  



  	<div id="datos"></div>
	
	
	<button title="Go to top" onclick="topFunction()" id="goTo">Top</button>
	
	<!--
      <h2>TITLE HEADING</h2>
      <h5>Title description, Dec 7, 2017</h5>
      <div class="fakeimg" style="height:200px;">Image</div>
      <p>Some text..</p>
      <p>Sunt in culpa qui officia deserunt mollit anim id est laborum consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco.</p>
      <br>
      <h2>TITLE HEADING</h2>
      <h5>Title description, Sep 2, 2017</h5>
      <div class="fakeimg" style="height:200px;">Image</div>
      <p>Some text..</p>
      <p>Sunt in culpa qui officia deserunt mollit anim id est laborum consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco.</p>-->
  </div><!--main-->
</div><!--row-->

<!-- Footer -->
<div class="footer">
  <h2>Footer</h2>
</div>
<script language="javascript" type="text/javascript">
verBoletines();


// When the user scrolls down 20px from the top of the document, show the button
window.onscroll = function() {scrollFunction()};

function scrollFunction() {
    if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
        $("goTo").style.display = "block";
    } else {
        $("goTo").style.display = "none";
    }
}

// When the user clicks on the button, scroll to the top of the document
function topFunction() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}



// 3 ways to load a document into an iframe using JavaScript '
// from http://www.dyn-web.com/tutorials/iframes/load/
//function setIframeSrc(id, url) {
function setIframeSrc(id){
	document.getElementById('datos').style.display = "none";
	document.getElementById('ifr').style.display = "block";
	var url = "";
//	var tit = "";
	if(id=="bibli"){
		url = 'bibliotecas.php'; 
		//tit = 'Fallo CSJN';	
	}
	if(id=="servi"){
		url = 'servicios.php';
		//tit = 'Dictamen de Procuraci&oacute;n';
	}
	if(id=="neoc"){
		url = 'http://wwwjuri.jus.mendoza.gov.ar/biblioteca/boletines2/neocodigo_02.php'; 
		
	}
	if(id=="histo"){
		url = 'historia.php'; 
	}
	//document.getElementById('pdf').innerHTML= tit;
    document.getElementById('ifr').src = url;
	
	
	
}


</script>
</body>
</html>
