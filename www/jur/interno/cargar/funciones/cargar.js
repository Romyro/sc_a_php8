// Leer los datos de Fallos y Sumarios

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
		alert("\nSeleccionar Tipo de Resolución\n");
		$("#tipo").focus();
		valido = false;
		return [valido,parametro];
	} else { valido = true; }
			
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
	
		
	var magistrados =  $("#magistrados").val();	
	magistrados = magistrados.trim().replace(/\s+/g, ' ');
	var magistrados_validos = "";
	if ( magistrados == "" ){
		alert("\nIngresar Jueces.\n");
		$("#magistrados").focus();
		valido = false;
		return [valido,parametro];	
	} else {
		if (magistrados.slice(-1) === ',') {
        	// Eliminar el último carácter si es una coma
        	magistrados = magistrados.slice(0, -1);
			magistrados = magistrados.trim();
    	}
		$("#magistrados").val(magistrados);
		magistrados_validos = validarJueces(magistrados);		
		if ( magistrados_validos !== "" ){
			alert( magistrados_validos );
			$("#magistrados").focus();
			valido = false;
			return [valido,parametro];
		} else { valido = true; }
	}
	
	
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
	
			
	var web = $.trim($("#web").val());
	var web_valida = false;
	if ( web == "" ) {
		alert("\nIngresar Direccion Web.\n");
		$("#web").focus();
		valido = false;
		return [valido,parametro];
	} else {
		$("#web").val(web);
		web_valida = esURL(web);
		if ( web_valida == false ){
			alert("\nIngresar Web Válida.\n");
			$("#web").focus();
			valido = false;
			return [valido,parametro];
		} else { 
			valido = true; 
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



function datosS(){
	var valido = false;
	var parametro = ""; 
	
// materia	
	var materia = $("#materia").val();
	if ( materia == "" ) {
		alert("\nSeleccionar Materia\n");
		$("#materia").focus();
		valido = false;
		return [valido,parametro];
	} else { valido = true; }
	
// voces		
	var voces = leerVoces();
	if ( voces == "" ) {
		alert("\nLas voces deben ser más de dos.\n");
		valido = false;
		return [valido,parametro];
		
	} else {	
		// sacar espacios en blanco entre guiones y después vectorizar
		var Vo = voces.replace(/ - /g, "-").split("-");			
		if ( Vo.length < 3 ) { 
			alert("\nLas voces deben ser más de dos.\n");
			valido = false;
			return [valido,parametro];	
				
		} else {			
			// Verificar que ninguna voz coincida con la materia
			for ( var i = 0; i < Vo.length; i++ ) {								
				if ( Vo[i].trim() == materia.trim() ) {
					var msg_1 = "\nError: la voz " + Vo[i].trim() + "\ncoincide con la Materia Seleccionada.\n";
					alert(msg_1); 
					valido = false;
					return [valido,parametro];
				} else { 
					valido = true; 
				} 			
			} // for
			
		} // else
	}

// idem	
	var textoIdem = "";
	var menlace = ""; 
	var mfallo = $("#mfallo").text();
	var msumario = $("#msumario").text();
	var mfecha = $("#mfecha").text();
	
	//var enlaceouterHTML = "";	
	if ($('#dato_idem .menlace').length) {
		textoIdem = $('#dato_idem .menlace').text();
		//menlace = $('#dato_idem .menlace')[0];
		//enlaceouterHTML = "<a class='" + menlace.className + "' target='" + menlace.target + "' href='" + menlace.href + "'>" + menlace.innerHTML + "</a>";
		//alert(outerHTML); return;
	}

// texto	
	var texto = $("#texto").val();
	//alert(texto); 
//	var texto = document.getElementById("texto").innerHTML;
//	alert(texto); return;
	if ( texto == "" ) {
		alert("\nIngresar Texto del Sumario.\n");
		$("#texto").focus();
		valido = false;
		return [valido,parametro];
	} else { 
		//if ( enlaceouterHTML != "" ) { texto+= " " + enlaceouterHTML + ""; }
		valido = true;	
	}
	
	
// voto	
	
	var tipoVoto = $("#tipoVotoS").val();
	if ( tipoVoto == null ) { tipoVoto = ""; }
	
	var preopinante = $("#sPreopinante").val();
	var adhiereV = ""; 
	var minoria = "" ;  // si el juez preopinante es en minoría va el apellido del juez preopinante minoritario
	//var [mayoritario,minoritario] = [0, 0];
	
	if ( preopinante == null ) { preopinante = ""; }	
	else {
		adhiereV = obtenerAdhiere("sAdhiereV");
		if ( adhiereV != "" ) {} 
		else { minoria = preopinante; }
	}
	
		
	//		
	var disidente = $("#sDisidente").val();	
	var adhiereD = "";
	if ( disidente == null ) { disidente = ""; }	
	if ( disidente != "" ){ 
		adhiereD = obtenerAdhiere("sAdhiereD");
	}	
	//
	var ampliatorio = $("#sAmpliatorio").val();	
	var adhiereA = "";
	if ( ampliatorio == null ) { ampliatorio = ""; }	
	if ( ampliatorio != "" ) { 
		adhiereA = obtenerAdhiere("sAdhiereA"); 	
	}
	//
	var otrovoto = $("#sOtrovoto").val();
	var adhiereO = "";	
	if ( otrovoto == null ) { otrovoto = ""; }	
	if ( otrovoto != "" ) { 
		adhiereO = obtenerAdhiere("sAdhiereO"); 
	}
	
	// Verificar si en la voces se habla de los votos de los jueces y en su caso asegurarse que esté cargado el voto correctamente
	//var valido = verificaVotosTesauro2(voces,ampliatorio,disidente,mayoritario,minoritario);
	//var valido = verificaVotosTesauro(voces,preopinante,adhiereV,disidente,adhiereD,ampliatorio,adhiereA);
	
	alert("valido: " + valido);
	
	parametro+= "&materia=" + encodeURIComponent(materia);	
	parametro+= "&voces=" + encodeURIComponent(voces);
	parametro+= "&texto=" + encodeURIComponent(texto);		
	parametro+= "&mantieneF=" + encodeURIComponent(mfallo);	
	parametro+= "&mantieneS=" + encodeURIComponent(msumario);
	parametro+= "&textoIdem=" + encodeURIComponent(textoIdem);	
	parametro+= "&fechaIdem=" + encodeURIComponent(mfecha);	
	parametro+= "&tipoVotoS=" + encodeURIComponent(tipoVoto);	
	parametro+= "&voto=" + encodeURIComponent(preopinante); 
	parametro+= "&minoria=" + encodeURIComponent(minoria); //alert(minoria);
	parametro+= "&adhiereV=" + encodeURIComponent(adhiereV);
	parametro+= "&disidente=" + encodeURIComponent(disidente);
	parametro+= "&adhiereD=" + encodeURIComponent(adhiereD);
	parametro+= "&ampliatorio=" + encodeURIComponent(ampliatorio);
	parametro+= "&adhiereA=" + encodeURIComponent(adhiereA);
	parametro+= "&ampliatorio=" + encodeURIComponent(ampliatorio);
	parametro+= "&otrovoto=" + encodeURIComponent(otrovoto);
	parametro+= "&adhiereO=" + encodeURIComponent(adhiereO);
	
	return [valido,parametro];
}






