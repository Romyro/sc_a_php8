function elig(sum,voz){
	var sel = sum + "_e";
	//Verifica si no está agregado
	if(document.getElementById(sel)){
		alert("Sumario agregado");
		document.getElementById(sum).innerHTML = '<span class="gris">Seleccionado</span>';	
	}else{
		//Agrega
		var dato = '<div id="'+sel+'" class="item">'+voz;
		dato+= " #"+sel+"#";
		dato+= '&nbsp;&nbsp;<a onclick="noelige(\''+ sel +'\')" /><span class="rojo">|X|</span></a>';		
		dato+= '</div>';
		document.getElementById('sonElegidos').style.display = "block";
		var elige = document.getElementById('elige').innerHTML;
		if(elige==""){document.getElementById('elige').innerHTML = dato;
		}else{document.getElementById('elige').innerHTML = dato+elige;}
		document.getElementById(sum).innerHTML = '<span class="gris">Seleccionado</span>';		
	}
	return;
}



function noelige(sel){//sumario elegido para deseleccionar
	// Obtenemos el elemento
	var el = document.getElementById(sel);
	// Obtenemos el padre de dicho elemento con la propiedad "parentNode"
	var padre = el.parentNode;
    // Eliminamos el hijo (el) del elemento padre
	padre.removeChild(el);
	//elegidos
	var e = document.getElementById('elige').innerHTML
	if(e==""){document.getElementById('sonElegidos').style.display = "none";}
	else{document.getElementById('sonElegidos').style.display = "block";}
	var s = sel.split("_"); 
	var sum = s[0];
	if(document.getElementById(sum)){document.getElementById(sum).innerHTML = 'Seleccionar'; }
}



function elegidos(){
	var fin = "";
	// Obtener el elemento con id "elige"
	var el = document.getElementById('elige');
	if(el.innerHTML !=""){
		// Obtener todos los elementos con tag div que hayan
		var divs = el.getElementsByTagName("div");
		// Recorrer el array de elementos para tomar el valor de cada uno
		for (i=0; i<divs.length; i++) {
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
	//alert(parametros);	
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/elegidos.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			document.getElementById('imprimir').style.display = "block";
			document.getElementById('contenedor').style.display = "none";
			var resp = ajax.responseText; //alert(resp);
			document.getElementById('pantalla').innerHTML = resp;			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  		
  }else{alert("\nERROR\n");}	
}

function limpEle(){		
	var n = document.getElementById('elige');
	borraHijos(n);
	document.getElementById('sonElegidos').style.display = "none";
}

function finPrint(){
    var p = document.getElementById('pantalla');
	borraHijos(p);
 	document.getElementById('contenedor').style.display = "block";
    document.getElementById('imprimir').style.display = "none";
}

