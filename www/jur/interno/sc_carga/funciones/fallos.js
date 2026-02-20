
function formatoLF(input) { // libro y fojas
	// Limpiar cualquier no-número y ceros a la izquierda
	var numero = input.value.replace(/\D/g, '').replace(/^0+/, '');	
	// Completar con ceros a la izquierda hasta llegar a una longitud de tres dígitos
	while (numero.length < 3) {numero = '0' + numero; }
	// Asignar el valor formateado al input
	input.value = numero;
}

function botonesF(accion, idF) {
	$("#datosF").css("display","block");
	
	var botoneraF = $("#botoneraF");
	botoneraF.empty();
	$("#elFallo").empty();
	$("#losSumarios").empty();
	
	var textoBoton = "";
	if ( accion == "altaF" ) { textoBoton = "Grabar"; }
	if ( accion == "modificaF" ) { textoBoton = "Modificar"; }
	
	botoneraF.append('<button id="babmF">' + textoBoton + '</button>');	
	$("#babmF").on("click", function() {abmF(accion, idF); });
	
	if ( accion == "altaF" ) { 	
    	botoneraF.append('<button id="bLimpiarF">Limpiar</button>');	
		$("#bLimpiarF").on("click", function() {limpiarDatosF(); });
	}
	
    botoneraF.append('<button id="bCancelarF">Cancelar</button>');	
	$("#bCancelarF").on("click", function() { 	
		limpiaDatosF(); 
		$("#datosF").css("display","none");
		if ( idF > 0 ){ verFS( idF, "", "verFS" ); }
	});  
}


function limpiarDatosF(){
	
	$("#competencia, #tipo, #numero, #fecha, #caratula, #libro, #fojas, #web").val("");
	$("#ubicacion").empty();
	$("#id_fallo").empty();
	$("#esAntes").empty();	
	jueces_borrar(); // jueces.js	
}



function abmF(accion,idF){
	
	verificarSesion();
	
	var parametros = "";
	
	if ( accion == "editaF" ){ parametros = "funcion=editaF"; } 
	else { parametros = "funcion=abmF"; }	
	parametros+= "&accion=" + encodeURIComponent(accion);
	parametros+= "&fallo=" + encodeURIComponent(idF);	
	
	if ( accion == "altaF" || accion == "modificaF" ) {
		let [v, p] = datosF();
		if ( v == false ) { return; }
		else { parametros+= p; } 
	}
	
	aj_abmF = $.ajax({
		data:  parametros,
		url:  'funciones/fallos.php',
		type:  'POST',
		beforeSend: function () {
			//if (response !== null) {response.abort(); }    
			//$("#elFallo").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');              
		},
		
		success: function (response){			
			var resp = $.trim(response);
			resp = resp.trim();
			var re = resp.split("@@"); // $afe."@@".$neo_fallo
			
			var msg = "";
			
			
			if ( re[0] == 0 ){				
				if ( accion == "altaF" ){ msg = "ERROR: El Fallo no fue dado de alta"; }					
				if ( accion == "modificaF" ){ msg = "ERROR: El Fallo no fue modificado"; }				
				if ( accion == "eliminaF" ){ msg = "ERROR: El Fallo no fue eliminado"; }				
				if ( accion == "editaF" ){ msg = "ERROR: Fallo " + idF + " no encontrado"; }				
				alert(msg);			
			} // re[0] == 0
			
			
			if ( re[0] == 1 ){				
				
				if ( accion == "altaF" ){
					limpiaDatosF();
					$("#datosF").css("display","none");
					verFS(re[1],"","verFS");					
					//$("#elFallo").html(re[1]);	
				}
				
				if ( accion == "modificaF" ){ 
					verFS(idF,"","verFS"); 
				}
				
				if ( accion == "eliminaF" ){ 
				
					resetear();	
					msg = "\nFallo eliminado exitosamente.\n";							
					alert(msg);
				}
								
				if ( accion == "editaF" ){
					// $competencia - 1
					// $tipo - 2
					// $expediente - 3
					// $fecha - 4 
					// $actor - 5
					// $magistrados - 6
					// $libro - 7
					// $fojas - 8
					// $web - 9 
					// $fallo - 10 					
					botonesF("modificaF", idF);			
					
					$("#competencia").val(re[1]);				
					$("#tipo").val(re[2]);				
					$("#numero").val(re[3]);					
					
					var F = re[4].split("/");
					var f = F[2] + "-" + F[1] + "-" + F[0];
					$("#fecha").val(f);	
									
					$("#caratula").val(re[5]);		
					
					
					
					//$('#datos_jueces').empty();
					var m = re[6].replace(/ - /g, "-");
					var m = m.replace(/ -/g, "-");					
					var m = m.replace(/- /g, "-");
					var Mag = m.split("-"); alert(Mag);
					
					// buscar en availableJuez el Mag[0]
					var j = 0;
					for ( j = 0; j < Mag.length; j++ ){
						var juez_buscado = Mag[j];
						var indice = $.inArray(juez_buscado, availableJuez);
						alert(j);
						if (indice !== -1) { 						
							$("#juez" + parseInt(j+1)).val(Mag[j]);	
							juez_seleccionado($("#juez" + parseInt(j+1)));				
						} else {
							$("#juez" + parseInt(j+1)).remove();
							juez_input_crear(parseInt(j+1));
							$("#juez" + parseInt(j+1)).val(Mag[j]);	
							juez_seleccionado($("#juez" + parseInt(j+1)));
						}
					}
					
					/*for ( i = 0; i < Mag.length; i++ ){
						var juez_buscado = Mag[i];
						
						var indice = $.inArray(juez_buscado, availableJuez);
						// alert(indice);
						
						$("#juez"+i).val(juez_buscado);	
						
					}	
					//alert(i);
					juez_select_crear(i);*/
					
//
//if (indice !== -1) {
//    console.log(`El elemento '${elementoBuscado}' se encuentra en el índice ${indice}.`);
//} else {
//    console.log(`El elemento '${elementoBuscado}' no se encuentra en el array.`);
//}
//					//alert ("longitud: " + Mag.length);
					
					//for (im = 0; im < Mag.length; im++ ){
					
						//var juez_ape = Mag[im].trim(); alert(juez_ape);
					//
						//var encontrado = $.inArray(juez_ape, availableJuez) !== -1;
					/*
						juez_numero++;
						var juez_proximo = "juez" + (juez_numero + 1); 
						alert("proximo: " + juez_proximo);
						
						if( encontrado ){
						    var j_aux = "#juez" + juez_numero; alert(j_aux);
							$(j_aux).val(juez_ape);
							opcionesJueces(juez_proximo);
							
						} else {
							juez_texto = "juez" + juez_numero;
							crear_otro_juez(juez_texto);
						}
					*/
						//alert(encontrado);
					//} // for
					
					
						
					$("#libro").val(re[7].substring(1));					
					$("#fojas").val(re[8]);				
					$("#web").val(re[9]);	
					$("#id_fallo").text(re[10]);	
					
					$("#datosF").css("display","block");					
				} // accion == "editaF"
								
			} // re[0] == 1
			
			
			if ( re[0] > 1 ) {					
				if ( accion == "eliminaF" ){ msg = "\nPrevio elimine " + (re[0] - 1) + " sumario/s asociado/s.\n"; }				
				if ( accion == "editaF" ){ msg = "ERROR: " + re[0] + " Fallos con fallo = " + idF; }				
				alert(msg);				
			} // re[0] > 1
						
			
		} // success: function (response)
	}); // response = $.ajax
		
}


function editaF(fallo) {
	resetear();
	var accion = "editaF";
	abmF(accion,fallo);
}


function eliminaF(fallo) {
	var msg = "\nEliminar Fallo?\n";
	if (confirm(msg) == true) {
		abmF("eliminaF", fallo);		
	} else {
		text = "\nNOOOOOO\n";
		alert(text);
	}
}



function formatearCuij(entrada) {
	const regex = /^13-\d{8}-\d(\/\d{1,2})?$/;
  	if (!regex.test(entrada)) { return 0; } 
  	else{ return 1; }
}


function esURL(url) {
    // ExpresiÃ³n regular para validar URL con inicio "http" o "https"
    var regex = /^https?:\/\/[^ "]+$/;
    // Verificar si la cadena coincide con la expresiÃ³n regular
    return regex.test(url);
}
/*
function validarJueces(magistrados) {
	var J = magistrados.split(","); 
	var juez_vale = "";
	for ( var k = 0; k < J.length; k++ ) {
		if (availableJuez.includes(J[k].trim())) {
        	//console.log("El string " + J[k].trim() + " es vÃ¡lido.");
		} else { juez_vale+= "Juez: " + J[k] + " Incorrecto.\n"; }
	} // for k
	return juez_vale;    
}
*/