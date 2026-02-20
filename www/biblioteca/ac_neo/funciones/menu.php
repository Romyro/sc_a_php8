<?php

$hoy = fecha();
$menu = "<div class='mbuttons'>";
$menu.= "<p class='te'>ACORDADAS</p>";
//$menu.= "<a href='acordadas.php?accion=consultar' >Consultar</a>";
$menu.= '<a onclick="return changeIframeSrc(\'ifrm\', \'acordadas.php\')" href="#" >Consultar</a>';
$menu.= '<a onclick="return changeIframeSrc(\'ifrm\',\'funciones/acordadas.php\')" href="#">Ver Todas</a>';
//<a onclick="return changeIframeSrc('ifrm', this.href)" href="load2.html">Page 2</a>
//$menu.= "<a href='acordadas.php?accion=verTo' >Ver Todas</a>";
$menu.= "<p class='te'>DECRETOS</p>";
$menu.= '<a onclick="return changeIframeSrc(\'ifrm\', \'decretos.php\')" href="#">Consultar</a>';
//$menu.= "<a href='decretos.php?accion=consultar' >Consultar</a>";
$menu.= '<a onclick="return changeIframeSrc(\'ifrm\',\'funciones/decretos.php\')" href="#">Ver Todos</a>';
//$menu.= "<a href='decretos.php?accion=verTo' >Ver Todos</a>";
//$menu.= "<a href='decretos.php?accion=cargar' >Cargar</a>";						
//$menu.= "<a href='decretos.php?accion=borrar' >Borrar</a>";
//$menu.= "<a href='decretos.php?accion=modificar' >Modificar</a>";
$menu.= "<p class='esHoy'><br><br>".$hoy."<br></p>";
$menu.= "</div><!--class mbuttons-->";
$pie = 'Webmaster:&nbsp;<a href="mailto:aeluani@jus.mendoza.gov.ar">Ingeniera Amira Eluani</a>&nbsp;-&nbsp;Tel.:&nbsp;02614493202';
$arriba = "GESTI&Oacute;N DE DECRETOS Y ACORDADAS<br><span>BIBLIOTECA MART&Iacute;N ZAPATA</span>";
echo $menu."*".$pie."*".$arriba;

//MESES PARA FECHA EN MENU
function fecha(){
	$dia = array('Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado');
	$mes = array('Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre');
	$w = date('w'); //Representación numérica del día de la semana. 0 (Domingo) a 6 (Sábado)
	$d = date('d'); //Día del mes, 2 dígitos con ceros iniciales 01 a 31
	$n = date('n'); //Representación numérica de un mes, sin ceros iniciales 1 (Enero) a 12 (Diciembre)
	$n = $n - 1;
	$Y = date('Y'); //Representación numérica completa de un año, 4 dígitos
	$dd = $dia[$w]; //Nombre día de la semana
	$mm = $mes[$n]; //Nombre del mes
//	$hoy = "Domingo 31 de Septiembre de 2009<br>";
	$hoy = $dd." ".$d." de ".$mm." de ".$Y."<br>";
	$hoy.= '<label id="hora"></label><br><br><br><br><br><br><br>';
	$hoy.= '<br><br><br><br><br>';
	$hoy.= '<br><br><br><br><br>';
	return $hoy;
}
?>
