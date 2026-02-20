<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
	<head><title>PODER JUDICIAL DE MENDOZA | BIBLIOTECA</title>	
	<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
	<!--<meta http-equiv="expires" content="-1" />-->
	<meta http-equiv= "pragma" content="no-cache" />
	<meta name="robots" content="all" />	
	<link rel="stylesheet" href="/biblioteca/interno/inicio/css/base.css" type="text/css" media="all" />	
	<link rel="stylesheet" href="/biblioteca/interno/inicio/css/menu.css" type="text/css" media="all" />	
	<link rel="stylesheet" href="/biblioteca/interno/inicio/css/menuh.css" type="text/css" media="all" />	
	<link rel="stylesheet" href="/biblioteca/interno/inicio/css/top.css" type="text/css" media="all" />
	<link rel="stylesheet" href="css/style.css" type="text/css" media="all" />
	<link rel="stylesheet" href="/biblioteca/interno/inicio/css/cuadros.css" type="text/css" media="all" />
	
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<!--<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>-->
	<script language="javascript" type="text/javascript" src="funciones/diario.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/doctrina.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/fallos.js"></script>
	
</head>

<body>

<div id="top">
	<div id="escudo">&nbsp;</div><div id="letras">&nbsp;</div>
</div><!--top-->

<div id="menuh">
	<ul id="navlist">
		<li id="active"><a href="#" id="current">Inicio</a></li>
		<li><a href="#">Doctrina</a></li>
		<li><a href="#">Jurisprudencia</a></li>
		<li><a href="#">Fallos Judiciales</a></li>
		<li><a href="#">Item five</a></li>
	</ul>
</div><!--menuh-->

<div id="izquierda">
	<!--<div id="options">
		<a href="javascript:parentAccordion.pr(1)">Expandir</a> | <a href="javascript:parentAccordion.pr(-1)">Colapsar</a>
	</div>-->
	
	<div id="menuV">		
		<ul class="acc" id="acc">
			<li><h3>BOLETINES ESPECIALES</h3>
				<div class="acc-section">
					<div class="acc-content">
						<ul class="acc" id="nested">
							<li><h3>Año 2011</h3>
								<div class="acc-section">
									<div class="acc-content">
										<ul>
											<li><a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/2011/adopcion_0305/adopcion.php" class="sidelink1" target="_blank">Adopci&oacute;n</a></li>
											<li><a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/2011/bioetica_2704/bioetica.php" class="sidelink1" target="_blank">Salud, Derecho y Bio&eacute;tica</a></li>
										</ul>
									</div>
								</div>
							</li>
							<li><h3>Año 2010</h3>
								<div class="acc-section">
									<div class="acc-content">										
										<ul>
											<li><a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/02092010/laboral.php" class="sidelink1" target="_blank">Modificaciones a la L.C.T. y Ley de Jornada</a></li>
											<li><a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/23082010/familia.php" class="sidelink1" target="_blank" >Familia</a></li>
											<li><a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/23062010/sociedades.php" class="sidelink1" target="_blank" >Sociedades y Concursos</a></li>
											<li><a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/10062010/mediacion.php" class="sidelink1" target="_blank" >Mediaci&oacute;n y Obligaci&oacute;n</a></li>
											<li><a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/15032010/def_consumidor.php" class="sidelink1" target="_blank" >Defensa del Consumidor</a></li>
											<li><a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/15032010/laboral.php" class="sidelink1" target="_blank" >Laboral II</a></li>
											<li><a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/11032010/menores.php" class="sidelink1" target="_blank" >Menores v&iacute;ctimas de delitos</a
											></li>
											<li><a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/02032010/concursos.php" class="sidelink1" target="_blank" >Concursos</a></li>
											<li><a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/01032010/laboral.php" class="sidelink1" target="_blank" >Laboral I</a></li>
											<li><a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/24022010/penal.php" class="sidelink1" target="_blank" >Penal II</a></li>
											<li><a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/05022010/penal.php" class="sidelink1" target="_blank" >Penal I </a></li>					
										</ul>
									</div>
								</div>
							</li>
						</ul>				
					</div>
				</div>
			</li>	
			
			<li><h3>BOLETINES DIARIOS</h3>
				<div class="acc-section">
					<div class="acc-content">
						<div id="bolAntes">Cargando...</div>
					</div>
				</div>
			</li>
		</ul>
		<script type="text/javascript" src="funciones/script.js"></script>
		<script type="text/javascript">
			var parentAccordion=new TINY.accordion.slider("parentAccordion");
			parentAccordion.init("acc","h3",0,1);
			var nestedAccordion=new TINY.accordion.slider("nestedAccordion");
			nestedAccordion.init("nested","h3",-1,-1,"acc-selected");
		</script>
		
		
	</div><!--menuV-->
	
	

</div><!--izquierda-->
	
<div id="derecha">	

			<!--<label>ultimo</label>-->
			<input name="ultimo" type="hidden" id="ultimo" readonly="" /> 
			<!--<label>fecha</label>-->
			<input name="fecha" type="hidden" id="fecha" readonly="" />       
			<!--<label>hay</label>-->
			<input name="hay" type="hidden" id="hay" value="0" readonly="" /> 
			<!--<label>primero</label>-->
			<input name="primero" type="hidden" id="primero" readonly="" /> 
			<div id="espera" style="visibility:hidden; ">
				<br /><img src="images/loading.gif" /><br />
				<b>Cargando...</b><br />
			</div><!--espera--> 	
			<div id="esDia"></div><br/>
			<div id="sonDoctrinas" class="sonDoctrinas"></div>
			<div id="sonFallos" class="sonFallos" style="text-align:left; "></div>		


</div><!--derecha-->
<!--<div id="pie">PIE</div>-->
<script type="text/javascript">
	var ff="";
	ff = '<? echo $_GET[ff]; ?>';//fecha
	document.getElementById('fecha').value = ff;
	setTimeout('disponibles()',500);//diario.js
</script>
</body>
</html>
