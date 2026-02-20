// JavaScript Document
function menu(){	
	var menu = '';
	menu+= '<div class="vnav">';
	//menu+= '<ul><li>';
	//menu+= '<a href="../lean/index.html"><big><strong>Skidoo (Lean)</strong></big></a></li></ul>';
	menu+= '<h5>INFORMES</h5>';
	menu+= '<ul><li><a href="#" onclick="verInformes(); return false; ">Informes</a></li>';
	menu+= '<li><a href="#">Otros</a></li></ul>';
	menu+= '</div><!-- class="vnav"-->';
	
	menu+= '<div class="vnav">';
	menu+= '<h5>CONSULTAR</h5>';
	menu+= '<ul><li><a href="#" onclick="pedirInv(\'consultaOb\'); return false; ">Libro o Revista</a></li>';
	menu+= '<li><a href="#" onclick="consBa(); return false; ">Bajas</a></li></ul>';
	menu+= '</li>';
	menu+= '</div><!-- class="vnav"-->';
		
	menu+= '<div class="vnav">';
	menu+= '<h5>ALTAS</h5>';
	menu+= '<ul><li><a href="#" onclick="actualizaOb(\'A\',\'L\'); return false; ">Libro</a></li>';
	menu+= '<li><a href="#" onclick="actualizaOb(\'A\',\'R\'); return false; ">Revista</a></li>';
	menu+= '<li><a href="#" onclick="pedirInv(\'altaT\'); return false; ">Temario</a></li>';
	menu+= '<li><a href="#" onclick="pedirInv(\'altaD\'); return false; ">Unidad Repetida</a></li>';
	menu+= '<li><a href="#" onclick="pedirInv(\'altaDconInv\'); return false; ">Unidad (con n&deg; de Inventario anterior)</a></li></ul>';
	menu+= '</div><!-- class="vnav"-->';
		
	menu+= '<div class="vnav">';
	menu+= '<h5>MODIFICACIONES</h5>';
	menu+= '<ul><li><a href="#" onclick="actualizaU(\'M\',\'L\'); return false; ">Libro o Revista</a></li>';
	menu+= '<li><a href="#" onclick="pedirInv(\'modT\'); return false; ">Temario</a></li>';
	//menu+= '<li><a href="#" onclick="pedirInv(\'bajaU\'); return false; ">Baja (Libro o Revista)</a></li></ul>';
	menu+= '</div><!-- class="vnav"-->';
		
	menu+= '<div class="vnav">';
	menu+= '<h5>ELIMINAR</h5>';
	menu+= '<ul><li><a href="#" onclick="actualizaU(\'B\',\'L\'); return false; ">Libro o Revista</a></li>';
	menu+= '<li><a href="#" onclick="pedirInv(\'eliT\'); return false; ">Temario</a></li>';
	menu+= '<li><a href="#" onclick="pedirInv(\'eliD\'); return false; ">Unidad Repetida (Desvincular)</a></li></ul>';	
	menu+= '</div><!-- class="vnav"-->';
	
	menu+= '<div class="vnav">';
	menu+= '<h5>COPIAS DE SEGURIDAD</h5>';
	menu+= '<ul><li><a href="#" >Copia a Gmail</a></li></ul>';
	menu+= '</div><!-- class="vnav"-->';
		
	document.getElementById('menuIzq').innerHTML = menu;
	
	document.getElementById('footer').innerHTML = "Dise&ntilde;o y Programaci&oacute;n: Ing. Amira Eluani";
	return;
}