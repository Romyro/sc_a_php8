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
	listarJueces();
	losVotos();
	
//	juezCausa();
//	laCorte();
	lasMaterias();
	losAaaa();	
//	lasCausas(voz,tabla,fallo);	
}


function listarJueces(){
	$("#losJueces").empty();
	var i = 0;
	for ( i = 0; i < Corte.length; i++ ) {
		var enlace = ''; 
		if ( Corte[i] != "" ){
			enlace+= '<a href="javascript:void(0)" class="panel_enlace" onclick="filtraJuez(\'sc\',\'' + Corte[i] + '\')">';
			enlace+= Corte[i]+ '</a>';
		} else {
			enlace+= '<a class="panel_enlace inhabil">------------------------</a>';
		}
		$("#losJueces").append(enlace);
	} //  for i
	
}



function losVotos(){

	$("#losVotos").empty();
	var parametros = "funcion=losVotos";
	parametros+= "&Corte=" + encodeURIComponent(Corte.join(","));	
	parametros+= losFiltros();	
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/voces.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }      
			$("#can_votos").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');
			$("#losVotos").empty('');                         
		},
		
		success: function (response){			
			var resp = $.trim(response);
			if ( resp != "" ) {
				var re = resp.split("@@");
				$("#can_votos").html(re[0]);
				$("#losVotos").html(re[1]);
			}			
		}
	});
	
}


function limpiarTodo(){
	
	$("#da_voz").val("");	 
	$("#listarVoces").empty();
	
	$("#can_jueces").val("");	 
	$("#losJueces").empty();
	
	$("#can_materias").val("");	 
	$("#lasMaterias").empty();
	
	$("#can_asociadas").val("");	 
	$("#lasAsociadas").empty();
	
	$("#can_aaaa").val("");	 
	$("#losAaaa").empty();
	
	$("#can_causas").val("");	 
	$("#lasCausas").empty();

//	$("#can_votos").val("");	 
//	$("#losVotos").empty();
//	
//	
//	$("#can_preopinantes").val("");	 
//	$("#losPreopinantes").empty();
//	
//	$("#can_adhiere").val("");	 
//	$("#lasAdhesiones").empty();
//	
//	$("#can_disidentes").val("");	 
//	$("#losDisidentes").empty();
//	
//	$("#can_ampliatorio").val("");	 
//	$("#losAmpliatorios").empty();
	
	//$("#").val("");	 
	//$("#").empty();
	
	return;
}


function buscar(voz,tabla){	//alert(voz)
	//losJueces();
	losVotos();
	losSumarios();
	lasMaterias();
	lasAsociadas();
	losAaaa();	
	lasCausas(voz,tabla,fallo);	
	
	//laCorte();
	//juezCausa();	
//	//losVotos();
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


function losJueces(){
	
	$("#losJueces").empty();
	var parametros = "funcion=losJueces";	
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
			$("#can_jueces").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');                   
		},		
		success: function (response){			
			var resp = $.trim(response);
			if ( resp != "" ) {
				var re = resp.split("@@");
				if ( re[0] > 0 ) { $("#can_jueces").html(re[0]); }
				else  {$("#can_jueces").html(''); }
				$("#losJueces").html(re[1]);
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
	/*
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
	*/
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






function losPreopinantes(voz,tabla){
/*	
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
	*/
}


function losDisidentes(voz,tabla){
/*	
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
	*/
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

/*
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

*/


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



function leerJueces(){
	var jueces_all = "";
	var f = document.getElementById('filtroJuez');
	var J = f.getElementsByClassName('juez');
	var long = J.length;
	var i = 0;
	for ( i = 0; i < long; i++) {
		var ju = J[i].id;
		if ( jueces_all == "" ) { jueces_all = ju; }
		else { jueces_all+= "-" + ju; }
	}	
	return jueces_all;	
}
