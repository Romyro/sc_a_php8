<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>BIBLIOTECA - ANEXO</title>
<!--<link rel="stylesheet" href="css/print.css" type="text/css" media="print">
<link rel="stylesheet" href="css/pantalla.css" type="text/css" media="all">-->
<link rel="stylesheet" href="css/base.css" type="text/css" media="all">
<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all">

<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/menus.js"></script>
<script language="javascript" type="text/javascript" src="funciones/ejemplares.js"></script>
<!--<script language="javascript" type="text/javascript" src="funciones/eventos.js"></script>
<script language="javascript" type="text/javascript" src="funciones/bmz.js"></script>
<script language="javascript" type="text/javascript" src="funciones/vertodos.js"></script>
-->
</head>

<body>
<!-- For non-visual or non-stylesheet-capable user agents -->
<div id="mainlink"><a href="#main">Skip to main content.</a></div>

<div id="header">
  <div class="left"> <p>BIBLIOTECA MART&Iacute;N ZAPATA<br>Anexo Calle San Mart&iacute;n</p></div>
  <div id="menuH" class="subheader"></div>
</div>

<!-- ======= Left Sidebar ======== -->
<div id="sidebar"><div id="menuizq"></div></div>

<!-- ======== Main Content ======== -->
<div id="main">
<a name="arriba" id="arriba"></a>
<h1 id="tituloppal" class="naranja">EJEMPLARES</h1>

<div id="info">
	<label>&Uacute;ltimo Sumario Cargado: </label><label id="infoInv"></label> -	<label>&Uacute;ltima Ubicaci&oacute;n Cargada: </label><label id="infoUbi"></label>
</div>

<!--<div id="sinUbicacion"></div>-->


<div id="cargaAutor">	
	<div id="dApe" class="subcolumns">
		<div class="c100l"><div class="subcl"><label>Apellido/s: </label><input id="apellido" type="text" maxlength="49" ></div></div>		
	</div><!--id="dApe"-->		
	<div id="dNom" class="subcolumns">
		<div class="c100l"><div class="subcl"><label>Nombre/s: </label><input id="nombre" type="text" maxlength="199" ></div></div>
	</div><!--id="dNom"-->			
	<div id="dBotA" class="subcolumns">
		<div class="c100l"><div class="subcr" style="text-align:center; ">
          <input id='abmAutor' type='button' value='Grabar' class="boton" onClick="altaA()" >			
          <input id="bLimpiaA" type="button" value="Limpiar" class="boton" onClick="limpiaA()" >
		  <input id="bVolver" type="button" value="Volver" class="boton" onClick="cancelaA()">
		</div></div>
	</div>	
</div><!--cargaAutor-->

<div id="cargaEditorial">	
	<div class="subcolumns">
		<div class="c100l"><div class="subcl"><label>Editorial </label><input id="editorial" type="text"></div></div>		
	</div>	
	<div id="dBotE" class="subcolumns">
		<div class="c100l"><div class="subcr" style="text-align:center; ">
          <input id='abmEditorial' type='button' value='Grabar' class="boton" onClick="altaE()" >			
          <input id="bLimpiaE" type="button" value="Limpiar" class="boton" onClick="limpiaE()" >
		  <input id="bVolver" type="button" value="Volver" class="boton" onClick="cancelaE()">
		</div></div>
	</div>
	<!--<div id="coincidenciasA"></div><div id="listaAutores"></div>-->
</div><!--cargaAutor-->

<div id="esBMZ">
	<div id="dInv" class="subcolumns">
		<div class="c100l"><div class="subcl">
			<label>Inventario en Mart&iacute;n Zapata</label><br>
				<input id="invenMZ" type="text"><br>
				<div id="dAnt"></div>
		</div></div>				
	</div><!--id="dInv"-->		
</div><!--esBMZ-->

<div id="listaEjemplares"></div>	

<div id="sonEjemplares">
	<div id="dInve" class="subcolumns">
		<div class="c100l"><div class="subcl">
			<label>Inventario</label><br>
			<input id="inventario" type="text">
		</div>
		</div>		
	</div><!--id="dInv"-->	
	
	<div id="dTip" class="subcolumns">
		<div class="c100l"><div class="subcl"><label>Tipo</label>
			<br><select id="tipo"><option value="libro">Libro</option><option value="Ley">Ley</option><option value="Revista">Revista</option></select></div></div>
	</div><!--id="dTip"-->
	
	<div id="dTit" class="subcolumns">
		<div class="c100l"><div class="subcl"><label>T&iacute;tulo</label><br><textarea id="titulo" cols="" rows="2" class="campo"></textarea></div></div>
	</div><!--id="dTit"-->		
	
	<div id="dTem" class="subcolumns">
		<div class="c100l"><div class="subcl"><label>Tema</label><br><textarea id="temar" cols="" rows="2" class="campo"></textarea></div></div>
	</div><!--id="dTem"-->		
	
	<div id="dDir" class="subcolumns">
		<div class="c100l"><div class="subcl"><label>Director/s</label><br><input id="direc" type="text" class="campo" ></div></div>
	</div><!--id="dDir"-->		
	<div id="dbusD" class="subcolumns">
		<div class="c50l"><div class="subcl"><div id="listadoApeD"></div></div></div>
		<div class="c50r"><div class="subcl"><ul id="SeleccionApeD"></ul>
		</div></div>
	</div>	
	
	<div id="dCor" class="subcolumns">
		<div class="c100l"><div class="subcl"><label>Coordinador/s</label><br><input id="cordi" type="text" class="campo" ></div></div>
	</div><!--id="dDir"-->		
	<div id="dbusC" class="subcolumns">
		<div class="c50l"><div class="subcl"><div id="listadoApeC"></div></div></div>
		<div class="c50r"><div class="subcl"><ul id="SeleccionApeC"></ul>
		</div></div>
	</div>
	
	
	<div id="dAut" class="subcolumns">
		<div class="c100l"><div class="subcl"><label>Autor/s</label><br><input id="ape" type="text" class="campo"></div></div>
	</div>	
	<div id="dbusA" class="subcolumns">
		<div class="c50l"><div class="subcl"><div id="listadoApe"></div></div></div>
		<div class="c50r"><div class="subcl"><ul id="SeleccionApe"></ul>
		</div></div>
	</div>
		
	
	<div id="dEdi" class="subcolumns">
		<div class="c100l"><div class="subcl"><label>Editorial</label><br><input id="edi" type="text" class="campo"  ></div></div>
	</div><!--id="dEdi"-->			
	
	<div id="dbusE" class="subcolumns">
		<div class="c50l"><div class="subcl"><div id="listadoEdi"></div></div></div>
		<div class="c50r"><div class="subcl"><label id="cantS"></label><ul id="SeleccionEdi"></ul>
		</div></div>
	</div>
	
	<div id="dEdici" class="subcolumns">
		<div class="c100l"><div class="subcl"><label>Edici&oacute;n</label><br>
		    <input id="edicion" type="text" class="campo" >
		</div>
		</div>	
	</div><!--id="dTom"-->
	
	<div id="dTom" class="subcolumns">
		<div class="c100l"><div class="subcl"><label>Tomo</label><br><input id="tomo" type="text" class="campo" ></div></div>	
	</div><!--id="dTom"-->
	
	<div id="dAaaa" class="subcolumns">
		<div class="c100l"><div class="subcl"><label>A&ntilde;o</label><br><input id="aaaa" type="text" maxlength="4" class="campo" ></div></div>
	</div><!--id="dAaaa"-->	
	
	<div id="dPags" class="subcolumns">
		<div class="c100l"><div class="subcl"><label>Cant. P&aacute;ginas</label><br><input id="paginas" type="text" maxlength="5" class="campo" ></div></div>
	</div><!--id="dPags"-->	
	
	<div id="dUbi" class="subcolumns">
		<div class="c100l"><div class="subcl"><label>Ubicaci&oacute;n</label><br>
		    <input id="ubicacion" type="text" maxlength="5" class="campo" >
		</div>
		</div>
	</div><!--id="dUbi"-->	
	
	<div id="dUni" class="subcolumns">
		<div class="c100l"><div class="subcl"><label>Cant. Unidades</label><br><input id="unidades" type="text" maxlength="3" value="1" disabled ></div></div>
	</div><!--id="dUni"-->	
	
	<div id="dIsb" class="subcolumns">
		<div class="c100l"><div class="subcl"><label>Isbn</label><br>
		    <input id="isbn" type="text" class="campo" >
		</div>
		</div>	</div>	
	
	

	<div id="dObss" class="subcolumns">
		<div class="c100l"><div class="subcl"><label>Observaciones</label><br>
		    <input id="observaciones" type="text" class="campo"  >
		</div>
		</div>
	</div><!--id="dObss"-->	
	
	<div id="dBotEj" class="subcolumns">
		<div class="c100l"><div class="subcr" style="text-align:center; ">
          <input id='abmEjemplar' type='button' value='Grabar' class="boton" >		  
          <input id="bLimpiaEj" type="button" value="Limpiar" class="boton" onClick="LimpiaEj()" >
		</div></div>
	</div><!--dBotEj-->
</div><!--sonEjemplares-->

	


	<div id="coincidencias" class="coincidencias"></div>	
	<!--<div id="listaEjemplares"></div>	-->
	<div id="sonDuplicados">
		<h2>DUPLICADOS</h2>
		<div class="subcolumns">
			<div class="c25l"><div class="subcl">
				<label>Inventario</label><br>
                <input type="text" id="inventarioD">
</div>
			</div>
			<div class="c25l"><div class="subcl">
				<label>Ubicaci&oacute;n</label><br>
				<input type="text" id="ubicacionD">			
			</div></div>
			<div class="c25l"><div class="subcl">
				<label>A&ntilde;o</label><br>
				<input type="text" id="aaaaD">			
			</div></div>			
			<div class="c25r"><div class="subcl">
				<label>P&aacute;ginas</label><br>
				<input type="text" id="paginasD">			
			</div></div>
		</div>
		<div class="subcolumns">			
			<div class="c25l"><div class="subcl">
				<label>Edici&oacute;n</label><br>
				<input type="text" id="edicionD">			
			</div></div>
			<div class="c50l"><div class="subcl">
				<label>Observaciones</label><br>
                <input type="text" id="observacionesD">
</div>
			</div>			
			<div class="c25r"><div class="subcl">
				<input type="button" class="boton" value="Grabar" id="abmUnidad">
				<input type="button" class="boton" value="Cancelar" id="bCancelaDu" onClick="cancelaDu()">
			</div></div>	
		</div>	
	</div><!--sonDuplicados-->
	
	<div id="sonIndices">
		<h2>&Iacute;NDICE</h2>
		<div class="subcolumns">
			<div class="c100l"><div class="subcl"><label>P&aacute;gina: </label><br><input id="paginaInd" type="text" class="campo"  ></div></div>
		</div>
		<div class="subcolumns">
			<div class="c100l"><div class="subcl"><label>Autor: </label><br><input id="autorInd" type="text" class="campo"  ></div></div>
		</div>		
		<div id="dbusI" class="subcolumns">
			<div class="c50l"><div class="subcl"><div id="listadoApeI"></div></div></div>
			<div class="c50r"><div class="subcl"><label id="cantS"></label><ul id="SeleccionApeI"></ul>
			</div></div>
		</div>
	
		<div class="subcolumns">
			<div class="c100l"><div class="subcl"><label>T&iacute;tulo: </label><br><input id="tituloInd" type="text" class="campo"  ></div></div>		
		</div>
		<div class="subcolumns">
			<div class="c100l"><div class="subcl"><label>Tema: </label><br><input id="temaInd" type="text" class="campo"  ></div></div>		
		</div>
		<div class="subcolumns">
			<div class="c100l"><div style="text-align:center; ">
				<input type="button" class="boton" value="Grabar" id="abmIndice">
				<input type="button" class="boton" value="Limpiar" onClick="limpiaIndice()">
                <input type="button" class="boton" value="Cancelar" id="cIndice" onClick="cancelaIn()">
			</div>			
		</div>
		<br>
	</div><!--sonIndices-->
	<!--<form action="ejemplares.php" method="get" id="f1"></form>-->
    <br>
	</div>
</div>


<!-- ======== Footer ======== -->

<div id="footer">PIE</div>

<script language="javascript" type="text/javascript">

window.onload = function(){	
	menuH();//menus.js
	menuLateral("ej");		//menus.js
//	blanqueo();
//	buscar("info");
	buscar("info","","","",""); //ejemplares.js
/*
//AUTOR
	$('ape').onkeypress = soloLetras;
	$('ape').onkeyup = function(){
		if($('ape').value.length<2){
			borraHijos($('listadoApeC'));
			borraHijos($('listadoApeD'));
			borraHijos($('listadoEdi'));
		}
		if($('ape').value.length<3){$('ape').value = $('ape').value.trim(); }
		if($('ape').value==""){borraHijos($('listadoApe')); }
		if($('ape').value !=""){
			var datos = "apellido=" + $('ape').value; 					
			MostrarA(datos,"listar"); //ejemplares.js
		}
	}
	$('apellido').onkeypress = soloLetras;
	$('apellido').onkeyup = function(){$('apellido').value = $('apellido').value.toUpperCase(); }
	$('nombre').onkeypress = soloLetras;
	$('nombre').onkeyup = function(){$('nombre').value = $('nombre').value.toUpperCase(); }

//DIRECTOR Y/O COORDINADOR
	$('direc').onkeypress = soloLetras;
	$('direc').onkeyup = function(){		
		if($('direc').value.length<2){
			borraHijos($('listadoApeC'));
			borraHijos($('listadoApe'));
			borraHijos($('listadoEdi'));
		}
		if($('direc').value.lenght<3){$('direc').value = $('direc').value.trim(); }
		if($('direc').value==""){borraHijos($('listadoApeD')); }
		if($('direc').value !=""){MostrarADC("direc","listarD"); }//ejemplares.js		
	}
	$('cordi').onkeypress = soloLetras;
	$('cordi').onkeyup = function(){
		if($('cordi').value.length<2){
			borraHijos($('listadoApeD'));
			borraHijos($('listadoApe'));
			borraHijos($('listadoEdi'));
		}
		if($('cordi').value.length<3){$('cordi').value = $('cordi').value.trim(); }
		if($('cordi').value==""){borraHijos($('listadoApeC')); }
		if($('cordi').value !=""){MostrarADC("cordi","listarC"); }//ejemplares.js		
	}
	
//AUTOR DEL TEMARIO
	$('autorInd').onkeypress = soloLetras;
	$('autorInd').onkeyup = function(){		
		if($('autorInd').value.length<2){
			//borraHijos($('listadoApeC'));
			//borraHijos($('listadoApe'));
			//borraHijos($('listadoEdi'));
	}
		if($('autorInd').value.lenght<3){$('autorInd').value = $('autorInd').value.trim(); }
		if($('autorInd').value==""){borraHijos($('listadoApeI')); }
		if($('autorInd').value !=""){MostrarADC("autorInd","listarI"); }//ejemplares.js		
	}
//EDITORIAL
	$('edi').onkeypress = soloLetras;
	$('edi').onkeyup = function(){
		if($('edi').value.length<2){
			borraHijos($('listadoApeD'));
			borraHijos($('listadoApeC'));
			borraHijos($('listadoApe'));
		}
		if($('edi').value.length<3){$('edi').value = $('edi').value.trim(); }
		if($('edi').value==""){borraHijos($('listadoEdi')); }
		if($('edi').value !=""){
			var datos = "editorial=" + $('edi').value; 					
			MostrarE(datos,"listar"); //ejemplares.js
		}
	}
	$('editorial').onkeypress = soloLetras;
	$('editorial').onkeyup = function(){$('editorial').value = $('editorial').value.toUpperCase(); }

//Cuando cargamos un libro existen en unidades de Bib Martín Zapata
	$('inventarioMZ').onkeypress = soloNumeros;
	
	$('inventario').onkeypress = soloNumeros;
	$('inventario').onkeyup = function(event){
		var evento = window.event || event; //alert(evento);
		var tecla = evento.charCode || evento.keyCode; // alert("tecla: " + tecla); return;
		if(tecla==13){$('abmEjemplar').focus(); buscar("mostrar");	}		
	}
	*/
}

/*
function LimpiaEj(){	
	$('esBMZ').style.display = "none";
	$('sonIndices').style.display = "none";
	$('paginaInd').value = "";
	$('autorInd').value = "";
	$('tituloInd').value = "";
	$('temaInd').value = "";
	borraHijos($('coincidencias'));	
	borraHijos($('dAnt'));
	$('inventario').value = "";
	$('inventario').focus();
	$('inventarioMZ').value = "";
}

function blanqueo(){
	//$('infoInv').innerHTML = "";
	//$('infoUbi').innerHTML = "";
	borraHijos($('sinUbicacion'));
	borraHijos($('listadoApe'));
	borraHijos($('SeleccionApe'));
	borraHijos($('listadoApeD'));
	borraHijos($('SeleccionApeD'));
	borraHijos($('listadoApeC'));
	borraHijos($('SeleccionApeC'));
	borraHijos($('listadoEdi'));
	borraHijos($('SeleccionEdi'));
	borraHijos($('coincidencias'));
	borraHijos($('listaEjemplares'));
		
	$('apellido').value = "";
	$('nombre').value = "";
	$('editorial').value = "";
	$('apellido').value = "";
	$('inventarioMZ').value = ""; 
	$('inventario').value = "";
	$('tipo').value = "libro";
	$('titulo').value = "";
	$('temar').value = "";
	$('cordi').value = "";
	$('direc').value = "";
	$('ape').value = "";
	$('edi').value = "";
	$('edicion').value = "";
	$('tomo').value = "";
	$('aaaa').value = "";
	$('paginas').value = "";
	$('ubicacion').value = "";
	$('unidades').value = "1";
	$('isbn').value = "";
	$('observaciones').value = "";
	$('inventarioD').value = "";
	$('ubicacionD').value = "";
	$('observacionesD').value = "";
	$('paginaInd').value = "";
	$('autorInd').value = "";
	$('tituloInd').value = "";
	$('temaInd').value = "";
	
	$('dInv').style.display = "none";
	//$('info').style.display = "none";
	$('cargaAutor').style.display = "none";
	$('cargaEditorial').style.display = "none";
	$('esBMZ').style.display = "none";
	$('sonEjemplares').style.display = "none";
	$('sonDuplicados').style.display = "none";
	$('sonIndices').style.display = "none";		
	return;	
}

function limpiaA(){
	$('apellido').value = "";
	$('nombre').value = "";
}

function cancelaA(){
	limpiaA();
	$('cargaAutor').style.display = "none";
	$('ape').focus();
	
}


function limpiaE(){$('editorial').value = ""; }

function cancelaE(){
	limpiaE();
	$('cargaEditorial').style.display = "none";
	$('edi').focus();
}
*/

</script>

</body>
</html>
