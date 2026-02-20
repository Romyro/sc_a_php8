$(document).ready(function(){
	
	

	
	$( "#acord_precedentes" ).css("display","none");
	$( "#acord_sucesores" ).css("display","none");
	$( "#draggable" ).draggable();
	
	
	if ( voz != "" && tabla != "" ){ 
		$("#laVoz").html(voz);
		buscar(voz,tabla); 		
	} else { 
		voz = "%";
		inicio(); 
	}
	
		
	$("#borraTes").on({		
		click: function(){
			$("#da_voz").val("");
			$("#listarVoces").empty();
		}		
	});	
	
	
	
	
	
	
	
});



function inicio(){	//alert(voz);
	limpiarTodo();
	limpiarFiltros(); // filtros.js
//	juezCausa();
//	laCorte();
//	lasMaterias();
//	losAaaa();	
//	lasCausas(voz,tabla,fallo);	
}


function limpiarTodo(){
	
	$("#da_voz").val("");	 
	$("#listarVoces").empty();
	
	$("#can_materias").val("");	 
	$("#lasMaterias").empty();
	
	$("#can_votos").val("");	 
	$("#losVotos").empty();
	
	$("#can_asociadas").val("");	 
	$("#lasAsociadas").empty();
	
	$("#can_preopinantes").val("");	 
	$("#losPreopinantes").empty();
	
	$("#can_adhiere").val("");	 
	$("#lasAdhesiones").empty();
	
	$("#can_disidentes").val("");	 
	$("#losDisidentes").empty();
	
	$("#can_ampliatorio").val("");	 
	$("#losAmpliatorios").empty();
	
	$("#can_aaaa").val("");	 
	$("#losAaaa").empty();
	
	$("#can_causas").val("");	 
	$("#lasCausas").empty();
	
	//$("#").val("");	 
	//$("#").empty();
	
	return;
}


function buscar(voz,tabla){	//alert(voz)

	//laCorte();

	//juezCausa();
	
	losSumarios();
	lasMaterias();
//	//losVotos();
	lasAsociadas();
	losAaaa();	
	lasCausas(voz,tabla,fallo);	
}


function losSumarios(){	
	$("#losSumarios").empty();
	$("#cantS").empty();
	
	var parametros = "funcion=losSumarios";	
	parametros+= losFiltros();
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/voces.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }      
			$("#cantS").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');
			$("#losSumarios").empty('');                         
		},
		
		success: function (response){			
			var resp = $.trim(response);
			if ( resp != "" ) {
				var re = resp.split("@@");
				$("#cantS").html(re[0]);
				$("#losSumarios").html(re[1]);
			}			
		}
	});
}


function lasMaterias(){
	
	$("#lasMaterias").empty();
	var parametros = "funcion=lasMaterias";
	//parametros+= "&voz=" + encodeURIComponent(voz);		
	//parametros+= "&tabla=" + encodeURIComponent(tabla);		
	parametros+= losFiltros();
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/voces.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }     
			$("#can_materias").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');                   
		},		
		success: function (response){			
			var resp = $.trim(response);
			if ( resp != "" ) {
				var re = resp.split("@@");
				if ( re[0] > 0 ) { $("#can_materias").html(re[0]); }
				else  {$("#can_materias").html(''); }
				$("#lasMaterias").html(re[1]);
			}
		}
	});
}


function laCorte(){
	
	$("#laCorte").empty();
	var parametros = "funcion=laCorte";	
	parametros+= "&Corte=" + encodeURIComponent(Corte.join(","));	
	parametros+= losFiltros();	
	//alert(parametros); return;
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/voces.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }     
			$("#can_corte").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');                   
		},		
		success: function (response){			
			var resp = $.trim(response);
			if ( resp != "" ) {
				var re = resp.split("@@");
				if ( re[0] > 0 ) { $("#can_corte").html(re[0]); }
				else  {$("#can_corte").html(''); }
				$("#laCorte").html(re[1]);
			}
		}
	});

}


function juezCausa(){
/*	
	$("#juezCausa").empty();
	var parametros = "funcion=juezCausa";	
	parametros+= "&Corte=" + encodeURIComponent(Corte.join(","));	
	parametros+= losFiltros();	
	//alert(parametros); return;
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/voces.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }     
			$("#can_juez_causa").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');                   
		},		
		success: function (response){			
			var resp = $.trim(response);
			if ( resp != "" ) {
				var re = resp.split("@@");
				if ( re[0] > 0 ) { $("#can_juez_causa").html(re[0]); }
				else  {$("#can_juez_causa").html(''); }
				$("#juezCausa").html(re[1]);
			}
		}
	});
*/
}



function losVotos(){
	
	$("#losVotos").empty();
	var parametros = "funcion=losVotos";
	
	parametros+= losFiltros();
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/voces.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }     
			//$("#can_materias").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');                   
		},		
		success: function (response){			
			var resp = $.trim(response);
			//$("#losVotos").html(resp);
			if ( resp != "" ) {
				var re = resp.split("@@");
				$("#can_votos").html(re[0])
				$("#losPreopinantes").html(re[1]);
				$("#lasAdhesiones").html(re[2]);
				$("#losDisidentes").html(re[3]);
				$("#losAmpliatorios").html(re[4]);
			}
		}
	});
}



function losPreopinantes(voz,tabla){
	
	$("#losPreopinantes").empty();
	var parametros = "funcion=losPreopinantes";
	parametros+= "&voz=" + encodeURIComponent(voz);		
	parametros+= "&tabla=" + encodeURIComponent(tabla);			
	parametros+= losFiltros();
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/voces.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }			  
			$("#can_preopinantes").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');                       
		},
		
		success: function (response){			
					
			var resp = $.trim(response);
			if ( resp != "" ) {
				var re = resp.split("@@");
				$("#can_preopinantes").html(re[0])
				$("#losPreopinantes").html(re[1]);
			}
			//$("#losPreopinantes").html(resp);
		}
	});
}


function losDisidentes(voz,tabla){
	
	$("#losDisidentes").empty();
	var parametros = "funcion=losDisidentes";
	parametros+= "&voz=" + encodeURIComponent(voz);		
	parametros+= "&tabla=" + encodeURIComponent(tabla);			
	parametros+= losFiltros();
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/voces.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }			  
			$("#can_disidentes").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');                       
		},
		
		success: function (response){			
					
			var resp = $.trim(response);
			if ( resp != "" ) {
				var re = resp.split("@@");
				$("#can_disidentes").html(re[0])
				$("#losDisidentes").html(re[1]);
			};
		}
	});
}


function lasAsociadas(){
	
	var parametros = "funcion=lasAsociadas";	
	parametros+= losFiltros();
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/voces.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }   	  
			$("#can_asociadas").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');                       
		},
		//
		success: function (response){			
			var resp = $.trim(response);
			if ( resp != "" ) {
				var re = resp.split("@@");
				$("#can_asociadas").html(re[0])
				$("#lasAsociadas").html(re[1]);
			}
		}
	});
}



function losAaaa(){
	
	var parametros = "funcion=losAaaa";
	parametros+= losFiltros();
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/voces.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }    	  
			$("#can_aaaa").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');                     
		},
		
		success: function (response){		
			var resp = $.trim(response);
			if ( resp != "" ) {
				var re = resp.split("@@");
				if ( re[0] > 0 ) { $("#can_aaaa").html(re[0]); } 
				else { $("#can_aaaa").html(''); }
				$("#losAaaa").html(re[1]);
			}
		}
	});

}


function lasCausas(voz,tabla,fallo){
	
	var parametros = "funcion=lasCausas";
	parametros+= "&voz=" + encodeURIComponent(voz);		
	parametros+= "&tabla=" + encodeURIComponent(tabla);	
	parametros+= "&fallo=" + encodeURIComponent(fallo);			
	parametros+= losFiltros();
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/voces.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }    	  
			$("#can_causas").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');                     
		},
		
		success: function (response){			
			var resp = $.trim(response);
			if ( resp != "" ) {
				var re = resp.split("@@");
				if ( re[0] > 0 ) { $("#can_causas").html(re[0]); }
				else { $("#can_causas").html(''); }
				$("#lasCausas").html(re[1]);
			}
		}
	});

}


function buscaCausa(fallo,tabla){
	$("#laVoz").empty();
	$("#cantV").empty();
	
	$("#cantS").empty();
	
	$("#esCausa").empty();
	$("#listarVoces").empty();
	$("#filtroJuez").empty();
	$("#filtroDisidente").empty();
	$("#filtroMateria").empty();
	$("#filtroAsociada").empty();
	$("#filtroAaaa").empty()
	
	$("#side_voces").css("display","none");
	
	var parametros = "funcion=buscaCausa";
	parametros+= "&voz=" + encodeURIComponent(voz);		
	parametros+= "&tabla=" + encodeURIComponent(tabla);	
	parametros+= "&fallo=" + encodeURIComponent(fallo);			
	
	
	//parametros+= losFiltros();
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/voces.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }    	  
			$("#esCausa").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');                     
		},
		
		success: function (response){			
			var resp = $.trim(response);
			//$("#esCausa").html(resp);
			if ( resp != "" ) {
				var re = resp.split("@@");
				$("#esCausa").html(re[0]);
				$("#losSumarios").html(re[1]);
				if ( re[1] != "" ) {
					losPrecedentes(fallo,tabla);
					losSucesores(fallo,tabla);
				}
			}
		}
	});

}




function losPrecedentes(fallo,tabla) {

	var parametros = "funcion=losPrecedentes";
	parametros+= "&tabla=" + encodeURIComponent(tabla);	
	parametros+= "&fallo=" + encodeURIComponent(fallo);	
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/docu.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }                   
		},
		
		success: function (response){			
			var resp = $.trim(response);
			
			if ( resp != "" ) {
				$("#acord_precedentes").css("display","block");
				$("#losPrecedentes").html(resp);				
			}
			else { $("#acord_precedentes").css("display","none"); }
			
		}
	});
}


function losSucesores(fallo,tabla) {

	var parametros = "funcion=losSucesores";
	parametros+= "&tabla=" + encodeURIComponent(tabla);	
	parametros+= "&fallo=" + encodeURIComponent(fallo);	
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/docu.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }                   
		},
		
		success: function (response){			
			var resp = $.trim(response);
			
			if ( resp != "" ) {
				$("#acord_sucesores").css("display","block");
				$("#losSucesores").html(resp);				
			}
			else { $("#acord_sucesores").css("display","none"); }
			
		}
	});
}

/*



*/



function leerAsociadas(){
	var asociadas_all = "";
	var f = document.getElementById('filtroAsociada');
	var A = f.getElementsByClassName('asociada');
	var long = A.length;
	var i = 0;
	for ( i = 0; i < long; i++) {
		var a = A[i].id;
		if ( asociadas_all == "" ) { asociadas_all = a; }
		else { asociadas_all+= " - " + a; }
	}
	
	return asociadas_all;
	
}



//////////////////////////////////////////////////////////////////////
// Draggable DIV Element
function dragElement(elmnt) {
	var pos1 = 0, pos2 = 0, pos3 = 0, pos4 = 0;
	if (document.getElementById(elmnt.id + "header")) {
    	/* if present, the header is where you move the DIV from:*/
    	document.getElementById(elmnt.id + "header").onmousedown = dragMouseDown;
  	} else {
    	/* otherwise, move the DIV from anywhere inside the DIV:*/
    	elmnt.onmousedown = dragMouseDown;
  	}

  	function dragMouseDown(e) {
    	e = e || window.event;
    	e.preventDefault();
    	// get the mouse cursor position at startup:
    	pos3 = e.clientX;
    	pos4 = e.clientY;
    	document.onmouseup = closeDragElement;
    	// call a function whenever the cursor moves:
    	document.onmousemove = elementDrag;
  	}
	
	function elementDrag(e) {
    	e = e || window.event;
    	e.preventDefault();
    	// calculate the new cursor position:
    	pos1 = pos3 - e.clientX;
    	pos2 = pos4 - e.clientY;
    	pos3 = e.clientX;
    	pos4 = e.clientY;
    	// set the element's new position:
    	elmnt.style.top = (elmnt.offsetTop - pos2) + "px";
    	elmnt.style.left = (elmnt.offsetLeft - pos1) + "px";
  	}

  	function closeDragElement() {
    	/* stop moving when mouse button is released:*/
    	document.onmouseup = null;
    	document.onmousemove = null;
  	}
}
//////////////////////////////////////////////////////////////////////

