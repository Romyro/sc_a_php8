// JavaScript Document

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

function cierraT(){	
	var nodo = $('listaTe');
	borraHijosRecursiva(nodo);
	$('ventanaTe').style.display = "none";
	if(ieVer==6){$('materia').style.width = "100%"; $('norma').style.width = "100%";}
	return;	
}
