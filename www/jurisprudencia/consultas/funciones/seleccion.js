// JavaScript Document
function elig(sum,tab,voz){
	var t=tab.split("_");
	var ta = t[0];
	var st=sum+ta;//sumario y tabla
	//Verifica si no está agregado
	if(document.getElementById(st)){alert("Sumario agregado");}
	else{
		//Agrega
		var dato = '<div id="'+st+'">'+voz;
		dato+= " #"+st+"#";
		//dato+= '&nbsp;&nbsp;<input name="b'+st+'" type="button" class="elim" value="x" onclick="noelige(\''+ st +'\')" />';
		dato+= '&nbsp;&nbsp;<span class="rojo"><a href="#" onclick="noelige(\''+ st +'\')" />|X|</a></span>';		
		dato+= '</div>';
		document.getElementById('sonElegidos').style.display = "block";
		var elige = document.getElementById('elige').innerHTML;
		if(elige==""){document.getElementById('elige').innerHTML = dato;
		}else{document.getElementById('elige').innerHTML = dato+elige;}
	}
}

function noelige(st){// st=sumario y tabla
	 // Obtenemos el elemento
	 var el = document.getElementById(st);
	 // Obtenemos el padre de dicho elemento
	 // con la propiedad "parentNode"
	 var padre = el.parentNode;
     // Eliminamos el hijo (el) del elemento padre
	 padre.removeChild(el);
	 //elegidos
		var e = document.getElementById('elige').innerHTML
		if(e==""){document.getElementById('sonElegidos').style.display = "none";}
		else{document.getElementById('sonElegidos').style.display = "block";}
}

function elegidos(){
	var fin = "";
	// Obtener el elemento con id "elige"
	var el = document.getElementById('elige');
	if(el.innerHTML !=""){
		// Obtener todos los elementos con tag div que hayan
		var divs= el.getElementsByTagName('div');
		// Recorrer el array de elementos para tomar el valor de cada uno
		for (var i=0; i<divs.length; i++) {
			 var sts = divs[i].innerHTML;
			 var v_sts = sts.split("#");
			 var st = v_sts[1];
			 if(fin==""){fin+=st;}
			 else{fin+="@@"+st;}		 
		}//alert(fin);
		verElegidos(fin);
	}else{//(el.innerHTML !="")
		alert("\nSeleccionar algún sumario.\n");
	}//(el.innerHTML !="")
	return;
}

function verElegidos(fin){
	if(fin!=""){
		var parametros = "funcion=seleccion";
		parametros+= "&fichas=" + encodeURIComponent(fin);
		ajax = crearInstancia();	
		if(ajax){
			ajax.abort();
			var url = "funciones/seleccion.php";	
			ajax.onreadystatechange=eVerElegidos;	
			ajax.open("POST",url,true);			
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}			
			
	}else{alert("\nERROR\n");}
		
	
}

function eVerElegidos() { 
  	if(ajax.readyState==4 && ajax.status==200){
		var resp = ajax.responseText; //alert(respuesta);
		if(resp!=""){
			document.getElementById('soloTexto').innerHTML = resp;
		}else{//(resp!="")
		}//(resp!="")
		document.getElementById('cuerpo').style.display = "none";
		document.getElementById('cuerpo2').style.display = "block";
	}
}

function limpEle(){
	document.getElementById('elige').innerHTML = "";
	return;
}