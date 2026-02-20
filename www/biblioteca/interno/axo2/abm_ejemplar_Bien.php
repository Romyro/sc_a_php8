<?php header ('Content-type: text/html; charset=utf-8'); ?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>BIBLIOTECA - ANEXO</title>
<link rel="stylesheet" href="css/base.css" type="text/css" media="all">
<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all">
<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/eventos.js"></script>
<script language="javascript" type="text/javascript" src="funciones/ejemplares.js"></script>
<script language="javascript" type="text/javascript" src="funciones/autores.js"></script>
<script language="javascript" type="text/javascript" src="funciones/editoriales.js"></script>
<script language="javascript" type="text/javascript" src="funciones/abm_ejemplar.js"></script>

<style>

#info{text-align:right; padding:3px 5px; }
.subcolumns{padding:3px 0; }
select, input, textarea{font-size:12px; }
.subcolumns div select{width:97.4%; }
.subcolumns div input{width:97.1%;}
#editorial{width:48.5%; }
#sEditorial{margin-left:10px; }
.subcolumns div textarea {width:97.1%; }
#aaaa, #mes{width:94.4%; }
#ubica, #tomo, #paginas{width:94.1%; }
.subcolumns div input.boton{width:30%; }
.botonera{margin:10px 0; padding:10px 0; text-align:center; border-top:1px solid #000000; }

#ManejaEditorial{margin-top:20px; }
#ManejaAutor, #ManejaEditorial{padding:15px 5px; border:1px solid #7F9DB9; }
#ManejaAutor legend, #ManejaEditorial legend{padding:0 10px 0 5px; font-size:13px; font-weight:bold; }
#ManejaAutor input, #ManejaEditorial input{margin-bottom:5px; }
#ManejaAutor input.boton, #ManejaEditorial input.boton{margin-top:5px; width:32%;  }

#listaEditoriales{width:50%; }

#listaEditoriales ul#ueditoriales, ul#uautores
{list-style-type:none; margin:0; padding:0; width:98.5%; background-color:#34495E; overflow-y:scroll; height:100px; }

#listaEditoriales ul#ueditoriales li, ul#uautores li{padding:0; margin:0;}

#listaEditoriales ul#ueditoriales li a, ul#uautores li a
{color:white; text-align:left; text-decoration:none; 
display:block; padding:5px 5px 0 10px; font-size:14px; }


ul#sAutor li, ul#sAutorD li, ul#sAutorC li{display:block; margin:0; padding:5px 5px 0 10px; 
font-size:75%; color:#34495e; font-weight:bold; }
ul#sAutor li a, ul#sAutorD li a, ul#sAutorC li a{text-decoration:none; border-left:1px solid #FF0000; border-right:1px solid #FF0000; padding:0 3px; color:#FF0000; margin-left:10px; font-weight:bold; }

#listaEditoriales a, #listaAutor a, #listaAutorD a, #listaAutorC a{display:block; margin:10px; } 
.botoneraE, .botoneraI{padding:0; margin:0; }
.botoneraE ul, .botoneraI ul{list-style-type:none; margin:0; padding:0; overflow:hidden; }
.botoneraE ul, .botoneraI ul{background-color:#FFFFFF; }
.botoneraE ul li, .botoneraI ul li{float:right; padding:0; }
.botoneraE ul li a{
padding:10px 15px 10px 10px; font-size:12px; border:1px solid #F2F2ED; text-decoration:none; display:block;}
.botoneraI ul li a{
padding:10px 15px 10px 10px; font-size:12px; border:1px solid #000; text-decoration:none; display:block;}

</style>
</head>

<body>
<div id="menuD" class="fixed"></div>
<a name="arriba" id="arriba"></a>	
<div id="top">
	<img src="/biblioteca/interno/axo1/images/logo.png">
	<div id="menuH"> menuH</div>
	<div id="menuH2"><ul>
		<li><a id="sub1" onClick='Sabm("altaE")'>Altas</a></li>
		<li><a id="sub2" onClick='SabmI("gestion")'>Modificaciones</a></li>
		<!--<li><a id="sub2" onClick='Sabm("bajaE")'>Bajas</a></li>
		<li><a id="sub3" onClick='Sabm("modificaE")'>Modificaciones</a></li>-->
	</ul>   </div>
</div><!--top-->

<div id="cuerpo">
<div id="contenido">
	<h1>COLECCIONES</h1>
	<div id="info"><label>&Uacute;ltimo inventario: </label><span id="infoInv"></span> | <label>&Uacute;ltima ubicaci&oacute;n: </label><span id="infoUbi"></span></div>
		
	<div id="busInv">
		<div class="subcolumns"><div class="c100l"><label>Inventario</label><br><input id="bus_inventario" type="text"></div></div>		
		<div class="subcolumns botonera" ><div class="c100l">
			<input name="Buscar" type="button" value="Buscar" class="boton" id="botBus">                			
          	<input name="Cancelar" type="button" value="Cancelar" class="boton" onClick="cancelaE()">			
		</div></div>
	</div><!--id=busInv-->
		
	<div id="esEjemplar">
		<div id="esTipo" class="subcolumns"><div class="c100l"><label>Tipo</label><br>	
			<select id="sTipo" onChange="veTipo()">
				<option selected="selected" value="0">Seleccionar</option>
				<option value="Libro">Libro</option>
				<option value="Revista">Revista</option>
			</select></div>
		</div><!--esTipo-->
		
		<div id="sonDatos">			
			<div id="esCol" class="subcolumns"><div class="c100l"><label>Colecci&oacute;n</label><br>	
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
			</div><!--id=esCol-->
			<div id="esInv" class="subcolumns"><div class="c100l"><label>Inventario</label>
				<br><input id="inventario" type="text"></div>
			</div><!--id=esInv-->
			<div id="esEdi" class="subcolumns"><div class="c100l"><label>Editorial</label><br>
				<input id="editorial" type="text"><label id="sEditorial"></label><br>
				<div id="listaEditoriales"></div>
			</div>
			</div><!--esEdi-->			
			<div id="esTit" class="subcolumns"><div class="c100l"><label>T&iacute;tulo</label><br>
				<input id="titulo" type="text"></div>
			</div><!--esTit-->	
			
			<div id="esTem" class="subcolumns"><div class="c100l"><label>Tema</label><br>			
				<textarea id="tema" cols="" rows=""></textarea></div>
			</div><!--esTit-->				
			<div id="esDir" class="subcolumns"><div class="c100l"><label>Director/s</label><br>
				<input id="director" type="text"></div>
			</div><!--esCoor-->	
			<div class="subcolumns" id="liautorD">
				<div class="c50l"><div id="listaAutorD"></div></div>
				<div class="c50r"><ul id="sAutorD"></ul></div>			
			</div>
			
			<!--<div id="esCoor" class="subcolumns"><div class="c100l"><label>Coordinador/s</label><br>
				<input id="coordinador" type="text"></div>			
			</div><!--esCoor-->	
			<!--<div class="subcolumns" id="liautorC">
				<div class="c50l"><div id="listaAutorC"></div></div>
				<div class="c50r"><ul id="sAutorC"></ul></div>
			</div>-->
			<div id="esAut" class="subcolumns"><div class="c100l"><label>Autor/s</label><br>
				<input id="autor" type="text"></div>
			</div><!--esAut-->	
			<div class="subcolumns" id="liautor">
				<div class="c50l"><div id="listaAutor"></div></div>
				<div class="c50r"><ul id="sAutor"></ul></div>	
			</div>			
			<div id="esFec" class="subcolumns">
				<div class="c50l"><label>A&ntilde;o</label><br><select id="aaaa"></select></div>
				<div class="c50r"><label>Mes</label><br><select id="mes" onChange="eligeMes()"></select></div>
			</div>
			<div id="esRen" class="subcolumns">
				<div class="c50l"><label>Ubicaci&oacute;n</label><br><input id="ubica" type="text"></div>
				<div class="c50r"><label id="tor">Revista</label><br><input id="tomo" type="text"></div>	
			</div> <!--tor = tomo o revista -->		
			<div id="esIsPa" class="subcolumns">
				<div class="c50l"><label>Isbn / Issn</label><br><input id="isbn" type="text"></div>			
				<div id="inifin" class="c50r">
				  <label>P&aacute;ginas</label>
				  <br><input id="paginas" type="text"></div>
			</div><!--esIsPa-->			
			
			<div id="IniFin" class="subcolumns">
				<div class="c50l"><label>P&aacute;g. Inicial</label><br><input id="pini" type="text"></div>			
				<div class="c50r">
				  <label>P&aacute;g. Final</label>
				  <br><input id="pfin" type="text"></div>
			</div><!--esIsPa-->			
			
			<div id="esObs" class="subcolumns"><div class="c100l"><label>Observaciones</label><br>			
				<textarea id="observaciones" cols="" rows="1"></textarea></div>
			</div><!--esObs-->			
			<div class="subcolumns botonera" >
				<div class="c100l">
					<input id="abmE" name="Grabar" type="button" value="Grabar" class="boton">
					<!--<input type="button" value="Limpiar" class="boton" onClick="limpiaDatos()" >-->
					<input type="button" value="Cancelar" class="boton" onClick="cancelaE()">
			</div></div>
		</div><!--sonDatos-->
	</div><!--esEjemplar-->
	
	<div id="esRespuesta"></div>
	
	<div id="esIndice">
		<div class="subcolumns" id="idE"><div class="c100l"><label>id_ejemplar</label>
			<br><input type="text" id="id_ejemplar" disabled=""></div>
		</div>
		<div class="subcolumns" id="esinAut">
			<div class="c100l"><label>Autor</label><br><input type="text" id="in_autor"></div>
		</div>	
		<div class="subcolumns" id="listainautor">
				<div class="c50l"><div class="subcl"><div id="listaAutorI"></div></div></div>
				<div class="c50r"><div class="subcl"><ul id="sAutorI"></ul></div></div>			
		</div>
		<div class="subcolumns" id="esPag"><div class="c100l">
			<label>P&aacute;gina</label><br><input type="text" id="pagina"></div>
		</div>
		
		
		<div id="esMas" class="subcolumns"><div class="c100l"><label> </label><br>
			<select id="sMas">
            	<option value="0">Seleccionar</option>
		 	</select>
		</div></div><!--esMas-->	
			
		
		<div class="subcolumns" id="esinTit"><div class="c100l">
			<label>T&iacute;tulo</label><br><textarea rows="1" id="in_titulo"></textarea><br><span id="c_intitulo"></span></div>
		</div>
		<div class="subcolumns" id="esinTem"><div class="c100l"><label>Tema</label><br>			
			<textarea rows="1" cols="" id="in_tema"></textarea><br><span id="c_intema"></span></div>
		</div>		
		<div class="subcolumns botonera" >
			<div class="c100l">
              <input id="b_abmI" name="Grabar" type="button" value="Grabar" class="boton" >				
              <input type="button" value="Limpiar" class="boton" onClick="limpiaI();">
				<input name="Cancelar" type="button" value="Cancelar" class="boton">
		</div></div>
	</div><!--esIndice-->
	
</div><!--contenido-->

</div><!--cuerpo-->
<div id="pie"><p>Pie </p></div>

<a name="abajo" id="abajo"></a>

<script language="javascript" type="text/javascript">
	/*var e = '<? echo $_GET[expediente]; ?>';
	var t = '<? echo $_GET[t]; ?>';
	if(e!="" && t!=""){
		$('expediente').value = e;
		sMenu(t);
		valida(t);
	}*/
	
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
