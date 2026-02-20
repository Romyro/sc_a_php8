var Corte = [
			 "Adaro",
			 "Day",
			 "Garay Cueli",
			 "Gomez",
			 "Llatser",
			 "Palermo",
			 "Valerio",
			 "",
			 "Bohm",		
			 "Kemelmajer de Carlucci",
			 "Llorente",
			 "Moyano",
			 "Nanclares",
			 "Perez Hualde",
			 "Romano",
			 "Salvini"		 
			 ];	
			 
var espere = '<i class="fa-solid fa-rotate-right fa-spin"></i>'; 			 
			 
$( function() {	
	accordion_drive(); // accordion.js
	listarJueces(); // filtros.js	
	buscarMaterias("");	
// Buscar voz en el Tesauro usado
	$("#da_voz").on({
		keyup: function(e){
			var key = e.charCode || e.keyCode || 0;
			//alert($(this).val().length);
			var v = $(this).val(); 
			if ( $(this).val().length == 0 ){ }
			if ( $(this).val().length > 0 ){
				listarVoces(v);
			} else { 
				//$("#listarVoces").empty(); 
			}
		
			if( key == 13 && $(this).val().length == 0 ){
				$("#listarVoces").empty();
			}
		
			if( key == 13 && $(this).val().length > 0 ){				
				listarVoces(v);
			} 
		}  
	});
	
	$("#borraTes").click(function(){
		$("#da_voz").val("");	
		$("#esTesauro").empty();
	});
	
	 $(window).on("click", function(event) {
        $("#esTesauro").empty();
   	 });	
// Fin tesauro
	
// Modal	
	/*$(".modal-cierra").on("click", function() {
        $("#esModal").hide();
    });

    // Cuando se hace clic fuera del modal, también lo cierra
    $(window).on("click", function(event) {
        if ($(event.target).is("#esModal")) {
            $("#esModal").hide();
        }
    });*/
	
	 // Cerrar Modales al hacer clic en la 'X'
    $(".modal-cierra").click(function(){
        var modalId = $(this).data("modal"); // Obtiene el ID del modal desde el atributo data-modal
        $("#" + modalId).fadeOut();
    });

    // Cerrar Modales si el usuario hace clic fuera del contenido
    $(".modal").click(function(event){
        if ($(event.target).is(".modal")) {
            $(this).fadeOut();
        }
    });
// Fin Modal	

// Seleccionar voces asociadas
	$("#lasVoces").on("click", function() {
        selAsociada();
    });
	
	
// Ir a la voz, dentro de las voces asociadas			
	document.getElementById('letra').addEventListener('input', function() { 
		var texto = this.value.toLowerCase();
		var select = document.getElementById('lasVoces');
		for (var i = 0; i < select.options.length; i++) {
			var option = select.options[i];
			if (option.text.toLowerCase().startsWith(texto)) {
				select.selectedIndex = i;
				break;
			}
		}
	});
	
// Fecha	
	$("#da_fecha").on({
		change: function(e){
			if ( $(this).val() != "" ) {buscarMas_driver(); }
			else { borra_fecha(); }
		}
  	});
		
	$("#borraFec").click(function(){ borra_fecha(); });

// Libre	
	$("#da_libre").on({
		keyup: function(e){
			var key = e.charCode || e.keyCode || 0;
			//var v = $(this).val(); 			
			if( key == 13 ) {
				if ( $(this).val().trim().length > 2 ){	 buscarMas_driver(); }
				else { borra_libre(); }
			} 
		},
		focusout: function(){
			//if ( $(this).val().trim().length > 2 ){ buscarMas_driver(); }
//			else { borra_libre(); }
		}
  	});
	
	$("#borraLib").click(function(){ borra_libre(); });
	
// Ubicacion	
	$("#da_libro").on({ 
		keyup: function(e){
			var key = e.charCode || e.keyCode || 0;
			if( key == 13 ){
				if( $(this).val()!="" && $(this).val() != "000" ) { $("#da_fojas").focus(); }
				else {}
			} 
		}		
	});
	
	$("#da_fojas").on({ 
		keyup: function(e){
			var key = e.charCode || e.keyCode || 0;
			if( key == 13 ){
				if ( $(this).val() != "" && $(this).val() != "000" ) { buscarMas_driver(); } 
				else {}
			} 
		},
		focusout: function(){
			/*if ( $("#da_libro").val() != "" && $("#da_libro").val() != "000" && $("#da_fojas").val() != "" && $("#da_fojas").val() != "000"){
				buscarMas_driver();
			} else { 
				borra_ubicacion(); 				
			}		*/	
		}
	});
		
	$("#borraUbi").click(function(){borra_ubicacion(); });
	
// Causa Expte o Caratula
	$("#da_causa").on({
		keyup: function(e){
			var key = e.charCode || e.keyCode || 0;
			if( key == 13 ){
				if ( $(this).val().trim().length > 3 ){	buscarMas_driver();	}
				else { borra_causa(); }
			} 
		},
		focusout: function(){
			/*if ( $("#da_causa").val().trim().length > 3 ){ buscarMas_driver(); } 
			else { borra_causa(); }*/
		}
  	});
	
	$("#borraCau").click(function(){ borra_causa(); });
	
// Competencia	
	$("#da_compe").on({
		change: function(){
			if ( $(this).val() != "" ){ buscarMas_driver(); } 
			else { borra_competencia(); }
		},
		
		focusout: function(){
			/*if ( $("#da_compe").val() == "" ){ 
				borra_competencia();  
			}*/
		}	
	});	
		
	$("#borraComp").click(function(){ borra_competencia(); });	

// Botón buscaMar	
	$("#b_buscarMas").click(function(){
		buscarMas_driver();
	});	
	
	$("#b_limpiarMas").click(function(){
		resetear();
		buscarMaterias("");	
	});
		
$("#i_borraTodo").click(function(){
		resetear();
		buscarMaterias("");			
	});
	

});



// AJAX
var aj_buscarMaterias = null; // buscar.js
var aj_buscarVocesAsociadas = null; // buscar.js
var aj_menuVotos = null; // buscar.js
var aj_buscarCausas = null;
var aj_buscarSum = null;
//var aj_verCausa = null;
var aj_paginarSumarios = null; // buscar.js
var aj_listarVoces = null; // filtros.js 


function ajax_Abortar(){		
	 if ( aj_buscarMaterias  && aj_buscarMaterias.readyState !== 4) { aj_buscarMaterias.abort(); }	
	 if ( aj_buscarVocesAsociadas && aj_buscarVocesAsociadas.readyState !== 4 ) { aj_buscarVocesAsociadas.abort(); }	
	 if ( aj_menuVotos && aj_menuVotos.readyState !== 4 ) { aj_menuVotos.abort(); }	
	 if ( aj_buscarCausas && aj_buscarCausas.readyState !== 4 ) { aj_buscarCausas.abort(); }	 
	 if ( aj_buscarSum && aj_buscarSum.readyState !== 4  ) { aj_buscarSum.abort(); }	  
//	 if ( aj_verCausa && aj_verCausa.readyState !== 4 ) { aj_verCausa.abort(); }	 
	 if ( aj_paginarSumarios && aj_paginarSumarios.readyState !== 4 ) { aj_paginarSumarios.abort(); }	 
	 if ( aj_listarVoces && aj_listarVoces.readyState !== 4 ) { aj_listarVoces.abort(); }	 
}


////////////////////////////////////////////////////////
// Funciones
///////////////////////////////////////////////////////

// borra_fecha()							- filtros.js
// boton_resetear_driver()					- inicio.js
// buscarCausas(datos_filtros)				- buscar.js
// buscarMas_driver()						- filtros.js
// buscarMaterias(datos_filtros)			- buscar.js
// buscarSum(datos_filtros)					- inicio.js
// buscarTodo() 							- buscar.js
// buscarVocesAsociadas(datos_filtros)		- buscar.js
// formatoLF(input)							- filtros.js
// listarJueces() 							- filtros.js
// listarVoces() 							- filtros.js - Buscar en cor_voces
// menuVotos(datos_filtros)					- buscar.js
// losParametros()							- filtros_datos.js
// paginarSumarios(next_p,total)			- buscar.js
// resetear()								- inicio.js
// selAsociada()							- filtros.js
// selCausa(fallo)							- buscar.js
// selJuez(juez) 							- filtros.js
// selMateria(materia)						- filtros.js
// selTesauro(voz_tesauro)					- filtros.js
// sumaVoz(id_div,voz_elegida)				- filtros.js


// crear_etiqueta_filtro_boton( etiqueta_txt, identificador_txt, filtro_contenedor, valor ) - inicio.js

function resetear(){
	
	$("#i_borraTodo").css("display","none");
		
	$("#filtro_contenedor_juez").empty();	
	$("#filtro_contenedor_fecha").empty();
	$("#filtro_contenedor_ubicacion").empty();
	$("#filtro_contenedor_causa").empty();
	$("#filtro_contenedor_competencia").empty();
	$("#filtro_contenedor_materia").empty();
	$("#filtro_contenedor_libre").empty();
	$("#filtro_contenedor_voces").empty();
	
	$("#da_voz").val("");		
	$("#da_fecha").val("");
	$("#da_libro").val("");
	$("#da_fojas").val("");		
	$("#da_causa").val("");	
	$("#da_compe").val("");
	$("#da_libre").val("");
		
	$("#menuVotos").empty();
	$("#navPagination").empty(); 
	$("#losSumarios").empty(); 
	$("#sql").empty();
	
	$("#can_voces").empty();
	$("#letra").val("");
	$("#letra").css("display","none");		
	$("#lasVoces").empty();
	$("#lasVoces").css("display","none");
	
	$("#can_causas").empty();
	$("#lasCausas").empty();
	
	$("button.accordion").removeClass("active");
	$(".panel").css("display","none");
/**/	
}


function boton_resetear_driver(){
	var cantidad_filtros = 0;
	if ( $("#filtro_juez").length > 0 && $("#filtro_juez").text().trim() != "" ){ cantidad_filtros++; }
	if ( $("#filtro_fecha").length > 0 && $("#filtro_fecha").text().trim() != "" ){ cantidad_filtros++; }
	if ( $("#filtro_ubicacion").length > 0 && $("#filtro_ubicacion").text().trim() != "" ){ cantidad_filtros++; }
	if ( $("#filtro_causa").length > 0 && $("#filtro_causa").text().trim() != "" ){ cantidad_filtros++; }
	if ( $("#filtro_competencia").length > 0 && $("#filtro_competencia").text().trim() != "" ){ cantidad_filtros++; }
	if ( $("#filtro_libre").length > 0 && $("#filtro_libre").text().trim() != "" ){ cantidad_filtros++; }
	if ( $("#filtro_materia").length > 0 && $("#filtro_materia").text().trim() != "" ){ cantidad_filtros++; }
		
	//if ( $("#filtro_voces .voz").length > 0 ){ cantidad_filtros+= $("#filtro_voces .voz").length; }
	
	cantidad_filtros+= $('#filtro_contenedor_voces .voz').length;
//alert(count);
	
	if ( cantidad_filtros > 1 ) {
		$("#i_borraTodo").css("display","block");
	} else { $("#i_borraTodo").css("display","none"); }
}

