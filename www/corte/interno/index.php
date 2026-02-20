<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml2/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en">

<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<meta http-equiv="Window-target" content="_blank" >
<link rel="stylesheet" type="text/css" href="ajaxtabs/ajaxtabs.css" media="screen" />
<link rel="stylesheet" type="text/css" href="ajaxtabs/imprimir.css" media="print" />


<style media="screen">
#pie{
width:100%;
text-align:center;
font-size:70%;
}
</style>

<script type="text/javascript" src="ajaxtabs/ajaxtabs.js">

/***********************************************
* Ajax Tabs Content script v2.2- © Dynamic Drive DHTML code library (www.dynamicdrive.com)
* This notice MUST stay intact for legal use
* Visit Dynamic Drive at http://www.dynamicdrive.com/ for full source code
***********************************************/

</script>

</head>

<body bgcolor="#6792BC">
	
	<div id="jurisTabs" class="indentmenu">
		<ul>
			<li><a href="consulta/consulta.php" rel="#iframe" class="selected">Consultar</a></li>
			<!--<li><a href="informes/informes.php" rel="#iframe">Mostrar</a></li>	-->
			<li><a href="carga/carga.php" rel="#iframe">Cargar</a></li>			
			<li><a href="/jurisprudencia/tesauro/tesauro.php" target="_blank">Tesauro</a></li>		
			<li><a href="/corte/interno/pautas.php" target="_blank">Pautas</a></li>	
		</ul>
		<br style="clear: left" />
	</div>

	
	
	<div id="jurisprudencia" style="border:1px solid gray; height:800px; margin-bottom:1em; background-color:#FFFFFF ">
	</div>
	
	<div id="pie">Contacto en Informática Documental: Ing. Amira Eluani, tel. 4493202</div>


<script type="text/javascript">
var miJuris=new ddajaxtabs("jurisTabs", "jurisprudencia")
miJuris.setpersist(false)
miJuris.setselectedClassTarget("link")
miJuris.init()



</script>

</body>
</html>