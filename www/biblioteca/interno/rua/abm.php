<!DOCTYPE html>
<html>
<head>
<title>RUA</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="css/base.css" type="text/css" media="all">
<link rel="stylesheet" href="css/formularios.css" type="text/css" media="all">
<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all">
<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/eventos.js"></script>
<script language="javascript" type="text/javascript" src="funciones/abm.js"></script>
<script language="javascript" type="text/javascript" src="funciones/autores.js"></script>
<!--
<script language="javascript" type="text/javascript" src="funciones/editoriales.js"></script>
<script language="javascript" type="text/javascript" src="funciones/abm_ejemplar.js"></script>
-->
<style>
a{cursor:pointer; }
#contenido{padding:0 2%;  }
.container{margin-bottom:30px; }

#sonDatos{margin:auto; width:80%; }

ul#uautores{overflow-y: scroll; height: 100px; padding:0; margin:0; }
ul#uautores{background-color: #34495E; }
ul#uautores li, ul#sAutor li{list-style-type:none; margin:0; padding:0; }

ul#uautores li a{color:#FFFFFF; display:block; padding:5px 5px 5px 20px; }
ul#uautores li a:hover{background-color:#6600FF; }
ul#sAutor li{padding:5px; }
ul#sAutor li a {
    text-decoration: none;
    border-left: 1px solid #FF0000;
    border-right: 1px solid #FF0000;
    padding: 0 3px;
    color: #FF0000;
    margin-left: 10px;
    font-weight: bold;
	}
	
	
#sEditorial{padding:7px 7px 7px 28px; }

#esFec.row div{padding:0 5px; }

#sonDatos, #busInv{display:none; }
</style>

</head>
<body>

<!-- Header -->
<div class="header">
  <h1>My Website</h1>
  <p>With a <b>flexible</b> layout.</p>
</div>

<!-- Navigation Bar -->
<div class="navbar">
  <a onClick='Sabm("altaE")'>Altas</a>
  <a onClick='Sabm("editaE")'>Modificaciones</a>
  <a onClick='Sabm("bajaE")'>Bajas</a>
  <a href="#">Link</a>
  <a href="#">Link</a>
</div>



<div id="contenido">
	<div id="info" class="container"><label>&Uacute;ltimo inventario: </label><span id="infoInv"></span></div>
	
	<div id="busInv" class="container">		
		<div class="row">
			<div class="c20l"><div class="der"><label for="datoInventario">Inventario</label></div></div>
			<div class="c80l"><input id="datoInventario" type="text"></div>
		</div>
		<br>
		<div class="row">
			<div class="c20l"></div>
			<div class="c80l"><div class="cen"><input type="button" value="Buscar" id="botBus">                			
          		<input type="button" value="Cancelar" onClick="cancelaE()"></div></div>
		</div>				
	</div><!--busInv container-->
	
	<div class="container" id="sonDatos">
			
		<div id="esInv" class="row"><label for="inventario">Inventario</label><input id="inventario" type="text"></div>
		<div id="esTit" class="row"><label for="titulo">T&iacute;tulo:</label><input id="titulo" type="text"></div>		
		
		<div class="row"><label for="tomo">Tomo:</label><input id="tomo" type="text"></div>		
		
		<div id="esAut" class="row"><label for="autor">Autor</label><input id="autor" type="text" placeholder="APELLIDO.."></div>	
		<div class="row" id="liautor">
			<div class="c50l"><div id="listaAutor"></div></div>
			<div class="c50l"><ul id="sAutor"></ul></div>	
		</div>		
		
		<div id="esEdi" class="row"><label for="editorial">Editorial</label><input id="editorial" type="text"></div>
		
		
	<!--	<div id="esTem" class="row"><label for="tema">Tema</label><textarea id="tema"  style="height:70px"></textarea></div>-->
		<div id="esObs" class="row"><label for="obs">Observaciones</label><textarea id="obs"  style="height:70px"></textarea></div>
		
		<div id="esFec" class="row">
			<div class="c34l"><label for="paginas">P&aacute;ginas</label><input id="paginas" type="text"></div>
			<div class="c33l"><label for="aaaa">A&ntilde;o</label><select id="aaaa"></select></div>
			<div class="c33l"><label for="isbn">Isbn</label><input id="isbn" type="text"></div>
		</div>
	
		<div class="row" ><div class="cen"><br>
			<input id="abmE" name="Grabar" type="button" value="Grabar" class="boton">
			<!--<input type="button" value="Limpiar" class="boton" onClick="limpiaDatos()" >-->
			<input type="button" value="Cancelar" class="boton" onClick="cancelaE()">
		</div></div>
		
	</div><!--sonDatos container-->
	
	<div id="esRespuesta" class="container"></div>
</div><!--contenido-->


	

	
	
</div><!--contenido-->

<!-- Footer -->
<div class="footer">
  <h2>Footer</h2>
</div>


<script language="javascript" type="text/javascript">
limpiaE(); //abm.js
$('inventario').disabled = true;

$('datoInventario').onkeypress=soloNumeros;
$('titulo').onkeypress = letrasyNumeros;


$('editorial').onkeypress = soloLetras;
$('editorial').onkeyup = function(){
	if($('ManejaAutor')){cancelaAutor();} //autores.js
	/*$('sEditorial').innerHTML = "";
	var e = $('editorial').value.trim();
	var le = e.length; 
	if(le>0){buscaEditorial("listar",e); }	
	else{$('listaEditoriales').innerHTML = ""; }*/
}

$('autor').onkeypress = soloLetras;
$('autor').onkeyup = function(){		
//if($('ManejaEditorial')){cancelaEditorial();} //editoriales.js
	var a = $('autor').value;
	var la = a.length; 
	if(la>0){
		$('autor').value = a;
		buscarA(a,"listarA","autor");	//autores.js
	}else{borraHijos($('listaAutor')); }
}
	
buscaE("","","","","","","","","","info");



function confirmaBorra(idE){
	if(idE>0){
		var r = confirm("ATENCION: \nDesea Borrar el Ejemplar?.\n");
 		if(r==true){abmE(idE,"","","","","","","","","siBorra"); }
  		else{alert("\nNOOOOO.\n"); }
 	}else{//(idE>0)
		alert("\nERROR GRAVE: no existe idE en función confirmaBorra.\n");
	}//(idE>0)
}

/*$('botBus').onclick = function(){
	var inv = $('datoInventario').value; //alert(inv);
	if(inv>0){
		buscaE('',inv,'','','','','','','','editaE');
	}
}
*/
</script>
</body>
</html>
