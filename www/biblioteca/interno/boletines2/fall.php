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
	<link href="topdf/apdf.css" rel="stylesheet">  
	<link href="topdf/grilla.css" rel="stylesheet">
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script>
    
	<script src="https://cdn.jsdelivr.net/gh/assisfery/SocialShareJS@1.4/social-share.min.js"></script>    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/assisfery/SocialShareJS@1.4/social-share.min.css">

    <script src="https://cdn.jsdelivr.net/gh/davidshimjs/qrcodejs/qrcode.min.js"></script>
  <!--
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>	
    <script src="topdf/jspdf.umd.js"></script>
    <script src="topdf/jspdf.plugin.autotable.js"></script>
	<script src="topdf/sumfal.js"></script>  
   <script src="topdf/apdf.js"></script>-->
  
 
	<script>if (!window.Promise) window.Promise = {prototype: null}; // Needed for jspdf IE support</script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.0/jspdf.umd.min.js"></script>
    <script>if (!window.jsPDF) window.jsPDF = window.jspdf.jsPDF</script>
    
    <script src="topdf/faker.min.js"></script>
    <script src="topdf/jspdf.plugin.autotable.js"></script>

<title>TODO</title>

<style>
</style>

</head>

<body id="esbody">
	
    <div class="linea"></div>
<!--
Todos los botones: 
	share, facebook, twitter, pinterest, linkedin, messenger, whatsapp, viber, telegram, tumblr, reddit, pocket, email, sms 
-->
	

	<div class="contenedor">
   		<table>
        	<tr>
            	<td width="80%"><div class="ss-box ss-shadow ss-responsive" data-ss-content="false" data-ss-social="share, facebook, twitter, pinterest, linkedin, whatsapp, telegram, tumblr, reddit, pocket, email"></div></td>
                <td width="20%" class="der">
                    	<a href="javascript:void(0)" onclick="aPdfFallo()" class="ss-btn ss-btn-topdf"><i class="fa-regular fa-file-pdf"></i></a>            
                </td>
            </tr>
        </table>
        
        <div id="paraCelular">
        	<div class="row"><div class="c100 cen"><div id="qrcode2"></div></div></div>
            <div id="laCausaCelular"></div>
        </div>
        
        <div id="losDatos"></div>

 
</div> <!--class="contenedor"-->

    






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
		document.title = "Fallo " + id;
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
			
			$("#losDatos").append(resp);
			armarQr();
        }
    });
}


function armarQr(){
// Leer direcciÃ³n web		
		var w = window.location.href;
		
		// Crear qr para pantalla PC y celular
		var qrcode = new QRCode("qrcode", {
			text: w,
			width: 120,
			height: 120,
			colorDark : "#000000",
			colorLight : "#ffffff",
			correctLevel : QRCode.CorrectLevel.H
		});
		/*
		var qrcode2 = new QRCode("qrcode2", {
			text: w,
			width: 170,
			height: 170,
			colorDark : "#000000",
			colorLight : "#ffffff",
			correctLevel : QRCode.CorrectLevel.H
		});	*/
}

function aPdfFallo(){
	var doc = new jspdf.jsPDF('portrait', 'px', 'a4');
	
	var finalY = doc.lastAutoTable.finalY || 1; 

	doc.autoTable({ 
		startY: finalY + 20,
		html: '#elFallo',
    	styles: { cellPadding: 3, fontSize: 11 },
		theme: 'plain', 
	})
	
	finalY = doc.lastAutoTable.finalY; 	//alert(finalY); return;
	
	doc.autoTable({
    	startY: finalY + 20,
    	html: '#elTexto',
    	styles: { cellPadding: 3, fontSize: 10 },
		theme: 'plain',
  	})
	 
  	var fileSum = document.title + ".pdf";
	doc.save(fileSum);
 	return;
}






</script>




</body>
</html>