<!DOCTYPE html>
<html>
<head>
<title>CLIENTES</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="css/base.css" type="text/css" media="all">
<link rel="stylesheet" href="css/formularios.css" type="text/css" media="all">
<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all">
<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/eventos.js"></script>
<script language="javascript" type="text/javascript" src="funciones/clientes.js"></script>
<!--
<script language="javascript" type="text/javascript" src="funciones/abm.js"></script>
<script language="javascript" type="text/javascript" src="funciones/autores.js"></script>

<script language="javascript" type="text/javascript" src="funciones/editoriales.js"></script>
<script language="javascript" type="text/javascript" src="funciones/abm_ejemplar.js"></script>
-->
<style>
a{cursor:pointer; }
#contenido{padding:0 2%;  }
.container{margin-bottom:30px; }

#sonDatos{margin:auto; width:80%; }



ul {
  list-style-type: none;
  margin: 0;
  padding: 0;
  overflow: hidden;
  background-color: #333;
}

li {
  float: right;
}

li a {
  display: block;
  color: white;
  text-align: center;
  padding: 14px 16px;
  text-decoration: none;
}

.active {
  background-color: #4CAF50;
}

</style>

</head>
<body>

<!-- Header -->
<div class="header">
  <h1>My Website</h1>
  
</div>

<!-- Navigation Bar -->
<div class="navbar">
  <a onClick='SabmC("altaCli")'>Altas</a>
  <a onClick='SabmC("editaCli")'>Modificaciones</a>
  <a onClick='SabmC("bajaCli")'>Bajas</a>
  <a href="#">Link</a>
  <a href="#">Link</a>
</div>



<div id="contenido">
	
	
	<div id="busCli" class="container">		
		<div class="row">
			<div class="c20l"><div class="der"><label for="datoUsuario">Apellido</label></div></div>
			<div class="c80l"><input id="datoUsuario" type="text"></div>
		</div>
		<br>
		<div class="row">
			<div class="c20l"></div>
			<div class="c80l"><div class="cen"><input type="button" value="Buscar" id="botBus">                			
          		<input type="button" value="Cancelar" onClick="cancelaE()"></div></div>
		</div>				
	</div><!--busInv container-->
	
	<div class="container" id="sonDatos">	
		<div class="row"><label for="apellido">Apellido/s</label><input id="apellido" type="text"></div>	
		<div class="row"><label for="nombre">Nombre/s</label><input id="nombre" type="text"></div>
		<div class="row">
			<div class="c15l"><label for="tipo">Documento</label>
				<select id="tipo">
					<option value="DNI">D.N.I.</option>
					<option value="LE">L.E.</option>
					<option value="LC">L.C.</option>
				    <option value="CePro">C&eacute;d.Prov.</option>
				    <option value="CeFed">C&eacute;d.Fed.</option>
				    <option value="Pasap">Pasaporte</option>
					<option value="Otr">Otro...</option>
			    </select></div>
			<div class="c85l"><label for="dni">N&uacute;meno</label><input id="dni" type="text"></div>
		</div>	
		
		<div class="row"><div class="c50l"><label for="nacionlaidad">Nacionalidad </label><input type="text" id="nacionalidad" ></div>
			<div class="c50l"><label for="nacimiento">Fecha de Nacimiento </label><input type="text" id="nacimiento" ></div>		
		</div>
		<div class="row"><label for="dom_part">Domicilio </label><input type="text" id="dom_part" ></div>
		<div class="row"><label for="localidad">Localidad / Departamento </label><input type="text" id="localidad" ></div>
		<div class="row"><label for="cel_part">Tel&eacute;fono Celular </label><input id="cel_part" type="text" ></div>		
		<div class="row"><label for="tel_part">Tel&eacute;fono Fijo </label><input id="tel_part" type="text" ></div>
		<div class="row"><label for="mail">Email </label><input id="mail" type="text" ></div>
	
		<div class="row">Datos Laborales</div>
		
		<div class="row"><label for="trabajo">Lugar de Trabajo </label><input id="trabajo" type="text" ></div>
		<div class="row"><label for="dom_lab">Domicilio Laboral </label><input type="text" id="dom_lab" ></div>
		<div class="row"><label for="tel_lab">Tel&eacute;fono Laboral</label><input id="tel_lab" type="text" ></div>
		
		
		
		<div  class="row"><label for="obs">Observaciones</label><textarea id="observaciones"  style="height:70px"></textarea></div>
		
		
		
		<div class="row" ><div class="cen"><br>
			<input id="abmE" type="button" value="Grabar" class="boton">
			<!--<input type="button" value="Limpiar" class="boton" onClick="limpiaDatos()" >-->
			<input type="button" value="Cancelar" class="boton" onClick="cancelaE()">
		</div></div>
		
	</div><!--sonDatos container-->
	
	<div id="esRespuesta" class="container"></div>
</div><!--contenido-->




	
	
</div><!--contenido-->

<!-- Footer -->
<div class="footer">
  <h2><a href="#" onClick="casi()"></a>Footer</h2>
</div>


<script language="javascript" type="text/javascript">
limpiaCli();
$('datoUsuario').onkeypress = soloLetras;
$('datoUsuario').onkeyup = function(){
	var ape = $('datoUsuario').value.trim();
	if(ape!=""){
		buscaCli("",ape,"","","","","","","","listaCli");
	}

}

</script>
</body>
</html>
