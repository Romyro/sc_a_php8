<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Acordadas</title>
<link rel="stylesheet" href="css/tables.css" type="text/css" media="all">

<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/acordadas.js"></script>
<!----CALENDARIO---->
<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-blue.css" title="win2k-cold-1" />
<script type="text/javascript" src="../calendario/calendar.js"></script>
<script type="text/javascript" src="../calendario/calendar-es.js"></script>
<script type="text/javascript" src="../calendario/calendar-setup.js"></script>	
<!--FIN CALENDARIO-->
	
<style>
*{font-family:Arial, Helvetica, sans-serif; margin:0; padding:0; box-sizing:border-box; font-size:14px; }
body{width:98%; margin:0 auto; border:1px solid #000; }
#menu{float:left; width:25%; background-color:#6699CC; }
#contenido{float:right; width:75%; background-color:#FFFF99; padding:0 5px;  }

#titulo{font-size:26px; padding:5px;  }


/*** MENU HORIZONTAL ***/

.menuv{width:99.9%; }
.menuv a{background-color:transparent; color:black; display:block; padding:12px; text-decoration:none; }
.menuv a:hover{background-color:#ccc; }

/*** FORMULARIO ***/
label{margin:0 5px; }

input[type=text], select, textarea{width:100%; padding:3px 5px; border:1px solid #6699CC;  }

input[type=text]:enabled{background-color:#FFFFFF;}
input[type=text]:disabled{background-color:#DDDDDD; }

input[type=text]:focus{background-color:lightblue; }
select, select > option{padding:2px 5px; }

#fecha{width:calc(100% - 27px); }

.botX, #lanzador{  
  background-repeat:no-repeat;
  background-color:#FFFFFF;
  height:25px;
  width:25px;
  background-position:center;
  margin-left:-2px;
  text-align:center;
  padding:0;
  border:1px solid #6699CC;
  vertical-align:middle;
}

.botX{background-image:url(images/borrar.png); }

#lanzador{
  background-image:url(images/calendar.png);
  margin-left:2px; 
  padding:1px 0; 
}


.bot{width:25%; border:1px solid #6699CC; padding:5px; text-align:center; border-radius:2px; background-color:#FFFFFF; cursor:pointer; margin-top:10px; }
.bot:hover{background-color:lightblue; }


/*** END FORMULARIO ***/
</style>
</head>

<body>

<div id="top">TOP</div>
<div id="cuerpo" class="subcolumns">
<div id="menu">
	<div class="menuv">
		<a href='#' onClick='consultar("c")'>Consultar</a>
		<a href="#" onClick="verTodo()">Ver Todas</a>
		<a href='#' onClick='consultar("a")'>Cargar</a>
		<a href='#' onClick='consultar("b")'>Borrar</a>
		<a href='#' onClick='consultar("m")'>Modificar</a>
	</div><!--menuv-->

</div><!--menu-->

<div id="contenido">
	<h1 id="titulo">TITULO</h1>
	<div id="sonDatos">
		
		<div id="esTip" class="subcolumns">
			<div class="c15l"><div class="subr"><label>Tipo</label> </div></div>
			<div class="c80l"><div class="subl">
				<select id="tipo">
				  <option value="0" >Seleccionar </option>
				  <option value="ACO">Acordada</option>
				  <option value="RES">Resoluci&oacute;n de Presidencia</option>
				  <option value="MPF">Ministerio P&uacute;blico Fiscal</option>
				  <option value="MPD">Ministerio P&uacute;blico Defensa</option>
				  <option value="GCI">Civil: Unidad de Gesti&oacute;n y Control</option>
				  <option value="GPE">Penal: Unidad de Gesti&oacute;n y Control</option>			  
				</select></div></div>
			<div class="c05r"><div class="subc"><input type="button" class="botX" onClick='borra("tipo")'></div></div>
		</div>
		
		<div id="esNum" class="subcolumns">
			<div class="c15l"><div class="subr"><label>N&uacute;mero</label> </div></div>
			<div class="c80l"><div class="subl"><input id="numero" type="text"></div></div>
			<div class="c05r"><div class="subc"><input type="button" class="botX" onClick='borra("numero")'></div></div>
		</div>
		
		<div id="esOrden" class="subcolumns">
			<div class="c15l"><div class="subr"><label>Orden</label> </div></div>
			<div class="c80l"><div class="subl">
			    <select id="subnum">
			      <option value="0">&nbsp;</option>
			      <option value="bis">bis</option>
			      <option value="ter">ter</option>
			      <option value="cuar">cuar</option>
		        </select>
			</div></div>
			<div class="c05r"><div class="subc"><input type="button" class="botX" onClick='borra("subnum")'></div></div>
		</div>
		
		<div id="esFec" class="subcolumns">
			<div class="c15l"><div class="subr"><label>Fecha</label> </div></div>
			<div class="c80l"><div class="subl"><input id="fecha" type="text" disabled><input id="lanzador"  type="button"></div></div>
			<div class="c05r"><div class="subc"><input type="button" class="botX" onClick='borra("fecha")'></div></div>
		</div>
		
		<div id="esTem" class="subcolumns">
			<div class="c15l"><div class="subr"><label>Tema</label> </div></div>
			<div class="c80l"><div class="subl"><textarea cols="" rows="5" id="tema" ></textarea></div></div>
			<div class="c05r"><div class="subc"><input type="button" class="botX" onClick='borra("tema")'></div></div>
		</div>
		
		
		<div id="sonBot" class="subcolumns">
			<div class="c15l"><div class="subr">&nbsp;</div></div>
			<div class="c85r"><div class="subc">
				<input id="bAbm" value="Grabar" type="button" class="bot">
				<input value="Limpiar" onclick="limpiar()" type="button" class="bot">
			</div></div>			
		</div>		
		
	</div><!--sonDatos-->

</div><!--contenido-->
</div><!--id="cuerpo" -->

<div id="pie">PIE</div>


<script language="javascript" type="text/javascript">

</script>
</body>
</html>
