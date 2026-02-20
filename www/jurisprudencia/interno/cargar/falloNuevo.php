<?php session_start(); ?>
<?php if(!$usuario){header("Location: indice.php");} ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<title>CARGAR JURISPRUDENCIA</title>
	<link rel="stylesheet" type="text/css" href="css/cargar.css" media="screen" />	
	<!----CALENDARIO---->
	<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-green.css" title="win2k-cold-1" />
	<script type="text/javascript" src="../calendario/calendar.js"></script>
	<script type="text/javascript" src="../calendario/calendar-es.js"></script>
	<script type="text/javascript" src="../calendario/calendar-setup.js"></script>	
	<!--FIN CALENDARIO-->
	<script type="text/javascript" src="funciones/js_funciones.js"></script>
	
	<script language="javascript" type="text/javascript">
		var bd = '<? echo $_GET[bd]; ?>'; // tipo de tribunal en que hará la búsqueda
								  //valores posibles: SC, CC; CCI, CCR, TPM, LAB, JCI, JCO
		if(bd==""){
			bd = '<? echo $_GET[hBd]; ?>';
		}
		
		bd = bd.toUpperCase();
		if(bd=="CC"){bd="CCI";}
		else{
			if(bd=="JCI" || bd=="JC"){bd="JC";}
		}
		alert(bd);
	</script>

</head>
<body>
<div id="maincontainer">

	<div id="topsection">
		<div class="innertube"></div><!--innertube-->
	</div><!--topsection-->
	
	
	<div id="contentwrapper">
		<div id="contentcolumn">
			<div class="innertube">				
				<div id="tribunal"></div>
				<div id="datos">
				<form action="falloCargar.php" method="get" name="fCargar" id="fCargar">
					<table width="80%" align="center" border="0" cellspacing="0" cellpadding="0">
					  <tr>
						<td width="25%" class="izq">Fecha:&nbsp;</td>
						<td width="75%" class="alto">
							<input type="text" name="tFecha" id="tFecha"  class="fec" onchange="expedienteFoco();"/>
							<input type="button" id="bLanzador" value="..." class="lanzador"/>
					    </td>
					  </tr>
					  <tr>
						<td class="izq">Tribunal:&nbsp;</td>
						<td id="tdTribunal"></td>
					  </tr>
					  <tr>
						<td class="izq">Expte. Nº:&nbsp;</td>
						<td><input name="tExpediente" type="text" class="texto" id="tExpediente" /></td>
					  </tr>
					  <tr>
						<td colspan="2"  class="alto"><hr /></td>
					  </tr>
					  <tr>
						<td colspan="2" align="center">
							<input name="bBuscaFallo" type="button" class="boton" id="bBuscaFallo" value="Buscar" onclick="validarDatos(bd)" />
							<input name="bBorraDatos" type="button" class="boton" id="bBorraDatos" value="Borrar" />
							<input name="bMenu" type="button" class="boton" id="bMenu" value="Menu" onclick="irAMenu()" />
							
						</td>
					  </tr>
					</table>
				</form>
				</div><!--datos-->
				<form action="" method="get" name="form">
                  <input name="hId" type="hidden" id="hId" value="" />					
                  <input name="hBd" type="hidden" id="hBd" value="" />
				</form>
			</div><!--innertube-->
		</div><!--contentcolumn-->
	</div><!--contentwrapper-->
	

	

</div><!--maincontainer-->
</body>
</html>

<script language="javascript" type="text/javascript">
//var bd = '<? echo $_GET[bd]; ?>'; // tipo de tribunal en que hará la búsqueda
								  //valores posibles: SC, CCI, CCR, TPM, LAB, JCI, JCO
var tt;
switch(bd){
		case "SC": tt = "SUPREMA CORTE";			
		break;
		case "CCI": tt = "CÁMARAS EN LO CIVIL";
		break;
		case "CC": tt = "CÁMARAS EN LO CIVIL";
		break;
		case "CCR": tt = "CÁMARAS EN LO CRIMINAL";
		break;
		case "TPM": tt = "TRIBUNALES PENALES DE MENORES";
		break;
		case "LAB": tt = "CÁMARAS EN LO LABORAL";
		break;			
		case "JCI": tt = "JUZGADOS EN LO CIVIL";
		break;			
		case "JC": tt = "JUZGADOS EN LO CIVIL";
		break;		
		case "JCO": tt = "JUZGADOS EN LO CORRECCIONAL";
		break;			
}	
document.getElementById('tribunal').innerHTML = "<h1>"+tt+"</h1><br>";


function irAMenu(){
	document.getElementById('fCargar').action = "indice.php";
	document.getElementById('fCargar').submit();
}



buscarTribunal(bd);

Calendar.setup({
	inputField     :    "tFecha",      // id del campo de texto
    ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
    button         :    "bLanzador"   // el id del botón que lanzará el calendario
});
function expedienteFoco(){document.getElementById('tExpediente').focus();}

function submitenter(myfield,e){
	var keycode;
	if (window.event) keycode = window.event.keyCode;
	else if (e) keycode = e.which;
	else return true;
	
	if (keycode == 13){		
		validarFallo(bd);
		//alert("DISCULPE LA MOLESTIA.\nPÁGINA EN CONSTRUCCIÓN.\n");
		return false;
   }else{return true;}
}

</script>