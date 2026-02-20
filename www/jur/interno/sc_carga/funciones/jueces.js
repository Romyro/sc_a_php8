function juez_select_crear(orden){ 
	
	// cantidad de jueces de la Corte = 7
	if ( parseInt(orden) > 7 ) {return "0"; }
	
	var select_creado = "0";
	var neo_id = "juez" + orden;
		
	if ( $("#" + neo_id).length !== 0 ){ return neo_id; }
	
	var Objetos = $(".sJuez");
	var O = [];
	var Se = [];
	
	for ( i = 0; i < Objetos.length; i++ ) { O.push(Objetos[i].id); } 
		
	for ( i = 0; i < O.length; i++ ) {
		var seleccion = $("#"+O[i]).val();
		Se.push(seleccion);
	} // for

	var Jueces_no_seleccionados = availableJuez.filter(function(juez) { return !Se.includes(juez); }); 
//	alert(Jueces_no_seleccionados);
	
	if ( Jueces_no_seleccionados.length > 0 ){
		var s = $('<select></select>');
		s.attr('id',neo_id);
		s.prop('class', 'sJuez');
		s.change(function() { juez_seleccionado($(this)); });
		// Crear el primer <option>
		var option = $("<option></option>").text("Juez...");
		option.val("");
		s.append(option);	
		
		// Iterar sobre el array Jueces_no_seleccionados y crear opciones para cada elemento
		Jueces_no_seleccionados.forEach(function(juez_disponible) {	
			// Crear un nuevo elemento <option> con jQuery
			var option = $("<option></option>").text(juez_disponible);
			// Añadir el valor como atributo 'value' del elemento <option> (opcional)
			option.val(juez_disponible);
			// Agregar la opción al <select>
			s.append(option);
		});
			
		var option = $("<option></option>").text("OTRO");
    	option.val("OTRO");
		s.append(option);
		
		$('#datos_jueces').append(s);
		
	} //  Jueces_no_seleccionados.length > 0
	
	if ( $("#" + neo_id).length !== 0 ){ select_creado = neo_id }
	
	return neo_id;
}


function juez_input_crear(orden){

	var input_creado = "0"; 
	
	var neo_id = "juez" + orden;
	
	if ( $("#" + neo_id).length !== 0 ){ return neo_id; }
	
	var long = $("#" + neo_id).length;
	//alert(long);
	
	if ( $("#" + neo_id).length === 0 ) {
		var input_text = $('<input type="text">'); 
		input_text.attr('id',neo_id);
		input_text.prop('class', 'sJuez');
		$('#datos_jueces').append(input_text);
		
		input_text.keydown(function(event) {
			
    		if ( input_text.val().trim() !== "" && event.keyCode === 13 ) {
        		juez_select_crear(parseInt(orden) + 1);
				
    		}	
			if ( input_text.val().trim() === "" && event.keyCode === 13 ) {
				//input_text.remove();
				//juez_select_crear(parseInt(orden));
				juez_tipeado($("#" + neo_id));
			}
		});
		
	}
	if ( $("#" + neo_id).length === 0 ) { input_creado = "0"; }
	else { input_creado = neo_id; }
	
	return input_creado;
		
}


function juez_tipeado(t){ // t = objeto input text

	var neo = "";
	
	var orden = t.attr('id').charAt(t.attr('id').length - 1);
	//alert("Orden: " +orden);
	
	var O = $(".sJuez");
	for ( i = O.length - 1; i >= parseInt(orden); i-- ){
		//alert(i);
		O[i].remove();		
	}
	t.remove();
	neo = juez_select_crear(parseInt(orden));
		
}


function juez_seleccionado(s){ // s = objeto select 
	
	var neo = "";
	
	var orden = s.attr('id').charAt(s.attr('id').length - 1);
	//alert("Orden: " +orden);
	
	var O = $(".sJuez");
	
	for ( i = O.length - 1; i >= parseInt(orden); i-- ){
		//alert(i);
		O[i].remove();
	}
	//alert("long: " + $(".sJuez").length);
	if ( s.val() != "" ) {
		if ( s.val() != "OTRO"  ){
			neo = juez_select_crear(parseInt(orden) + 1);
		} else {
			s.remove();
			neo = juez_input_crear(parseInt(orden));
			if ( neo != "0" ){ $("#" + neo).focus(); }
		}
	}
}


function jueces_borrar(){
	$(".sJuez").remove();
	juez_select_crear(1);
}

/*

/*

function limpiarMagistrados(){
	
	$('input[type="text"].sJuez').remove();
	$("#juez1").empty().css("display","inline-block");
	$("#juez2").empty().css("display","none");
	$("#juez3").empty().css("display","none");
	$("#juez4").empty().css("display","none");
	$("#juez5").empty().css("display","none");
	$("#juez6").empty().css("display","none");
	$("#juez7").empty().css("display","none");
	opcionesJueces("juez1"); 
}

*/
