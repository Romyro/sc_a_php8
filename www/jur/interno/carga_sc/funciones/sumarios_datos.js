function datosS(){
	var valido = false;
	var parametro = ""; 
	
// materia	
	var materia = $("#sMateria").val();
	if ( materia == "" ) {
		alert("\nSeleccionar Materia\n");
		$("#sMateria").focus();
		valido = false;
		return [valido,parametro];
	} else { valido = true; }
	
// voces		
	var voces = leerVoces(); //tesauro.js
	if ( voces == "" ) {
		alert("\nLas voces deben ser más de dos.\n");
		valido = false;
		return [valido,parametro];
		
	} else {	
		// sacar espacios en blanco entre guiones y después vectorizar
		var Vo = voces.replace(/ - /g, "-").split("-");			
		if ( Vo.length < 2 ) { 
			alert("\nLas voces deben ser al menos dos.\n");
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
		
	if ($('#dato_idem .menlace').length) {
		textoIdem = $('#dato_idem .menlace').text();
	}

// texto	
	var texto = $("#texto").html();
	//alert(texto); 

	if ( texto === "" ) {
		//alert("\nIngresar Texto del Sumario.\n");
//		$("#texto").focus();
//		valido = false;
//		return [valido,parametro];
	} else { 
		//if ( enlaceouterHTML != "" ) { texto+= " " + enlaceouterHTML + ""; }
		var texto = limpiarHTML(texto); // Limpia el HTML
		valido = true;	
	}
	
	
// voto	
	
	var tipoVoto = $("#tipoVotoS").val();
	if ( tipoVoto == null ) { tipoVoto = ""; }
	
	var preopinante = $("#sPreopinante").val();
	var adhiereV = ""; 
	var minoria = "" ;  // si el juez preopinante es en minorí va el apellido del juez preopinante minoritario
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
	
	// Verificar si en la voces se habla de los votos de los jueces y en su caso asegurarse que estÃ© cargado el voto correctamente
	//var valido = verificaVotosTesauro2(voces,ampliatorio,disidente,mayoritario,minoritario);
	//var valido = verificaVotosTesauro(voces,preopinante,adhiereV,disidente,adhiereD,ampliatorio,adhiereA);
	
	//alert("valido: " + valido);
	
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
	parametro+= "&otrovoto=" + encodeURIComponent(otrovoto);
	parametro+= "&adhiereO=" + encodeURIComponent(adhiereO);
	
	return [valido,parametro];
}


/*
function limpiarHTML(html) {
    var $tempDiv = $("<div>").html(html); // Crea un div temporal con el HTML

    // Reemplaza todas las etiquetas excepto <a> por su contenido de texto
    $tempDiv.find("*").not("a").each(function() {
        $(this).replaceWith($(this).text());
    });

    // Elimina los espacios no rompibles (&nbsp;), saltos de línea y reduce múltiples espacios a uno solo
    var resultado = $tempDiv.html()
        .replace(/&nbsp;/g, ' ')  // Reemplaza &nbsp; por espacios normales
        .replace(/\r?\n/g, ' ')   // Reemplaza saltos de línea por espacios
        .replace(/\s+/g, ' ');    // Reemplaza múltiples espacios por uno solo

    $tempDiv.remove(); // Elimina el div temporal

    return resultado;
}
*/

function limpiarHTML(html) {
    var $tempDiv = $("<div>").html(html); // Crea un div temporal con el HTML

    // Recorre todos los elementos y elimina los que no sean <a>, pero preserva los enlaces dentro de otros elementos
    $tempDiv.find("*").each(function() {
        if ($(this).is("a")) return; // Si es un enlace, lo mantiene intacto
        if ($(this).find("a").length > 0) {
            $(this).replaceWith($(this).html()); // Mantiene los enlaces dentro del contenido
        } else {
            $(this).replaceWith($(this).text()); // Elimina la etiqueta y deja solo el texto
        }
    });

    // Elimina los espacios no rompibles (&nbsp;), saltos de línea y reduce múltiples espacios a uno solo
    var resultado = $tempDiv.html()
        .replace(/&nbsp;/g, ' ')  // Reemplaza &nbsp; por espacios normales
        .replace(/\r?\n/g, ' ')   // Reemplaza saltos de línea por espacios
        .replace(/\s+/g, ' ');    // Reemplaza múltiples espacios por uno solo

    $tempDiv.remove(); // Elimina el div temporal

    return resultado;
}

/*
function limpiarHTML(html) {
    var doc = new DOMParser().parseFromString(html, "text/html");
    
    // Obtiene todos los elementos y elimina los que no sean <a>
    doc.body.querySelectorAll("*:not(a)").forEach(el => {
        el.replaceWith(el.textContent); // Sustituye la etiqueta por su contenido de texto
    });

    return doc.body.innerHTML;
}
*/