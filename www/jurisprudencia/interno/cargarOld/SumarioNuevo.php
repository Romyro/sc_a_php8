<?php session_start(); ?>
<?php if(!$usuario){header("Location: indice.php");} ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>CARGAR JURISPRUDENCIA</title>
<link rel="stylesheet" type="text/css" href="" media="screen" />
<!----CALENDARIO---->
<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-green.css" title="win2k-cold-1" />
<script type="text/javascript" src="../calendario/calendar.js"></script>
<script type="text/javascript" src="../calendario/calendar-es.js"></script>
<script type="text/javascript" src="../calendario/calendar-setup.js"></script>
<!--FIN CALENDARIO-->
<script type="text/javascript" src="funciones/js_funciones.js"></script>
<script type="text/javascript" src="funciones/js_carga.js"></script>

<style type="text/css">
.botoncito{
font-size:9px; 
height:auto;
}
.fila{
width:90%;
background-color:#6699FF;
}


</style>

</head>
<body>
<div id="maincontainer">

	<div id="topsection">
		<div class="innertube"></div><!--innertube-->
	</div><!--topsection-->
	
	
	<div id="contentwrapper">
		<div id="contentcolumn">
			<div class="innertube">				
				<div id="elFallo">
				
				</div><!--elFallo-->
				
				<div id="elSumario" style="position:relative; z-index:3; ">
				
				  <table width="100%"  border="0" cellspacing="0" cellpadding="0">
					  <tr>
						<td class="izq">Materia:</td>
						<td id="tdMateria">&nbsp;</td>
					  </tr>
					  <tr>
						<td class="izq">Voces:</td>
						<td id="tdVoces">
							<textarea name="txtVoces" cols="100" rows="2" readonly id="txtVoces" style="overflow:auto;" onfocus="verTesauro()"></textarea>
						</td>
					  </tr>
					  <tr>
						<td class="izq">Texto:</td>
						<td><textarea name="txtTexto" class="texto" rows="5" id="txtTexto" style="overflow:scroll;"></textarea></td>
					  </tr>
					  <tr>
						<td colspan="2">&nbsp;</td>
					  </tr>
					  <tr>
					    <td colspan="2" align="center">
							<input name="botSumGra" type="button" class="boton" id="botSumGra" value="Grabar" onclick="validaSumario()" />							
						</td>
				    </tr>
				  </table>
					
					<form action="" method="get" name="f1">
						<input type="text" name="hBd" id="hBd" />
						<input type="text" name="hId" id="hId" />
						<input type="text" name="hFallo" id="hFallo" />
					</form>
					
			    </div><!--elSumario-->
				
				
				<div id="esTesauro" style="visibility:hidden; z-index:2; position:relative; ">
					<input name="txtPalabra" type="text" class="texto" id="txtPalabra" onkeyup="buscaT()" /><br/>
					<table width="100%"  border="0" cellspacing="0" cellpadding="0">
					  <tr align="center" valign="middle">
						<td><div align="center"><a href='#' onclick='buscaTesauro("A")'>A</a></div></td>
						<td><div align="center"><a href='#' onclick='buscaTesauro("B")'>B</a></div></td>
						<td><div align="center"><a href='#' onclick='buscaTesauro("C")'>C</a></div></td>
						<td><div align="center"><a href='#' onclick='buscaTesauro("D")'>D</a></div></td>
						<td><div align="center"><a href='#' onclick='buscaTesauro("E")'>E</a></div></td>
						<td><div align="center"><a href='#' onclick='buscaTesauro("F")'>F</a></div></td>
						<td><div align="center"><a href='#' onclick='buscaTesauro("G")'>G</a></div></td>
						<td><div align="center"><a href='#' onclick='buscaTesauro("H")'>H</a></div></td>
						<td><div align="center"><a href='#' onclick='buscaTesauro("I")'>I</a></div></td>
						<td><div align="center"><a href='#' onclick='buscaTesauro("J")'>J</a></div></td>
						<td><div align="center"><a href='#' onclick='buscaTesauro("K")'>K</a></div></td>
						<td><div align="center"><a href='#' onclick='buscaTesauro("L")'>L</a></div></td>
						<td><div align="center"><a href='#' onclick='buscaTesauro("M")'>M</a></div></td>
						<td><div align="center"><a href='#' onclick='buscaTesauro("N")'>N</a></div></td>
						<td><div align="center"><a href='#' onclick='buscaTesauro("&Atilde;")'>&Ntilde;</a></div></td>
						<td><div align="center"><a href='#' onclick='buscaTesauro("O")'>O</a></div></td>
						<td><div align="center"><a href='#' onclick='buscaTesauro("P")'>P</a></div></td>
						<td><div align="center"><a href='#' onclick='buscaTesauro("Q")'>Q</a></div></td>
						<td><div align="center"><a href='#' onclick='buscaTesauro("R")'>R</a></div></td>
						<td><div align="center"><a href='#' onclick='buscaTesauro("S")'>S</a></div></td>
						<td><div align="center"><a href='#' onclick='buscaTesauro("T")'>T</a></div></td>
						<td><div align="center"><a href='#' onclick='buscaTesauro("U")'>U</a></div></td>
						<td><div align="center"><a href='#' onclick='buscaTesauro("V")'>V</a></div></td>
						<td><div align="center"><a href='#' onclick='buscaTesauro("W")'>W</a></div></td>
						<td><div align="center"><a href='#' onclick='buscaTesauro("X")'>X</a></div></td>
						<td><div align="center"><a href='#' onclick='buscaTesauro("Y")'>Y</a></div></td>
						<td><div align="center"><a href='#' onclick='buscaTesauro("Z")'>Z</a></div></td>
					  </tr>
					  <tr align="center" valign="middle">
					    <td colspan="27"><hr /></td>
				      </tr>
					</table>
					<br />
					<div id="esResultado" style="height:200px;background-color:#FFFFCC;overflow:auto; "></div>
					<br />
					<div id="esPrevio" style="background-color:#CCFFCC; clear:both; overflow:auto; padding-right:10px; "></div>
					
					<div id="losBotones" align="center">
					  <input name="botTesAce" type="button" class="boton" id="botTesAce" value="Aceptar" onclick="aceptaTesauro()"/>
</div>
				
				
				
				
				
				
				</div><!--esTesauro-->
				
				<div id="prueba"></div>
			</div><!--innertube-->
		</div><!--contentcolumn-->
	</div><!--contentwrapper-->
	

	

</div><!--maincontainer-->
</body>
</html>

<script language="javascript" type="text/javascript">
var bd = '<? echo $_GET[hBd]; ?>';
var id = '<? echo $_GET[hId]; ?>';
var fallo = '<? echo $_GET[hFallo]; ?>';
document.getElementById('hBd').value = bd;
document.getElementById('hId').value = id;
document.getElementById('hFallo').value = fallo;
//alert(fallo + "\n" + bd + "\n" + id);
elFallo(id,bd);


</script>