// JavaScript Document
/*var J1cc1 = new Array("Alfonso Gabriel BOULIN","Ana Maria VIOTTI","Silvina MIQUEL");
var J1cc2 = new Array("Horacio Carlos GIANELLA","Gladys Delia MARSALA","Silvina Del Carmen FURLOTTI");
var J1cc3 = new Array("Gustavo Alejandro COLOTTO","Graciela MASTRASCUSA","Alberto Luis STAIB");
var J1cc4 = new Array("Mirta Susana SAR SAR","Maria Silvina ABALOS","Claudio Fabricio LEIVA");
var J1cc5 = new Array("Oscar Alberto MARTINEZ FERREYRA","Adolfo RODRIGUEZ SAA","Juan Enrique SERRA");
var J1cm1 = new Array("Germán Enrique FERRER","Carla Viviana ZANICHELLI","Estela Inés POLITINO")
*/
function verTribunal(t){
	var nombre = ""
	var tri = "";
	switch(t){
		case "1CM1": nombre = "Cámara de Apelaciones de Familia - Primera Circunscripción Judicial"; 
			/*document.getElementById('uno').value = J1cm1[0];
			document.getElementById('uno').innerHTML = J1cm1[0];
			document.getElementById('dos').value = J1cm1[1];
			document.getElementById('dos').innerHTML = J1cm1[1];
			document.getElementById('tres').value = J1cm1[2];
			document.getElementById('tres').innerHTML = J1cm1[2];*/
		break;		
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