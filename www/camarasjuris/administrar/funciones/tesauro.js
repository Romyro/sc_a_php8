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
	
	var ajax = null;
	var ajax = crearInstancia();   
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


