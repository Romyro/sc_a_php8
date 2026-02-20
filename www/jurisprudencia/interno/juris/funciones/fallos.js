function verFS(fallo,sumario,accion){
	
	resetear(); // inicio.js
	verificarSesion();	// inicio.js
	
	//alert("Fallo: " + fallo);
	//alert("Sumario: " + sumario);
	//alert("Accion: " + accion);
	
	var parametros = "funcion=verFS";
	parametros+= "&fallo=" + encodeURIComponent(fallo);	
	parametros+= "&sumario=" + encodeURIComponent(sumario);	
	parametros+= "&accion=" + encodeURIComponent(accion);	
		
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/cargar.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }          
		},
		
		success: function (response){			
			var resp = $.trim(response);
			var re = resp.split("@@"); // $can."@@"$voces
			if ( accion == "verFS" ){ 
				$("#elFallo").html(re[0]);	
				$("#losSumarios").html(re[1]);	
				
				//$("#bNeoS").css("display","block");		
				$('#bderechaNeoS').addClass('show');
			}
		}
	});	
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
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/cargar.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }    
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
					var m = re[6].replace(/ - /g, ", ") + ", ";
					$("#magistrados").val(m);
							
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