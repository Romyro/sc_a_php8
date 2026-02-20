// JavaScript Document
function armaMenu(){
	var menu = ""
	menu+='<ul>';
	menu+='<li><a id="mAltaF" href="#" onclick="mostrar(\'altaF\')">Cargar Nuevo Fallo&nbsp;&nbsp;&nbsp;</a></li>';
	menu+='<li><a id="mModificaF" href="#" onclick="mostrar(\'modificaF\')">Modificar Fallo&nbsp;&nbsp;&nbsp;</a></li>';
	menu+='<li><a id="mEliminaF" href="#" onclick="mostrar(\'bajaF\')">Eliminar Fallo&nbsp;&nbsp;&nbsp;</a></li>';
	menu+='<li><a href="#" onclick="mostrar(\'altaS\')">Cargar Sumario&nbsp;&nbsp;&nbsp;</a></li>';
	menu+='<li><a href="#">Consultar&nbsp;&nbsp;&nbsp;</a></li>';
	menu+='</ul>';
	
	document.getElementById('esMenu').innerHTML = menu;
	return;
	
}

