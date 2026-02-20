
function botonesF(accion, idF) {
	
	// accion: altaF, modificaF
	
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
		limpiarDatosF(); 
		$("#datosF").css("display","none");
		if ( idF > 0 ){ verFS( idF, "", "verFS" ); }
	});	
}


function limpiarDatosF(){
	
	$("#numero, #fecha, #caratula, #web").val("");
	$("#id_fallo").empty();
	$("#esAntes").empty();	
	limpiarMagistrados();	
}



function abmF(accion,idF){
	
	//verificarSesion();
	
	var parametros = "";
	
	if ( accion == "editaF" ){ parametros = "funcion=editaF"; } 
	else { parametros = "funcion=abmF"; }	
	parametros+= "&accion=" + encodeURIComponent(accion);
	parametros+= "&fallo=" + encodeURIComponent(idF);	
	
	if ( accion == "altaF" || accion == "modificaF" ) {
		let [v, p] = datosF();
		//alert(v);
		if ( v == false ) { return; }
		else { parametros+= p; } 
	}
	//return;
	
	aj_abmF = $.ajax({
		data:  parametros,
		url:  'funciones/abmF.php',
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
			
// accion == "altaF"			
			if ( accion == "altaF" ) { // $afe."@@".$neo_fallo
				if ( re[0] == 0 ) {  
					msg = "ERROR: El Fallo no fue dado de alta"; 		
					alert(msg);	
				}
				if ( re[0] == 1 ) {
					//limpiarDatosF();
					$("#datosF").css("display","none");
					verFS(re[1],"","verFS");					
					//$("#elFallo").html(re[1]);	
				}
				if ( re[0] > 1 ) {}	
			} // accion == "altaF"
			
// accion == "editaF"			
			if ( accion == "editaF" ) {				
				if ( re[0] == 0 ){
					msg = "ERROR: Fallo " + idF + " no encontrado"; 		
					alert(msg);	
				}				
				
				if ( re[0] == 1 ){				
					// $expediente - 1
					// $fecha - 2 
					// $actor - 3
					// $magistrados - 4
					// $web - 5
					// $fallo - 6 					
					botonesF("modificaF", idF);			
					
					$("#numero").val(re[1]);					
					
					var F = re[2].split("/");
					var f = F[2] + "-" + F[1] + "-" + F[0];
					$("#fecha").val(f);	
									
					$("#caratula").val(re[3]);		
					
					juezSeleccion(re[4]);						
							
					$("#web").val(re[5]);	
					$("#id_fallo").text(re[6]);	
					
					configurarEventoBlur("modificaF");
					
					$("#datosF").css("display","block");					
				} //  re[0] == 1 			
				
				if ( re[0] > 1 ) {
					msg = "ERROR: " + re[0] + " Fallos con fallo = " + idF;
					alert(msg)
				}
			} // accion == "editaF"
			
// accion == "modificaF"			
			if ( accion == "modificaF" ){ 
				if ( re[0] == 0 ){}				
				if ( re[0] == 1 ){}
				if ( re[0] > 1 ) {}
				verFS(idF,"","verFS"); 					
			} // accion == "modificaF" 	
			
// accion == "eliminaF"			
			if ( accion == "eliminaF" ){ 
				if ( re[0] == 0 ) { 
					msg = "ERROR: El Fallo no fue eliminado"; 
					alert(msg);
				}
								
				if ( re[0] == 1 ) { 
					msg = "\nFallo eliminado exitosamente.\n"; 
					alert(msg);
					resetear();	
				}	
				
				if ( re[0] > 1 ) {
					msg = "\nPrevio elimine los " + (parseInt(re[0]) - 1) + " sumarios asociados.\n";
					alert(msg);
				}		
			} // accion == "eliminaF"
					
			
		} // success: function (response)
	}); // response = $.ajax
		
}


function editaF(fallo) {
	//configurarEventoBlur("editaF");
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
    // Expresión regular para validar URL con inicio "http" o "https"
    var regex = /^https?:\/\/[^ "]+$/;
    // Verificar si la cadena coincide con la expresión regular
    return regex.test(url);
}

function validarJueces(magistrados) {
	var J = magistrados.split(","); 
	var juez_vale = "";
	for ( var k = 0; k < J.length; k++ ) {
		if (availableJuez.includes(J[k].trim())) {
        	//console.log("El string " + J[k].trim() + " es válido.");
		} else { juez_vale+= "Juez: " + J[k] + " Incorrecto.\n"; }
	} // for k
	return juez_vale;    
}