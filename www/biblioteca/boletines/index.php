<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF8" />
	<meta name="verify-v1" content="l7JELgEzg8EoXw6LnrmsyH/r5kkgiFZlkxQ8JVAwGy8=" >
	<link rel="stylesheet" type="text/css" href="css/estilo.css" media="screen"/>
	<!--<link rel="stylesheet" type="text/css" href="print.css" media="print" />-->
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/diario.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/doctrina.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/fallos.js"></script>
	<title>BOLET&Iacute;N INFORMATIVO</title>
	<style>
		ro{text-decoration:underline; font-size:120%;}
		h3{
		font-size:24px;
		}
	.Estilo1 {font-size:xx-small;}
    </style>
</head>

<body>
	<div id="toptabs"></div>

	<div id="container">
		
        <div class="arriba"><br />SERVICIO DE INFORMACI&Oacute;N JUR&Iacute;DICA<br />&nbsp;</div>	
		<div class="centro">Acordada N&ordm; 18.675:&nbsp;&nbsp;Biblioteca Mart&iacute;n Zapata - Fallos Judiciales&nbsp;-&nbsp;Analista Jurisprudencial - Inform&aacute;tica Documental</div>
		<hr />
		<div id="main">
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
			
		</div>
	
		<div id="sidebar">
			<div id="especiales">
				<p>
					<ul style="margin:0; padding:0 1px 1px 0px; ">
						<li style="margin:0 0 1px 0; border-top:2px solid #F58E2A; background-color:#FFFFFF; padding:2px 1px 3px 5px; border-bottom:1px solid #F58E2A; list-style-type:none; border-left:5px solid #F58E2A; "><a href="/biblioteca/boletines/leyes/LEY ORGANICA TRIBUNALES.pdf" title="Ley Organica Tribunales" target="_self" style="font-size:11px; line-height:8px; color:#0000CC; font-weight:bold;">Ley Org&aacute;nica de Tribunales</a></li>					
						<li style="margin:0 0 0 0; background-color:#FFFFFF; padding:2px 1px 3px 5px; list-style-type:none; border-left:5px solid #F58E2A; border-bottom:2px solid #F58E2A; "><a href="/biblioteca/boletines/leyes/Reglamento.pdf" title="Reglamento del Poder Judicial" target="_self" style="font-size:11px; line-height:8px; color:#0000CC; font-weight:bold;">Reglamento del Poder Judicial</a></li>
					</ul>
					<div class="sidelink2">Especiales 2011</div>					
					<a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/2011/riesgos_0710/riesgos.php" class="sidelink1" target="_blank">Riesgos del Trabajo</a>
					
					<a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/2011/mujeres_0908/mujeres.php" class="sidelink1" target="_blank">Protecci&oacute;n Inte-<br />gral a las Mujeres</a>					
					
					<a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/2011/estres_2707/estres.php" class="sidelink1" target="_blank">Estr&eacute;s en el &Aacute;mbito Laboral</a>
					
					<a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/2011/violencia_1706/violencia.php" class="sidelink1" target="_blank">Violencia Familiar								&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					</a>
					
					<a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/2011/bioetica_0906/bioetica.php" class="sidelink1" target="_blank">Salud, Derecho y Bio&eacute;tica III 
					</a>
					
					<a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/2011/domesticas_0806/domesticas.php" class="sidelink1" target="_blank">Empleados Serv. Dom&eacute;stico 
					</a>
					
					<a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/2011/bioetica_2305/bioetica.php" class="sidelink1" target="_blank">Salud, Derecho y Bio&eacute;tica II 
					</a>
					
					<a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/2011/adopcion_0305/adopcion.php" class="sidelink1" target="_blank">Adopci&oacute;n &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
					</a>
					
					<a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/2011/bioetica_2704/bioetica.php" class="sidelink1" target="_blank">Salud, Derecho y Bio&eacute;tica I</a>
				
					<div class="sidelink2">Especiales 2010</div>
					<a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/02092010/laboral.php" class="sidelink1" target="_blank">Modificaciones LCT y Jornada</a>
					
					
					<a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/23082010/familia.php" class="sidelink1" target="_blank" >Familia</a>
					
					<a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/23062010/sociedades.php" class="sidelink1" target="_blank" >Sociedades y Concursos</a>
					
					<a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/10062010/mediacion.php" class="sidelink1" target="_blank" >Mediaci&oacute;n y Obligaci&oacute;n</a>
					<a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/15032010/def_consumidor.php" class="sidelink1" target="_blank" >Defensa del Consumidor</a>
					<a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/15032010/laboral.php" class="sidelink1" target="_blank" >Laboral II</a>
					<a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/11032010/menores.php" class="sidelink1" target="_blank" >Menores</a
					><a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/02032010/concursos.php" class="sidelink1" target="_blank" >Concursos</a>
					<a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/01032010/laboral.php" class="sidelink1" target="_blank" >Laboral I</a>
					<a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/24022010/penal.php" class="sidelink1" target="_blank" >Penal II</a>
					<a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/05022010/penal.php" class="sidelink1" target="_blank" >Penal I&nbsp;</a>
					<!--<a href="http://www.jus.mendoza.gov.ar/biblioteca/boletines/especiales/12112009/laboral.php" class="sidelink1" target="_blank" >2009 | Laboral</a>-->
				</p>
			</div><!--especiales-->
			<div id="bolAntes">Cargando...</div>
			<div id="novedades"><!--<p><strong>- Novedades</strong>--></p></div>			
		</div>
		
	  <div id="footer"> <span class="Estilo1">
			<b>Biblioteca Mart&iacute;n Zapata</b><br />
	   Integramente Desarrollado por: Ing. Amira Eluani - Inform&aacute;tica Documental</span>		</div>
		
	</div>
</body>
</html>

<script language="javascript" type="text/javascript">
armaTopTabs(); //menu.js
var ff="";
ff = '<? echo $_GET[ff]; ?>';//fecha
document.getElementById('fecha').value = ff;
setTimeout('disponibles()',500);//diario.js
</script>