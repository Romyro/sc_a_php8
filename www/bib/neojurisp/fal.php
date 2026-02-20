<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
$fallo = $tabla = "";
if( isset($_GET["fallo"]) ){
	if( $_GET["fallo"] != "" ) { $fallo = base64_decode($_GET["fallo"]); }
}
if( isset($_GET["tabla"]) ){
	if( $_GET["tabla"] != "" ) { $tabla = base64_decode($_GET["tabla"]); }
}

//echo "fallo: ".$fallo."<br>Tabla: ".$tabla; //exit;
$fallo = 67199326;
$fallo = 10000002770;
$tabla = "sc";
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">    
    <link href="css/base.css" rel="stylesheet">  
    <link href="css/grilla.css" rel="stylesheet">    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script> 
	<title>Fallo</title>

<style>
#esbody { 
	width:90%;
	margin:1px auto; 
}

p {
  text-align: justify;
  margin: 5px 0;
  padding: 5px 0;
}	
</style>
</head>
<body id="esbody">
    
<script>
//var fallo = '<?php echo $fallo; ?>';
//var tabla = '<?php echo $tabla; ?>'; //alert(ta);
if ( fallo != "" && tabla != "" ) {
	var parametros = "funcion=soloFal";
	parametros+= "&tabla=" + encodeURIComponent(tabla);	
	parametros+= "&fallo=" + encodeURIComponent(fallo);	
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/fal.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }                   
		},
		success: function (response){			
			var resp = response;
			document.getElementById("esbody").innerHTML = resp;
			limpiarTags("esbody");		
		},			   
	});	
}; 


function limpiarTags(id){	
	var o = document.getElementById(id);	
	var aux = o.getElementsByTagName("*");						
	  for(var i = 0; i < aux.length; i++){
		  aux[i].removeAttribute('style');
		  aux[i].removeAttribute('class');
		  aux[i].removeAttribute('lang');
		  aux[i].removeAttribute('align');
	  }	
	var txtF = o.innerHTML;
	
	txtF  = txtF.replace(/þÿ/g, '');
	txtF  = txtF.replace(/\u00FE\u00FF/g, '');
	txtF  = txtF.replace(/\u00fe\u00ff/g, '');
	// Comillas UNICODE - UTF8
	txtF  = txtF.replace(/['"`]/g, '"');
	txtF  = txtF.replace(/\u0027/g, '"');
	txtF  = txtF.replace(/\u0022/g, '"');
	txtF  = txtF.replace(/\u2018/g, '"');
	txtF  = txtF.replace(/\u2019/g, '"');
	txtF  = txtF.replace(/\u201C/g, '"');
	txtF  = txtF.replace(/\u201D/g, '"');
	txtF  = txtF.replace(/\u201A/g, '"');
	txtF  = txtF.replace(/\u201E/g, '"');
	
	txtF = txtF.replace(/'\u2022'/g, '-');
	// Nº UNICODE - UTF8
	//txtF  = txtF.replace(/\u004e\u00ba/g, 'N&deg;');
	
	// Comillas ASCII
	
	txtF  = txtF.replace(/'&#x0027'/g, '"');
	
	txtF  = txtF.replace(/'&#254;&#255;'/g, '"');
	txtF  = txtF.replace(/'&#x0022'/g, '"');
	txtF  = txtF.replace(/'&#x2018'/g, '"');
	txtF  = txtF.replace(/'&#x2019'/g, '"');
	txtF  = txtF.replace(/'&#x201C'/g, '"');
	txtF  = txtF.replace(/'&#x201D'/g, '"');
	txtF  = txtF.replace(/'&#x201A'/g, '"');
	txtF  = txtF.replace(/'&#x201E'/g, '"');
	txtF  = txtF.replace(/'&#x201E'/g, '"');
	// Nº ASCII
	//txtF  = txtF.replace(/'&#78;&#186;'/g, 'N&deg;');
	txtF = txtF.replace(/'&#8226;'/g, '-');
	
	
	txtF = txtF.replace(/'&bull;'/g, '-');
	txtF = txtF.replace(/•/g, '-');
	
	// tag <h1>
	txtF  = txtF.replace(/<h1/g, '<p');
	txtF  = txtF.replace(/<\/h1/g, '</p');
	
	// tag <meta>
	var me = new RegExp('<'+'meta'+'[^><]*>|<.'+'meta'+'[^><]*>','g');
	txtF  = txtF.replace(me, '');
	// tag <font>
	var fo = new RegExp('<'+'font'+'[^><]*>|<.'+'font'+'[^><]*>','g');
	txtF  = txtF.replace(fo, '');
	// tag <span>
	var sp = new RegExp('<'+'span'+'[^><]*>|<.'+'span'+'[^><]*>','g');	
	txtF  = txtF.replace(sp, '');	
	// tag <ol>
	var ol = new RegExp('<'+'ol'+'[^><]*>|<.'+'ol'+'[^><]*>','g');	
	txtF  = txtF.replace(ol, '');	
	// tag <ul>	  
	var ul = new RegExp('<'+'ul'+'[^><]*>|<.'+'ul'+'[^><]*>','g');	
	txtF  = txtF.replace(ul, '');	
	// tag <li>	  
	var li = new RegExp('<'+'li'+'[^><]*>|<.'+'li'+'[^><]*>','g');	
	txtF  = txtF.replace(li, '');	
	// tag <table>
	var tab = new RegExp('<'+'table'+'[^><]*>|<.'+'table'+'[^><]*>','g');		
	txtF  = txtF.replace(tab, '');	
	
	var espacios = new RegExp('&nbsp;','g');
	txtF  = txtF.replace(espacios, '');	
	
	var espacios2 = new RegExp('<p>[\s]','g');
	txtF  = txtF.replace(espacios2, '');		
	document.getElementById(id).innerHTML = txtF;
	/*	
	var pie = txtF.search('id="pie"');
	if(pie > 0 ){$("#pie").remove(); }
	*/
	/*
	// tag <style>
	var st = new RegExp('<'+'style'+'[^><]*>|<.'+'style'+'[^><]*>','g');
	document.getElementById(id).innerHTML = document.getElementById(id).innerHTML.replace(st, '');
	*/


}
</script>




</body>
</html>