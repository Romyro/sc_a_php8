// ***************************************************************************************************************
// ELEGIR 
// ***************************************************************************************************************

function elig(id,voz){	
	$('sonElegidos').style.display = "block";
	var sel = id + "_e";
	// Verifica si no está agregado
	if(!$(sel)){
		var div = document.createElement("DIV");	
		div.setAttribute("id", sel);
		div.setAttribute("class", "item");
		
		var tx = voz + " #"+sel+"# ";
		var txt = document.createTextNode(tx);
		
				
		var ii = document.createElement("i");	
		ii.setAttribute("class", "fas fa-window-close");
				
		var A = document.createElement("A");	
		A.setAttribute('onclick', 'noelige(\''+id+'\',\''+voz+'\')');		
		A.appendChild(ii);
		
		div.appendChild(txt);
		div.appendChild(A);			
		$('elige').appendChild(div);
	} // !$(sel)
	
	cbiaEleccion(id,voz);
	return;
}


function noelige(id,voz){	
	var sel = id + "_e";
	if($(sel)){
		var padre = $(sel).parentNode;
		padre.removeChild($(sel));
	}
	var e = document.getElementById('elige').childNodes.length; //alert(e)
	if(e==0){$('sonElegidos').style.display = "none";}
	else if(e > 0){$('sonElegidos').style.display = "block"; }

	cbiaEleccion(id,voz);
}


function cbiaEleccion(id,voz){	
	var A = $(id);	
	borraHijos(A);
	
	var ii = document.createElement("i");
	var tx = " ";

	if(A.className === "sisel"){
		A.className = "nosel"; 
		A.setAttribute('onclick', 'noelige(\''+id+'\',\''+voz+'\')');	
		
		ii.setAttribute("class", "far fa-check-square");
		tx+= "Seleccionado";
			
	}else{
		A.className = "sisel"; 
		A.setAttribute('onclick', 'elig(\''+id+'\',\''+voz+'\')');			
		
		ii.setAttribute("class", "far fa-square");
		tx+= "Seleccionar";
	}
	
	A.appendChild(ii);
	var txt = document.createTextNode(tx);
	A.appendChild(txt);
	
	return;
}

function limpEle(){
	verificaEleccion();
	borraHijos($('elige'));
	$('sonElegidos').style.display = 'none';
}


function verificaEleccion(){	
	var hijos = $('elige').hasChildNodes();
	if(hijos == true){
		var Divs = $('elige').getElementsByTagName("div");
		
		var i = 0;
		for(i=0; i < Divs.length; i++){
			var d = Divs[i].id;
			if(d!=""){
				var D = d.split("_");
				var voz = $(d).firstChild.nodeValue; //alert(voz);
				
				if(D[0] > 0 && $(D[0])){
					var id = D[0]; //alert(id);
					cbiaEleccion(id,voz);
				}
			}		
		} // for
	} // hijos == true
}


function elegidos(){
	var fin = "";
	// Obtener el elemento con id "elige"
	var el = $('elige');
	if(el.innerHTML !=""){
		// Obtener todos los elementos con tag div que hayan
		var divs = el.getElementsByTagName("div");
		// Recorrer el array de elementos para tomar el valor de cada uno
		var i = 0;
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
	//alert(parametros); //return;	
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/elegidos.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			$('imprimir').style.display = "block";
			$('contenedor').style.display = "none";
			var resp = ajax.responseText; //alert(resp);
			$('pantalla').innerHTML = resp;			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  		
  }else{alert("\nERROR\n");}	
}


function finPrint(){
    var p = $('pantalla');
	borraHijos(p);
 	$('contenedor').style.display = "block";
    $('imprimir').style.display = "none";
}


