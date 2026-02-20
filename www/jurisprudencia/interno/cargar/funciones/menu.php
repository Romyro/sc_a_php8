<?php
if($_GET[funcion]=="armarMenu"){
	$menu = "
	<ul class='markermenu'>
		<li id='lsc'><a href='datos.php?bd=sc'>Suprema Corte</a></li>
		<li id='lcci'><a href='datos.php?bd=cci'>C&aacute;maras Civiles</a></li>
		<li id='lccr'><a href='datos.php?bd=ccr'>C&aacute;maras Penales</a></li>
		<li id='ltpm'><a href='datos.php?bd=tpm'>Menores</a></li>
		<li><a href='datos.php?bd=lab'>C&aacute;maras Laborales</a></li>
		<li><a href='datos.php?bd=jco'>Jdos. Correccionales</a></li>
		<li><a href='datos.php?bd=jci'>Juzgados Civiles</a></li>
		<li><a href='simple.php'>B&uacute;squeda Simple</a></li>		
		<li><a href='ayuda/inicio.php' target='_blank'>Ayuda</a></li>
		<div id='fecha'>&nbsp;</li>
		<div id='reloj'>&nbsp;</li>	
		
	</ul>
	";
	$pie = "Servicio de Informaci&oacute;n Jur&iacute;dica&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href=\"mailto:aeluani@jus.mendoza.gov.ar\">Ing. Amira Eluani</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Tel.: 02614493202";
	echo $menu;	
}

?>
