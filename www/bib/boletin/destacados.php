<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="../../fuentes/awesome/css/all.css" rel="stylesheet">
    <link href="../css/grilla.css" rel="stylesheet">

    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script>
	<title>FALLOS DESTACADOS</title>

<style>


@import url('https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap');
@font-face { 
	font-family: "latoregular"; 
	src: url("../../fuentes/latobold/lato-regular-webfont.woff2") format("woff2"), url("../../fuentes/latobold/lato-regular-webfont.woff") format("woff"); 
	font-style: normal; 
	font-weight: normal; 
}

@font-face {
	font-family: "Roboto"; 
	src: url("https://fonts.gstatic.com/s/roboto/v30/KFOlCnqEu92Fr1MmWUlfBBc4.woff2") format("woff2"); 
	font-style: normal; 
	font-weight: 700; 
	unicode-range: U+0-FF, U+131, U+152-153, U+2BB-2BC, U+2C6, U+2DA, U+2DC, U+2000-206F, U+2074, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;  
}

* {
	margin: 0;
	padding: 0;
	box-sizing: border-box;
	font-size: 100%;
	font-family: 'Lato',  sans-serif;
	font-size: 18px;
}

body {
	width: 99.1%;
	margin: 0 auto;
	padding-bottom: 1px;
	background-color: #FFFFFF;
}


.row::after {content: ""; display: table; clear: both; }

.izq {text-align:left; }
.cen {text-align:center; }
.der {text-align:right; }



#main{
	box-shadow: 0px 0px 5px 2px rgb(0 0 0 / 20%);
	border: 2px solid #306296;
	border-radius: 19px;
	padding: 10px 15px 0 15px;
	background-color: white;
	margin-bottom: 10px;
	margin-top:10px;
}

.destaca_item{
	border-bottom: 2px solid #a0a0a0;
	padding:15px 15px;
	
}

.destaca_item:hover{
	background-color: #f5f5f5;
}

div.destaca_item:nth-child(4){
	border-bottom:none;
}

a.desta_tit {
  	color: #1960AB;
  	text-decoration: none;
	display:block;
	text-align:center;
	font-style:20px;
	font-weight:bold;
    padding: 10px;
  text-align: center;
  box-shadow: 0px 2px rgb(150 150 150 / 90%);
  margin-bottom: 2px;
	
}

.declarajurada{
	width:33px;
	height:43px;
}


p {
	font-size: 14px;
	margin: 0px 0px 0px 8px !important;
	font-family: "latoregular" !important;
	color: #555555;
	font-weight: 400;
	line-height: 1.6em;
	word-break: break-word;
}

p.voz {
	font-size: 18px;
	font-weight: bold;
}

</style>
</head>

<body id="esbody">
	

<div class="main" id="main" style="height:550px; overflow:auto;">

	<a class="desta_tit">Sentencias destacadas</a>
    <div id="losDestacados" >
    	
    </div>
    
    

</div><!-- class="main" -->	  


<script type="text/javascript" language="javascript">

window.onload = function(){

	var parametros = "funcion=verDestacados";
		
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/destacados.php',
		type:  'POST',
		beforeSend: function () {
			$("#esRespuesta").html("Buscando, espere por favor...");
			if (response !== null) {response.abort(); }                   
		},
		success: function (response){			
			var resp = response; 
			var r = resp.split("@@");	
			$("#losDestacados").html(resp);
			
		},
               
    });

	

}


</script>
    

</body>
</html>