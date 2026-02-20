// JavaScript Document
function armaMenu(){
	var menu = "";
	menu+='<div class="inside">';
	menu+='<div class="vnav">';
	menu+='<h3>CONSULTAS</h3>';
	menu+='<ul>';
	menu+='<li><a href="error.php" onclick="pedirInv(' + '\'consultaUn\'' + '); return false; ">Libro o Revista</a></li>';
	menu+='<li><a href="error.php" onclick="consBa(); return false; ">Bajas</a></li>';
	menu+='<li><a href="error.php" onclick="verInformes(); return false; ">Informes</a></li>';
	menu+='</ul>';
	menu+='</div><!--class="vnav"-->';
	
	menu+='<div class="vnav">';
	menu+='<h3>ALTAS</h3>';
	menu+='<ul>';
	menu+='<li><a href="error.php" onclick="altaLibro(); return false; ">Libro</a></li>';
	menu+='<li><a href="error.php" onclick="altaRevista(); return false; ">Revista</a></li>';
	menu+='<li><a href="error.php" onclick="pedirInv(' + '\'altaT\'' + '); return false; ">Temario</a></li>';
	menu+='<li><a href="error.php" onclick="pedirInv(' + '\'altaD\'' + '); return false; ">Unidad Repetida</a></li>';
	menu+='<li><a href="error.php" onclick="pedirInv(' + '\'altaDconInv\'' + '); return false; ">Unidad (con n&deg; de Inventario anterior)</a></li>';
	menu+='</ul>';
	menu+='</div><!--class="vnav"-->';
	
	menu+='<div class="vnav">';
	menu+='<h3>MODIFICACIONES</h3>';
	menu+='<ul>';
	menu+='<li><a href="error.php" onclick="pedirInv(' + '\'modU\'' + '); return false; ">Libro o Revista</a></li>';
	menu+='<li><a href="error.php" onclick="pedirInv(' + '\'modT\'' + '); return false; ">Temario</a></li>';
	menu+='<li><a href="error.php" onclick="pedirInv(' + '\'bajaU\'' + '); return false; ">Baja (Libro o Revista)</a></li>';
	menu+='</ul>';
	menu+='</div><!--class="vnav"-->';
	
	menu+='<div class="vnav">';
	menu+='<h3>ELIMINAR</h3>';
	menu+='<ul>';
	menu+='<li><a href="error.php" onclick="pedirInv(' + '\'eliU\'' + '); return false; ">Libro o Revista</a></li>';
	menu+='<li><a href="error.php" onclick="pedirInv(' + '\'eliT\'' + '); return false; ">Temario</a></li>';
	menu+='<li><a href="error.php" onclick="pedirInv(' + '\'eliD\'' + '); return false; ">Unidad Repetida (\'Desvincular\')</a></li>';
	menu+='</ul>';
	menu+='</div><!--class="vnav"-->';	
	document.getElementById('leftColumn').innerHTML = menu;
	
	var pie = "";
	pie+= '<p style="margin:0;">';
	pie+= 'Dise&ntilde;ado y Programado por: Ing. Amira Eluani&nbsp;&nbsp;';
	pie+= '</p>';
	document.getElementById('footer').innerHTML = pie;
	
	return;
}