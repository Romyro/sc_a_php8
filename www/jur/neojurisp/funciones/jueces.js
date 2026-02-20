var Corte = [
			 "Adaro",
			 "Day",
			 "Garay Cueli",
			 "Gomez",
			 "Llorente",
			 "Palermo",
			 "Valerio",
			 "",
			 "Bohm",		
			 "Kemelmajer de Carlucci",
			 "Moyano",
			 "Nanclares",
			 "Perez Hualde",
			 "Romano",
			 "Salvini"		 
			 ];		


$( function() {	
	
	$("#da_voz").val("");
	openNav();
	resetear();
			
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

	document.getElementById('lasVoces').addEventListener('click', function() {
		selAsociada();
	});
	
	/*document.getElementById('lasVoces2').addEventListener('click', function() {
		selAsociada2();
	});*/
	
	accordion_drive();
	listarJueces();
	listarMaterias();
		
// Modal
	// Get the <span> element that closes the modal
	var span = document.getElementsByClassName("modal-cierra")[0];
	// When the user clicks on <span> (x), close the modal
	span.onclick = function() {
		document.getElementById("esModal").style.display = "none";
	}

	// When the user clicks anywhere outside of the modal, close it
	window.onclick = function(event) {
		if ( event.target == document.getElementById("esModal") ) {
		  document.getElementById("esModal").style.display = "none";
		}
	}
	// Fin Modal	
	
// Buscar voz en el Tesauro usado
	$("#da_voz").on({
		keyup: function(e){
			var key = e.charCode || e.keyCode || 0;
			//alert($(this).val().length);
			var v = $(this).val(); 
			if ( $(this).val().length == 0 ){ }
			if ( $(this).val().length > 0 ){
				listarVoces(v);
			} else { $("#listarVoces").empty(); }
			
			if( key == 13 && $(this).val().length == 0 ){
				$("#listarVoces").empty();
			}
			
			if( key == 13 && $(this).val().length > 0 ){				
				listarVoces(v);
			} 
		}  
  	});
	// Fin buscar tesauro
	
	$("#borraTes").click(function(){
		$("#da_voz").val("");	
	});
	
// Fecha	
	$("#da_fecha").on({
		change: function(e){
			if ( $(this).val() != "" ) {buscarMas_driver(); }
			else { borra_fecha(); }
		}
  	});
	
	$("#borraFec").click(function(){ borra_fecha(); });

// LIbre	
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
			if ( $(this).val().trim().length > 2 ){ buscarMas_driver(); }
			else { borra_libre(); }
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
			if ( $("#da_libro").val() != "" && $("#da_libro").val() != "000" && $("#da_fojas").val() != "" && $("#da_fojas").val() != "000"){
				buscarMas_driver();
			} else { 
				borra_ubicacion(); 				
			}			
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
			if ( $("#da_causa").val().trim().length > 3 ){ buscarMas_driver(); } 
			else { borra_causa(); }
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
			if ( $("#da_compe").val() == "" ){ 
				borra_competencia();  
			}
		}	
	});	
		
	$("#borraComp").click(function(){ borra_competencia(); });	

// Botón buscaMar	
	$("#b_buscarMas").click(function(){
		buscarMas_driver();
	});	
	
	$("#b_limpiarMas").click(function(){
		//limpiarMas();
		resetear();
		listarMaterias();	
	});
		
	
	$("#i_borraTodo").click(function(){
		resetear();
		listarMaterias();		
	});
	
	
	$("#verMas").on({
		click: function(){
			var visible = $("#masBuscador").css("display");
			//alert(visible);
			if ( visible == "none" ) { 
				$("#masBuscador").css("display","block"); 
				$("#masBuscador").css("animation","fade_in_show 0.3s");
				$("#verMas").removeClass("fas fa-plus");
				$("#verMas").addClass("fas fa-minus");
			} else { 
				$("#masBuscador").css("display","none");  
				$("#verMas").removeClass("fas fa-minus");
				$("#verMas").addClass("fas fa-plus");
			}
		} // click
	});
	
	
	
});


var espere = '<i class="fa-solid fa-rotate-right fa-spin"></i>'; 

// AJAX
var aj_buscarMaterias = null;
var aj_buscarVoces = null;
var aj_menuVotos = null;
var aj_buscarCausas = null;
var aj_buscarSum = null;
var aj_verCausa = null;
var aj_paginarSumarios = null;
var aj_listarVoces = null;


function ajax_Abortar(){
		
	 if ( aj_buscarMaterias  && aj_buscarMaterias.readyState !== 4) { aj_buscarMaterias.abort(); }	
	 if ( aj_buscarVoces && aj_buscarVoces.readyState !== 4 ) { aj_buscarVoces.abort(); }	
	 if ( aj_menuVotos && aj_menuVotos.readyState !== 4 ) { aj_menuVotos.abort(); }	
	 if ( aj_buscarCausas && aj_buscarCausas.readyState !== 4 ) { aj_buscarCausas.abort(); }	 
	 if ( aj_buscarSum && aj_buscarSum.readyState !== 4  ) { aj_buscarSum.abort(); }	 
	 if ( aj_verCausa && aj_verCausa.readyState !== 4 ) { aj_verCausa.abort(); }	 
	 if ( aj_paginarSumarios && aj_paginarSumarios.readyState !== 4 ) { aj_paginarSumarios.abort(); }	 
	 if ( aj_listarVoces && aj_listarVoces.readyState !== 4 ) { aj_listarVoces.abort(); }	 
}


//
function listarJueces(){	
	var i = 0;
	for ( i = 0; i < Corte.length; i++ ) {
		var enlace = ''; 
		if ( Corte[i] != "" ){
			enlace+= '<a href="javascript:void(0)" class="panel_enlace" onclick="selJuez(\'' + Corte[i].toUpperCase() + '\')">';
			enlace+= Corte[i].toUpperCase() + '</a>';
		} else {
			enlace+= '<a class="panel_enlace inhabil">------------------------</a>';
			//enlace+= '<br><hr><br>';
		}
		$("#losJueces").append(enlace);
	} //  for i	
}


function listarMaterias(){
	
	$("#lasMaterias").empty();
	$("#can_materias").empty();
	$("#letra").val("");
	var parametros = "funcion=listarMaterias";
			
	aj_buscarMaterias = $.ajax({	
        data: parametros,
        url: 'funciones/jueces.php',
        type: 'POST',
        beforeSend: function () {			
			$("#can_materias").html(espere); 
        },
        success: function (response) {
            var resp = $.trim(response);
            var re = resp.split("@@");
			$("#can_materias").text(re[0])
            $("#lasMaterias").html(re[1]);
        }
    });
}


function selJuez(juez){	
	$("#menuVotos").empty();
	$("#tipoVoto").empty();
	$("#losSumarios").empty();
	
	//$("#filtro_juez").text(juez);
	//$("#filtro_juez").addClass("filtro_tag");
	
	crear_etiqueta_filtro_boton( "1", "Juez", $("#filtro_contenedor_juez"), juez );
	
	//etiqueta_driver( "Juez", $("#filtro_juez") );
	//no_filtro_driver( "Juez", $("#filtro_juez") );
	buscarTodo();
}


function selVoto(voto) {	
	var menus = document.getElementById("menuVotos").getElementsByTagName("A");
	for ( var i = 0; i < menus.length; i++ ){
		menus[i].classList.remove('active');
	}
	document.getElementById(voto).className = "active";
	buscarTodo();
}


function selMateria(materia) {	
	crear_etiqueta_filtro_boton( "1", "Materia", $("#filtro_contenedor_materia"), materia );	
	//$("#filtro_materia").text(materia);		
	//etiqueta_driver("Materia", $("#filtro_materia") );
	//no_filtro_driver( "Materia", $("#filtro_materia") );
	buscarTodo();
}


function selTesauro(voz_tesauro) {
		
	$("#esModal").css("display","none");
	
	var id_div = "div_" + voz_tesauro;
	var elemento = document.getElementById(id_div);
	
	if(!elemento){ 
		sumaVoz(id_div, voz_tesauro); 
	}	
	
	
}


function selAsociada() {	
	
	var asociada = $("#lasVoces").val();
	
	if ( asociada == null ){ return; }
		
	//var id_div = "div_" + asociada;
	var id_div = "div_" + asociada.replace(/ /g, ""); 
	var elemento = $("#" + id_div);
	if(!elemento.length){
		sumaVoz(id_div, asociada);		
	}	
}

function sumaVoz(id_div, voz_elegida){
	
	var div_control =  $('<div class="control"></div>');
	
	var div_tag = $('<div id="' + id_div + '" class="tags has-addons"></div');	
	
	var spanFiltro = $('<span id="' + voz_elegida + '" class="tag is-info voz">' + voz_elegida + '</span>');
	
	var botonEliminar = $('<a class="tag is-delete "></a>');
	
	botonEliminar.on('click', function() {	
		var divPadre = $(this).closest('.control');
		divPadre.remove();				
		buscarTodo();		
	});
	
	div_tag.append(spanFiltro);
	div_tag.append(botonEliminar);
	div_control.append(div_tag);
	$("#filtro_contenedor_voces").append(div_control);
	/*
	var div = $('<div id="'+ id_div + '" class="vozyboton"></div>');
	
	$("#filtro_voces").append(div);	
	
	var eti = $('<span id="'+ voz_elegida + '" class="voz">' + voz_elegida + '</span>');
	div.append(eti);
	
	var botonEliminar = $('<button class="noFiltro"><i class="fa-solid fa-xmark"></i></button>');
	eti.after(botonEliminar);
	
	botonEliminar.on('click', function() {		
		var divPadre = this.parentNode;
		divPadre.remove();				
		buscarTodo();		
	});
	*/	
	buscarTodo();		
}



function selCausa(fallo){
	
	verCausa(fallo);
}

// Tesauro
function listarVoces(v){ //alert(voz); //return;
	
	$("#esModal").css("display","block");
	voz = v;
	var parametros = "funcion=listarVoces";
	parametros+= "&voz=" + encodeURIComponent(voz);	
	
	if ( aj_listarVoces && aj_listarVoces.readyState !== 4 ) { aj_listarVoces.abort(); }	
	var response = null;
	aj_listarVoces = $.ajax({
		data:  parametros,
		url:  'funciones/jueces.php',
		type:  'POST',
		beforeSend: function () {			
			$("#modalTop").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');              
		},
		
		success: function (response){			
			var resp = $.trim(response);
			var re = resp.split("@@"); // $can."@@"$voces
			//$("#modalTop").html(re[1]);
			//$("#modalBody").empty();		
			$("#modalTop").empty();	
			$("#modalBody").html(re[1]);
		}
	});
}


function losParametros(){
	
	var valido = false;
	
	var juez = "";
	if ( $("#filtro_juez").length > 0 ){
		 juez = $("#filtro_juez").text(); //alert(juez);
		 valido = true;
	}
	
	var materia = "";
	if ( $("#filtro_materia").length > 0 ) {
		materia = $("#filtro_materia").text();
		valido = true;
	}
		
	var tipoVoto = "v_tot";
	if ( document.getElementById("v_tot") ){ 
		var tipoVoto = $("#menuVotos a.active").attr("id"); 
		//alert(tipoVoto);
		if ( tipoVoto === undefined ) { 
			tipoVoto = "v_tot";
		}
	}
	
	var voces = "";
	//var Voces = document.getElementById("filtro_voces").getElementsByClassName("voz");
	//var Voces = $("#filtro_voces .voz");
	var Voces = $("#filtro_contenedor_voces .control .voz");
	
	for (var i = 0; i < Voces.length; i++) {
		if ( voces != "" ) { voces+= "#"; }
		voces+= Voces[i].id;
	}
	if ( voces != "" ) { valido = true; }
	
	var parametro = ""; 
	parametro+=  "&juez=" + encodeURIComponent(juez);
	parametro+=  "&materia=" + encodeURIComponent(materia);
	parametro+=  "&tipoVoto=" + encodeURIComponent(tipoVoto);
	parametro+=  "&voces=" + encodeURIComponent(voces);
	
	
	var fecha = $("#da_fecha").val();
	var causa = $("#da_causa").val().trim();
	var libro = $("#da_libro").val();
	var fojas = $("#da_fojas").val();
	var libre = $("#da_libre").val().trim();
	var compet = $("#da_compe").val();
	
	if ( fecha != "" ) { valido = true; }
	if ( causa != "" && causa.length > 3 ) { valido = true; }	
	if ( libro != "" && libro != "000" && fojas != "" && fojas != "000" ){ valido = true; } 
	if ( libre != "" && libre.length > 1 ) { valido = true; }	
	if ( compet != "" ) { valido = true; }
	
	parametro+= "&causa=" + encodeURIComponent(causa);
	parametro+= "&fecha=" + encodeURIComponent(fecha);
	parametro+= "&libro=" + encodeURIComponent(libro);
	parametro+= "&fojas=" + encodeURIComponent(fojas);
	parametro+= "&libre=" + encodeURIComponent(libre);
	parametro+= "&compet=" + encodeURIComponent(compet);
	
	
	return [valido, parametro];
}


function buscarTodo(){
	
	boton_resetear_driver();
	
	$("#losSumarios").empty();
	$("#navPagination").empty();
	
	ajax_Abortar();
	
	// Leer datos / filtros para búsqueda	
	var [v, p] = losParametros(); //alert(v); alert(p); return;
	if ( v == false ) {	
		resetear();
		listarMaterias();
		return;
	} 	
	
	
	buscarSum(p);
	menuVotos(p);
	buscarMaterias(p);
	buscarVoces(p);
	buscarCausas(p);	
}

function verCausa(fallo){	

	$("#esModal").css("display","block");
	
	var parametros = "funcion=verCausa";
	parametros+= "&fallo=" + encodeURIComponent(fallo);

	aj_verCausa = $.ajax({	
        data: parametros,
        url: 'funciones/jueces.php',
        type: 'POST',
        beforeSend: function () {	
			$("#modalTop").html("Buscando...");		
			$("#modalBody").html(espere); 
        },
        success: function (response) {
            var resp = $.trim(response);
            var re = resp.split("@@");
			$("#modalTop").html(re[0]);
            $("#modalBody").html(re[1]);
        }
    });

}


function buscarCausas(datos_filtros){
	
	$("#lasCausas").empty();
	$("#can_causas").empty();
	
	var parametros = "funcion=buscarCausas";
	parametros+= datos_filtros;

	aj_buscarCausas = $.ajax({	
        data: parametros,
        url: 'funciones/jueces.php',
        type: 'POST',
        beforeSend: function () {			
			$("#can_causas").html(espere); 
        },
        success: function (response) {
            var resp = $.trim(response);
            var re = resp.split("@@");
			$("#can_causas").text(re[0])
            $("#lasCausas").html(re[1]);
        }
    });

}


function buscarMaterias(datos_filtros){
	
	$("#lasMaterias").empty();
	$("#can_materias").empty();
	$("#letra").val("");
	
	var parametros = "funcion=buscarMaterias";		
	parametros+= datos_filtros;
		
	aj_buscarMaterias = $.ajax({	
        data: parametros,
        url: 'funciones/jueces.php',
        type: 'POST',
        beforeSend: function () {			
			$("#can_materias").html(espere); 
        },
        success: function (response) {
            var resp = $.trim(response);
            var re = resp.split("@@");
			$("#can_materias").text(re[0])
            $("#lasMaterias").html(re[1]);
        }
    });
}


function buscarVoces(datos_filtros){
	muestra_voces = 15
	
	$('#lasVoces').attr('size', muestra_voces);
	$("#can_voces").empty();
	$("#lasVoces").empty();
	
	$("#letra").css('display','none');
	$("#lasVoces").css("display","none");
	
	var alturaOpcion = $('#lasVoces option').outerHeight(); // Obtener la altura de una opción
	
	if (alturaOpcion > 0 ){$('#lasVoces').height("1px"); }
	
	var parametros = "funcion=buscarVoces";
	parametros+= datos_filtros;
		
	aj_buscarVoces = $.ajax({	
        data: parametros,
        url: 'funciones/jueces.php',
        type: 'POST',
        beforeSend: function () {			
			$("#can_voces").html(espere); 
        },
        success: function (response) {
            var resp = $.trim(response);
            var re = resp.split("@@");
			
			if ( re[0] == 0 ){ 
				$("#can_voces").text("");				
				return;
			}
			
			if ( re[0] > muestra_voces ){
				$("#letra").css('display','block');
			}
			
			$("#lasVoces").css("display","block");
			
			$("#can_voces").text(re[0]);
			$("#lasVoces").append(re[1]);		
			           
			
			$("#lasVoces").selectedIndex = 1;
			var size = $('#lasVoces').attr('size'); // Obtener el valor de size
			var alturaOpcion = $('#lasVoces option').outerHeight(); // Obtener la altura de una opción
			if ( alturaOpcion > 0 ) {
				if ( re[0] > 20 ) {
					var alturaTotal = size * alturaOpcion;
					
				} else {
					var alturaTotal = re[0] * alturaOpcion;
				}
			}
				
			
			if ( alturaOpcion > 0 ) {
				// Establecer la altura del select
				$('#lasVoces').height(alturaTotal);
			}
						
        }
    });
}


function menuVotos(datos_filtros){
	
	//$("#menuVotos").empty();
		
	var parametros = "funcion=menuVotos";
	parametros+= datos_filtros;
	
	aj_menuVotos = $.ajax({	
        data: parametros,
        url: 'funciones/jueces.php',
        type: 'POST',
        beforeSend: function () {			
			//$("#menuVotos").html(espere); 
        },
        success: function (response) {
            var resp = $.trim(response);			
			$("#menuVotos").html(resp);
        }
    });

}

function buscarSum(datos_filtros){
	
	$("#esFallo").empty();
	
	var parametros = "funcion=buscarSum";
	parametros+= datos_filtros;	

	aj_buscarSum = $.ajax({	
        data: parametros,
        url: 'funciones/jueces.php',
        type: 'POST',
        beforeSend: function () {			
			$("#losSumarios").html(espere); 
        },
        success: function (response) {
            var resp = $.trim(response);
            //var re = resp.split("@@");
			
			if ( resp.trim()!= "" ) {
				var re = resp.split("@@");					
				if(re[0] > 0){
					$("#sql").text(re[1]);
					paginarSumarios("1",re[0]);	
								
				} else {
					$("#losSumarios").html("Sin Coincidencias"); 
					$("#sql").empty();
				}
				
			} else { 
				$("#losSumarios").html("Sin Coincidencias"); 
				$("#sql").empty();
			}
			//$("#can_causas").text(re[0])
            //$("#losSumarios").html(re[1]);
        }
    });
	


}

function paginarSumarios(next_p,total){
	
	var mostrar = 10; 
	
	var sql = $("#sql").text();
	
	var parametros =  "funcion=paginarSumarios";	
	parametros+= "&next_p=" + encodeURIComponent(next_p);	
	parametros+= "&total=" + encodeURIComponent(total);	
	parametros+= "&mostrar=" + encodeURIComponent(mostrar);			
	parametros+= "&sql=" + encodeURIComponent(sql);	
		
	aj_paginarSumarios = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/jueces.php',
		type:  'POST',
		beforeSend: function () {			
			$("#losSumarios").html(espere);                
		},
		success: function (response){		
			var resp = response; 
			var re = resp.split("@@");
			$("#navPagination").html(re[0].trim())			
			$("#losSumarios").html(re[1]);	
			
			var visible = $("#masBuscador").css("display");
			//alert(visible);
			/*
			if ( visible != "none" ) { 
				$("#masBuscador").css("display","none");  
				$("#verMas").removeClass("fas fa-minus");
				$("#verMas").addClass("fas fa-plus");
			}
				*/						
	
			
		},               
    });	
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