<?php
if($_GET['funcion']=="menu"){
	$m = '<a href="index.php" onclick="irF(\'cargar\'); return false" >Cargar Nuevo Fallo &nbsp;&nbsp;&nbsp;</a><span style="font-size:120%; " >|</span>';
	$m.= '<a href="datosFal.php" onclick="irF(\'modificar\'); return false" >Modificar Fallo &nbsp;&nbsp;&nbsp;</a><span style="font-size:120%; " >|</span>';
	$m.= '<a href="buscaFal.php" onclick="irF(\'eliminar\'); return false" >Eliminar Fallo&nbsp;&nbsp;&nbsp;</a><span style="font-size:120%; " >|</span>';
	$m.= '<a href="buscaFal.php" onclick="irS(\'cargar\'); return false" >Cargar Sumario&nbsp;&nbsp;&nbsp;</a><span style="font-size:120%; " >|</span>';
	$m.= '<a href="consulta.php"  >Consultar&nbsp;&nbsp;&nbsp;</a><span style="font-size:120%; " >|</span>';
	//$m.= '<a href="consulta.php" onclick="irC(\'consultar\')" >Consultar&nbsp;&nbsp;&nbsp;</a><span style="font-size:120%; " >|</span>';
	echo $m;
}
	
?>