$(document).ready(function(){
	
	document.title = voz; 
	
	$("#laVoz").html(voz);
	
	if ( voz != "" && tabla != "") { 
		
		buscarVoz(voz,tabla);
		lasMaterias(voz,tabla);
		losPreopinantes(voz,tabla);		
		lasAsociadas(voz,tabla);
		losAaaa(voz,tabla);
		//losSucesores(fallo,tabla);
		//lasVoces(fallo,tabla);
		//losSumarios(fallo,tabla);
				
	} // ( voz != "" && tabla != "")
	
	
});


function buscarVoz(voz,tabla){	
	$("#cantV").empty()
	$("#losSumarios").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');
	
	var materia = "";	
	if ( document.getElementById("materia") && document.getElementById("materia").innerHTML != "" ) { 
		materia = document.getElementById("materia").innerHTML;
	} 
	
	var juez = "";	
	if ( document.getElementById("juez") && document.getElementById("juez").innerHTML != "" ) { 
		juez = document.getElementById("juez").innerHTML;
	} 
	
	var asociadas = "";	
	if ( document.getElementById("filtroAsociada").hasChildNodes() == true ) { 
		asociadas = leerAsociadas();
	} 
	 
	var parametros = "funcion=buscarVoz";
	parametros+= "&voz=" + encodeURIComponent(voz);	
	//parametros+= "&fallo=" + encodeURIComponent(fallo);			
	parametros+= "&tabla=" + encodeURIComponent(tabla);		
	parametros+= "&materia=" + encodeURIComponent(materia);	
	parametros+= "&juez=" + encodeURIComponent(juez);	
	parametros+= "&asociadas=" + encodeURIComponent(asociadas);	
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/voz.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }                   
		},
		
		success: function (response){			
			var resp = $.trim(response);
			if ( resp != "" ) {
				var re = resp.split("@@");
				$("#cantV").html(re[0]);
				$("#losSumarios").html(re[1]);
			}
			
		}
	});
}

function lasMaterias(voz,tabla){
	$("#lasMaterias").empty();
	$("#lasMaterias").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');
	
	var materia = "";	
	if ( document.getElementById("materia") && document.getElementById("materia").innerHTML != "" ) { 
		materia = document.getElementById("materia").innerHTML;
	} 
	
	var juez = "";	
	if ( document.getElementById("juez") && document.getElementById("juez").innerHTML != "" ) { 
		juez = document.getElementById("juez").innerHTML;
	}
	
	var asociadas = "";	
	if ( document.getElementById("filtroAsociada").hasChildNodes() == true ) { 
		asociadas = leerAsociadas();
	}  
	
	var parametros = "funcion=lasMaterias";
	parametros+= "&voz=" + encodeURIComponent(voz);		
	parametros+= "&tabla=" + encodeURIComponent(tabla);	
	parametros+= "&materia=" + encodeURIComponent(materia);	
	parametros+= "&juez=" + encodeURIComponent(juez);	
	parametros+= "&asociadas=" + encodeURIComponent(asociadas);	
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/voz.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }                   
		},
		
		success: function (response){			
			var resp = response;
			$("#lasMaterias").html(resp);
		}
	});
}


function filtraMateria(tabla,materia){
	
	var voz = $("#laVoz").text();
	$("#filtroMateria").empty();
	
	
	var materia = '<span>Materia: </span><span id="materia">' + materia + '</span> ';
	$("#filtroMateria").append(materia);
	var bo_materia = '<button id="f_materia" onclick="noFiltro(this)" class="btn"><i class="fa fa-close"></i></button>';
	$("#filtroMateria").append(bo_materia);
	lasMaterias(voz,tabla);
	losPreopinantes(voz,tabla);
	lasAsociadas(voz,tabla);
	buscarVoz(voz,tabla);
}


function losPreopinantes(voz,tabla){
	
	$("#losPreopinantes").empty();
	$("#losPreopinantes").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');	
	
	var materia = "";	
	if ( document.getElementById("materia") && document.getElementById("materia").innerHTML != "" ) { 
		materia = document.getElementById("materia").innerHTML;
	} 
	
	var juez = "";	
	if ( document.getElementById("juez") && document.getElementById("juez").innerHTML != "" ) { 
		juez = document.getElementById("juez").innerHTML;
	} 
	
	var asociadas = "";	
	if ( document.getElementById("filtroAsociada").hasChildNodes() == true ) { 
		asociadas = leerAsociadas();
	}  
	
	var parametros = "funcion=losPreopinantes";
	parametros+= "&voz=" + encodeURIComponent(voz);		
	parametros+= "&tabla=" + encodeURIComponent(tabla);	
	parametros+= "&materia=" + encodeURIComponent(materia);	
	parametros+= "&juez=" + encodeURIComponent(juez);	
	parametros+= "&asociadas=" + encodeURIComponent(asociadas);	
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/voz.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }                   
		},
		
		success: function (response){			
			var resp = response;
			$("#losPreopinantes").html(resp);
			//$("#losPreopinantes").classList.toggle("active")
		}
	});
}



function filtraJuez(tabla,juez){
	
	var voz = $("#laVoz").text();
	$("#filtroJuez").empty();
	
	var juez = '<span>Juez: </span><span id="juez">' + juez + '</span> ';
	$("#filtroJuez").append(juez);
	var bo_juez = '<button id="f_juez" class="btn" onclick="noFiltro(this)"><i class="fa fa-close"></i></button>';
	$("#filtroJuez").append(bo_juez);
	
	lasMaterias(voz,tabla);
	losPreopinantes(voz,tabla);
	lasAsociadas(voz,tabla);
	buscarVoz(voz,tabla);
}


function noFiltro(o){
	var voz = $("#laVoz").text();
	//alert(o.id);
	switch(o.id){
		case "f_juez": $("#filtroJuez").empty(); break;
		case "f_materia": $("#filtroMateria").empty(); break;
	}
	lasMaterias(voz,tabla);
	losPreopinantes(voz,tabla);
	lasAsociadas(voz,tabla);
	buscarVoz(voz,tabla);
}



function lasAsociadas(voz,tabla){
	
	var materia = "";	
	if ( document.getElementById("materia") && document.getElementById("materia").innerHTML != "" ) { 
		materia = document.getElementById("materia").innerHTML;
	} 
	
	var juez = "";	
	if ( document.getElementById("juez") && document.getElementById("juez").innerHTML != "" ) { 
		juez = document.getElementById("juez").innerHTML;
	} 
	
	var asociadas = "";	
	if ( document.getElementById("filtroAsociada").hasChildNodes() == true ) { 
		asociadas = leerAsociadas();
	}  
	
	var parametros = "funcion=lasAsociadas";
	parametros+= "&voz=" + encodeURIComponent(voz);		
	parametros+= "&tabla=" + encodeURIComponent(tabla);	
	parametros+= "&materia=" + encodeURIComponent(materia);	
	parametros+= "&juez=" + encodeURIComponent(juez);	
	parametros+= "&asociadas=" + encodeURIComponent(asociadas);	
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/voz.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }                   
		},
		
		success: function (response){			
			var resp = response;
			$("#lasAsociadas").html(resp);
		}
	});
}


function filtraAsociada(tabla,asociada){
	
	var voz = $("#laVoz").text();
	if ( !document.getElementById(asociada) ){
		var aux = '<div id="div_' + asociada + '">';
			aux+= '<span class="asociada" id="'+asociada+'">' + asociada + '</span> '
			aux+= '<button class="btn_asociada" onclick="noAsociada(\''+asociada+'\')"><i class="fa fa-close"></i></button>';
		aux+= '</div>'; 
		$("#filtroAsociada").append(aux);
		
		lasMaterias(voz,tabla);
		losPreopinantes(voz,tabla);
		lasAsociadas(voz,tabla);
		buscarVoz(voz,tabla);
	}
}


function noAsociada(asociada){
	var aid = "div_" + asociada;	
	document.getElementById(aid).remove();
	lasMaterias(voz,tabla);
	losPreopinantes(voz,tabla);
	lasAsociadas(voz,tabla);
	buscarVoz(voz,tabla);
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

function losAaaa(voz,tabla){
	/*
	var materia = "";	
	if ( document.getElementById("materia") && document.getElementById("materia").innerHTML != "" ) { 
		materia = document.getElementById("materia").innerHTML;
	} 
	
	var juez = "";	
	if ( document.getElementById("juez") && document.getElementById("juez").innerHTML != "" ) { 
		juez = document.getElementById("juez").innerHTML;
	} 
	
	var asociadas = "";	
	if ( document.getElementById("filtroAsociada").hasChildNodes() == true ) { 
		asociadas = leerAsociadas();
	}  
	*/
	var parametros = "funcion=losAaaa";
	parametros+= "&voz=" + encodeURIComponent(voz);		
	parametros+= "&tabla=" + encodeURIComponent(tabla);	
	//parametros+= "&materia=" + encodeURIComponent(materia);	
//	parametros+= "&juez=" + encodeURIComponent(juez);	
//	parametros+= "&asociadas=" + encodeURIComponent(asociadas);	
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/voz.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }                   
		},
		
		success: function (response){			
			var resp = response;
			$("#losAaaa").html(resp);
		}
	});

}


/*
function losSumarios(fallo,tabla) {

	var parametros = "funcion=losSumarios";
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
			$("#losSumarios").html(resp);			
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
				 $("#nesting-precedentes").html(resp);
				$("#nesting-precedentes").parent().css("display","block");
			}
			else { $("#nesting-precedentes").parent().css("display","none"); }
			
		}
	});
}


function losSucesores(fallo,tabla){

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
				$("#nesting-sucesores").html(resp); 
				$("#nesting-sucesores").parent().css("display","block");
			}
			else { $("#nesting-sucesores").parent().css("display","none"); }
		}
	});
}


function lasVoces(fallo,tabla){
	var parametros = "funcion=lasVoces";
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
			var resp = response;
			$("#nesting-voces").html(resp);
		}
	});
}


function esFallo(fallo,tabla){
	var parametros = "funcion=esFallo";
	parametros+= "&fallo=" + encodeURIComponent(fallo);	
	parametros+= "&tabla=" + encodeURIComponent(tabla);	
//	parametros+= "&accion=" + encodeURIComponent(accion);
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/docu.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }                   
		},
		
		success: function (response){			
			var resp = response;
			var re = resp.split("@@");
			// re[0] = $caratula | re[1] = $tri 
			// re[2] = $magistrados | re[3] = $fecha
			// re[4] = $expediente | re[5] = $ubi		
			
			// Título de la página
			var C = re[0].split(" ");			
			document.title =  $.trim(C[0]) + " " + re[4];  
			//
			document.getElementById("laCausaCelular").innerHTML+= '<br>' + re[0] + '<br>';
			document.getElementById("laCausaCelular").innerHTML+= 'Tribunal: ' + re[1] + '<br>';
			document.getElementById("laCausaCelular").innerHTML+= 'Jueces: ' + re[2] + '<br>';
			document.getElementById("laCausaCelular").innerHTML+= 'Causa: ' + re[4] + ' | ';
			document.getElementById("laCausaCelular").innerHTML+= 'Fecha: ' + re[3];
			
			if ( re[5] != "" ) {document.getElementById("laCausaCelular").innerHTML+= ' | Ubicación: ' + re[5]; }
			
			$("#cel_caratula").html(re[0]);
			$("#cel_tri").html(re[1]);
			$("#cel_juez").html(re[2]);
			$("#cel_fec").html(re[3]);
			$("#cel_expte").html(re[4]);
			$("#cel_ubi").html(re[5]);	
			
		} // success: function (response)			   
	}); // response = $.ajax
}
*/

//////////////////////////////////////////////////////////////////////
/*
*/
