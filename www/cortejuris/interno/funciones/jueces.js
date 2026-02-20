// JavaScript Document
function verTribunal(t){
	var nombre = ""
	var tri = "";
	switch(t){
		case "1SC1": nombre = "SUPREMA CORTE DE JUSTICIA - SALA UNO"; break;
		case "1SC2": nombre = "SUPREMA CORTE DE JUSTICIA - SALA DOS"; break;
		default: nombre = "SUPREMA CORTE DE JUSTICIA" ; break;		
	}
	document.getElementById('nombreTri').innerHTML = nombre;
	document.getElementById('tribunal').innerHTML = t;
	return;
}