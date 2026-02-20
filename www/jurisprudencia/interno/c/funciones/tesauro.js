
function busT(elEvento){
	var evento = window.event || elEvento;
	var tecla = evento.charCode || evento.keyCode; //alert("la tecla pulsada es: " + tecla);	
	var tes = $('tes').value; //alert(tes);
	var long = tes.length;
	if(long>1){
		$('sTe').style.display = "block";
	  	$('sTe').innerHTML = "...Buscando...";
	  	var parametros = "funcion=busT";
		parametros+= "&voz=" + tes;			
		ajax = crearInstancia();   
		if(ajax){
		  ajax.abort();
		  var url = "funciones/tesauro.php";
		  ajax.open("POST",url,true); 
		  ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; //alert(resp);		
				$('sTe').innerHTML = resp;	
				//var re = resp.replace(/\r/g, "");
				//var r = re.split("@@");			
					
			}//(ajax.readyState==4 && ajax.status==200)
		  }//function()
		  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		  ajax.send(parametros);   
		  return;
		}else{alert("No se pudo crear la instancia");}  		
	}//(long>1)
}

function eliT(t){//alert(t);//return; 
	//Verifica si no está agregado
	if($(t)){alert("Voz agregada");}
	else{
		//Agrega//
		var dato = '<div id="'+t+'" class="col1">&nbsp;&nbsp;' + t;
		dato+= '&nbsp;&nbsp;<span class="rojo"><a href="#" onclick="noeliT(\''+ t +'\')" />|X|</a></span>';
		dato+= '</div>';
		
		var elTe = $('elTe').innerHTML; //alert(elTe);
		if(elTe=="" || elTe==" " || elTe=="&nbsp;"){$('elTe').innerHTML = dato;
		}else{	
			$('elTe').innerHTML = elTe + dato;			
		}
	}
}

function noeliT(t){// st=sumario y tabla 
	 // Obtenemos el elemento
	 var el = document.getElementById(t);
	 // Obtenemos el padre de dicho elemento
	 // con la propiedad "parentNode"
	 var padre = el.parentNode;
     // Eliminamos el hijo (el) del elemento padre
	 padre.removeChild(el);// remueve la voz	
	 var contenido = $('elTe').innerHTML;
	 if(contenido==""){cierraT(); }
}

function cierraT(){	
	//$('capaFondo').style.visibility = "hidden";
	$('sTe').innerHTML = "";
	//$('sTe').style.visibility = "hidden";
	$('sTe').style.display="none";
	//document.getElementById('tabla').style.visibility = "visible";
	var ver = "visible";
	var div = "tabla";
	//cbiaVeSelects(div,ver)
	var contenido = $('elTe').innerHTML;
	if(contenido==""){$('elTe').innerHTML = "&nbsp;"; }
	$('tes').value = "";
	$('tes').focus();
	return;	
}

function posi(){
	var ancho = $('derecha').offsetLeft;
	ancho = ancho + 30;
	var alto = $('derecha').offsetTop;
	$('sTe').style.width = ancho +  "px";
	$('sTe').style.top = alto + "px";
}

function separarTes(tes){
	var t = tes.split("-");
	var long = t.length;
	var voz = "";
	for(i=0;i<long;i++){
		var vv = t[i]; vv = vv.trim();
		var v = '<div id="' + vv + '">'; 
		v+= '&nbsp;&nbsp;' + vv + '&nbsp;&nbsp;';
		v+= '<span class="rojo"><a onclick="noeliT(\'' + vv + '\')" href="#">|X|</a></span>';
		v+= '</div>';
		voz+= v;
	}
	return voz;
}

function elegidosT(){
	var t = "";
	// Obtener el elemento con id "elTe"
	var el = document.getElementById('elTe');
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

/*


function posi(){
	//var topEsTesauro = document.getElementById('esTesauro').offsetTop
	/*var topElTe = document.getElementById('elTe').offsetTop;
	var top1 = topElTe + 5;
	document.getElementById('sTe').style.top = top1 + "px";
	var top2 = document.getElementById('celT').offsetTop; //alert("Top2="+top2);
	document.getElementById('capaFondo').style.top = (top2 + 20) + "px";
	var heightContenedor = document.getElementById('contenedor').offsetHeight; 
	document.getElementById('capaFondo').style.height = heightContenedor + "px";
	var estado = document.getElementById('sTe').style.display;
	if(estado=="block"){
		document.getElementById('capaFondo').style.visibility = "visible";
		var ver = "hidden";
	}
	if(estado=="none"){
		document.getElementById('capaFondo').style.visibility = "hidden";
		var ver = "visible";
	}	
	document.getElementById('sTe').style.marginRight = "0";
	document.getElementById('sTe').style.visibility = "visible";
	 */
/*	return;
}








function cbiaVeSelects(div,ver){
	/*var nodo = document.getElementById(div);
	var selects = nodo.getElementsByTagName('select'); 
	var long= selects.length; 
	for (var i=0; i<long; i++) {
			  selects[i].style.visibility = ver; 
	}*/
/*	return;	
}

*/