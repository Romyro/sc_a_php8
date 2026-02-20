/**********************************/
/* TESAURO
/**********************************/

function buscaVoz(){
	var parametros = "funcion=buscaVoz";
	var metodo = $('sMetodo').value;	
	parametros+= "&metodo=" + encodeURIComponent(metodo);
	var voz = $('voz').value; voz = voz.trim();
	if(voz==""){return; }
	var lvoz = voz.length;
	if(lvoz<2){
		alert("\nIngresar al menos dos caracteres.\n");
		$('voz').focus(); return;
	}	
	parametros+= "&voz=" + encodeURIComponent(voz); //alert(parametros); return;	
	$('txtCanV').innerHTML = "Buscando...";
	$('canVoces').innerHTML = "";
	$('listadoV').innerHTML = "";
	abortarAjax()
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/tesauro.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){
	  	  if(ajax.readyState==4 && ajax.status==200){
			  var resp = ajax.responseText;  //alert(resp); return
			  //$can."@@".$listado
			  var r = resp.split("@@");
			  if(r[0]==0){$('txtCanV').innerHTML = "Sin Coincidencias"; return;}
			  if(r[0]>0){
				  $('txtCanV').innerHTML = "Coincidencias: "; 
				  $('canVoces').innerHTML = r[0];
				  $('listadoV').innerHTML = r[1];
			  }
		  }//(ajax.readyState==4 && ajax.status==200)
	  }//function()
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	  return;
	}//if(ajax)
}

function busTesauro(voz){//alert(voz);
	var parametros = "funcion=busTesauro";
	if(voz==""){alert("\nERROR GRAVE.\n"); return; }
	parametros+= "&termino=" + encodeURIComponent(voz); // alert(parametros); //return;	
	$('txtCanV').innerHTML = "Buscando...";
	$('canVoces').innerHTML = "";
	$('listadoV').innerHTML = "";
	abortarAjax()
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/tesauro.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){
	  	  if(ajax.readyState==4 && ajax.status==200){
			  var resp = ajax.responseText;
			  var r = resp.split("@@");
			  if(r[0]==0){$('txtCanV').innerHTML = "SIN COINCIDENCIAS"; return;}
			  if(r[0]>0){
				  $('txtCanV').innerHTML = "COINCIDENCIAS: "; 
				  $('canVoces').innerHTML = r[0];
				  $('listadoV').innerHTML = r[1];
			  }
		  }//(ajax.readyState==4 && ajax.status==200)
	  }//function()
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	  return;
	}//if(ajax)
}


function limpiaT(){
	$('voz').value = "";
	$('txtCanV').innerHTML = "";
	$('canVoces').innerHTML = "";
	$('listadoV').innerHTML = "";	
}

function agregaT(v){	
	if($(v)){/*alert("Voz existente"); */ return; }
	var o = '<div id="' + v + '">' + v + '&nbsp;&nbsp;&nbsp;';
	o+= '<a onclick="subeT(\''+v+'\')" class="sube" title="Subir">|Subir|</a>';	
	o+= '&nbsp;&nbsp;';	
	o+= '<a onclick="sacaT(\''+v+'\')" class="saca" title="Eliminar">|Borrar|</a>';
	o+= '</div>';  	
	$('lasVoces').innerHTML+= o;
}

function leeSeleccion(){
	var seleccion = "";
	var Voces = $('elTe').getElementsByTagName("div");
	var largo = Voces.length;
	
	var i = 0;
	for(i=0;i<largo;i++){
		var voz = Voces[i].id;
		if(seleccion==""){seleccion = voz; }
		else{seleccion+= ' - ' + voz; }
	}
	return seleccion;
}

//PARCHE PARA EL ALTA Y MODIFICACION DE SUMARIOS
function leeSeleccion2(){//a:accion=m modidica sumario
	var seleccion = "";
	var Voces = $('lasVoces').getElementsByTagName("div");
	var largo = Voces.length;
	var i = 0;
	for(i=0;i<largo;i++){
		var voz = Voces[i].id;
		if(seleccion==""){seleccion = voz; }
		else{seleccion+= ' - ' + voz; }
	}
	return seleccion;
}

function subeT(v){
	var posi = 0;
	var o = $(v);
	var X=$('lasVoces').getElementsByTagName("div");
  	var lX = X.length;
	var i=0;
	for(i=0;i<lX;i++){
		if(v==X[i].id){var posi = i; } 
	}
	if(posi>0){//alert(o);
		$('lasVoces').removeChild($(v));
		$('lasVoces').insertBefore(o,$('lasVoces').childNodes[posi-1]);
	}
	return;	
}

function sacaT(v){
	borraHijos($(v));
	$('lasVoces').removeChild($(v));	
}

function busT(voz){
	//$('materia').style.marginRight = "39%";
	//$('materia').style.width = "35%";
	var parametros = "funcion=busT";
	parametros+= "&voz=" + encodeURIComponent(voz); // alert(parametros); //return;	
	abortarAjax()
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/tesauro.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){
	  	  if(ajax.readyState==4 && ajax.status==200){
			$('ventanaTe').style.display = "block";
		  	var resp = ajax.responseText; //alert(resp); 
			if(resp==""){$('listaTe').innerHTML = "Sin Coincidencias";}
			else{$('listaTe').innerHTML = resp;}
		  }//(ajax.readyState==4 && ajax.status==200)
	  }//function()
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	  return;
	}//if(ajax)	
}

function eliT(t){
	//Verifica si no está agregado
	if($(t)){alert("Voz agregada");}
	else{
		//Agrega//
		var dato = '<div id="'+t+'">' + t;
		dato+= '<a href="#" onclick="noeliT(\''+ t +'\')" />&nbsp;&nbsp;|X|</a>';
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

/*
function busT(){
	var tes = document.getElementById('tes').value;
	var metodo = document.getElementById('sMetodo').value;
	tes = tes.trim();
	if(tes!=""){
		var long = tes.length;
		if(long>1){
			//OCULTAR SELECTS PARA QUE FUNCIONE BIEN EN IE
			var ver = "hidden";
			var div = "tabla";
			cbiaVeSelects(div,ver)
			
			document.getElementById('sTe').style.display = "block";
			document.getElementById('sTe').style.visibility = "visible";
			document.getElementById('sTe').innerHTML = "...Buscando...";
			//document.getElementById('tes').blur();
			var parametros = "funcion=busT";
			parametros+= "&metodo=" +  encodeURIComponent(metodo)
			parametros+= "&voz=" +  encodeURIComponent(tes);
			//alert(parametros);
			abortarAjax();
			ajax = crearInstancia();	
			if(ajax){
				ajax.abort();
				var url = "funciones/tesauro.php";	
				ajax.onreadystatechange=eBusT;	
				ajax.open("POST",url,true);			
				ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
				ajax.send(parametros);		
			}else{alert("No se pudo crear la instancia");}	
		}//(long>1)
			
	}else{//(tes!="")
		//document.getElementById('sTe').style.backgroundColor = "fff";
		cierraT();
	}//(long>1)
			
	return;
}

function eBusT(){
	if(ajax.readyState==4 && ajax.status==200){
		var respuesta = ajax.responseText; 
		document.getElementById('sTe').style.display = "block";
		document.getElementById('sTe').innerHTML = respuesta;	
		posi();
	}
}

function posi(){
	//var topEsTesauro = document.getElementById('esTesauro').offsetTop
	var topElTe = document.getElementById('elTe').offsetTop;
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
	 
	return;
}

function eliT(t){
	//Verifica si no está agregado
	if(document.getElementById(t)){alert("Voz agregada");}
	else{
		//Agrega//
		var dato = '<div id="'+t+'" class="col1">&nbsp;&nbsp;' + t;
		dato+= '&nbsp;&nbsp;<span class="rojo"><a href="#" onclick="noeliT(\''+ t +'\')" />|X|</a></span>';
		dato+= '</div>';
		
		var elTe = document.getElementById('elTe').innerHTML; //alert(elTe);
		if(elTe=="" || elTe==" " || elTe=="&nbsp;"){document.getElementById('elTe').innerHTML = dato;
		}else{	
			document.getElementById('elTe').innerHTML = elTe + dato;
			posi();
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
	 posi();
	 var contenido = document.getElementById('elTe').innerHTML;
	 if(contenido==""){cierraT(); }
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

function cierraT(){
	
	document.getElementById('capaFondo').style.visibility = "hidden";
	document.getElementById('sTe').innerHTML = "";
	document.getElementById('sTe').style.visibility = "hidden";
	document.getElementById('sTe').style.display="none";
	//document.getElementById('tabla').style.visibility = "visible";
	var ver = "visible";
	var div = "tabla";
	cbiaVeSelects(div,ver)
	var contenido = document.getElementById('elTe').innerHTML;
	if(contenido==""){document.getElementById('elTe').innerHTML = "&nbsp;"; }
	document.getElementById('tes').value = "";
	document.getElementById('tes').focus();
	return;	
}

function cbiaVeSelects(div,ver){
	var nodo = document.getElementById(div);
	var selects = nodo.getElementsByTagName('select'); 
	var long= selects.length; 
	for (var i=0; i<long; i++) {
			  selects[i].style.visibility = ver; 
	}
	return;	
}
*/