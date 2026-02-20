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
<!--<script language="javascript" type="text/javascript" src="funciones/autores.js"></script>

<script language="javascript" type="text/javascript" src="funciones/editoriales.js"></script>
<script language="javascript" type="text/javascript" src="funciones/abm_ejemplar.js"></script>
-->

<style>
a{cursor:pointer; }
#contenido{padding:0 2%;  }
.container{margin-bottom:30px; }
</style>
</style>

</head>
<body>

<!-- Header -->
<div class="header">
  <h1>BUSQUEDA</h1>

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
	
	
	<div class="container" id="sonDatos">
			
		<div id="esInv" class="row"><label for="inventario">Inventario</label><input id="inventario" type="text"></div>
		<div id="esTit" class="row"><label for="titulo">T&iacute;tulo:</label><input id="titulo" type="text"></div>		
		
		<div id="esAut" class="row"><label for="autor">Autor</label><input id="autor" type="text" placeholder="APELLIDO.."></div>	
		<div class="row" id="liautor">
			<div class="c50l"><div id="listaAutor"></div></div>
			<div class="c50l"><ul id="sAutor"></ul></div>	
		</div>		
		
		<div id="esEdi" class="row"><label for="editorial">Editorial</label><input id="editorial" type="text"></div>
		
		
		<div id="esTem" class="row"><label for="tema">Tema</label><textarea id="tema"  style="height:70px"></textarea></div>
		<div id="esObs" class="row"><label for="obs">Observaciones</label><textarea id="obs"  style="height:70px"></textarea></div>
		
		<div id="esFec" class="row">
			<div class="c34l"><label for="paginas">P&aacute;ginas</label><input id="paginas" type="text"></div>
			<div class="c33l"><label for="aaaa">A&ntilde;o</label><select id="aaaa"></select></div>
			<div class="c33l"><label for="isbn">Isbn</label><input id="isbn" type="text"></div>
		</div>
	
		<div class="row" ><div class="cen"><br>
			<input id="b_busca" type="button" value="Buscar" class="boton" onClick="validaBusca()">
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
//$('inventario').disabled = true;

$('inventario').onkeypress=soloNumeros;
$('titulo').onkeypress = letrasyNumeros;


function validaBusca(){
	var accion = "paraPrestar";
	var inv = $('inventario').value.trim();
	var tit = $('titulo').value.trim();
	var aut = $('autor').value.trim();
	
	if(inv!="" || tit!="" || aut!=""){ 
		buscaE("",inv,tit,aut,"","","","","",accion);
	//	buscaE(idE,inv,tit,aut,edi,aaa,pag,isb,obs,accion)
	}	
		
}
/*

$('editorial').onkeypress = soloLetras;
$('editorial').onkeyup = function(){
	if($('ManejaAutor')){cancelaAutor();} //autores.js
	/*$('sEditorial').innerHTML = "";
	var e = $('editorial').value.trim();
	var le = e.length; 
	if(le>0){buscaEditorial("listar",e); }	
	else{$('listaEditoriales').innerHTML = ""; }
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

*/
</script>
</body>
</html>
