function buscaVoz(){	
	var parametros = "funcion=buscaVoz";
	var voces = $('voces').value; voces = voces.trim();
	if(voces==""){return; }
	var lvoz = voces.length;
	if(lvoz<2){
		alert("\nIngresar al menos dos caracteres.\n");
		$('voces').focus(); return;
	}		
	
	$('flotaTe').style.display = "block";
	
	parametros+= "&voz=" + encodeURIComponent(voces); //alert(parametros); return;	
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
			  if(r[0]==0){$('listaTe').innerHTML = "Sin Coincidencias"; return;}
			  if(r[0]>0){$('listaTe').innerHTML = r[1]; }
		  }//(ajax.readyState==4 && ajax.status==200)
	  }//function()
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	  return;
	}//if(ajax)
}

function agregaT(v){	
	if($(v)){/*alert("Voz existente"); */ return; }
	var o = '<div id="' + v + '">' + v + '&nbsp;&nbsp;&nbsp;';
	//o+= '<a onclick="subeT(\''+v+'\')" class="sube" title="Subir">|Subir|</a>';	
	//o+= '&nbsp;&nbsp;';	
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

function sacaT(v){
	borraHijos($(v));
	$('lasVoces').removeChild($(v));	
}

function cierraT(){
	$('listaTe').innerHTML = "";
	$('flotaTe').style.display = "none";
	return;
}

/*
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
*/

/*

*/
/*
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
*/
