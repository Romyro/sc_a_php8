$( function() {	
	// MINI BUSCADOR	

	$("#ver_mini_bus").on("click", function() {		
		resetear();
		$("#miniBuscador").css("display","block");  
		$('#busnumero').focus();    	
	});
	
	$("#miniBuscador .cerrarIcono").click(function() {
		// Oculta el contenedor #miniBuscador
		$("#miniBuscador").css("display","none"); // Puedes usar hide(), fadeOut(), slideUp(), etc.
		limpiar_mini_bus();
	});
	// Campos minibuscador	
	$('#busnumero').on({
		keydown: function(event) { 
			if ( ($('#busnumero').val().trim() != "" || $('#buscaratula').val().trim() != "") &&  event.keyCode === 13 ) {  
				//buscar_mini();
				listar_causas("","fechA","buscar_mini")
			} 
		}
	});	
	
	$('#buscaratula').on({
		keydown: function(event) { 
			if ( ($('#busnumero').val().trim() != "" || $('#buscaratula').val().trim() != "") &&  event.keyCode === 13 ) {  
				//buscar_mini(); 
				listar_causas("","fechA","buscar_mini");
			} 
		}
	});		
	
	$("#boton_buscar_mini").click(function(){
		//// buscar_mini();
		listar_causas("","fechA","buscar_mini");
	})
	
	$("#boton_limpiar_mini").click(function(){
		limpiar_mini_bus();
	})
	
	// Fin mini buscador
});


function limpiar_mini_bus() {
	$('#busnumero').val("");
	$('#busfecha').val("");
	$("#buscaratula").val("");
	$("#canBus").empty();
	$("#lista-causas").empty();
	
	if ( $("#miniBuscador").css("display") == "block" ) { $('#busnumero').focus(); }
}
/*
function cancela_mini_bus() {
	limpiar_mini_bus();
	$("#miniBuscador").css("display","none");  
}
*/
function buscar_mini() { //alert("buscar_mini"); //return;
	/*$("#miniBus").css("display","none");
	$("#miniBus tbody").empty();
	$("#canBus").empty();	
	*/
	$("#lista-causas").empty();
	
	
	// Elimina cualquier carácter que no sea un número, un guion o una barra diagonal.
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
	
	//verificarSesion();
		
	aj_buscar_mini = $.ajax({
		data:  parametros,
		url:  'funciones/minibus.php',
		type:  'POST',
		beforeSend: function () {			
			//$("#elFallo").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');              
		},
		
		success: function (response){			
			var resp = $.trim(response);//		
			var re = resp.split("@@"); // $can."@@"$fallo ó $can."@@".listado
			if ( resp != "" ) {
				
				var re = resp.split("@@");
				
				if ( re[0] == 0 || re[0] > 1 ){
				
					$("#lista-causas").append(re[1]);
				}
				
				if ( re[0] == 1 ) { 
					//limpiar_mini_bus();
					//$("#miniBuscador").css("display","none");
					verFS(re[1],"","verFS"); 
				}
				
				/*
				if ( re[0] == 0 ) { //alert("\nSin coincidencias.\n"); 						
					$("#canBus").html("Coincidencias: " + re[0]);
				}
								
				if ( re[0] == 1 ) { 
					limpiar_mini_bus();
					$("#miniBuscador").css("display","none");
					verFS(re[1],"","verFS"); 
				}
				
				if ( re[0] > 1 ) {	
					$("#canBus").html("Coincidencias: " + re[0]);
					$("#miniBus").html(re[1]);
					$("#miniBus").css("display","table");
				}
				*/
			}			
		}
	});	
}
