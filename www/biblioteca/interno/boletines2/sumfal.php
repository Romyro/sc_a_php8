<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
//$fallo = $tabla = "";
//if( isset($_GET["fallo"]) ){
//	if( $_GET["fallo"] != "" ) { $fallo = base64_decode($_GET["fallo"]); }
//}
//if( isset($_GET["tabla"]) ){
//	if( $_GET["tabla"] != "" ) { $tabla = base64_decode($_GET["tabla"]); }
//}
//
//// echo "fallo: ".$fallo."<br>Tabla: ".$tabla; exit;
///*$fallo = 67199326;*/
//$fallo = 10000002770;
//$tabla = "sc";
?>

<?php


//echo $_SERVER['SERVER_NAME'];
$Ip = "";
function getRealIpAddr(){
	$ip = ""; 
  	if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
    	$ip=$_SERVER['HTTP_CLIENT_IP']; // share internet
  	} elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    	$ip=$_SERVER['HTTP_X_FORWARDED_FOR']; // pass from proxy
  	} else {$ip=$_SERVER['REMOTE_ADDR']; }
  	
	//return $ip; 
	//$ip="155.555.965.526";
  	if($ip!=""){
  		$Ip = explode('.', $ip);
  		if($Ip[0]==10){return $ip; }
		else{return ""; }
	}else{return ""; }
}

$Ip=getRealIpAddr();
if($Ip==""){echo ""; exit; }
?>

<!DOCTYPE html>
<html lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" >
   <!-- <link href="css/sumfal.css" rel="stylesheet">  
    <link href="css/grilla.css" rel="stylesheet">-->
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script>
    
	<!--<script src="https://cdn.jsdelivr.net/gh/assisfery/SocialShareJS@1.4/social-share.min.js"></script>    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/assisfery/SocialShareJS@1.4/social-share.min.css">

    <script src="https://cdn.jsdelivr.net/gh/davidshimjs/qrcodejs/qrcode.min.js"></script>
-->  
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>	
    <script src="topdf/jspdf.umd.js"></script>
    <script src="topdf/jspdf.plugin.autotable.js"></script>
<!--	<script src="funciones/sumfal.js"></script> --> 
   <script src="topdf/apdf.js"></script>
  
 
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

table#elFallo{
	border: 1px solid #ddd;
}

table#elFallo tbody tr td {
	padding: 8px 10px 8px 30px;
	border: 1px solid #ddd;
}

table#elFallo tbody tr td #qrcode{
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

@media only screen and (max-width: 600px) {
	
	* { font-size: 14px !important; }
	
	#elFallo,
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


</style>

</head>

<body id="esbody">

	<div id="header">
    	<div class="row">
			<div class="c20" id="logo"><!--<img src="images/logo_bib.png" alt="Biblioteca">--></div>
    		<div class="c80"></div>    
		</div>  
    </div><!--id="header"-->
	
    <div class="linea"></div>
<!--
Todos los botones: 
	share, facebook, twitter, pinterest, linkedin, messenger, whatsapp, viber, telegram, tumblr, reddit, pocket, email, sms 
-->
<!--
<div class="ss-box ss-shadow ss-responsive" data-ss-content="false" data-ss-social="share, facebook, twitter, pinterest, linkedin, whatsapp, telegram, tumblr, reddit, pocket, email"></div>

-->	<div id="contenedor">
   		
        <div id="paraCelular">
        	<div class="row"><div class="c100 cen"><div id="qrcode2"></div></div></div>
            <div id="laCausaCelular"></div>
        </div>
        
        <table id="elFallo" width="100%"></table>
        
        
        
        <div class="topnav">
            <a id="b_F2Pdf" href="javascript:void(0)" onClick="aPdfFal()"><i class="fa-solid fa-file-pdf"></i> Fallo</a>
            <div class="topnav-right">
                <a href="javascript:void(0)" onclick="aPdfSum()"><i class="fa-solid fa-file-pdf"></i> Sumarios</a>
            </div>
        </div>
       
      	<div class="row"><div class="c100" id="elFallo"></div></div>
        <div class="cont_ifrm">
        	<iframe id="ifrm"></iframe>
        </div>
 
</div> <!--id="contenedor"-->
	
    
<script>

$(function() {
	// Obtener la cadena de consulta de la URL
	var queryString = window.location.search;
	
	// Crear un objeto URLSearchParams para analizar la cadena de consulta
	var params = new URLSearchParams(queryString); 
	// Obtener el valor del id
	var id = params.get('id');
	
	// Verificar si los parÃ¡metros estÃ¡n presentes
	if (id === null ) {
		console.log("No se encontró el parámetro id en el enlace URL.");
	} else {
		console.log("id = " + id);
		
		verFallo(id);
	}
	
});


function verFallo(id){	
	var parametros = "funcion=verFallo";
	parametros+= "&id=" + encodeURIComponent(id);

	aj_verFal = $.ajax({	
        data: parametros,
        url: 'topdf/apdf.php',
        type: 'POST',
        beforeSend: function () {	
			//$("#modalTop").html("Buscando...");		
			//$("#modalBody").html(espere); 
        },
        success: function (response) {
            var resp = $.trim(response);
            //var re = resp.split("@@");
			
			$("#elFallo").append(resp);
			
        }
    });
}



/*// Obtener la cadena de consulta de la URL
var queryString = window.location.search;

// Crear un objeto URLSearchParams para analizar la cadena de consulta
var params = new URLSearchParams(queryString);

// Obtener los valores de los parámetros fallo, sumario y accion
var fallo = params.get('fallo');
var tabla = params.get('tabla');

// Verificar si los parámetros están presentes
if (fallo === null && sumario === null && accion === null) {
    console.log("No se encontraron los parámetros 'fallo', y 'tabla' en la URL.");
} else {
	fallo = atob(fallo);
	tabla = atob(tabla);
	
    console.log("Valor de 'fallo':", fallo);
    console.log("Valor de 'tabla':", tabla);
	
	
	
	
	var w = window.location.href;
	
	var qrcode = new QRCode("qrcode", {
    	text: w,
    	width: 120,
    	height: 120,
    	colorDark : "#000000",
    	colorLight : "#ffffff",
    	correctLevel : QRCode.CorrectLevel.H
    });
	
	var qrcode2 = new QRCode("qrcode2", {
    	text: w,
    	width: 170,
    	height: 170,
    	colorDark : "#000000",
    	colorLight : "#ffffff",
    	correctLevel : QRCode.CorrectLevel.H
    });
	
}

*/



</script>




</body>
</html>