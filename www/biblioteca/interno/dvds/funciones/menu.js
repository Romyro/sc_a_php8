// JavaScript Document
function menu(){
	var menu = '';
	menu+= '<dl id="gallery">';
	menu+= '<dt>-  VIDEOS  -</dt>';
	menu+= '<dd><a href="#" title="Consultar" onclick="verBuscar(\'s\');">&nbsp;Consultar</a></dd>';
	menu+= '<dd><a href="#" title="Prestar" onclick="verIdentificador(\'prestar\');">&nbsp;Prestar</a></dd>';
	menu+= '<dd><a href="#" title="Devolver" onclick="verIdentificador(\'devolver\');">&nbsp;Devolver</a></dd>';
	menu+= '<dd><a href="#" title="Cargar" onclick="verActualizar(\'alta\');">&nbsp;Cargar</a></dd>';
	menu+= '<dd><a href="#" title="Modificar" onclick="verIdentificador(\'editar\');">&nbsp;Modificar</a></dd>';
	menu+= '<dd><a href="#" title="Agregar Copia" onclick="verIdentificador(\'copiar\');">&nbsp;Agregar Copia</a></dd>';
	menu+= '<dd><a href="#" title="Eliminar Copia" onclick="verIdentificador(\'borrarCopia\');">&nbsp;Eliminar Copia</a></dd>';
	menu+= '<dd><a href="#" title="Borrar" onclick="verIdentificador(\'borrar\');">&nbsp;Borrar</a></dd>';
	menu+= '<dd><a href="#" title="Ver Todos" onclick="verBuscar(\'todo\');">&nbsp;Ver Todos</a></dd>';
	menu+= '<dd><br><br><br><br><br><br></dd>';
	menu+= '</dl>';
	
	document.getElementById('esMenu').innerHTML = menu;
	
	document.getElementById('pie').innerHTML = "Dise&ntilde;o y Programaci&oacute;n: Ing. Amira Eluani";
	return;
}