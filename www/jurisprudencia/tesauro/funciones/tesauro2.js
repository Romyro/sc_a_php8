//--Funciones para el Tesauro
var vec_busqueda = new Array() 
vec_busqueda[0] = "";
var posicion;
function aux(){alert("hola");}
//*******************************************************************************
// METODO POST 
//*******************************************************************************
function buscaVoz(){
	var voz = document.getElementById('txtTVoz').value;	
	var parametros = "funcion=buscaVoz";	
	parametros+= "&voz=" +encodeURIComponent(voz);	//alert(parametros); return;
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/tesauro2.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){
	  	  if(ajax.readyState==4 && ajax.status==200){
			  var resp = ajax.responseText;  //alert(resp); return
			  resp = resp.replace(/\n/g, '');
			  if(resp==0){alert("NO EXISTEN COINCIDENCIAS");}
			  else{document.getElementById('vocesT1').innerHTML=resp;}
		  }//(ajax.readyState==4 && ajax.status==200)
	  }//function()
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	  return;
	}//if(ajax)
}

function buscaT2(){	
	var voz = document.getElementById('txtTab2').value;		
	var metodo = document.getElementById('sMetodo').value;
	var parametros = "funcion=buscaT2";
	parametros+= "&voz=" + encodeURIComponent(voz)
	parametros+= "&metodo=" + encodeURIComponent(metodo);
	//Tratar vector
	guardarVoz(metodo,voz);
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/tesauro2.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){
	  	  if(ajax.readyState==4 && ajax.status==200){
			  var resp = ajax.responseText;  //alert(resp); return
			  resp = resp.replace(/\n/g, '');
			  document.getElementById('vocesT2').innerHTML="";
			  document.getElementById('vocesT2').innerHTML=resp;					  
		  }//(ajax.readyState==4 && ajax.status==200)
	  }//function()
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	  return;
	}//if(ajax)	
}

function guardarVoz(metodo,voz){
	voz = voz.toUpperCase();	
	var par = metodo + "@@" + voz;
	var vec_long = vec_busqueda.length;//alert(vec_long); //return;	
	posicion = vec_long;
	if(posicion==1){
		document.getElementById('atrasT2').disabled = true;
	}
	if(posicion>1){
		document.getElementById('atrasT2').disabled = false;
	}
	if(vec_long > 1){
		//Tomar el último valor: par metodo@@voz
		var ultimo_par = vec_busqueda[vec_long-1];				
		//alert(ultimo_par); //return;
		if(ultimo_par!= par){
			vec_busqueda[vec_long] = par;						
		}
	}else{//(vec_long > 1)
		if(vec_long == 1){
			vec_busqueda[1] = par; //alert(vec_busqueda[1]); //return;	
		}//(vec_long == 1)
	}//(vec_long > 1)
	
	return;
}

function buscaSeleccion(voz,guardar){
	//alert(guardar);
	var metodo = document.getElementById('sMetodo').value;
	if(guardar=="si"){guardarVoz(metodo,voz);}
	
	var parametros = "funcion=busTesauro";
	parametros+= "&voz=" + voz;
	
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/tesauro2.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){
	  	  if(ajax.readyState==4 && ajax.status==200){
			  var resp = ajax.responseText;  //alert(resp); return
			  if(resp!=""){document.getElementById('vocesT2').innerHTML=resp;	}				  
		  }//(ajax.readyState==4 && ajax.status==200)
	  }//function()
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	  return;
	}//if(ajax)	
}

function terminoElegido(voz){
	var elegido = document.getElementById('txtElegido').value;
	if(elegido==""){elegido = voz;}
	else{elegido = elegido + "-" + voz;}
	document.getElementById('txtElegido').value = elegido;
}

function borraT(){
	document.getElementById('txtTVoz').value="";	
	document.getElementById('vocesT1').innerHTML="";
	document.getElementById('txtElegido').value="";
	document.getElementById('sMetodo').value="1";
	document.getElementById('sMetodo').selected=true;
	document.getElementById('txtTab2').value="";
	document.getElementById('vocesT2').innerHTML="";
	return;
}

function cancelaT(){
	if(window.parent.document.getElementById('txtTesauro')){
		borraT();	
		window.parent.document.getElementById('esTesauro').style.visibility = 'hidden';
		window.parent.document.getElementById('esTesauro').style.display = 'none';
		window.parent.document.getElementById('botTesauro').style.visibility = 'visible'
	}else{//alert(elegido);
	}	
}

function aceptaT(){
	var elegido=document.getElementById('txtElegido').value;
	if(window.parent.document.getElementById('txtTesauro')){
		window.parent.document.getElementById('txtTesauro').value = elegido;
		borraT();
		window.parent.document.getElementById('esTesauro').style.visibility = 'hidden';
		window.parent.document.getElementById('esTesauro').style.display = 'none';
		window.parent.document.getElementById('botTesauro').style.visibility = 'visible'
	}else{alert(elegido);}
	//ocultaTes();
}

function oculta(){
	document.getElementById('esElegido').style.visibility = "hidden";
	return;
}

function muestra(){
	document.getElementById('esElegido').style.visibility = "visible";
	return;
}

function atrasT2(){
	//alert(vec_busqueda.toString());
	vec_long = vec_busqueda.length; //alert(posicion);		
	posicion = posicion - 1;
	//alert(posicion);		
	if(posicion==1){
		document.getElementById('atrasT2').disabled = true;
	}
	if(posicion>1){
		document.getElementById('atrasT2').disabled = false;
	}
	if(posicion==(vec_long-1)){
		document.getElementById('adelanteT2').disabled = true;
	}
	if(posicion<vec_long){
		document.getElementById('adelanteT2').disabled = false;
	}
	var par = vec_busqueda[posicion];
	var vec_par = par.split("@@");
	var metodo = vec_par[0];			
	var voz = vec_par[1];
	document.getElementById('sMetodo').value = metodo;
	document.getElementById('txtTab2').value = voz;
	buscaSeleccion(voz,"no")
	
}


function adelanteT2(){
	//alert(vec_busqueda.toString());
	vec_long = vec_busqueda.length; //alert(posicion);		
	posicion = posicion + 1;
	var hasta = vec_long - 1;
	//alert(posicion);			
	if(posicion==1){
		document.getElementById('atrasT2').disabled = true;
	}
	if(posicion>1){
		document.getElementById('atrasT2').disabled = false;
	}
	if(posicion==hasta){
		document.getElementById('adelanteT2').disabled = true;
	}
	if(posicion<hasta){
		document.getElementById('adelanteT2').disabled = false;
	}
	
	var par = vec_busqueda[posicion];
	var vec_par = par.split("@@");
	var metodo = vec_par[0];			
	var voz = vec_par[1];
	document.getElementById('sMetodo').value = metodo;
	document.getElementById('txtTab2').value = voz;
	buscaSeleccion(voz,"no")
	
}
/*******************************************************************************
/* METODO GET (Funciona Mal)
/*******************************************************************************
function buscaVoz(){
	var voz = document.getElementById('txtTVoz').value;		
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/tesauro.php?voz="+voz+"&funcion=buscaVoz";		
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eBuscaVoz;
		XMLHttp.send(null);		
	}else{alert("No se pudo crear la instancia");}	
}

function eBuscaVoz(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		resp = resp.replace(/\n/g, '');
		if(resp==0){
			alert("NO EXISTEN COINCIDENCIAS");
		}else{
			document.getElementById('vocesT1').innerHTML=resp;
		}
	}
}



function buscaT2(){	
	var voz = document.getElementById('txtTab2').value;		
	var metodo = document.getElementById('sMetodo').value;
	
	document.getElementById('hSemillero').value="";
	document.getElementById('hRetro').value="0";
	
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/tesauro.php?voz="+ voz +"&metodo="+ metodo +"&funcion=buscaT2";	
		//alert(url);
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eBuscaT2;
		XMLHttp.send(null);		
	}else{alert("No se pudo crear la instancia");}	
}

function eBuscaT2(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		resp = resp.replace(/\n/g, '');
		document.getElementById('vocesT2').innerHTML="";
		document.getElementById('vocesT2').innerHTML=resp;		
	}
}

function buscaSeleccion(voz){
	var semillero = document.getElementById('hSemillero').value;
	var retroceder = document.getElementById('hRetro').value;
	retroceder = parseInt(retroceder);
	if(retroceder==1){
		document.getElementById('hRetro').value="0";
	}else{//retroceder==1
		if(retroceder==0){
			if(semillero==""){semillero += voz;}
			else{semillero += "@" + voz;}
			document.getElementById('hSemillero').value = semillero;
		}else{//retroceder==0
		}//retroceder==0
	}//retroceder==1
	
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/tesauro.php?voz="+voz+"&funcion=busTesauro";		
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eBusTesauro;
		XMLHttp.send(null);		
	}else{alert("No se pudo crear la instancia");}	
}

function eBusTesauro(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		if(resp!=""){document.getElementById('vocesT2').innerHTML=resp;	}
	}
}

function armaT3(){	
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/tesauro.php?funcion=armaTe";		
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eArmaT3;
		XMLHttp.send(null);		
	}else{alert("No se pudo crear la instancia");}	
}

function eArmaT3(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		resp = resp.replace(/\n/g, '');
		document.getElementById('sonMaterias').innerHTML=resp;
	}
}

function bus1(materia){
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/tesauro.php?materia="+materia+"&funcion=bus1";		
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eBus1;
		XMLHttp.send(null);		
	}else{alert("No se pudo crear la instancia");}	
}

function eBus1(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		resp = resp.replace(/\n/g, '');
		document.getElementById('sonTe').innerHTML=resp;
	}
}


function bus2(termino, materia){
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/tesauro.php?termino="+termino+"&materia="+materia+"&funcion=bus2";		
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eBus2;
		XMLHttp.send(null);		
	}else{alert("No se pudo crear la instancia");}	
}

function eBus2(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		resp = resp.replace(/\n/g, '');
		document.getElementById('sonTe2').innerHTML=resp;
	}
}






function atrasT2(){
	var semillero = document.getElementById('hSemillero').value;
	if(semillero!=""){
		XMLHttp = crearInstancia();
		if(XMLHttp){
			var url = "funciones/tesauro.php?semillero="+semillero+"&funcion=atras2";		
			XMLHttp.open("GET",url,true);
			XMLHttp.onreadystatechange=eAtras2;
			XMLHttp.send(null);		
		}else{alert("No se pudo crear la instancia");}			
	}else{//semillero!=""
	}//semillero!=""
}


function eAtras2(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		resp = resp.replace(/\n/g, '');
		//alert(resp);
		var re = resp.split("#");
		var ultimo = re[0];			
		var semillero = re[1];
		var retroceder = re[2];
		buscaSeleccion(ultimo);
		document.getElementById('hSemillero').value = "";
		document.getElementById('hSemillero').value = semillero;
			
	}
}
*/