function listar_causas(aa,orden,accion){
	
	var scrollPosition = $(window).scrollTop();
		
	var parametros = "funcion=listar_causas";	
	parametros+= "&accion=" + encodeURIComponent(accion);	
	parametros+= "&aaaa=" + encodeURIComponent(aa);
	parametros+= "&orden=" + encodeURIComponent(orden);		
	
//	if ( accion == "yearListar" ){
		//parametros+= leerFiltros();
		var filtroCompetencia = "";	
		if ( $("#filtroCompetencia").length ) { filtroCompetencia = $("#filtroCompetencia").val(); } 
	
		var filtroTipo = "";
		if ( $("#filtroTipo").length ) { filtroTipo = $("#filtroTipo").val(); }	
	
		var filtroFecha = "";
		if ( $("#filtroFecha").length ) { filtroFecha = $("#filtroFecha").val(); }
	
		var filtroExpediente = "";
		if ( $("#filtroExpediente").length ) { filtroExpediente = $("#filtroExpediente").val(); }	
	
		var filtroCaratula = "";
		if ( $("#filtroCaratula").length ) { filtroCaratula = $("#filtroCaratula").val(); }
	
		var filtroUsuario = "";
		if ( $("#filtroUsuario").length ) { filtroUsuario = $("#filtroUsuario").val(); }


		parametros+= "&filtroCompetencia=" + encodeURIComponent(filtroCompetencia);	
		parametros+= "&filtroTipo=" + encodeURIComponent(filtroTipo);		
		parametros+= "&filtroFecha=" + encodeURIComponent(filtroFecha);	
		parametros+= "&filtroExpediente=" + encodeURIComponent(filtroExpediente);	
		parametros+= "&filtroCaratula=" + encodeURIComponent(filtroCaratula);		
		parametros+= "&filtroUsuario=" + encodeURIComponent(filtroUsuario);	
		
//	} // accion == "yearListar"	
	
	
	
	
	
	var numero = "";
	var fecha = "";
	var caratula = "";
	if ( accion == "buscar_mini" ){
		// Elimina cualquier carácter que no sea un número, un guion o una barra diagonal.
		var numero = $('#busnumero').val().trim().replace(/[^\d\-\/]/g, ''); 
		//$('#busnumero').val(numero);	
		var fecha = $('#busfecha').val();
		var caratula = $("#buscaratula").val().trim();		
		if ( numero == "" && fecha == "" && caratula == "" ){
			alert("\nIngresar algún valor.\n");
			return;
		}
		parametros+= "&numero=" + encodeURIComponent(numero);	
		parametros+= "&fecha=" + encodeURIComponent(fecha);	
		parametros+= "&caratula=" + encodeURIComponent(caratula);	
	} // accion == "buscar_mini"
	
	resetear();
	

	// alert(parametros);
		
	aj_listar_causas = $.ajax({
		data:  parametros,
		url:  'funciones/listar.php',
		type:  'POST',
		beforeSend: function () {
			//$("#yearFiltros").html('<td colspan="8">Buscando...</td>');		  
		},
		
		success: function (response){			
			var resp = $.trim(response);
			
			if ( resp != "" ) {				
				var re = resp.split("@@");
				
				$("#lista-causas").empty();
				
				
				if ( accion == "buscar_mini" ){
					if ( re[0] == 1 ){
						verFS(re[1],"","verFS"); 
					} else {
						$("#lista-causas").append(re[1]);
						$('#busnumero').val(numero);
						$('#buscaratula').val(caratula);
						$('#busfecha').val(fecha);
						$("#miniBuscador").css("display","block");
						/*$("#miniBuscador").css("border-bottom-left-radius","0");
						$("#miniBuscador").css("border-bottom-right-radius","0");*/
					}
					
					
				} // accion == "buscar_mini"
				
				
				if ( accion == "yearListar" ){
					$("#lista-causas").append(re[1]);
				} // accion == "yearListar"
				
				if ($("#lista-causas .ordena i" ).length ){
					$("#lista-causas .ordena i" ).on("click", function() {
						var id = $(this).attr("id"); // Obtener el id del ícono clickeado
						listar_causas(aa,id,accion);
					});
				}
				
				if ( $("#filtroUsuario").length ) { $("#filtroUsuario").val(filtroUsuario); }
				if ( $("#filtroCompetencia").length ) { $("#filtroCompetencia").val(filtroCompetencia); }
				if ( $("#filtroTipo").length ) { $("#filtroTipo").val(filtroTipo); }
				if ( $("#filtroFecha").length ) { $("#filtroFecha").val(filtroFecha); }
				if ( $("#filtroExpediente").length ) { $("#filtroExpediente").val(filtroExpediente); }
				if ( $("#filtroCaratula").length ) {		
					$("#filtroCaratula").focus(); 	 	
					$("#filtroCaratula").val(filtroCaratula); 	
				}
				
				$(window).scrollTop(scrollPosition);
				/*
				
				if ( accion == "buscar_mini"  && re[0] == 1 ){
					verFS(re[1],"","verFS"); 
				} else {
					$("#lista-causas").append(re[1]);
					
					if ($("#lista-causas i" ).length ){
						$("#lista-causas i" ).on("click", function() {
							var id = $(this).attr("id"); // Obtener el id del ícono clickeado
							listar_causas(aa,id,accion);
						});
					}
					
					if ( $("#filtroUsuario").length ) { $("#filtroUsuario").val(filtroUsuario); }
					if ( $("#filtroCompetencia").length ) { $("#filtroCompetencia").val(filtroCompetencia); }
					if ( $("#filtroTipo").length ) { $("#filtroTipo").val(filtroTipo); }
					if ( $("#filtroFecha").length ) { $("#filtroFecha").val(filtroFecha); }
					if ( $("#filtroExpediente").length ) { $("#filtroExpediente").val(filtroExpediente); }
					if ( $("#filtroCaratula").length ) {		
						$("#filtroCaratula").focus(); 	 	
						$("#filtroCaratula").val(filtroCaratula); 	
					}
									
				}			*/	
				
			}			
		}
	})

}



function leerFiltros(){
	/*var parame = "";
	
	var filtroCompetencia = "";	
	if ( $("#filtroCompetencia").length ) { filtroCompetencia = $("#filtroCompetencia").val(); } 
	
	var filtroTipo = "";
	if ( $("#filtroTipo").length ) { filtroTipo = $("#filtroTipo").val(); }	
	
	var filtroFecha = "";
	if ( $("#filtroFecha").length ) { filtroFecha = $("#filtroFecha").val(); }
	
	var filtroExpediente = "";
	if ( $("#filtroExpediente").length ) { filtroExpediente = $("#filtroExpediente").val(); }	
	
	var filtroCaratula = "";
	if ( $("#filtroCaratula").length ) { filtroCaratula = $("#filtroCaratula").val(); }
	
	var filtroUsuario = "";
	if ( $("#filtroUsuario").length ) { filtroUsuario = $("#filtroUsuario").val(); }


	parame+= "&filtroCompetencia=" + encodeURIComponent(filtroCompetencia);	
	parame+= "&filtroTipo=" + encodeURIComponent(filtroTipo);		
	parame+= "&filtroFecha=" + encodeURIComponent(filtroFecha);	
	parame+= "&filtroExpediente=" + encodeURIComponent(filtroExpediente);	
	parame+= "&filtroCaratula=" + encodeURIComponent(filtroCaratula);		
	parame+= "&filtroUsuario=" + encodeURIComponent(filtroUsuario);			
	
	return parame;*/
}


