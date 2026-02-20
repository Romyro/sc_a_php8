// ***************************************************************************************************************
// TESAURO
// ***************************************************************************************************************

function busT(){	
	$('sTe').style.display = "block";
	var sale = '<div>';
	sale+= 'Cerrar&nbsp;&nbsp;<span class="rojo"><a href="#" onclick="cierraT()" />|X|</a></span>';
	sale+= '</div><hr>';
	sale+= '<div id="internoT"><span style="color:#FFF;">Buscando...</span></div>';
		
	$('sTe').innerHTML = sale;
	var tribunal = $('tribunal').value;
	if(tribunal == "cero"){tribunal = ""; }
	var tes = $('tes').value.trim();
	if(tes.length >=0){
		var parametros = "funcion=buscar";			
		parametros+= "&voz=" + tes;		
		parametros+= "&tribunal=" + tribunal;
		abortarAjax();
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/tesauro.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; 			
				$('sTe').innerHTML  = resp;
			}//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
			return;
		}//else{alert("No se pudo crear la instancia");}
	}
}


function eliT(t){
	//Verifica si no está agregado
	if($(t)){alert("Voz agregada");}
	else{
		$('tes').value = "";
		$('tes').focus();
		//Agrega//
		var dato = '<div id="'+t+'"  class="list">&nbsp;&nbsp;' + t;
		dato+= '&nbsp;&nbsp;<a href="#" onclick="noeliT(\''+ t +'\')" />|X|</a>';
		dato+= '</div>';	
				
		var elTe = $('elTe').innerHTML; //alert(elTe);
		if(elTe=="" || elTe==" " || elTe=="&nbsp;"){$('elTe').innerHTML = dato;}
		else{$('elTe').innerHTML = elTe + dato; }		
	}
}


function noeliT(t){ // t = id
	 // Obtenemos el elemento
	 var el = $(t);
	 // Obtenemos el padre de dicho elemento con la propiedad "parentNode"
	 var padre = el.parentNode; //alert(padre.id);
     // Eliminamos el hijo (el) del elemento padre
	 padre.removeChild(el);// remueve la voz	
	 
	 if(padre.hasChildNodes()==false){cierraT(); } 
	 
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
	borraHijos($('sTe'));
	$('sTe').style.display = "none";
	
}


function validar(e){ 
	var key = e.keyCode || e.which; //alert(key)
    var tecla = String.fromCharCode(key); //alert(tecla);
	var origen  = e.target.id; //alert(origen);
	
	var contenido = ""; 	
	
	if(e.target.id=="tes"){
		contenido = e.target.value.trim();
		if(contenido!="" && contenido.length > 1){busT(); }			
		else{
			borraHijos($('internoT'));
		}
	}	
}


