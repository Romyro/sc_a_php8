<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>BIBLIOTECA - ANEXO</title>
<link rel="stylesheet" href="css/base.css" type="text/css" media="all">
<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all">
<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/eventos.js"></script>
<!--
<script language="javascript" type="text/javascript" src="funciones/ejemplares.js"></script>
<script language="javascript" type="text/javascript" src="funciones/autores.js"></script>
<script language="javascript" type="text/javascript" src="funciones/editoriales.js"></script>
<script language="javascript" type="text/javascript" src="funciones/abm_ejemplar.js"></script>
-->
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
	<h1>BIBLIOTECA MARTIN ZAPATA</h1>
	<div id="busInv">
		<div class="subcolumns"><div class="c100l"><label>Inventario</label><br><input id="bus_inventario" type="text"></div></div>		
		<div class="subcolumns botonera" ><div class="c100l">
			<input name="Buscar" type="button" value="Buscar" class="boton" id="botBusMZ">                			
          	<input name="Cancelar" type="button" value="Cancelar" class="boton" onClick="cancelaE()">			
		</div></div>
	</div><!--id=busInv-->
		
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
		<div class="subcolumns" id="esinTit"><div class="c100l">
			<label>T&iacute;tulo</label><br><input type="text" id="in_titulo"></div>
		</div>
		<div class="subcolumns" id="esinTem"><div class="c100l"><label>Tema</label><br>			
			<textarea rows="1" cols="" id="in_tema"></textarea></div>
		</div>		
		<div class="subcolumns botonera" >
			<div class="c100l">
				<input id="b_abmI" name="Grabar" type="button" value="Grabar" class="boton" onClick="abmI()">
				<input type="button" value="Limpiar" class="boton" onClick="limpiaI();">
				<input name="Cancelar" type="button" value="Cancelar" class="boton">
		</div></div>
	</div><!--esIndice-->
	
</div><!--contenido-->

</div><!--cuerpo-->
<div id="pie"><p>© </p></div>

<a name="abajo" id="abajo"></a>

<script language="javascript" type="text/javascript">
	/*var e = '<? echo $_GET[expediente]; ?>';
	var t = '<? echo $_GET[t]; ?>';
	if(e!="" && t!=""){
		$('expediente').value = e;
		sMenu(t);
		valida(t);
	}*/
</script>


</body>
</html>
