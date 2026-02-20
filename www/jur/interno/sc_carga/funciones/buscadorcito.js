function limpia_mini_bus() {
	$('#busnumero').val("");
	$('#busfecha').val("");
	$("#buscaratula").val("");
	$("#canBus").empty();
	$("#miniBus tbody").empty();
	$("#miniBus").css("display","none");
	
	if ( $("#miniBuscador").css("display") == "block" ) { $('#busnumero').focus(); }
}

function cancela_mini_bus() {
	limpia_mini_bus();
	$("#miniBuscador").css("display","none");  
}

function buscar_mini() {
	$("#miniBus").css("display","none");
	$("#miniBus tbody").empty();
	$("#canBus").empty();	
	
	var numero = $('#busnumero').val().trim().replace(/[^\d\-\/]/g, '');
	$('#busnumero').val(numero);	
	var fecha = $('#busfecha').val();
	var caratula = $("#buscaratula").val().trim();	
	
	if ( numero == "" && fecha == "" && caratula == "" ){
		alert("\nIngresar algún valor.\n");
		return;
	}
	
	var parametros = "funcion=buscar_mini";
	parametros+= "&numero=" + encodeURIComponent(numero);	
	parametros+= "&fecha=" + encodeURIComponent(fecha);	
	parametros+= "&caratula=" + encodeURIComponent(caratula);	
	
	verificarSesion();
		
	aj_buscar_mini = $.ajax({
		data:  parametros,
		url:  'funciones/buscadorcito.php',
		type:  'POST',
		beforeSend: function () {			
			//$("#elFallo").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');              
		},
		
		success: function (response){			
			var resp = $.trim(response);//		
			var re = resp.split("@@"); // $can."@@"$fallo ó $can."@@".listado
			if ( resp != "" ) {
				var re = resp.split("@@");
				
				if ( re[0] == 0 ) { //alert("\nSin coincidencias.\n"); 						
					$("#canBus").html("Coincidencias: " + re[0]);
				}
								
				if ( re[0] == 1 ) { 
					limpia_mini_bus();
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

