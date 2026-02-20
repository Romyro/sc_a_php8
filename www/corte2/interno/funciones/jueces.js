function verTribunal(t){
	var nombre = ""
	var tri = "";
	switch(t){
		case "SC1": 
			nombre = '<h1>JURISPRUDENCIA | EDICI&Oacute;N</h1><h2>PODER JUDICIAL DE MENDOZA</h2><h3>SUPREMA CORTE DE JUSTICIA - SALA UNO</h3>'; break;		
		case "SC2": nombre = "SUPREMA CORTE DE JUSTICIA - <br>SALA DOS"; break;	
		default: nombre = "SUPREMA CORTE DE JUSTICIA" ; break;		
	}
	$('nombreTri').innerHTML = nombre;
	$('tribunal').innerHTML = t;
	return;
}