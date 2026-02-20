<?php header ('Content-type: text/html; charset=utf-8'); ?>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>BIBLIOTECA - ANEXO</title>
<link rel="stylesheet" href="css/base.css" type="text/css" media="all">

<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/eventos.js"></script>
<script language="javascript" type="text/javascript" src="funciones/ejemplares.js"></script>
<script language="javascript" type="text/javascript" src="funciones/autores.js"></script>
<script language="javascript" type="text/javascript" src="funciones/editoriales.js"></script>
<script language="javascript" type="text/javascript" src="funciones/abm_ejemplar.js"></script>

<style>
</style>

</head>

<body>
<div id="menuD" class="fixed"></div>
<a name="arriba" id="arriba"></a>	

<div class="header"><h1>BIBLIOTECA &quot;MARTÍN ZAPATA&quot; - ANEXO </h1></div>

<div class="navbar" id="menuh">
	<a id="sub1" onClick='Sabm("altaE")'>Altas</a>
	<a id="sub2" onClick='SabmI("gestion")'>Modificaciones</a>
</div>

<div id="contenido">	
	<div id="info">
		<span class="eti">&Uacute;ltimo inventario: </span><span id="infoInv"></span> | 
		<span class="eti">&Uacute;ltima ubicaci&oacute;n: </span><span id="infoUbi"></span>
	</div>
		
	<div id="busInv" class="container">
		<div class="row">&nbsp;</div>
		<div class="row">
			<div class="c10 der"><label for="bus_inventario">Inventario</label></div>
			<div class="c85"><input id="bus_inventario" type="text"></div>
			<div class="c05">&nbsp;</div>
		</div>		
		<div class="row">
			<div class="c10">&nbsp;</div>
			<div class="c85 cen">
				<input type="button" value="Buscar" id="botBus" class="bot2"><input type="button" value="Cancelar" onClick="cancelaE()" class="bot2">
			</div>
			<div class="05">&nbsp;</div>        				
		</div>
	</div><!--id=busInv-->
	
	
	<div id="esEjemplar" class="container">
		<div id="esTipo" class="row">
			<div class="c10 der"><label for="sTipo">Tipo</label></div>
			<div class="c85">
				<select id="sTipo" onChange="veTipo()">
					<option selected="selected" value="0">Seleccionar</option>
					<option value="Libro">Libro</option>
					<option value="Revista">Revista</option>
				</select>
			</div>
			<div class="c05">&nbsp;</div>				
		</div><!--esTipo-->		
		
		<div id="sonDatos">
				
			<div id="esCol" class="row">
				<div class="c10 der"><label for="sRevistas">Colecci&oacute;n</label></div>
				<div class="c85">
					<select id="sRevistas" onChange="esColeccion()" >
					  <option selected="selected" value="0">Seleccionar</option>
					  <option value='3'>COLECCION TEMAS DE DERECHO LABORAL | ERREPAR</option>
					  <option value='5'>COMPENDIO JURIDICO | ERREPAR</option>
					  <option value='6'>COMPENDIO JURIDICO TEMAS DE DERECHO LABORAL | ERREPAR</option>
					  <option value='21'>COMPENDIO JURIDICO TEMAS DE DERECHO PROCESAL | ERREPAR</option>
					  <option value='7'>CONSULTOR TRIBUTARIO | ERREPAR</option>
					  <option value='15'>CONVENIOS COLECTIVOS DE TRABAJO | LA LEY</option>
					  <option value='8'>DOCTRINA LABORAL Y PREVISIONAL | ERREPAR</option>
					  <option value='17'>JURISPRUDENCIA DE MENDOZA | FALLOS JUDICIALES</option>
					  <option value='11'>INFOJUS - DERECHO DEL TRABAJO | MINISTERIO DE JUSTICIA Y DERECHOS HUMANOS</option>
					  <option value='16'>LA REVISTA DEL FORO DE CUYO | EDICIONES DIKE</option>
					  <option value='9'>LIQUIDACION DE SUELDOS | ERREPAR</option>
					  <option value='10'>REVISTA DERECHO DEL TRABAJO | LA LEY</option>
					  <option value='18'>REVISTA DEL CODIGO CIVIL Y COMERCIAL | LA LEY</option>
					  <option value='1'>REVISTA DERECHO LABORAL Y SEGURIDAD SOCIAL | ABELEDO - PERROT</option>
					  <option value='14'>REVISTA DE DERECHO LABORAL | RUBINZAL - CULZONI</option>
					  <option value='2'>TRABAJO Y SEGURIDAD SOCIAL | EL DERECHO</option>
					  <option value='otra'>OTRA...</option>
					</select>
				</div>	
				<div class="c05">&nbsp;</div>				
			</div><!--id=esCol-->
			
			<div id="esInv" class="row">
				<div class="c10 der"><label for="inventario">Inventario</label></div>
				<div class="c85"><input id="inventario" type="text"></div>
				<div class="c05">&nbsp;</div>
			</div><!--id=esInv-->
			
			<div id="esEdi">
				<div class="row">
					<div class="c10 der"><label for="editorial">Editorial</label></div>
					<div class="c85"><input id="editorial" type="text"></div>				
					<div class="c05">&nbsp;</div>
				</div>	
				<div id="sEditorial" class="row" style="display:none;"></div>
				<div id="listaEditoriales" class="row"></div>
			</div><!--esEdi-->			
			
			
			<div id="esTit" class="row">
				<div class="c10 der"><label>T&iacute;tulo</label></div>
				<div class="c85"><input id="titulo" type="text"></div>
				<div class="c05">&nbsp;</div>
			</div><!--esTit-->	
			
			<div id="esTem" class="row">
				<div class="c10 der"><label for="tema">Tema</label></div>
				<div class="c85"><textarea id="tema" cols="" rows=""></textarea></div>
				<div class="c05">&nbsp;</div>
			</div><!--esTem-->		
					
			<div id="esDir">
				<div class="row">
					<div class="c10 der"><label for="director">Director/s</label></div>
					<div class="c85"><input id="director" type="text"></div>
					<div class="c05">&nbsp;</div>
				</div>
				<div class="row" id="liautorD">
					<div class="c10"></div>
					<div class="c42" id="listaAutorD"></div>
					<div class="c43" id="sAutorD"></div>
					<div class="c05"></div>
				</div>		
			</div><!--esDir-->	
			
			
			<!--<div id="esCoor" class="subcolumns"><div class="c100l"><label>Coordinador/s</label><br>
				<input id="coordinador" type="text"></div>			
			</div><!--esCoor-->	
			<!--<div class="subcolumns" id="liautorC">
				<div class="c50l"><div id="listaAutorC"></div></div>
				<div class="c50r"><ul id="sAutorC"></ul></div>
			</div>-->
			<div id="esAut">
				<div class="row">
					<div class="c10 der"><label for="autor">Autor/s</label></div>
					<div class="c85"><input id="autor" type="text"></div>
					<div class="c05">&nbsp;</div>
				</div>
				<div class="row" id="liautor">
					<div class="c10"></div>
					<div class="c42" id="listaAutor"></div>
					<div class="c43" id="sAutor"></div>
					<div class="c05"></div>
				</div>
			</div><!--esAut-->				
						
			<div id="esFec" class="row">
				<div class="c10 der"><label for="aaaa">A&ntilde;o</label></div>
				<div class="c40"><select id="aaaa"></select></div>
				<div class="c05 der"><label for="mes">Mes</label></div> 
				<div class="c40"><select id="mes" onChange="eligeMes()"></select></div>
				<div class="c05">&nbsp;</div>
			</div><!--esFec-->
			
			<div id="esRen" class="row">
				<div class="c10 der"><label for="ubica">Ubicaci&oacute;n</label></div> 
				<div class="c40"><input id="ubica" type="text"></div>
				<div class="c05 der"><label id="tor" for="tomo">Revista</label></div>
				<div class="c40"><input id="tomo" type="text"></div>				
				<div class="c05">&nbsp;</div>	
			</div> <!--tor = tomo o revista -->	
			
			<div id="esIsPa" class="row">
				<div class="c10 der"><label for="isbn">Isbn / Issn</label></div>
				<div class="c40"><input id="isbn" type="text"></div>
				<div class="c05 der"><label for="paginas">P&aacute;gs</label></div>
				<div class="c40" id="inifin"><input id="paginas" type="text"></div>			
				<div class="c05">&nbsp;</div>	
			</div><!--esIsPa-->	
						
			<div id="IniFin" class="row">
				<div class="c10 der"><label for="pini">P&aacute;g. Inicial</label></div>
				<div class="c40"><input id="pini" type="text"></div>			
				<div class="c05 der"><label for="pfin">P&aacute;g. Final</label></div>
				<div class="c40"><input id="pfin" type="text"></div>	
				<div class="c05">&nbsp;</div>	
			</div><!--IniFin-->			
			
			<div id="esObs" class="row">
				<div class="c10 der"><label for="observaciones">Observaciones</label></div>
				<div class="c85"><textarea id="observaciones" cols="" rows="1"></textarea></div>	
				<div class="c05">&nbsp;</div>	
			</div><!--esObs-->	
			
					
			<div class="row botonera" >
				<div class="c100">
					<input id="abmE" name="Grabar" type="button" value="Grabar" class="boton">
					<!--<input type="button" value="Limpiar" class="boton" onClick="limpiaDatos()" >-->
					<input type="button" value="Cancelar" class="boton" onClick="cancelaE()">
				</div>
			</div>
			
		</div><!--sonDatos-->
	</div><!--esEjemplar-->
	
	<div id="esRespuesta"></div>
	
	<div id="esIndice" class="container">
		<div id="idE" class="row">
			<div class="c10 der"><label for="id_ejemplar">id_ejemplar</label></div>
			<div class="c85"><input type="text" id="id_ejemplar" disabled=""></div>
			<div class="c05">&nbsp;</div>	
		</div>
		<div id="esinAut">
			<div class="row">
				<div class="c10 der"><label for="in_autor">Autor</label></div>
				<div class="c85"><input type="text" id="in_autor"></div>
				<div class="c05">&nbsp;</div>
			</div>			
			<div id="listainautor" class="row">
				<div class="c10"></div>
				<div class="c42" id="listaAutorI"></div>
				<div class="c43" id="sAutorI"></div>
				<div class="c05"></div>
			</div>		
		</div>
		
		<div class="row" id="esPag">
			<div class="c10 der"><label for="pagina">P&aacute;gina</label></div>
			<div class="c85"><input type="text" id="pagina"></div>
			<div class="c05">&nbsp;</div>
		</div>	
		<div id="esMas" class="row">
			<div class="c10 der"><label for="sMas">Sub Tipo</label></div>
			<div class="c85">
				<select id="sMas">
            		<option value="0">Seleccionar</option>
		 		</select>
			</div>
			<div class="c05">&nbsp;</div>				
		</div><!--esMas-->		
		<div class="row" id="esinTit">
			<div class="c10 der"><label for="in_titulo">T&iacute;tulo</label></div>
			<div class="c85"><textarea rows="1" id="in_titulo"></textarea><br><span id="c_intitulo"></span></div>
			<div class="c05">&nbsp;</div>	
		</div>
		
		<div class="row" id="esinTem">
			<div class="c10 der"><label for="in_tema">Tema</label></div>			
			<div class="c85"><textarea rows="1" cols="" id="in_tema"></textarea><br><span id="c_intema"></span></div>
			<div class="c05">&nbsp;</div>	
		</div>	
				
		<div class="row" >
			<div class="c10">&nbsp;</div>
			<div class="c85 cen">
             	 <input id="b_abmI" type="button" value="Grabar" class="bot3" >				
              	 <input type="button" value="Limpiar" class="bot3" onClick="limpiaI();">
				 <input name="Cancelar" type="button" value="Cancelar" class="bot3">
			</div>
			<div class="c05">&nbsp;</div>	
		</div>
	</div><!--esIndice-->
	
</div><!--contenido-->


<div id="footer"><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p></div>

<a name="abajo" id="abajo"></a>

<script language="javascript" type="text/javascript">

var MasI = ["ACTUALIDADES",
"ASIGNACIONES FAMILIARES",
"BIBLIOGRAFIA Y COMENTARIOS",
"COMENTARIO BIBLIOGRAFICO",
"COMENTARIO JURISPRUDENCIAL EXTRANJERO",
"COMENTARIOS JURISPRUDENCIALES",
"CONVENIOS COLECTIVOS",
"DERECHO COLECTIVO DEL TRABAJO",
"DERECHO INTERNACIONAL DEL TRABAJO",
"DOCTRINA",
"DOCTRINA EXTRANJERA",
"DOSSIER",
"INVESTIGACION",
"JURISPRUDENCIA ANOTADA",
"JURISPRUDENCIA ANOTADA EXTRANJERA",
"JURISPRUDENCIA COMENTADA",
"JURISPRUDENCIA INTEGRA Y COMENTADA",
"LEGISLACION",
"NOTA A FALLO",
"PRACTICA DE LOS RECURSOS DE LA SEGURIDAD SOCIAL",
"PRACTICA LABORAL",
"PRACTICA PREVISIONAL",
"PRACTICA PROCESAL",
"PRACTICA SINDICAL",
"RESE\u00D1A TEMATICA DE JURISPRUDENCIA",
"RIESGOS DEL TRABAJO"
];


</script>


</body>
</html>
