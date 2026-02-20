var availableJuez = ["ADARO","DAY","GARAY CUELI","GOMEZ","LLATSER","PALERMO","VALERIO"];

$( function() {	

// CARGAR FALLO	
			
	// Botón Cargar nuevo Fallo
	/*$("#neoF").on("click", function() {	
		resetear();	 // inicio.js
		$("#datosF").css("display","block");
        botonesF("altaF", ""); // fallos.js		
    });*/
	
	
	$('#numero').on({   
		/*paste: function() {
			// Esperar un breve momento para que el valor se actualice después de pegar
			setTimeout(function() { buscarAntes("antesE"); }, 100); // buscar.js
		},*/
	    keydown: function(event) { saltar(event, 'fecha'); },       
        blur: function() { buscarAntes('antesE'); }  // buscar.js
    });
	
	
	$('#fecha').on({   
		keydown: function(event) { saltar(event, 'caratula'); },       
        blur: function() {
			 	buscarAntes("antesE");
			 if ( $('#fecha').val() != "" ){ } 			 
		}
    });		
	
	// Armar selects de los jueces que firman el fallo			
	juez_select_crear(1); // jueces.js

	$('#libro').on({   
		keydown: function(event) { saltar(event, 'fojas'); } // inicio.js
    });
	
	$('#fojas').on({   
		keydown: function(event) { saltar(event, 'web'); } // inicio.js
    });

	// Botones para borrar cada dato del formulario datosF	
	$(".btnx").on("click", function() {
    	var valorData = $(this).attr("data-borra");
		var Vd = valorData.split(",");
		for ( var i = 0; i < Vd.length; i++ ){
			var nombreEtiqueta = $("#" + Vd[i]).prop("tagName").toLowerCase();           			
			$("#" + Vd[i]).val(""); 
			if ( nombreEtiqueta != "div" ){ $("#" + Vd[i]).focus(); }
		}		
	});	
	// Fin cargar fallo
	

});


function formatoLF(input) { // libro y fojas
	// Limpiar cualquier no-número y ceros a la izquierda
	var numero = input.value.replace(/\D/g, '').replace(/^0+/, '');	
	// Completar con ceros a la izquierda hasta llegar a una longitud de tres dígitos
	while (numero.length < 3) {numero = '0' + numero; }
	// Asignar el valor formateado al input
	input.value = numero;
}


function botonesF(accion, idF, cor_fallo) {
	$("#datosF").css("display","block");
	
	$("#botoneraF").empty();
	$("#elFallo").empty();
	$("#losSumarios").empty();
	
	var textoBoton = "";
	if ( accion == "altaF" ) { textoBoton = "Grabar"; }
	if ( accion == "modificaF" ) { textoBoton = "Modificar"; }
	
	$("#botoneraF").append('<button id="babmF">' + textoBoton + '</button>');	
	$("#babmF").on("click", function() { abmF(accion, idF, cor_fallo); });
	
	/*if ( accion == "altaF" ) { 	
    	$("#botoneraF").append('<button id="bLimpiarF">Limpiar</button>');	
		$("#bLimpiarF").on("click", function() {limpiarDatosF(); });
	}*/
	
    $("#botoneraF").append('<button id="bCancelarF">Cancelar</button>');	
	$("#bCancelarF").on("click", function() { 	
		if ( idF > 0 ){ verFS( idF, "", "verFS" ); }
		else {
			resetear();
		}
	});  
}


function limpiarDatosF(){
	
	$("#competencia, #tipo, #numero, #fecha, #caratula, #libro, #fojas, #web").val("");
	$("#ubicacion").empty();
	$("#id_fallo").empty();
	$("#cor_fallo").empty();
	$("#esAntes").empty();	
	jueces_borrar(); // jueces.js	
}

/**/

function abmF(accion,idF,cor_fallo){
	//alert(cor_fallo)
	var parametros = "";
	
	if ( accion == "editaF" ){ parametros = "funcion=editaF"; } 
	else { parametros = "funcion=abmF"; }	
	parametros+= "&accion=" + encodeURIComponent(accion);
	parametros+= "&fallo=" + encodeURIComponent(idF);	
	parametros+= "&cor_fallo=" + encodeURIComponent(cor_fallo);	
	if ( accion == "altaF" || accion == "modificaF" ) {
		let [v, p] = datosF();
		if ( v == false ) {  
			$("#babmF").prop("disabled", false); // Habilita el botón
			return; 
		} else { parametros+= p; } 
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
			var re = resp.split("@@"); // 
			
			var msg = "";
			
			/*
			if ( re[0] == 0 ){				
				if ( accion == "altaF" ){ msg = "ERROR: El Fallo no fue dado de alta"; }					
				if ( accion == "modificaF" ){ msg = "ERROR: El Fallo no fue modificado"; }				
				if ( accion == "eliminaF" ){ msg = "ERROR: El Fallo no fue eliminado"; }				
				if ( accion == "editaF" ){ msg = "ERROR: Fallo " + idF + " no encontrado"; }				
				alert(msg);			
			} // re[0] == 0
			
			*/
			if ( re[0] == 1 ){				
				
				/*if ( accion == "altaF" ){
					verFS(re[1],"","verFS");
				}*/
				
				if ( accion == "modificaF" ){ // $afe."@@".$afe2 
					if ( re[0] == 1 ){ msg+= "Tabla: sc_fallos modificada.\n"; }
					else { msg+= "ERROR tabla: sc_fallos NO Modificada.\n"; }
					
					if ( re[1] == 1 ){ msg+= "Tabla cor_fallos modificada.\n"; }
					else { msg+= "ERROR tabla: cor_fallos NO Modificada.\n"; }
					console.log(msg);	
					verFS(idF,"","verFS"); 
				}
				
				if ( accion == "eliminaF" ){ // $afe."@@".$afe2 				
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
					// $cor_id - 11					
					botonesF("modificaF", idF, re[11]);			
					
					$("#competencia").val(re[1]);				
					$("#tipo").val(re[2]);				
					$("#numero").val(re[3]);					
					
					var F = re[4].split("/");
					var f = F[2] + "-" + F[1] + "-" + F[0];
					$("#fecha").val(f);	
									
					$("#caratula").val(re[5]);	
					var m = re[6].replace(/ - /g, "-");
					var m = m.replace(/ -/g, "-");					
					var m = m.replace(/- /g, "-");
					var Mag = m.split("-"); //alert(Mag);
					
					// buscar en availableJuez el Mag[0]
					var j = 0;
					for ( j = 0; j < Mag.length; j++ ){
						var juez_buscado = Mag[j];
						var indice = $.inArray(juez_buscado, availableJuez);
						//alert(j);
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
											
					$("#libro").val(re[7].substring(1));					
					$("#fojas").val(re[8]);				
					$("#web").val(re[9]);	
					$("#id_fallo").text(re[10]);	
					$("#cor_fallo").text(re[11]);
					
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


function editaF(fallo,cor_fallo) { //alert(cor_fallo)
	resetear();
	var accion = "editaF";
	abmF(accion,fallo,cor_fallo);
}


function eliminaF(fallo,cor_fallo) {
	var msg = "\nEliminar Fallo?\n";
	if (confirm(msg) == true) {
		abmF("eliminaF", fallo, cor_fallo);		
	} else {
		text = "\nNOOOOOO\n";
		alert(text);
	}
}



/*function formatearCuij(entrada) {
	const regex = /^13-\d{8}-\d(\/\d{1,2})?$/;
  	if (!regex.test(entrada)) { return 0; } 
  	else{ return 1; }
}*/

function formatearCuij(entrada) {
    const cuijRegex = /^13-\d{8}-\d(\/\d{1,2})?$/;
    const numero = parseInt(entrada, 10);
  
    if (cuijRegex.test(entrada)) {
        return 1;
    } else if (!isNaN(numero) && numero >= 50000 && numero <= 200000) {
        return 1;
    } else {
        return 0;
    }
}


function esURL(url) {
    // Expresión regular para validar URL con inicio "http" o "https"
    var regex = /^https?:\/\/[^ "]+$/;
    // Verificar si la cadena coincide con la expresión regular
    return regex.test(url);
}
