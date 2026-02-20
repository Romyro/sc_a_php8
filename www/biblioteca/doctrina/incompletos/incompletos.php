<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8">
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/busqueda.js"></script>
	
	<link href="css/estilos.css" rel="stylesheet" type="text/css" >
	<link href="css/grilla.css" rel="stylesheet" type="text/css" >
	<title>INCOMPLETOS</title>
	
	<style>
		.rojo{color:#FF0000; }
		.verde{color:#009900; }
		.rosa{color:#FF00FF; }
	</style>
</head>
<body> 
<div id="contenedor">
	<div id="top">BUSCAR TITULO, TEMA_REFERENCIA, OBSERVACION y OBSERVACIONES INCOMPLETOS
	</div><!--top-->
	
<a name="navigation"></a>		

<div id="content">	
	<div id="sonDatos">
		<div class="subcolumns">
			<div class="c20l"><div class="subcr">Buscar Por:</div></div><!--c20l-->
			<div class="c80r"><div class="subcl">
				<select name="sBusqueda" id="sBusqueda">
					<option value="todo">Todo</option>		
					<option value="autor">Autor 255</option>					
					<option value="titulo">T&iacute;tulo 255</option>
					<option value="tema">Tema_referencia mediumtext</option>		
					<option value="observaciones">Observaciones text</option>
					<option value="observacion">Observacion 255</option>
				</select>
			</div></div><!--c80r-->
		</div><!--subcolumns-->
		
		<div class="subcolumnsB" >              
			<input type="button" id="botBus" value="Buscar" class="boton" onClick="buscar()">
			<input type="button" id="botLimp" value="Limpiar" class="boton" onClick="limpiar()">
		 </div><!--subcolumnsB-->      
	</div><!--sonDatos-->           	   
	<div id="esRespuesta"></div>		
	<div id="esEspera" class="verde" >&nbsp;</div>
</div><!--content-->
			
  
</div><!--contenedor-->

<script language="javascript" type="text/javascript">
//ESTRUCTURA DE LA TABLA
/* `mfn` int(11) unsigned NOT NULL auto_increment,
  `inventario` int(11) NOT NULL,
  `autor` varchar(255) collate utf8_spanish2_ci default NULL,
  `titulo` varchar(255) collate utf8_spanish2_ci default NULL,
  `editorial` varchar(100) collate utf8_spanish2_ci default NULL,
  `aaaa` year(4) default NULL,
  `tomo` varchar(10) collate utf8_spanish2_ci default NULL,
  `revista` varchar(10) collate utf8_spanish2_ci default NULL COMMENT 'numero de revista',
  `ubicacion` varchar(10) collate utf8_spanish2_ci default NULL COMMENT 'F: FALTA, R: REVISTA, NUMERO CORREPONDE A SALA',
  `tema_referencia` mediumtext collate utf8_spanish2_ci,
  `pagina` int(5) default NULL,
  `observaciones` text collate utf8_spanish2_ci COMMENT 'observaciones del temario',
  `repetido` char(1) collate utf8_spanish2_ci default NULL,
  `relaciona_a` int(11) default NULL,
  `paginas` int(5) default NULL COMMENT 'cantidad de paginas para libro',
  `observacion` varchar(255) collate utf8_spanish2_ci default NULL COMMENT 'observacion de la unidad',
  `edicion` int(3) default NULL,
  `isbn` varchar(100) collate utf8_spanish2_ci default NULL,
  `origen` varchar(10) collate utf8_spanish2_ci default NULL,
  `valor` varchar(100) collate utf8_spanish2_ci default NULL,
  `estado` char(1) collate utf8_spanish2_ci default 'd' COMMENT 'd=disponible; b=baja; p=prestado',
  `alta` date default NULL COMMENT 'Fecha alta del registro',
  PRIMARY KEY  (`mfn`),
  UNIQUE KEY `mf` (`mfn`),
  KEY `in` (`inventario`),
  KEY `au` (`autor`),
  KEY `ti` (`titulo`),
  KEY `ub` (`ubicacion`),
  KEY `re_a` (`relaciona_a`),
  KEY `aa` (`aaaa`),
  KEY `rep` (`repetido`),
  FULLTEXT KEY `te_r` (`tema_referencia`)
*/
</script>
                            


</body>
</html>

