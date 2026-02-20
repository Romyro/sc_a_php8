// Tesauro
function listarVoces(v){ //alert(voz); //return;
	
	$("#modalBody").empty()
	$("#esModal").css("display","block");
	
	voz = v;
	var parametros = "funcion=listarVoces";
	parametros+= "&voz=" + encodeURIComponent(voz);	
	
	if ( aj_listarVoces && aj_listarVoces.readyState !== 4 ) { aj_listarVoces.abort(); }	
	
	aj_listarVoces = $.ajax({
		data:  parametros,
		url:  'funciones/tesauro.php',
		type:  'POST',
		beforeSend: function () {			
			$("#modalTop").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');              
		},
		
		success: function (response){			
			var resp = $.trim(response);
			var re = resp.split("@@"); // $can."@@"$listadoT
			if ( re[0] > 0 ){
				$("#modalTop").html("Coincidencias: " + re[0]);				
			}
			$("#modalBody").html(re[1]);
		}
	});
}


function selTesauro(voz_tesauro) {
		
	$("#esModal").css("display","none");
	
	var id_div = "div_" + voz_tesauro;
	var elemento = document.getElementById(id_div);
	
	if(!elemento){ 
		sumaVoz(id_div, voz_tesauro); // inicio_filtros.js
	}	
}




/*
$(document).ready(function(){	
	
	$("#tes").on({
		keyup: function(e){
			//var key = e.charCode || e.keyCode || 0;
			//if(key == 13){ }	
			var cont = 	$.trim($("#tes").val());
			if (cont != "") {
				$("#ventanaTe").css("display","block");
				var parametros = "funcion=busT";
				parametros+= "&voz=" + encodeURIComponent(cont);	
				var response = null;
				response = $.ajax({
					data:  parametros,
					url:  'funciones/tesauro.php',
					type:  'POST',
					beforeSend: function () {
						//$("#esRespuesta").html("Buscando, espere por favor...");
						if (response !== null) {response.abort(); }                   
					},
					success: function (response){			
						var resp = response; 
						$("#listaTe").html(resp);
					},
               
    			});				
			} else { 
				$("#ventanaTe").css("display","none");			
			} // if			
		} // keyup			
	});
	
});
*/

/*

function eliT(t){
	//Verifica si no está agregado
	var objeto = document.getElementById(t);
	if (document.getElementById(t)) {alert("Voz agregada"); }
	else {
		var linea = '';		
		linea = '<div id="' + t + '" class="row">';
			linea+= '<div class="c80">' + t + '</div>';
			linea+= '<div class="c20">';
				linea+= '<a href="#" class="noT" onclick="noeliT(\'' + t + '\')" title="Eliminar" >|X|</a>';
			linea+= '</div>';
		linea+= '</div>';		
		$("#elTe").append(linea);
	}
}
*/

/*
function noeliT(t){// st=sumario y tabla
	var o = document.getElementById(t);
	$(o).remove();
}
*/

/*
function elegidosT(){
	var t = "";
	var elegidos = [];
	elegidos = $('#elTe').find('div.row');
	
	if (elegidos.length > 0){
		var i = 0;
		for (i=0; i < elegidos.length; i++){
			if ( t == ""){ t = elegidos[i].id; }
			else { t+= "-" + elegidos[i].id; }
		}
	}
	$("#listaTe").empty();
	$("#ventanaTe").css("display","none");		
	return t;
	

}
*/
/*

function closeTesauro(){
	$("#listaTe").empty();
	$("#ventanaTe").css("display","none");
}
*/
/*
function veVtanaTe(elEvento){
	var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; 
	var seVe = $('ventanaTe').style.display;
	var cont = $('tes').value;
	var longi = cont.length;
    if(tecla!=8 && seVe!="block" ){
		$('ventanaTe').style.top = 240 + "px";
		$('ventanaTe').style.display = "block";
		if(ieVer==6){$('materia').style.width = "50%"; $('norma').style.width = "90%";}
	}//(tecla!=8)
	
	if(cont!=""){
		if(longi>0){busT();	}		
	}
}
*/

/*
function busT() {
  var tes = $F('tes');
  var url = 'funciones/tesauro.php';	
  var peticion = new Ajax.Request(url, {
    method: 'post',
    postBody: 'voz='+tes+'&tabla=sc&funcion=busT',
    onSuccess: function(respuesta) {$('listaTe').innerHTML = respuesta.responseText;}, 
    onFailure: function(){alert('Se ha producido un error'); }
  });
}
*/

/*
function eliT(t){
	//Verifica si no está agregado
	if($(t)){alert("Voz agregada");}
	else{
		//Agrega//
		var dato = '<div id="'+t+'">&nbsp;&nbsp;' + t;
		dato+= '&nbsp;&nbsp;<span class="rojo"><a href="#" onclick="noeliT(\''+ t +'\')" />|X|</a></span>';
		dato+= '</div>';		
		var elTe = $('elTe').innerHTML; //alert(elTe);
		if(elTe=="" || elTe==" " || elTe=="&nbsp;"){$('elTe').innerHTML = dato;
		}else{	
			$('elTe').innerHTML = dato + elTe;
		}
	}
}
*/

/*
function noeliT(t){// st=sumario y tabla
	 // Obtenemos el elemento
	 var el = $(t);
	 // Obtenemos el padre de dicho elemento con la propiedad "parentNode"
	 var padre = el.parentNode;
     // Eliminamos el hijo (el) del elemento padre
	 padre.removeChild(el);// remueve la voz
	// posi();
	 var contenido = $('elTe').innerHTML;
}
*/

/*

function elegidosT(){
	var t = "";
	// Obtener el elemento con id "elTe"
	var el = $('elTe');
	if(el.innerHTML !=""){
		// Obtener todos los elementos con tag div que hayan
		var divs= el.getElementsByTagName('div');		
		// Recorrer el array de elementos para tomar el valor de cada uno
		for (var i=0; i<divs.length; i++) {
			 var contenido = divs[i].innerHTML;
			 var v_ts = contenido.split("&nbsp;&nbsp;");
			 var ts = v_ts[1];
			 if(t==""){t = ts;				 
			 }else{t+= "-" + ts; }
		}//alert(t);
	}//(el.innerHTML !="")
	return t;
}
*/
/*
function cierraT(){	
	var nodo = $('listaTe');
	borraHijosRecursiva(nodo);
	$('ventanaTe').style.display = "none";
	if(ieVer==6){$('materia').style.width = "100%"; $('norma').style.width = "100%";}
	return;	
}
*/