function verFS(fallo,sumario,accion){
	
	resetear(); // inicio.js
	limpiaBus();
	$("#miniBuscador").css("display","none");	
//	verificarSesion();	// inicio.js
	
//	alert("Fallo: " + fallo);
//	alert("Sumario: " + sumario);
//	alert("Accion: " + accion);
	
	var parametros = "funcion=verFS";
	parametros+= "&fallo=" + encodeURIComponent(fallo);	
	parametros+= "&sumario=" + encodeURIComponent(sumario);	
	parametros+= "&accion=" + encodeURIComponent(accion);	
		
	aj_verFS = $.ajax({
		data:  parametros,
		url:  'funciones/buscar.php',
		type:  'POST',
		beforeSend: function () {
			//if (response !== null) {response.abort(); }          
		},
		
		success: function (response){			
			var resp = $.trim(response);
			var re = resp.split("@@"); // $fallo."@@"."@@".$sumarios
			if ( accion == "verFS" ){ 
				$("#elFallo").html(re[0]);
				$("#losSumarios").html(re[1]);
				$("#bNeoS").css("display","block");		
				$('#bderechaNeoS').css("display","block");
		
			}
		}
	});	
}





function limpiaBus() {
	$('#busnumero').val("");
	$('#busfecha').val("");
	$("#buscaratula").val("");
	$("#canBus").empty();
	$("#miniBus").css("display","none");
}


function buscar() {
	$("#miniBus").css("display","none");
	$("#miniBus tbody").empty();
	
	var numero = $('#busnumero').val().trim().replace(/[^\d\-\/]/g, '');
	$('#busnumero').val(numero);	
	var fecha = $('#busfecha').val();
	var caratula = $("#buscaratula").val().trim();
	
	
	if ( numero == "" && fecha == "" && caratula == "" ){
		alert("\nIngresar algún valor.\n");
		return;
	}
	
	var parametros = "funcion=buscar";
	parametros+= "&numero=" + encodeURIComponent(numero);	
	parametros+= "&fecha=" + encodeURIComponent(fecha);	
	parametros+= "&caratula=" + encodeURIComponent(caratula);	
	
//	verificarSesion();
	aj_buscar = $.ajax({
		data:  parametros,
		url:  'funciones/buscar.php',
		type:  'POST',
		beforeSend: function () {
			//if (response !== null) {response.abort(); }    
			//$("#elFallo").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');              
		},
		
		success: function (response){			
			var resp = $.trim(response);//		
			var re = resp.split("@@"); // $can."@@"$fallo ó $can."@@".listado
			if ( resp != "" ) {
				var re = resp.split("@@");
				
				if ( re[0] == 0 ) { alert("\nSin coincidencias.\n"); }
								
				if ( re[0] == 1 ) { 
					limpiaBus();
					$("#miniBuscador").css("display","none");
					verFS(re[1],"","verFS"); 
				}
				
				if ( re[0] > 1 ) {	
					$("#canBus").html("Coincidencias: " + re[0]);
					$("#miniBus tbody").append(re[1]);
					$("#miniBus").css("display","table");
				}
			}			
		
		
		
		}
	});	
}




function buscarAntes(origen,numeroOriginal,fechaOriginal,numero,fecha) {
	// origen: altaF, modificaF

	$("#esAntes").empty();
	//alert("origen: " + origen);
	//alert("numeroOriginal: " + numeroOriginal);
	//alert("numero: " + numero);
	//alert("fechaOriginal: " + fechaOriginal); 
	//alert("fecha: " + fecha); 
	
	if ( fecha != "" ) { accion = "antesFecha"; }
	else { accion = "antesNumero"; }
	
	//alert("accion: " + accion);
	
	//return;
	
	var parametros = "funcion=buscarAntes";
	parametros+= "&numero=" + encodeURIComponent(numero);	
	parametros+= "&fecha=" + encodeURIComponent(fecha);	
	parametros+= "&accion=" + encodeURIComponent(accion);	
	
//	verificarSesion();
		
	aj_buscarAntes = $.ajax({
		data:  parametros,
		url:  'funciones/buscar.php',
		type:  'POST',
		beforeSend: function () {
			//if (response !== null) {response.abort(); }    
			//$("#elFallo").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');              
		},
		
		success: function (response){			
			var resp = $.trim(response);//		
			var re = resp.split("@@"); 
			// recibe: $can."@@".$fallo."@@".$fecha."@@".$actor."@@".$enlaces
			// si $can == 1 : $can."@@".$fallo."@@".$fecha."@@".$actor."@@".""
			// si $can > 1 : $can."@@".$fallo."@@".$fecha."@@".$actor"@@".$enlaces
			if ( accion == "antesNumero" ){ 		
				if ( re[0] == 0 ) {
					$("#fecha").focus();
				}
				
				if ( re[0] == 1 ) { 
					$("#caratula").val(re[3]);
					//$("#fecha").focus();									
				}
				
				if ( re[0] > 1 ) {
					$("#caratula").val(re[3]);
					$("#esAntes").html(re[4])
				}
			} // accion == "antesNumero" 
			
			
			if ( accion == "antesFecha" ) {		
				if ( re[0] == 0 ) { 
					$("#caratula").focus(); 
					$("#babmF").prop("disabled", false);
				}
				
				if ( re[0] == 1 ) { 
					
					if ( origen == "altaF" ) {
						$("#caratula").val(re[3]);
						verFS(re[1],"","verFS");			
					}
					
					if ( origen == "modificaF" ){
						if ( re[1] == $("#id_fallo").text() ) { $("#babmF").prop("disabled", false); }
						
						if ( re[1] != $("#id_fallo").text() ) {
							var msg = "Ya Existe una resolución para la causa " + numero;
							msg+= "\nCon fecha " + fecha;
							msg+= "fallo " + re[1];
							
							$("#numero").val(numeroOriginal);							
							$("#fecha").val(fechaOriginal);
							$("#esAntes").html(msg);
							
							var boIraVer = $("<button>").text("Ir"); 
							boIraVer.on("click", function() { verFS(re[1],"","verFS"); });
							$("#esAntes").append(boIraVer);	
							
								
							var boCancel = $("<button>").text("Cancela"); 
							boCancel.on("click", function() {
								//origen,numeroOriginal,fechaOriginal
								$("#numero").val(numeroOriginal);
								$("#fecha").val(fechaOriginal);
								$("#esAntes").empty();
								$("#babmF").prop("disabled", false);
							});
							$("#esAntes").append(boCancel);	
							
							$("#babmF").prop("disabled", true);
						} // re[1] != $("#id_fallo").text()
					}
											
				}
				
				if ( re[0] > 1 ) {
					$("#esAntes").html(re[3])
				}
			
			} // accion == "antesFecha"
			
		}
	});	
}





