// JavaScript Document

function verTribunal(t){
	var nombre = ""
	var tri = "";
	switch(t){
		case "1CF1": nombre = "Cámara de Apelaciones de Familia - Primera Circunscripción Judicial"; 	break;		
		case "1CC1": nombre = "Primera Cámara en lo Civil - Primera Circunscripción Judicial"; break;		
		case "1CC2": nombre = "Segunda Cámara en lo Civil - Primera Circunscripción Judicial"; break;
		case "1CC3": nombre = "Tercera Cámara en lo Civil - Primera Circunscripción Judicial"; break;
		case "1CC4": nombre = "Cuarta Cámara en lo Civil - Primera Circunscripción Judicial"; break;
		case "1CC5": nombre = "Quinta Cámara en lo Civil - Primera Circunscripción Judicial"; break;
		case "2CC1": nombre = "Primera Cámara en lo Civil - Segunda Circunscripción Judicial"; break;
		case "2CC2": nombre = "Segunda Cámara en lo Civil - Segunda Circunscripción Judicial"; break;
		default: nombre = "ERROR EN TRIBUNAL funcion verTribunal" ; break;		
	}
	document.getElementById('nombreTri').innerHTML = nombre;
	document.getElementById('tribunal').innerHTML = t;
	return;
}