// JavaScript Document
function armaMenu(){
	var menu = ""
	menu+='<ul>';
	menu+='<li><a href="#">Cargar Nuevo Fallo</a></li>';
	menu+='<li><a href="#">Modificar Fallo</a></li>';
	menu+='<li><a href="#">Eliminar Fallo</a></li>';
	menu+='<li><a href="#">Cargar Sumario</a></li>';
	menu+='<li><a href="#">Consultar</a></li>';
	menu+='</ul>';
	
	document.getElementById('esMenu').innerHTML = menu;
	return;
	
}