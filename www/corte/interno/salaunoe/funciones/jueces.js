// JavaScript Document

function verTribunal(t){
	var nombre = ""
	var tri = "";
	switch(t){
		case "1SC": nombre = "Suprema Corte de Justicia"; 	break;		
		case "SC1": nombre = "Suprema Corte de Justicia - Sala Uno"; break;		
		case "SC2": nombre = "Suprema Corte de Justicia - Sala Dos"; break;
		
		default: nombre = "ERROR EN TRIBUNAL funcion verTribunal" ; break;		
	}
	document.getElementById('nombreTri').innerHTML = nombre;
	document.getElementById('tribunal').innerHTML = t;
	return;
}