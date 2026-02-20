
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
	//botonEliminar = $('<a id="' + id_boton+ '" class="tag is-delete is-medium"></a>');
	//filtro_contenedor.append(botonEliminar);	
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
/**/
/*
function formatoLF(input) { // libro y fojas 
	// Limpiar cualquier no-número y ceros a la izquierda
	var numero = input.value.replace(/\D/g, '').replace(/^0+/, '');	
	// Completar con ceros a la izquierda hasta llegar a una longitud de tres dígitos
	while (numero.length < 3) {numero = '0' + numero; }
	// Asignar el valor formateado al input
	input.value = numero;	
}
*/

/*
function limpiarMas(){	
	$("#da_fecha").val("");	
	$("#filtro_contenedor_fecha").empty();	
	//borra_fecha();
	
	$("#da_libre").val("");
	$("#filtro_contenedor_libre").empty();
	//borra_libre();
	
	$("#da_libro").val("");
	$("#da_fojas").val("");
	$("#filtro_contenedor_ubicacion").empty();
	//borra_ubicacion();
	
	$("#da_causa").val("");
	$("#filtro_contenedor_causa").empty();
	//borra_causa();
		
	$("#da_compe").val("");
	$("#filtro_contenedor_competencia").empty();
	//borra_competencia();
	
	$("#navPagination").empty(); 
	$("#losSumarios").empty(); 
	$("#sql").empty(); 	
	buscarTodo();	
}
*/

/*

function buscarMas_driver(){

	var todo_bien = false;
	
// fecha
	if ( $("#da_fecha").val() != "" ){
		var F = $("#da_fecha").val().split("-");
		var fe = F[2] + "/" + F[1] + "/" + F[0];
		crear_etiqueta_filtro_boton( "1", "Fecha", $("#filtro_contenedor_fecha"), fe );
		
		//$("#filtro_fecha").text( F[2] + "/" + F[1] + "/" + F[0] );
		//etiqueta_driver( "Fecha", $("#filtro_fecha") );
		//no_filtro_driver( "Fecha", $("#filtro_fecha") );
		todo_bien = true;
	}

// libre	
	if ( $("#da_libre").val().trim().length > 2 ){
		
		crear_etiqueta_filtro_boton( "1", "Libre", $("#filtro_contenedor_libre"), $("#da_libre").val().trim() );
		//$("#filtro_libre").text( $("#da_libre").val().trim() );
		//etiqueta_driver( "Libre", $("#filtro_libre") );
		//no_filtro_driver( "Libre", $("#filtro_libre") );
		todo_bien = true;
	}

// ubicacion
	if ( $("#da_libro").val() == "000" ){ $("#da_libro").val(""); }
	if ( $("#da_fojas").val() == "000" ){ $("#da_fojas").val(""); }
	
	if ( $("#da_libro").val() != "" && $("#da_fojas").val() != "" ){
		var ub = $("#da_libro").val() + "-" + $("#da_fojas").val();
		crear_etiqueta_filtro_boton( "1", "Ubica.", $("#filtro_contenedor_ubicacion"), ub );
		
		
		//$("#filtro_ubicacion").text( $("#da_libro").val() + "-" + $("#da_fojas").val() );
		//etiqueta_driver( "Ubica.", $("#filtro_ubicacion") );
		//no_filtro_driver( "Ubicacion", $("#filtro_ubicacion") );
		todo_bien = true;
	}

// causa
	if ( $("#da_causa").val().trim().length > 3 ){
		
		crear_etiqueta_filtro_boton( "1", "Causa", $("#filtro_contenedor_causa"), $("#da_causa").val().trim() );
		
		//$("#filtro_causa").text( $("#da_causa").val().trim() );
		//etiqueta_driver( "Causa", $("#filtro_causa") );
		//no_filtro_driver( "Causa", $("#filtro_causa") );
		todo_bien = true;
	}

// competencia
	if ( $("#da_compe").val() != "" ){
		crear_etiqueta_filtro_boton( "0", "Competencia", $("#filtro_contenedor_competencia"), $("#da_compe option:selected" ).text() );
		
		//$("#filtro_competencia").text( $("#da_compe option:selected" ).text() );
		//no_filtro_driver( "Competencia", $("#filtro_competencia") );
		todo_bien = true;
	}
	
	
	
	if ( todo_bien == true ) { buscarTodo(); }
	

}
*/