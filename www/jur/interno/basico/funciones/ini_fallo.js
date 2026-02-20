// Fallos

function juezSeleccion(jueces) {
	
	var Ju = jueces.trim().split("-");
	var i = 0;
	for ( i = 0; i < Ju.length; i++ ){
		var selector = "juez" + ( i + 1 );
		opcionesJueces(selector);
		$("#" + selector).val(Ju[i].trim())
	} // for
	
	var selector = "juez" + ( i + 1 );
	opcionesJueces(selector);
}


function opcionJuezVacio(origen){		
	// Obtener el último carácter utilizando charAt()
	var orden = origen.charAt(origen.length - 1);
	orden = orden.trim();
	ordenNumero = parseInt(orden) + 1
	// Vaciar y ocultar los select igual o mayores a destino
	for ( o = ordenNumero; o <= availableJuez.length; o++ ){
		var juez_orden = "juez" + o;
		var selectorJuez = $("#" + juez_orden);
		selectorJuez.empty();
		selectorJuez.css("display","none");
	}	
}

function opcionesJueces(destino) {
	
	// Obtener el último carácter utilizando charAt()
	var orden = destino.charAt(destino.length - 1);
	var o = orden; 	
	// Vaciar y ocultar los select igual o mayores a destino
	for ( o = orden; o <= availableJuez.length; o++ ){
		var juez_orden = "juez" + o;
		var selectorJuez = $("#" + juez_orden);
		selectorJuez.empty();
		selectorJuez.css("display","none");
	}
	
	// Obtener, si existen, los jueces seleccionados previamente
	var j1 = $("#juez1").val();
	var j2 = $("#juez2").val();
	var j3 = $("#juez3").val();
	var j4 = $("#juez4").val();
	var j5 = $("#juez5").val();
	var j6 = $("#juez6").val();
	var j7 = $("#juez7").val();
	
	// Crear opciones solo para el select destino
	var selectorActual = $("#" + destino);
	// Crear el primer <option>
	var option = $("<option></option>").text("Juez...");
	// Añadir atributo 'value' del elemento <option> 
	option.val("");
	// Agregar la opción al <select>
	selectorActual.append(option);
	
	// Iterar sobre el array availableJuez y crear opciones para cada elemento
    availableJuez.forEach(function(availableJuez) {
		
		if ( availableJuez != j1 && availableJuez != j2 && availableJuez != j3 && availableJuez != j4 && availableJuez != j5 && availableJuez != j6 && availableJuez != j7 ){
			
			// Crear un nuevo elemento <option> con jQuery
			var option = $("<option></option>").text(availableJuez);
			// Añadir el valor como atributo 'value' del elemento <option> (opcional)
			option.val(availableJuez);
			// Agregar la opción al <select>
			selectorActual.append(option);
		}
    
	});
	
	selectorActual.css("display","inline-block");
		
}



function limpiarMagistrados(){
	$("#juez1").empty().css("display","inline-block");
	$("#juez2").empty().css("display","none");
	$("#juez3").empty().css("display","none");
	$("#juez4").empty().css("display","none");
	$("#juez5").empty().css("display","none");
	$("#juez6").empty().css("display","none");
	$("#juez7").empty().css("display","none");
	opcionesJueces("juez1"); 
}



function datosF(){
	
	var valido = false;
	var parametro = ""; 

// numero	
	var numero = $.trim($("#numero").val());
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
			alert("\nIngresar CUIJ válido.\n");
			$("#numero").focus();
			valido = false;
			return [valido,parametro];
		} else {
			valido = true;
		}
	}	

// fecha	
	var fecha = $("#fecha").val();
	if ( fecha === "" ){
		alert ("\nIngresar Fecha.\n");
		$("#fecha").focus();
		valido = false;
		return [valido,parametro];		
	} else { 
    	var dateRegex = /^\d{4}-\d{2}-\d{2}$/;
		if (!dateRegex.test(fecha)) {
			alert("\Ingresar Fecha válida - dd/mm/yyyy.\n");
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
		
// caratula	
	var caratula = $("#caratula").val();
	caratula = caratula.trim().replace(/\s+/g, ' ');
	caratula = caratula.toUpperCase();
	if ( caratula == "" ){
		alert("\nIngresar Carátula.\n");
		$("#caratula").focus();
		valido = false;
		return [valido,parametro];
	} else {
		$("#caratula").val(caratula);
		valido = true;
	}
	
// magistrados	
	var magistrados = "";
	
	// Iterar sobre los elementos <select> con clase 'sJuez'
	for (var i = 1; i <= 7; i++) {
		//const selectId = `#juez${i}`; 
		const selectId = `#juez${i}`;
		//alert(selectId);
		// Verificar si el elemento <select> actual tiene opciones seleccionadas
		if ($(selectId).find('option').length > 0 && $(selectId).val() !== "") {
			// Agregar el valor del elemento <select> actual a la cadena 'magistrados'
			if (magistrados !== "") {
				magistrados += " - ";
			}
			magistrados += $(selectId).val();
		} else {
			// Si encuentra un elemento <select> vacío, detener el proceso
			break;
		}
	}
	
	if ( magistrados == "" ){
		alert("\nIngresar Juez.\n");
		$("#juez1").focus();
		valido = false;
		return [valido,parametro];	
	} else { valido = true; }
	// alert("magistrados: " + magistrados);
	
// web					
	var web = $.trim($("#web").val());
	var web_valida = false;
	if ( web == "" ) {
		//alert("\nIngresar Direccion Web.\n");
		//$("#web").focus();
		//valido = false;
		//return [valido,parametro];
	} else {
		$("#web").val(web);
		web_valida = esURL(web);
		if ( web_valida == false ){
			alert("\nIngresar Web válida.\n");
			$("#web").focus();
			valido = false;
			return [valido,parametro];
		} else { 
			valido = true; 
		}
	}
	
	parametro+= "&numero=" + encodeURIComponent(numero);			
	parametro+= "&fecha=" + encodeURIComponent(fecha);				
	parametro+= "&caratula=" + encodeURIComponent(caratula);			
	parametro+= "&magistrados=" + encodeURIComponent(magistrados);	
	parametro+= "&web=" + encodeURIComponent(web);		
//	parametro+= "&fallo=" + encodeURIComponent(id_fallo);			
	return [valido,parametro];
		
}


