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
	
	/*
	var xhrRequests = [];
 
    // Cada vez que se hace una peticion, la agregamos al arreglo
    $(document).ajaxSend(function(e, jqXHR, options) {
        xhrRequests.push(jqXHR);
    });
 
    // Y al completarse la peticion la eliminamos del arreglo, de lo contrario se quedara para ser cancelada
    $(document).ajaxComplete(function(e, jqXHR, options) {
        xhrRequests = $.grep(xhrRequests, function(x) {
            return x != jqXHR;
        });
    });
 
    // Recorrer cada peticion y cancelarla
    var abandonarTodasLasPeticiones = function() {
        $.each(xhrRequests, function(idx, jqXHR) {
            jqXHR.abort();
        });
    };
	*/
	////
	
	
	var acc = document.getElementsByClassName("accordion");
	var i;
	for (i = 0; i < acc.length; i++) {
		acc[i].addEventListener("click", function() {
			this.classList.toggle("active");
			var panel = this.nextElementSibling;
			if ( panel.style.display == "block" ) { panel.style.display = "none"; }
			else { panel.style.display = "block"; }
	
		});
	} // for;
	
	resetear();
	listarJueces();
	//listarMaterias();
	//inicio();	
});


function resetear(){	
	$("#elJuez").empty();
	$("#tipoVoto").empty();
	$("#menuVotos").empty();	
	
	$("#can_materias").empty();
	$("#lasMaterias").empty();
	
	$("#lasAsociadas").empty();
	$("#can_asociadas").empty();
	$("#laAsociada").empty();
	
	$("#losSumarios").empty();
}/**/


function listarJueces(){	
	var i = 0;
	for ( i = 0; i < Corte.length; i++ ) {
		var enlace = ''; 
		if ( Corte[i] != "" ){
			//enlace+= '<a href="javascript:void(0)" class="panel_enlace" onclick="menuVotos(\'' + Corte[i] + '\')">';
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
			$("#tipoVoto").empty();
			$("#menuVotos").empty();
			$("#noJuez").remove()
			buscar();
		});
	}	
	buscar();
}


function selVoto(voto) {
	var accion = "buscaS";
	$("#tipoVoto").empty();
	$("#tipoVoto").text(voto);
	buscar();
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
			buscar();		
		});
	}	
	buscar();
}


function selAsociada(asociada) {	
	var id_div = "div_" + asociada;
	var elemento = document.getElementById(id_div);
	
	if(!elemento){
		var guion = "";
		if ( document.getElementById("laAsociada").innerHTML != "" ){guion = $('<span class="guion">-</span>'); }
		
		var div = $('<div id="'+ id_div + '"></div>');
		$("#laAsociada").append(div);
		div.append(guion);
		
		var eti = $('<span id="'+ asociada + '" class="voz">' + asociada + '</span>');
		div.append(eti);
		
		var botonEliminar = $('<button class="noAsociada"><i class="fa-solid fa-xmark"></i></button>');
		eti.after(botonEliminar);
		botonEliminar.on('click', function() {
			var divPadre = this.parentNode;
			divPadre.remove();
			buscar();			
		});
		
		buscar();		
	}	
}


function selVoto(voto) {	
	$("#tipoVoto").empty();
	$("#tipoVoto").text(voto);
	buscar();
}

/*
function menuVotos() {
	var accion = "menuVotos"
	var parametros = "funcion=menuVotos";
	parametros+= losParametros();
		
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/jueces.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }      
			$("#menuVotos").html('<a href=""><i class="fa-solid fa-rotate-right fa-spin"></i></a>');
			//$("#losVotos").empty('');                         
		},
		
		success: function (response){			
			var resp = $.trim(response);
			if ( resp != "" ) {
				//var re = resp.split("@@");
				$("#menuVotos").html(resp);				
			}			
		}
	});
}
*/

/*
function listarMaterias(){
	var accion = "listarMaterias";
	var espere = '<i class="fa-solid fa-rotate-right fa-spin"></i>'; 	
	
	//$("#losSumarios").empty();	
	var parametros = "funcion=buscar";
	parametros+=  "&accion=" + encodeURIComponent(accion);	
	parametros+= losParametros();
		
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/jueces.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }
			$("#can_materias").html(espere);                 
		},
		
		success: function (response){			
			var resp = $.trim(response);
			var re = resp.split("@@");
			if ( re[0] > 0 ) { $("#can_materias").text(re[0]); }
			else  {$("#can_materias").empty(); }
			$("#lasMaterias").html(re[1]);			
		}
	});	
	
}
*/

/*
function listarAsociadas(){
	var accion = "listarAsociadas";
	buscar(accion);		
}


function selMateria(mate) {
	var accion = "buscaS";
	$("#laMateria").text(mate);		
	
	var boton = document.getElementById("noMateria");
	if ( !boton ) {
		// Crear el botón dinámicamente
		var botonEliminar = $('<button id="noMateria" class="noFiltro"><i class="fa-solid fa-xmark"></i></button>');
		// Agregar el botón al DOM
		$('#laMateria').after(botonEliminar);
		// Evento click para el botón eliminarTexto
		botonEliminar.on('click', function() {
			$("#laMateria").empty();
			$("#noMateria").remove();			
		});
	}
	
	buscar("listaAsociadas");
	
	var juez = $("#elJuez").text();	
	if ( juez != "" ) {  menuVotos(juez) }
	
	buscar(accion);
}

*/



/*
function menuVotos(juez){
	
	$("#menuVotos").empty();
	$("#losSumarios").empty();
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
			$("#tipoVoto").empty();
			$("#menuVotos").empty();
			$("#noJuez").remove()
			
		});
	}
	
	buscar("listaMaterias");
	buscar("listaAsociadas");
	
	var accion = "menuVotos"
	var parametros = "funcion=menuVotos";
	parametros+= losParametros();
		
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/jueces.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }      
			$("#menuVotos").html('<a href=""><i class="fa-solid fa-rotate-right fa-spin"></i></a>');
			//$("#losVotos").empty('');                         
		},
		
		success: function (response){			
			var resp = $.trim(response);
			if ( resp != "" ) {
				//var re = resp.split("@@");
				$("#menuVotos").html(resp);
				buscar("buscaS");
			}			
		}
	});
}

*/
function losParametros(){
	var materia = $("#laMateria").text(); //alert(materia);
	var juez = $("#elJuez").text(); //alert(juez);
	var tipoVoto = $("#tipoVoto").text(); //alert(tipoVoto);
	
	var voces = "";
	var Voces = document.getElementById("laAsociada").getElementsByClassName("voz");
	for (var i = 0; i < Voces.length; i++) {
		if ( voces != "" ) { voces+= "#"; }
		voces+= Voces[i].id;
	}
	
	var parametro = ""; 
	parametro+=  "&materia=" + encodeURIComponent(materia);
	parametro+=  "&juez=" + encodeURIComponent(juez);
	parametro+=  "&tipoVoto=" + encodeURIComponent(tipoVoto);
	parametro+=  "&voces=" + encodeURIComponent(voces);
	
	return parametro;
}

// variables ajax
var aj_buscarSum = null;
var aj_buscar = null;
function abortar(){
	 if (aj_buscarSum) {aj_buscarSum.abort(); }
	 if (aj_buscar) {aj_buscar.abort(); }
}

//var xhrBuscarSum = null; // Variable para almacenar el objeto XMLHttpRequest

function buscarSum() {
	
	var espere = '<i class="fa-solid fa-rotate-right fa-spin"></i>'; 
	
	var parametros = "funcion=buscarSum";
	parametros+= losParametros();
	
	// Verificar y abortar la solicitud existente si hay una
   // if (xhrBuscarSum) {
       // xhrBuscarSum.abort();
    //}

	
    // Realizar la nueva solicitud AJAX
  //  xhrBuscarSum = $.ajax({
//	aj_buscarSum = $.ajax({	
	jqXHR = $.ajax({	
        data: parametros,
        url: 'funciones/jueces.php',
        type: 'POST',
        beforeSend: function () {
            $("#losSumarios").html(espere);
        },
        success: function (response) {
            var resp = $.trim(response);
            var re = resp.split("@@");
            $("#losSumarios").html(re[1]);
        }
    });
	//var response = null;
	/*response = $.ajax({
		data:  parametros,
		url:  'funciones/jueces.php',
		type:  'POST',
		beforeSend: function () {
			$("#losSumarios").html(espere);                    
		},
		
		success: function (response){			
			var resp = $.trim(response);
			var re = resp.split("@@");
			$("#losSumarios").html(re[1]);		
			
		}
	});*/
}

//var xhrBuscar = null; // Variable para almacenar el objeto XMLHttpRequest
function buscar() {
	//abortar();
	var espere = '<i class="fa-solid fa-rotate-right fa-spin"></i>'; 	
	var parametros = "funcion=buscar";
	parametros+= losParametros();
	
	//var response = null;
	
	//var $request;
//	if ($request != null){ 
//    $request.abort();
//    $request = null;
//}
	// Verificar y abortar la solicitud existente si hay una
   /* if (xhrBuscar ) {
        xhrBuscar.abort();
    }	*/
	//xhrBuscar = $.ajax({
	//aj_buscar = $.ajax({	
	
	jqXHR = $.ajax({	
	//$request = $.ajax({
		data:  parametros,
		url:  'funciones/jueces.php',
		type:  'POST',
		beforeSend: function () {
			
			$("#can_materias").html(espere); 			
			$("#can_asociadas").html(espere);              
		},
		
		success: function (response){			
			var resp = $.trim(response);
			var re = resp.split("##");
			
			for ( var ij = 0; ij < re.length; ij++){
				
				var r = re[ij].split("@@");
				
				switch ( r[0] ) {
					case "menuVotos":
						$("#menuVotos").html(r[1]);
					break;
					
					case "lasMaterias": 
						$("#can_materias").text(r[1]);
						$("#lasMaterias").html(r[2]);
					break;
					
					case "lasAsociadas":
						$("#can_asociadas").text(r[1]);
						$("#lasAsociadas").html(r[2]);
					break;
					
				}
			}
			
			
			
			
		}
	});
	buscarSum();
}


/*

function buscar(accion) {
	
	var espere = '<i class="fa-solid fa-rotate-right fa-spin"></i>'; 
	
	if ( accion == "listaMaterias" ) { }
	if ( accion == "listaAsociadas" ) { }
	if ( accion == "buscaS" ) { }
	
	
	//$("#losSumarios").empty();	
	var parametros = "funcion=buscar";
	parametros+=  "&accion=" + encodeURIComponent(accion);	
	parametros+= losParametros();
		
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/jueces.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }      
			
			if ( accion == "listaMaterias" ) { $("#can_materias").html(espere); }			
			if ( accion == "listaAsociadas" ) { $("#can_asociadas").html(espere); }	
			if ( accion == "buscaS" ){ $("#losSumarios").html(espere); }
			
			//'<div style="width:50%; margin:0 auto;"><i class="fa-solid fa-rotate-right fa-spin"></i></div>');
			//$("#losVotos").empty('');                         
		},
		
		success: function (response){			
			var resp = $.trim(response);
			
				//var re = resp.split("@@");
				//
				
			if ( accion == "listaMaterias" ) {				 
				var re = resp.split("@@");
				if ( re[0] > 0 ) { $("#can_materias").html(re[0]); }
				else  {$("#can_materias").html(''); }
				$("#lasMaterias").html(re[1]);
			} // accion == "listaMaterias"
			
			if ( accion == "listaAsociadas" ){ 			 
				var re = resp.split("@@");
				if ( re[0] > 0 ) { $("#can_asociadas").html(re[0]); }
				else  {$("#can_asociadas").html(''); }
				$("#lasAsociadas").html(re[1]);
			
			} // accion == "listaAsociadas"
			
			if ( accion == "buscaS" ){ 
				$("#losSumarios").html(resp);
				
				buscar("listaAsociadas");
			} // accion == "buscaS" 
		}
	});
}


*/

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



