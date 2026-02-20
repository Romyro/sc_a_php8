function verTribunal(t){
	var nombre = ""
	var tri = "";
	switch(t){
		case "SC1": nombre = "SUPREMA CORTE DE JUSTICIA - <br>SALA UNO"; break;		
		case "SC2": nombre = "SUPREMA CORTE DE JUSTICIA - <br>SALA DOS"; break;	
		default: nombre = "SUPREMA CORTE DE JUSTICIA" ; break;		
	}
	$('nombreTri').innerHTML = nombre;
	$('tribunal').innerHTML = t;
	return;
}