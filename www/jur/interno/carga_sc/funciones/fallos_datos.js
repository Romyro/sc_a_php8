// Datos Obligatorios: competencia, tipo, numero, fecha, carátula, juez
// Si window.nivelGlobal es mayor a 49 corresponde a personal de Jurisprudencia, entonce el dato web pasa a ser obligatorio 

function datosF(){
	
	var valido = false;
	var parametro = ""; 
		
	var competencia = $("#competencia").val();
	if ( competencia == "" ) {
		alert("\nSeleccionar Competencia\n");
		$("#competencia").focus();
		valido = false;
		return [valido,parametro];
	} else { valido = true; }
	
	var tipo = $("#tipo").val();
	if ( tipo == "" ) {
		alert("\nSeleccionar Tipo de Resolución");
		$("#tipo").focus();
		valido = false;
		return [valido,parametro];
	} else { valido = true; }
			
	var numero = $("#numero").val().trim();
	var esvalido = 0;
	if ( numero == "" ) {
		alert("\nIngresar CUIJ\n");
		$("#numero").focus();
		valido = false;
		return [valido,parametro];
	} else {
		$("#numero").val(numero); 
		esvalido = formatearCuij(numero); 
		if ( esvalido == 0 ){
			alert("\nIngresar CUIJ Válido.\n");
			$("#numero").focus();
			valido = false;
			return [valido,parametro];
		} else {
			valido = true;
		}
	}	
	
	var fecha = $("#fecha").val();
	if ( fecha === "" ){
		alert ("\nIngresar Fecha.\n");
		$("#fecha").focus();
		valido = false;
		return [valido,parametro];		
	} else { 
    	var dateRegex = /^\d{4}-\d{2}-\d{2}$/;
		if (!dateRegex.test(fecha)) {
			alert("\Ingresar Fecha Válida - dd/mm/yyyy.\n");
			$("#fecha").focus();
			valido = false;
			return [valido,parametro];
		}			
		// Parse the date to check for validity
		var parts = fecha.split("-");
		var day = parseInt(parts[2], 10);
		var month = parseInt(parts[1], 10);
		var year = parseInt(parts[0], 10);
	
		var isValidDate = !isNaN(day) && !isNaN(month) && !isNaN(year) &&
						  day >= 1 && day <= 31 &&
						  month >= 1 && month <= 12 &&
						  year >= 1000 && year <= 9999;	
		if (!isValidDate) {
			alert("\nIngresar Fecha Válida - dd/mm/yyyy.\n");
			$("#fecha").focus();
			valido = false;
			return [valido,parametro];		
		} else { valido = true; }
	}
		
	
	var caratula = $("#caratula").val();
	caratula = caratula.trim().replace(/\s+/g, ' ');
	if ( caratula == "" ){
		alert("\nIngresar Carátula.\n");
		$("#caratula").focus();
		valido = false;
		return [valido,parametro];
	} else {
		$("#caratula").val(caratula);
		valido = true;
	}
	
	
	var magistrados = "";
    // Selecciona todos los elementos con la clase 'sJuez' y recorre cada uno
    $('.sJuez').each(function() {
    	var valor = $(this).val();  // Obtiene el valor del elemento actual
		if ( valor != "" && valor != null ){ 
			if ( magistrados != "" ){ magistrados+= " - "; }
			magistrados+= valor;
		}
    })
	if ( magistrados == "" ) {
		alert("\nIngresar Jueces.\n");
		valido = false;
		return [valido,parametro];	
	} else { 
		magistrados = quitarAcentos(magistrados)
		magistrados = magistrados.toUpperCase();
		valido = true; 
	};
	
	var libro = $("#libro").val();	
	var fojas = $("#fojas").val();
	var ubicacion = "";	
	if ( libro != ""){
		if ( libro < 100 ){
			alert ("\nLibro debe ser mayor a 100.\n");
			$("#libro").focus();
			return [valido,parametro];
		} else {			
			if ( fojas == "" || fojas < 1 ){
				alert ("\nIngresar Fojas Válida.\n");
				$("#fojas").focus();
				valido = false;
				return [valido,parametro];
			} else {}
		}
	} else {
		if ( fojas > 0 ){
			alert ("\nIngresar Libro.n");
			$("#libro").focus();			
			valido = false;
			return [valido,parametro];
		}
	}
	if( libro > 99 && fojas > 0 ){
		switch(tipo){
			case "A": ubicacion = "LA "; break;
			case "S": ubicacion = "LS "; break;
			case "P": ubicacion = "LS "; break;
			case "P": ubicacion = "LS "; break;
		}
		if ( ubicacion != "" ){ 
			ubicacion+= libro + "-"; 
			var fo = fojas;
			while (fo.length < 3) {fo = "0" + fo; }
			ubicacion+= fo;
		}		
	} else { ubicacion = ""; }
	$("#ubicacion").text(ubicacion);
	
			
	var web = $("#web").val().trim();
	var web_valida = false;	
	if ( web === "" ) {
		
		/*if ( window.nivelGlobal > 49 ) {
			alert("\nIngresar Dirección Web.\n");
			$("#web").focus();
			valido = false;
			return [valido,parametro];
		}*/
		
	} else {
		$("#web").val(web);  // Limpieza del valor
		web_valida = esURL(web); // fallos.js		
		
		if ( web_valida == false ){
			alert("\nIngresar Web Válida.\n");
			$("#web").focus();
			valido = false;
			return [valido,parametro];
		} 
	}
	

//	var id_fallo = $("#id_fallo").text();	
	
	parametro+= "&competencia=" + encodeURIComponent(competencia);	
	parametro+= "&tipo=" + encodeURIComponent(tipo);		
	parametro+= "&numero=" + encodeURIComponent(numero);			
	parametro+= "&fecha=" + encodeURIComponent(fecha);				
	parametro+= "&caratula=" + encodeURIComponent(caratula);			
	parametro+= "&magistrados=" + encodeURIComponent(magistrados);	
	parametro+= "&libro=" + encodeURIComponent(libro);	
	parametro+= "&fojas=" + encodeURIComponent(fojas);	
	parametro+= "&ubicacion=" + encodeURIComponent(ubicacion);	
	parametro+= "&web=" + encodeURIComponent(web);		
//	parametro+= "&fallo=" + encodeURIComponent(id_fallo);			
	return [valido,parametro];
		
}

