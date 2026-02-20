// JavaScript Document
function menus(){
	var m = '<ul>';
	m+='<li><a href="/biblioteca/interno/axo1/busquedas.php" target="_self" id="mh1">Buscar</a><li>';
	m+='<li><a href="/biblioteca/interno/axo1/revistas.php" target="_self" id="mh2">Cardex</a><li>';
	m+='<li><a href="/biblioteca/interno/axo1/listado.php" target="_self" id="mh3">Listado</a><li>';
	$('menuH').innerHTML = m;
	var d = '<a href="#arriba"><img vspace="1" border="0" src="picts/subir.gif"></a><br>';
	d+='<a href="#abajo"><img vspace="1" border="0" src="picts/bajar.gif"></a><br>';
	$('menuD').innerHTML = d;
	return;
}

