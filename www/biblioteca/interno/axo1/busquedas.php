<?php header ('Content-type: text/html; charset=utf-8'); ?>
<html>

<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>BIBLIOTECA - ANEXO</title>

<link rel="stylesheet" href="css/busquedas.css" type="text/css" media="all">
<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all">

<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/menus.js"></script>
<script language="javascript" type="text/javascript" src="funciones/ejemplares.js"></script>
<style>

#sBusqueda, #sTipo, #sEditorial{width:90%; border:0.5px solid #000000; }
#esBusqueda{margin:10px 0; }

#dato{width:89.1%; border:0.5px solid #000000; padding-left:0.9%; }
.boton{width:30%; }

.titulo, .unidad{padding:4px 0 4px 5px; border-bottom:1px DOTTED #F1F1F1; }
.titulo{font-weight:bold; line-height:150%; padding:5px 0 5px 5px; font-size:17px; border-bottom:1px dotted #F1F1F1 }
.unidad, .renglon{/*font-size:87.5%; font-size:11px;*/ }
.renglon{padding:5px 5px 5px 5px; border-bottom:1px dotted #F1F1F1; }
.renglon label{/*font-size:75%; */font-weight:normal; }

.trabajo{/*font-size:68.8%;*/ font-weight:normal; }
.trabajo{text-align:right; border:1px solid #FAF9F9; padding:3px 13px 3px 1px; }

.ejemplar{text-align:justify; padding:5px 0px 0px 0px; border-right:1px solid #F1F1F1; border-left:1px solid #F1F1F1; }

.indice{margin:0px 0 0px 0px; padding:0px 0px; /*border-top:1px solid #F9E5E1; */}
.separaIn{margin:0px 0 5px 0px; padding:0px 0px; border-bottom:2px solid #F9E5E1; height:0px; }
.indice:first-child{}
.indice > .renglon{padding-left:10px; }
.indice > .renglon b{padding:0; }

#esRespuesta{padding-right:0px; border-bottom:2px solid #F1F1F1; }
#esRespuesta .coincidencias{padding:5px 0 8px 5px; border-bottom:1px solid #B83E22; }

.trabajo{
background-attachment: scroll;
background-clip: border-box;
background-color: #FEF7F5;
background-image: none;
background-origin: padding-box;
background-position: 0 0;
background-repeat: repeat;
background-size: auto auto;
border-top:1px solid #B83E22;
border-bottom:1px solid #DCDCDC;
}

.subcolumns .c89l{text-align:justify; }
.subcolumns .c11r .der {padding:0 5px 0 10px; font-weight:bold;}
.subcolumns .c89l .intitulo{padding-right:10px; font-weight:bold; border-right:2px solid #F1F1F1; /*font-size:87.5%; */ }
.subcolumns .c89l .normal{padding-right:12px; /*font-size:87.5% */}

.subcolumns div.c11r {vertical-align:middle; }
.renglon div.subcolumns{display:table; }
.der{text-align:right; }


.mzapata{color:#F00; font-weight:bold; text-align:right !important; }


</style>

</head>
<body> 
<div id="menuD" class="fixed"></div>
<a name="arriba" id="arriba"></a>	
<div id="top">	
	<img src="/biblioteca/interno/axo1/images/logo.png">
	<div id="menuH"></div>
</div><!--top-->


<div id="cuerpo">

<div id="contenido">
	
	<div id="esBusqueda" style="display:block; ">	
		<div id="dTip" class="subcolumns">
			<div class="c20l"><div class="subcr"><label>Tipo: </label></div></div>
			<div class="c80r"><div class="subcl">
				<select id="sTipo" name="sTipo">
					<option value="all">Todo: Leyes, Libros y Revistas </option>
					<option value="ley">Leyes</option>
					<option value="libro">Libros</option>				
					<option value="revista">Revistas</option>
				</select>
			</div></div>
		</div><!--id="dTip"-->
	
		<div id="dOpcion" class="subcolumns">
			<div class="c20l"><div class="subcr"><label>Buscar Por: </label></div></div>
			<div class="c80r"><div class="subcl">
				<select onChange="cbiaBusqueda()" id="sBusqueda" name="sBusqueda">
					<option value="todo">Autor, T&iacute;tulo, Tema</option>
					<option value="autor">Autor</option>
					<option value="titulo">T&iacute;tulo</option>
					<option value="tema">Tema</option>		
					<option value="inventario">Inventario</option>
					<option value="ubicacion">Ubicaci&oacute;n</option>
				</select></div></div>
		</div><!--id="dOpcion"-->	
		
		<div id="dEditorial" class="subcolumns">
			<div class="c20l"><div class="subcr"><label>Editorial: </label></div></div>
			<div class="c80r"><div class="subcl" id="sonEditoriales"></div></div>			
		</div><!--id="dColeccion"-->
		
		
		<div id="dDat" class="subcolumns">
			<div class="c20l"><div class="subcr"><label>Dato: </label></div></div>
			<div class="c80r"><div class="subcl"><input type="text" id="dato"></div></div>
		</div><!--id="dDat"-->
			
		<div id="dBotBus" class="subcolumns">
			<div class="c20l"><div class="subcr"> &nbsp; </div></div>
			<div class="c80r"><div class="subcl">
				<input type="button" onClick="validarB()" class="boton" value="Buscar" id="botBus">	  
				<input type="button" onClick="limpiarBus()" class="boton" value="Limpiar" id="botLimp">
			</div></div>
		</div><!--dBotBus-->	
		
	</div><!--esBusqueda-->
	
	<div id="esRespuesta"></div>
</div><!--contenido-->

	<div id="pie">&nbsp;</div>
</div><!--cuerpo-->
<a name="abajo" id="abajo"></a>

<script>
window.onload = function(){	
	menus();//menus.js
	verEditoriales();
	$('mh1').className = "active";
	$('dato').focus();
	$('dato').onkeyup = function(event){
		var evento = window.event || event; //alert(evento);
		var tecla = evento.charCode || evento.keyCode; // alert("tecla: " + tecla); return;
		if(tecla==13){validarB(); }
	}
	
}();

function verEditoriales(){
	var parametros = "funcion=bEditorial";
	parametros+= "&accion=seleccion"
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		var url = "funciones/abm.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			//$can."@@".$e
			var resp = ajax.responseText; //alert(resp); //return;
			//resp = resp.trim();
			$('sonEditoriales').innerHTML = resp.trim();
			/*var r = resp.split("@@");
			if(accion=="listar"){			
				if(r[0]==0){
					var enlace = ""
					enlace='<a ';
					enlace+= 'onclick="setEditorial(\'altaEdit\',\'' + dato + '\')">';
					enlace+= 'Agregar Editorial</a>';
					$('listaEditoriales').innerHTML = enlace;
				}else{$('listaEditoriales').innerHTML = r[1]; }
			}
			*/
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 	

}


function cbiaBusqueda(){
	var campo = $('sBusqueda').value;
	campo = campo.toLowerCase();	
	$('dato').focus();	
	return;	
}

function desdeLink(campo,dato){
	$('sTipo').value = "all";
	$('sBusqueda').value = campo;
	$('dato').value = dato;
	$('sEditorial').value = "0";
	//Sacar coma que separa apellido de nombre
	if(campo=="autor"){dato = dato.replace(/,/g, ""); }
	borraHijos($('esRespuesta'));	
	validarB();
}

function cbiaEditorial(){}


function validarB(){
	var dato = $('dato').value;
	dato = dato.trim();	
	var editorial = $('sEditorial').value;
	
	if(dato=="" && editorial=="0"){
		alert("\nERROR: Ingresar Dato.\n\n");
		$('dato').focus();
		return;
	}else{		
		//ld = dato.length;
		//if(ld<0){
			//$('dato').focus();
			//return false; 
		//}
		var campo = $('sBusqueda').value;
		var tipo = $('sTipo').value;
		var fila = 0;
		var contador = 0;
		var accion = "doctrina";
		buscar(accion,tipo,campo,dato,fila,contador,editorial);		
	}	
}

function limpiarBus(){
	$('menuD').style.display = "none";
	borraHijos($('esRespuesta'));	
	$('dato').value = "";
	$('sTipo').value = "all";
	$('sBusqueda').value = "todo";
	$('sEditorial').value = "0";
	$('dato').focus();
}

</script>


<script language="javascript" type="text/javascript">
	var sb = '<? echo $_GET[sbusqueda]; ?>';
	var d = '<? echo $_GET[dato]; ?>';	
	if(sb!="" && d!=""){
		$('sBusqueda').value = sb;
		$('dato').value = d;
		validarB();
	}
</script>

</body>
</html>
