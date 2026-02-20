// JavaScript Document

function borra(id){
	document.getElementById(id).value = "";
	document.getElementById(id).focus();
}

function borraSel(id){
	if(id=="sCir"){document.getElementById(id).value = "01"; }
	else{document.getElementById(id).value = "00"; }
	document.getElementById(id).focus();
}



function cancela(){
	document.getElementById('fecha').value = esHoy(); //fun.js
	document.getElementById('fecha2').value = esHoy(); //fun.js
	var nodo = document.getElementById('esListadoD');
	borraHijos(nodo);
	nodo.style.display = "none";
	document.getElementById('esDiario').style.display = "none";
	limpiar();
	document.getElementById('esTit').style.display = "none";
	document.getElementById('esCargar').style.display = "none";
	nodo = document.getElementById('esListado');
	borraHijos(nodo);
	nodo.style.display = "none";
	document.getElementById('menuv').style.display = "none";
	document.getElementById('tipo').innerHTML = "&nbsp;";
	document.getElementById('derecha').style.display = "none";
}
