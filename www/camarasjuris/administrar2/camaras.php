<?php header('Content-Type: text/html; charset=UTF-8'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--<link href="../../fuentes/FontAwesome/fontawesome.css" rel="stylesheet">-->
	<link href="../../fuentes/fontaw/fontawt.css" rel="stylesheet">
	<link href="../../fuentes/minionpro/minion.css" rel="stylesheet">
	<link href="css/base.css" rel="stylesheet">
	<link href="css/menu.css" rel="stylesheet">
	<link href="css/camino.css" rel="stylesheet">
	
	<script type="text/javascript" src="funciones/ajax.js"></script>
	<script type="text/javascript" src="funciones/administrar.js"></script>
	<title>MODELO</title>
	
	<style>
		#main{border:1px solid #EEEEEE; padding:20px; }
	/*	.th_fecha, .th_numero{width:10%; padding:8px; vertical-align:middle; text-align:center; }
		.th_sumarios, .th_subidos{width:8%; vertical-align:middle; text-align:center; }*/

		table{border-collapse:collapse; border-spacing:0; width:100%; border:1px solid #ddd; table-layout:auto; }
		
		th{border-bottom:2px solid #DDDDDD; background-color:#FEFBF3; font-size:12px; }
		
		th, td{line-height:115%; padding:8px; vertical-align:middle; text-align:center; }
		
		td{border:1px dotted #ddd; font-size:15px; }
		
		.th_caratula{text-align:left; padding-left:15px; }
		#lista_table > tbody:nth-child(1) > tr > td:nth-child(3){text-align:left; padding-left:15px; }
		tr:nth-child(even){background-color:#FEFBF3; }
		tr:hover {background-color:#C6FFE2; cursor:pointer }
		
		th{background-color:#F4F4F4 !important; }
		
		.naranja{color:#CC6600; }
		.verde{color:#009933; }
		.rojo{color:#FF0000; }
		
		
		.fallo{padding:20px 25px; border:1px solid #F5F5F5; margin:0 0 0 0; } 
		
		a.neoS{display:block; text-align:right; border:1px solid #59839d; color:#0000FF; padding:5px 10px;  font-size:14px; margin:5px 0; border-left:0; border-right:0; }
		
		.sumario{padding:20px 25px; border:1px solid #f1f1f1; margin:0; }
		
	</style>
	
</head>

<body id="esbody">
<div id="top" class="row"><h1>JURISPRUDENCIA</h1></div><!--top-->	

<div id="menuh" class="menuh">
	<a href="index.php" title="Inicio" target="_self">Inicio</a>
	<a href="carga.php" title="Carga" target="_self" class="activo">Carga</a>
	<a href="/camarasjuris/externo/index.php" title="Consultas" target="_blank">Consultas</a>
	<a href="pautas.php" title="Pautas" target="_blank">Pautas de Sumarización</a>
</div>

<div id="main">
	<h3>CARGA DE DATOS</h3>
	<div id="esTribunal" class="container">
		<div class="row">
			<select id=sTribunal>
				<option value="00">Seleccionar Tribunal</option>
				<option value="1CC1">1º Cámara - Circ: 1</option>
				<option value="1CC2">2º Cámara - Circ: 1</option>
				<option value="1CC3">3º Cámara - Circ: 1</option>
				<option value="1CC4">4º Cámara - Circ: 1</option>
				<option value="1CC5">5º Cámara - Circ: 1</option>
				<option value="1CF1">Cám.Familia - Ci: 1</option>
				<option value="2CC1">1º Cámara - Circ: 2</option>
			</select>
		</div>
	</div>
	
	<div id="menuLista" class="menuh">
		<a href="#">Fallos Cargados:</a>
	</div>
	<div id="encontrados"></div>
	<div id="laLista"></div><!--laLista-->
	<div id="esMostrar"></div>
	
</div>




<script type="text/javascript">

if(window.addEventListener){
	$('sTribunal').addEventListener("change", function(){
		$('encontrados').innerHTML ="";
		borraHijos($('laLista'));
	});
	//$('caratula').addEventListener("keyup", function(){buscaPenal("listar");});
}else if(window.attachEvent){
	//$('numero').attachEvent("onkeyup", function(){buscaPenal("listar");}); 
	//$('caratula').attachEvent("onkeyup", function(){buscaPenal("listar");}); 
}

fallosAa();

function fallosAa(){
	
	var fecha=new Date();
	var aa=fecha.getYear();
	if(aa < 1000){aa+=1900; }
	var desde = aa - 5; //alert(desde);
	var aux = "";
	
	for(i=desde; i < aa+1; i++){
		//Crear elemento A
		var x = document.createElement("A");
		id = "aa" + i;
		x.id = id;
  		var t = document.createTextNode(i);
		x.addEventListener('click', function(){manejaLista(this);});
		x.appendChild(t);
		$('menuLista').appendChild(x);
	}//for
}


function manejaLista(o){
	var aaaa = o.innerText	
	var origen = $('sTribunal').value; //alert(origen); return;
	if(origen=="00"){
		alert("\nSeleccionar Tribunal.\n"); 
		$('sTribunal').focus();
		return;
	}
	listarFS(aaaa,origen,'fecha','asc');
	//buscaFS('',aa,'','','','','','',origen,'listado');
}
</script>
</body>
</html>
