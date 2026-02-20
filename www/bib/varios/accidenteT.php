<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
?>



<!DOCTYPE html>
<html lang="es">
<head>
	<title>Accidente de Tránsito</title>
	
    <meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="css/grilla.css" rel="stylesheet"> 
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script>
<style>
* {
	margin: 0;
	padding: 0;
	box-sizing: border-box;
	font-size: 100%;
	font-family: Arial, Helvetica, sans-serif
	/*font-size: 18px;*/
}

body {
	width: 100%;	
	background-color: #FFFFFF;
}

::before, ::after {box-sizing:inherit; }

#main{
	width:95%;
	margin:20px auto;
	padding: 20px 5px 20px 5px;
}

h1{
	display: block;
	font-size: 2em; 		/* 32 px */
} 		

h2{
	font-size: 1.5em;		/* 24 px */ 
	margin-top: 0.83em;
}

.row::after {content: ""; display: table; clear: both; }

.izq {text-align:left; }
.cen {text-align:center; }
.der {text-align:right; }
.jus {text-align:justify }

#losSumarios { 
	padding: 20px;
}

#losSumarios .ficha{
	padding: 30px;
	margin-bottom: 10px;	
	border-top: 1px dotted #666;
}

#losSumarios .ficha .linea {
	padding: 10px 0 0 0;
}

#losSumarios .ficha .lineaT {
	padding: 10px 0 10px 0;
}

#losSumarios .ficha .lineaF {
	padding: 5px 0 0 0;
	font-size: 15px;	
}

#losSumarios .ficha .causa {
	font-size: 14px;
}

#losSumarios .ficha .lineaF .eti {
	font-size: 13px;
	font-weight: bold;
	padding-right: 10px;
	color: #515151;
}


#losSumarios .ficha .linea a.linkFallo {
  text-decoration: none !important;
  padding: 7px 25px;
  border: none;
    border-top-width: medium;
    border-top-style: none;
    border-top-color: currentcolor;
    border-left-width: medium;
    border-left-style: none;
    border-left-color: currentcolor;
  box-shadow: 0 3px #CCC;
  box-shadow: 2px 2px 4px 0px #CCCCCC;
  border-top: 1px solid #DADADA;
  border-left: 1px solid #DADADA;
  transition: .5s;
  border-radius: 5px;
  
	color: #3b8399;
	
}

#losSumarios .ficha .linea a.linkFallo:hover {
	background-color: #93c9db;	
}

#losSumarios .ficha .linea a.linkFallo .lft { 
	padding: 0 0 0 10px;
}
</style>
</head>

<body id="esbody">
	<div id="main">
        <h1>Accidente de Tránsito - Causalidad</h1>
        <div id="losSumarios">Espere...</div>
	</div>
<script>
accidenteT();
function accidenteT(){
	
	var parametros = "funcion=accidenteT";
	
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/buscar.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }     
			//$("#can_materias").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');                   
		},		
		success: function (response){			
			var resp = $.trim(response);
//			if ( resp != "" ) {
//				var re = resp.split("@@");
//				if ( re[0] > 0 ) { $("#can_materias").html(re[0]); }
//				else  {$("#can_materias").html(''); }
//				$("#lasMaterias").html(re[1]);
//			}
			$("#losSumarios").html(resp)
		}
	});
}


</script>
</body>



</html>