var Corte = ["Adaro","Day","Garay Cueli","Gomez","Llorente","Palermo","Valerio",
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
	
	
	$("#acord_jueces button.accordion").addClass("active");
	$("#panel_jueces").css("display","block");
	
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


	var acc = document.getElementsByClassName("accordion");
	var i;
	for (i = 0; i < acc.length; i++) {
		acc[i].addEventListener("click", function() {
			this.classList.toggle("active");
			var panel = this.nextElementSibling;
			if ( panel.style.display == "block" ) { panel.style.display = "none"; }
			else { panel.style.display = "block"; }
			
			var bo_id = null;
			bo_id = this.id;
			if (bo_id != null && bo_id === "botonAsociadas") {
			  $("#letra").focus();
			}
	
		});
	} // for;
	
	
	listarJueces();
	buscarMaterias();
	limpiarMas();
	
	// Modal
	// Get the <span> element that closes the modal
	var span = document.getElementsByClassName("modal-close")[0];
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
	
	
	$("#da_fecha").on({
		/*change: function(e){
			alert($(this).val());
		} */
  	});
	
	$("#borraFec").click(function(){
		$("#da_fecha").val("");	
		buscarTodo();
	});
	
	
	$("#da_causa").on({
		keyup: function(e){
			var key = e.charCode || e.keyCode || 0;
			//alert($(this).val().length);
			var v = $(this).val(); 			
			if( key == 13 && $(this).val().length > 3 ){				
				// buscarMas();
				buscarTodo();
			} 
		} 		
  	});
	
	$("#borraCau").click(function(){
		$("#da_causa").val("");	
		buscarTodo();
	});
	
	$("#da_libre").on({
		keyup: function(e){
			var key = e.charCode || e.keyCode || 0;
			//alert($(this).val().length);
			var v = $(this).val(); 			
			if( key == 13 && $(this).val().length > 2 ){				
				buscarTodo();
			} 
		} 		
  	});
	
	$("#borraLib").click(function(){
		$("#da_libre").val("");	
		buscarTodo();
	});
	
	
	
	
	$("#borraUbi").click(function(){
		$("#da_libro").val("");	
		$("#da_fojas").val("");	
		buscarTodo();
	});
	
	
	$("#borraComp").click(function(){
		$("#da_compe").val("");	
		buscarTodo();
	});
	
	
	$("#b_buscarMas").on({
		click: function(){
			buscarTodo();
		}
	});
	
	$("#b_limpiarMas").on({
		click: function(){
			limpiarMas();
		}
	});
	
	
	
	$("#verMas").on({
		click: function(){
			var visible = $("#masBuscador").css("display");
			//alert(visible);
			if ( visible == "none" ) { 
				$("#masBuscador").css("display","block"); 
				$("#masBuscador").css("animation","fade_in_show 0.5s");
				$("#verMas").removeClass("fas fa-plus");
				$("#verMas").addClass("fas fa-minus");
			} else { 
				if ( $("#da_fecha").val() == "" && $("#da_causa").val() == "" && $("#da_libro").val() == "" && $("#da_fojas").val() == "" && $("#da_libre").val() == "" ) { 
					$("#masBuscador").css("display","none");  
					$("#verMas").removeClass("fas fa-minus");
					$("#verMas").addClass("fas fa-plus");
				}
				
				
			}
		}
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

function formatoLF(input) { // libro y fojas
	// Limpiar cualquier no-número y ceros a la izquierda
	var numero = input.value.replace(/\D/g, '').replace(/^0+/, '');	
	// Completar con ceros a la izquierda hasta llegar a una longitud de tres dígitos
	while (numero.length < 3) {numero = '0' + numero; }
	// Asignar el valor formateado al input
	input.value = numero;
}


function limpiarMas(){
	$("#da_fecha").val("");
	$("#da_causa").val("");
	$("#da_libro").val("");
	$("#da_fojas").val("");
	$("#da_libre").val("");
	$("#da_compe").val("");
	$("#navPagination").empty(); 
	$("#losSumarios").empty(); 
	$("#sql").empty(); 
	
	buscarTodo();	
}

//
function listarJueces(){	
	var i = 0;
	for ( i = 0; i < Corte.length; i++ ) {
		var enlace = ''; 
		if ( Corte[i] != "" ){
			enlace+= '<a href="javascript:void(0)" class="panel_enlace" onclick="selJuez(\'' + Corte[i] + '\')">';
			enlace+= Corte[i]+ '</a>';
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
	$("#elJuez").text(juez);	
	
	var boton = document.getElementById("noJuez");
	if ( !boton ) {
		// Crear el botón dinámicamente
		var botonEliminar = $('<button id="noJuez" class="noFiltro"><i class="fa-solid fa-xmark"></i></button>');
		// Agregar el botón al DOM
		$('#elJuez').after(botonEliminar);
		// Evento click para el botón eliminarTexto
		botonEliminar.on('click', function() {
			$("#elJuez").empty();
			//$("#tipoVoto").empty();
			$("#menuVotos").empty();
			$("#noJuez").remove();
			
			buscarTodo();
			
		});
	}	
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
	$("#laMateria").text(materia);		
	
	var boton = document.getElementById("noMateria");
	if ( !boton ) {
		var botonEliminar = $('<button id="noMateria" class="noFiltro"><i class="fa-solid fa-xmark"></i></button>');
		$('#laMateria').after(botonEliminar);
		botonEliminar.on('click', function() {
			$("#laMateria").empty();
			$("#noMateria").remove();	
			buscarTodo();	
		});
	}	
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
		
	var id_div = "div_" + asociada;
	var elemento = document.getElementById(id_div);
	
	if(!elemento){
		sumaVoz(id_div, asociada);		
	}	
}


function sumaVoz(id_div, voz_elegida){
	
	var div = $('<div id="'+ id_div + '" class="vozyboton"></div>');
	
	$("#laAsociada").append(div);	
	
	var eti = $('<span id="'+ voz_elegida + '" class="voz">' + voz_elegida + '</span>');
	div.append(eti);
	
	var botonEliminar = $('<button class="noAsociada"><i class="fa-solid fa-xmark"></i></button>');
	eti.after(botonEliminar);
	
	botonEliminar.on('click', function() {		
		var divPadre = this.parentNode;
		divPadre.remove();				
		buscarTodo();		
	});
			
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
	
	var materia = $("#laMateria").text();
	if ( materia != "" ) { valido = true; }
	
	var juez = $("#elJuez").text(); //alert(juez);
	if ( juez != "" ) { valido = true; }
	
	var tipoVoto = "v_tot";
	if ( document.getElementById("v_tot") ){ 
		var tipoVoto = $("#menuVotos a.active").attr("id"); 
		//alert(tipoVoto);
		if ( tipoVoto === undefined ) { 
			tipoVoto = "v_tot";
		}
	}
	
	var voces = "";
	var Voces = document.getElementById("laAsociada").getElementsByClassName("voz");
	for (var i = 0; i < Voces.length; i++) {
		if ( voces != "" ) { voces+= "#"; }
		voces+= Voces[i].id;
	}
	if ( voces != "" ) { valido = true; }
	
	var parametro = ""; 
	parametro+=  "&materia=" + encodeURIComponent(materia);
	parametro+=  "&juez=" + encodeURIComponent(juez);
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
	//else { compet = "%"; }
	
	parametro+= "&causa=" + encodeURIComponent(causa);
	parametro+= "&fecha=" + encodeURIComponent(fecha);
	parametro+= "&libro=" + encodeURIComponent(libro);
	parametro+= "&fojas=" + encodeURIComponent(fojas);
	parametro+= "&libre=" + encodeURIComponent(libre);
	parametro+= "&compet=" + encodeURIComponent(compet);
	
	
	return [valido, parametro];
}

function buscarTodo(){
	
	$("#losSumarios").empty();
	$("#navPagination").empty();
	
	ajax_Abortar();
	buscarSum();
	menuVotos();
	buscarMaterias();
	buscarVoces();
	buscarCausas();
	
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


function buscarCausas(){
	
	$("#lasCausas").empty();
	$("#can_causas").empty();
	
	var parametros = "funcion=buscarCausas";
	
	var [v, p] = losParametros(); //alert(v); alert(p);
	if ( v == false ) { return; } 	
	parametros+= p;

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


function buscarMaterias(){
	
	$("#lasMaterias").empty();
	$("#can_materias").empty();
	$("#letra").val("");
	var parametros = "funcion=buscarMaterias";
	
	var [v, p] = losParametros(); //alert(v); alert(p);//
	//if ( v == false ) { return; } 	
	parametros+= p;
		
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


function buscarVoces(){
	muestra_voces = 15
	
	$('#lasVoces').attr('size', muestra_voces);
	$("#can_voces").empty();
	$("#lasVoces").empty();
	
	$("#letra").css('display','none');
	$("#lasVoces").css("display","none");
	
	var alturaOpcion = $('#lasVoces option').outerHeight(); // Obtener la altura de una opción
	
	if (alturaOpcion > 0 ){$('#lasVoces').height("1px"); }
	var parametros = "funcion=buscarVoces";
	
	var [v, p] = losParametros(); //alert(v); alert(p);
	if ( v == false ) { return; } 	
	parametros+= p;
	
	//ajax_Abortar();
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


function menuVotos(){
	
	//$("#menuVotos").empty();
		
	var parametros = "funcion=menuVotos";
	
	var [v, p] = losParametros(); //alert(v); alert(p);
	if ( v == false ) { return; } 	
	parametros+= p;
	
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

function buscarSum(){
	
	$("#esFallo").empty();
	
	var parametros = "funcion=buscarSum";
	
	var [v, p] = losParametros(); //alert(v); alert(p);
	if ( v == false ){
		$("#navPagination").empty(); 
		$("#losSumarios").empty(); 
		$("#sql").empty();//alert("\nIngresar algún dato.\n");
		// parche de comportamiento
		//$("#panel_jueces").css("display","block");
		//$("#panel_voces").css("display","none");
		$("#letra").css('display','block');
		
		return;
	} 	
	parametros+= p;
	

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
/*
// Si hay una solicitud en curso para datos1, abortarla
            if (aj_buscarSum && aj_buscarSum.readyState !== 4) {
                aj_buscarSum.abort();
            }

            // Crear un objeto XMLHttpRequest para datos1
            aj_buscarSum = new XMLHttpRequest();

            // Configurar la solicitud para datos1
            aj_buscarSum.open("POST", "funciones/jueces.php", true);
            aj_buscarSum.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

            // Configurar el evento onload para datos1
            aj_buscarSum.onload = function() {
                if (aj_buscarSum.status == 200) {
                    // Cuando la solicitud para datos1 sea exitosa, mostrar los datos recibidos
                    document.getElementById("losSumarios").innerHTML = aj_buscarSum.responseText;
                }
            };

            // Configurar el evento onerror para datos1
            aj_buscarSum.onerror = function() {
                console.error("Error al realizar la solicitud de datos1.");
            };

            // Configurar el evento onreadystatechange para mostrar mensajes de "Espere" y "Cargando" para datos1
            aj_buscarSum.onreadystatechange = function() {
                if (aj_buscarSum.readyState === XMLHttpRequest.OPENED) {
                    document.getElementById("losSumarios").innerHTML = "Espere...";
                } else if (aj_buscarSum.readyState === XMLHttpRequest.LOADING) {
                    document.getElementById("losSumarios").innerHTML = "Cargando...";
                }
            };
			
			aj_buscarSum.send(parametros);
*/			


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
			
		},               
    });	
}


function openNav() {
	document.getElementById("esSidebar").style.width = "30%";
	document.getElementById("main").style.marginLeft = "30%";
	document.getElementById("b_open").style.display = "none";
	document.getElementById("b_close").style.display = "block";
	document.getElementById("side_main").style.display= "block";
}

function closeNav() {
	document.getElementById("esSidebar").style.width = "3%";
	document.getElementById("main").style.marginLeft= "3%";
	document.getElementById("b_open").style.display = "block";
	document.getElementById("b_close").style.display = "none";
	document.getElementById("side_main").style.display= "none";
}

