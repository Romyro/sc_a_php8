<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');

$fallo = $sumario = $tabla = "";
$fallo = "79199233";
$fallo = "10000003753";
$tabla = "sc";
if( isset($_GET["fallo"]) ){
	// if( $_GET["fallo"] != "" ) { $fallo = base64_decode($_GET["fallo"]); }
	if( $_GET["fallo"] != "" ) { $fallo = $_GET["fallo"]; }
}
if( isset($_GET["sumario"]) ){
	//if( $_GET["sumario"] != "" ) { $sumario = base64_decode($_GET["sumario"]); }
	if( $_GET["sumario"] != "" ) { $sumario = $_GET["sumario"]; }
}
if( isset($_GET["tabla"]) ){
	//if( $_GET["tabla"] != "" ) { $tabla = base64_decode($_GET["tabla"]); }
	if( $_GET["tabla"] != "" ) { $tabla = $_GET["tabla"]; }
}


?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" >
    <link href="css/base.css" rel="stylesheet">  
    <link href="css/grilla.css" rel="stylesheet">
    <link href="css/examen.css" rel="stylesheet">
    
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script>
    
	<script src="https://cdn.jsdelivr.net/gh/assisfery/SocialShareJS@1.4/social-share.min.js"></script>    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/assisfery/SocialShareJS@1.4/social-share.min.css">

    <script src="https://cdn.jsdelivr.net/gh/davidshimjs/qrcodejs/qrcode.min.js"></script>
 
  <!-- to PDF 
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>	
    <script src="funciones/jspdf.umd.js"></script>
    <script src="funciones/jspdf.plugin.autotable.js"></script>
    <script src="funciones/idems_pdf.js"></script>
  -->
  
    <!-- Accordion-->
    <link href="css/kv-jsaccordions.src.css" rel="stylesheet">
    <script src="funciones/kv-jsaccordions.src.js"></script>
 
 	<script src="funciones/examen.js"></script>
    
    
	<title>TODO</title>

<style>
#logo {
	padding:0px 5px; 
	text-align:center;
}
#logo img{
	width:90%; 
	margin:5px auto;
}

#header {
	width:95%;
	margin:0 auto;
	padding-bottom:10px;	
}

.linea {
	padding: 2px 0;
	border-bottom: 3px solid #2cb9ee;
}

#contenedor {
	width:95%;
	margin:10px auto;
}
.topnav {
  overflow: hidden;
  width: 100% !important;
  border: 1px solid #ddd;
 
}

.topnav a {
  float: left;
  text-align: center;
  padding: 14px 16px;
  text-decoration: none;
  font-size: 17px;
  text-transform:none !important;
}

.topnav a:hover {
  background-color: #ddd;
  color: black;
}

.topnav-right {
  float: right;
}

@media screen and (max-width: 600px) {
  .topnav a:not(:first-child) {display: none;}
  .topnav a.icon {
    float: right;
    display: block;
  }
}

@media screen and (max-width: 600px) {
  .topnav.responsive {position: relative;}
  .topnav.responsive .icon {
    position: absolute;
    right: 0;
    top: 0;
  }
  .topnav.responsive a {
    float: none;
    display: block;
    text-align: left;
  }
}


table{
  border-collapse: collapse;
  border-spacing: 0;
  width: 100%;
  border: 0;
  margin: 20px auto 30px auto;
}

table#laCausa{
	border: 1px solid #ddd;
}

table#laCausa tbody tr td {
	padding: 8px 10px 8px 30px;
	border: 1px solid #ddd;
}

table#laCausa tbody tr td #qrcode{
	width:120px;
	margin:auto; 
}

table#losSumarios tr td {
	padding: 15px 30px 15px 30px;
	text-align:justify;
}

table#losSumarios tr td a{
	font-size:inherit;
	color: #0066cc;
	text-decoration:none;
}

table#losSumarios tr td a:hover {
	text-decoration:underline;
}

#elFallo { 
	padding:20px 30px;
}

#elFallo li { 
	margin-left:10px;
}

#elFallo p {
	margin-bottom: 18px;	
}

.cont_ifrm {
  position: relative;
  width: 100%;
  overflow: hidden;
  padding-top: 56.25%; /* 16:9 Aspect Ratio */
}

#ifrm {
  position: absolute;
  top: 0;
  left: 0;
  bottom: 0;
  right: 0;
  width: 100%;
  height: 100%;
  border: none;
}

#paraCelular { 
	display: none;	
}



.badge {
/*//  position: absolute;
//  top: -10px;
//  right: -10px;*/
  padding: 5px 10px;
  border-radius: 50%;
  background-color: red;
  color: white;
}

@media only screen and (max-width: 600px) {
	
	* { font-size: 14px !important; }
	
	#laCausa,
	#barraLateral,
	#esRespuesta { 
		display:none !important;
	}
	
	#paraCelular{
		display: block;
		width:100%;
		margin: 30px 0 10px 0;			
	}
	
	#paraCelular #qrcode2 {
		width:170px;
		margin:auto;
	}
	
	#laCausaCelular {
		padding: 15px 5px;
	}
	
	#losSumarios tr td{
		padding: 15px !important; 		
	}
}

.ini_no {display: none; }

</style>

</head>

<body id="esbody">

	<div id="header">
    	<div class="row">
			<div class="c20" id="logo"><img src="../images/logo_bib.png" alt="Biblioteca"></div>
    		<div class="c80"></div>    
		</div>  
    </div><!--id="header"-->
	
    <div class="linea"></div>
<!--
Todos los botones: 
	share, facebook, twitter, pinterest, linkedin, messenger, whatsapp, viber, telegram, tumblr, reddit, pocket, email, sms 
-->
<div class="ss-box ss-shadow ss-responsive" data-ss-content="false" data-ss-social="share, facebook, twitter, pinterest, linkedin, whatsapp, telegram, tumblr, reddit, pocket, email"></div>

	<div id="contenedor">
   		
        <div id="paraCelular">
        	<div class="row"><div class="c100 cen"><div id="qrcode2"></div></div></div>
            <div id="laCausaCelular"></div>
        </div>
        
        <table id="laCausa" width="100%">
            <tr>
            	<td width="80%" colspan="6" id="cel_caratula">&nbsp;</td>
            	<td width="20%" rowspan="4"><div id="qrcode"></div></td>
            </tr>
            <tr>
            	<td><span class="eti">Tribunal:</span></td>
           	 	<td colspan="5" id="cel_tri"></td>
            </tr>
            <tr>
            	<td><span class="eti">Jueces:</span></td>
           		<td colspan="5" id="cel_juez"></td>
            </tr>
            <tr>
            	<td><span class="eti">Fecha</span></td>
            	<td id="cel_fec"></td>
            	<td><span class="eti">Causa:</span></td>
            	<td id="cel_expte"></td>
           		<td><span class="eti">Ubicación</span></td>
            	<td id="cel_ubi"></td>
            </tr>
        </table>
        
        
        
        <div class="acord ini_no">
       		<div class="accordion-item" data-panel-id="nesting-precedentes">Precedentes</div>
        	<div class="accordion-panel" id="nesting-precedentes"></div>
        </div>
        
        <div class="acord ini_no">
       		<div class="accordion-item" data-panel-id="nesting-sucesores">Este Fallo es citado por:</div>
        	<div class="accordion-panel" id="nesting-sucesores"></div>
        </div>
        
        <div class="acord">
       		<div class="accordion-item" data-panel-id="nesting-voces">Voces</div>
        	<div class="accordion-panel" id="nesting-voces"></div>
        </div>
        
        <div id="otrosSumarios"></div>
       
        <p>&nbsp;</p>
        
        <div id="losSumarios"></div>  
        
        
       
        
        
      <!--  

        <div id="lasEtiquetas"></div>
        
             
        
        <div class="topnav">
            <a id="b_F2Pdf" href="javascript:void(0)" onClick="aPdfFal()"><i class="fa-solid fa-file-pdf"></i> Fallo</a>
            <div class="topnav-right">
                <a href="javascript:void(0)" onclick="aPdfSum()"><i class="fa-solid fa-file-pdf"></i> Sumarios</a>
            </div>
        </div>
       
      	<div class="row"><div class="c100" id="elFallo"></div></div>
        <div class="cont_ifrm">
        	<iframe id="ifrm"></iframe>
        </div>-->
 
</div> <!--id="contenedor"-->

<!-- Trigger/Open The Modal -->
<button id="myBtn">Open Modal</button>

<!-- The Modal -->
<div id="myModal" class="modal">

    <!-- Modal content -->
    <div class="modal-content">
        <div class="modal-header">
        	<span class="close">&times;</span>
        	<h2>Modal Header</h2>
        </div>
        <div class="modal-body">
        	<div id="modal_main"></div>
        </div>
        <div class="modal-footer">
        	<h3>Modal Footer</h3>
        </div>
    </div>

</div>
    
<script>


var fallo = '<?php echo $fallo; ?>';
var sumario = '<?php echo $sumario; ?>';
var tabla = '<?php echo $tabla; ?>'; //alert(ta);


</script>

<script>
// Get the modal
var modal = document.getElementById("myModal");

// Get the button that opens the modal
var btn = document.getElementById("myBtn");

// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];

// When the user clicks the button, open the modal 
btn.onclick = function() {
  modal.style.display = "block";
}

// When the user clicks on <span> (x), close the modal
span.onclick = function() {
  modal.style.display = "none";
}

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
  }
}


//

function losIdems(tabla,fallo,sumario,expediente){
	//alert(window.location.href);
//	alert(window.location.protocol);
//	alert(window.location.hostname);
//	alert(window.location.pathname);
	var enlace = window.location.protocol + "//" + window.location.hostname + window.location.pathname;
	enlace+= "?fallo=";
	enlace+= window.btoa(unescape(encodeURIComponent(fallo)));
	enlace+="&tabla=";
	enlace+= window.btoa(unescape(encodeURIComponent(tabla)));
	window.location.assign(enlace)
}


</script>

</body>
</html>