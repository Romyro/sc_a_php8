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

function selJuez(juez){	
	$("#menuVotos").empty();
	$("#tipoVoto").empty();
	$("#losSumarios").empty();
	
	crear_etiqueta_filtro_boton( "1", "Juez", $("#filtro_contenedor_juez"), juez );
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



/*
function listarMaterias(){	
	$("#lasMaterias").empty();
	$("#can_materias").empty();
	$("#letra").val("");
	var parametros = "funcion=listarMaterias";
			
	aj_listarMaterias = $.ajax({	
        data: parametros,
        url: 'funciones/filtros.php',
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
*/
function selMateria(materia) {	
	crear_etiqueta_filtro_boton( "1", "Materia", $("#filtro_contenedor_materia"), materia );	
	buscarTodo();
}

// Tesauro
function listarVoces(v){ //alert(voz); //return;	
	
	/*if ($(".sidebar").hasClass("collapsed")) {
		console.log("La sidebar tiene la clase 'collapsed'.");
		$(".modal-content").css("width","95%");
		$(".modal-content").css("margin-left","auto");
	} else {
		console.log("La sidebar NO tiene la clase 'collapsed'.");
		$(".modal-content").css("width","63%");
		$(".modal-content").css("margin-left","32%");				
	}
			
	$("#esModal").css("display","block");*/
	
	/*var posicionPx = $("#da_voz").offset().top + $("#da_voz").outerHeight(); // posición del borde inferior en píxeles
    var viewportHeight = $(window).height(); // Obtiene la altura total de la ventana
    var posicionVH = (posicionPx / viewportHeight) * 100; // Convierte la posición en vh
    console.log("El borde inferior de #da_voz está en: " + posicionVH.toFixed(2) + "vh");*/
	
	var alturaTotal = $("#da_voz").outerHeight(); // Incluye bordes y padding
    
	console.log("Altura total (incluyendo padding y borde):", alturaTotal + "px");
	alturaTotal = alturaTotal + 10 + 15 + 10; // margin top y padding top de buscador
	//alert(alturaTotal);
	$("#esTesauro").css("top",alturaTotal)
	
	/*
	
	if ($(".sidebar").hasClass("collapsed")) {
		console.log("La sidebar tiene la clase 'collapsed'.");
		$("#modal-voces .modal-content").css("width","95%");
		$("#modal-voces .modal-content").css("margin-left","auto");
	} else {
		console.log("La sidebar NO tiene la clase 'collapsed'.");
		$("#modal-voces .modal-content").css("width","63%");
		$("#modal-voces .modal-content").css("margin-left","32%");				
	}
	$("#modal-voces").fadeIn();*/
	
	voz = v;
	var parametros = "funcion=listarVoces";
	parametros+= "&voz=" + encodeURIComponent(voz);	
	
	if ( aj_listarVoces && aj_listarVoces.readyState !== 4 ) { aj_listarVoces.abort(); }	
	var response = null;
	aj_listarVoces = $.ajax({
		data:  parametros,
		url:  'funciones/filtros.php',
		type:  'POST',
		beforeSend: function () {			
			//$("#modalTop").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');    
			$("#esTesauro").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');
		},
		
		success: function (response){			
			var resp = $.trim(response);
			var re = resp.split("@@"); // $can."@@"$voces
			//$("#modalTop").empty();	
			//$("#modalBody").html(re[1]);
			$("#esTesauro").html(re[1]);
			
		}
	});
}

function selTesauro(voz_tesauro) {
		
	//$("#esModal").css("display","none");
	$("#esTesauro").empty();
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
	
	buscarTodo();		
}



function crear_etiqueta_filtro_boton( etiqueta_txt, identificador_txt, filtro_contenedor, valor ){
	//alert(filtro_contenedor); return;
	var spanEtiqueta = "";
	var spanFiltro = "";
	var botonEliminar = "";
	
	if ( identificador_txt == "Ubica." ){ 
		var id_filtro = "filtro_ubicacion"; 
		var id_boton = "noUbicacion";		
	
	} else { 
		var id_filtro = "filtro_" + identificador_txt.toLowerCase();
		var id_boton = "no" + identificador_txt; 
	}

	filtro_contenedor.empty();
	
	if ( etiqueta_txt == "1" ){
		spanEtiqueta = $('<span class="tag">' + identificador_txt + ': </span>');
		filtro_contenedor.append(spanEtiqueta);	
	} // ( etiqueta_txt == "1" )

	spanFiltro = $('<span id="' + id_filtro + '" class="tag is-info">' + valor.toUpperCase() + '</span>');
	filtro_contenedor.append(spanFiltro);	

	var botonEliminar = $('<button id="' + id_boton+ '" class="delete is-small"></button>');
	spanFiltro.append(botonEliminar);
	// Evento click para el botón botonEliminar
	botonEliminar.on('click', function() { 	
		 switch(identificador_txt){
			case "Juez": borra_juez(); break;
			case "Materia": borra_materia(); break;
			case "Fecha": borra_fecha(); break;
			case "Libre": borra_libre(); break;
			case "Ubica.": borra_ubicacion(); break;
			case "Causa": borra_causa(); break;
			case "Competencia": borra_competencia(); break;			
		}
		
	});	// click
}


function borra_juez(){
	$("#filtro_contenedor_juez").empty();
	$("#menuVotos").empty();
	buscarTodo();
}

function borra_materia(){
	$("#filtro_contenedor_materia").empty();
	buscarTodo();	
}

function borra_fecha(){
	$("#da_fecha").val("");
	$("#filtro_contenedor_fecha").empty();
	buscarTodo();
}

function borra_libre(){
	$("#da_libre").val("");
	$("#filtro_contenedor_libre").empty();
	buscarTodo();
}

function borra_ubicacion(){
	$("#da_libro").val("");
	$("#da_fojas").val("");
	$("#filtro_contenedor_ubicacion").empty();
	buscarTodo();
}

function borra_causa(){
	$("#da_causa").val("");
	$("#filtro_contenedor_causa").empty();
	buscarTodo();
}

function borra_competencia(){
	$("#da_compe").val("");
	$("#filtro_contenedor_competencia").empty();
	buscarTodo();
}




function formatoLF(input) { // libro y fojas 
	// Limpiar cualquier no-número y ceros a la izquierda
	var numero = input.value.replace(/\D/g, '').replace(/^0+/, '');	
	// Completar con ceros a la izquierda hasta llegar a una longitud de tres dígitos
	while (numero.length < 3) {numero = '0' + numero; }
	// Asignar el valor formateado al input
	input.value = numero;	
}
/*

function limpiarMas(){	
	$("#da_fecha").val("");	
	$("#filtro_contenedor_fecha").empty();	
	
	$("#da_libre").val("");
	$("#filtro_contenedor_libre").empty();
	
	$("#da_libro").val("");
	$("#da_fojas").val("");
	$("#filtro_contenedor_ubicacion").empty();
	
	$("#da_causa").val("");
	$("#filtro_contenedor_causa").empty();
		
	$("#da_compe").val("");
	$("#filtro_contenedor_competencia").empty();
	
	$("#navPagination").empty(); 
	$("#losSumarios").empty(); 
	$("#sql").empty(); 	
	buscarTodo();	
}

*/
function buscarMas_driver(){

	var todo_bien = false;
	
// fecha
	if ( $("#da_fecha").val() != "" ){
		var F = $("#da_fecha").val().split("-");
		var fe = F[2] + "/" + F[1] + "/" + F[0];
		crear_etiqueta_filtro_boton( "1", "Fecha", $("#filtro_contenedor_fecha"), fe );
		todo_bien = true;
	}

// libre	
	if ( $("#da_libre").val().trim().length > 2 ){		
		crear_etiqueta_filtro_boton( "1", "Libre", $("#filtro_contenedor_libre"), $("#da_libre").val().trim() );
		todo_bien = true;
	}

// ubicacion
	if ( $("#da_libro").val() === "000" ){ $("#da_libro").val(""); }
	if ( $("#da_fojas").val() === "000" ){ $("#da_fojas").val(""); }
	
	if ( $("#da_libro").val() != "" && $("#da_fojas").val() != "" ){
		var ub = $("#da_libro").val() + "-" + $("#da_fojas").val();
		crear_etiqueta_filtro_boton( "1", "Ubica.", $("#filtro_contenedor_ubicacion"), ub );
		todo_bien = true;
	}

// causa
	if ( $("#da_causa").val().trim().length > 3 ){
		
		crear_etiqueta_filtro_boton( "1", "Causa", $("#filtro_contenedor_causa"), $("#da_causa").val().trim() );
		todo_bien = true;
	}

// competencia
	if ( $("#da_compe").val() != "" ){
		crear_etiqueta_filtro_boton( "0", "Competencia", $("#filtro_contenedor_competencia"), $("#da_compe option:selected" ).text() );
		todo_bien = true;
	}
	
	
	
	if ( todo_bien === true ) { buscarTodo(); }
	else {
		ajax_Abortar();
	}

}
