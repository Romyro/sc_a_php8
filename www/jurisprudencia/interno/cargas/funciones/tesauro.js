//--Funciones para el Tesauro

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

function terminoElegido(voz){
	var elegido = document.getElementById('txtElegido').value;
	if(elegido==""){elegido = voz;}
	else{elegido = elegido + "-" + voz;}
	document.getElementById('txtElegido').value = elegido;
}



function buscaT2(){	
	var voz = document.getElementById('txtTab2').value;		
	var metodo = document.getElementById('sMetodo').value;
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
//		alert(resp);
		document.getElementById('vocesT2').innerHTML="";
		document.getElementById('vocesT2').innerHTML=resp;		
	}
}
/*
function validaVoz(){
	var voz = document.getElementById('txtVoz').value;
	var sBusqueda = document.getElementById('sBusqueda').value;
	//alert("voz: ");
	//alert(sBusqueda);
	if(sBusqueda!="0"){
		if(voz!=""){
			buscaVoz(sBusqueda, voz);
		}else{
			alert("ERROR: Ingresar Voz.\n");
			document.getElementById('tVoz').focus();
			return;
		}
	}else{
		alert("ERROR: Seleccionar Método de Búsqueda.\n");
		document.getElementById('sBusqueda').focus();
		return;
	}
}

function buscaVoz(sBusqueda, voz){

	XMLHttp = crearInstancia();	
	if(XMLHttp){
		//var parametros = "busqueda=" + sBusqueda;
		//parametros = parametros + "&voz=" + voz;		
		//alert(parametros);
		var url = "funciones/tesauro.php?busqueda="+sBusqueda+"&voz="+voz+"&funcion=buscaVoz";
		//url = encodeURI(url);
		XMLHttp.open('GET', url, true);
		XMLHttp.onreadystatechange=eBuscaVoz;		
		XMLHttp.send(null);			
	}else{alert("No se pudo crear la instancia");}	
}

function eBuscaVoz(){
	//if(XMLHttp.readyState == 1){XMLHttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded');}
	if (XMLHttp.readyState == 4){		
		resp = XMLHttp.responseText;
		resp = resp.replace(/\n/g, '');
		//$valor."@".$voz."@".$encontrado;
		var re = resp.split("@");
		//alert(re);
		var error = re[0];//1 sin error, 0 con error
		if(error==0){
			alert("ERROR: Al ejecutar la consulta.\nInténtelo más tarde.\n");
			return;
		}
		if(error==1){
			var voz = re[1];
			document.getElementById('txtVoz').value = voz;
			var resultado = re[2];
			if(resultado==0){
				alert("No Existen Coincidencias.\n");
				document.getElementById('txtVoz').focus();
				//document.getElementById('cantTes').innerHTML="";
				document.getElementById('tesauro').innerHTML="";
				return;
			}else{
				//document.getElementById('cantTes').innerHTML="";
				document.getElementById('tesauro').innerHTML=resultado;
			}
		}		
	}	
}
*/
function buscaSeleccion(voz){
	//alert(voz);
	//document.getElementById('tVoz').value = voz;
	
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
		//alert(resp);		
		//var re = resp.split("@");
		//var dId = re[0];
		
		document.getElementById('vocesT2').innerHTML="";
		document.getElementById('vocesT2').innerHTML=resp;		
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
	//alert(materia);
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
	//alert(materia);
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

function oculta(){
	document.getElementById('esElegido').style.visibility = "hidden";
	return;
}

function muestra(){
	document.getElementById('esElegido').style.visibility = "visible";
	return;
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

function cancelaT(){
	if(window.parent.document.getElementById('txtTesauro')){
		borraT();	
		window.parent.document.getElementById('esTesauro').style.visibility = 'hidden';
		window.parent.document.getElementById('esTesauro').style.display = 'none';
		window.parent.document.getElementById('botTesauro').style.visibility = 'visible'
	}else{//alert(elegido);
	}	

	
}
/*
function terminoElegido(voz){
	//agrega como máximo tres voces del tesauro
	nodoElegido=document.getElementById('elegido');
	var long =  nodoElegido.childNodes.length;
	//alert(long);
	
	if(long <=4){
		var voz = "<input name='voz_"+ti+"' type='text' class='Telegido' id='voz_"+ti+"' value='"+voz+"' readonly='true'/>";
		var parametros = 'javascript:borraTesauro('+ti+')';
		var borraLink = "<a href='" + parametros +"' style='text-decoration:underline; font-weight:bold; margin-left:10px;' id='borra_"+ti+"'>Borrar</a>";
		var existe = document.getElementById('elegido').innerHTML;
		if(existe!=""){var elegido = existe + voz + borraLink;}
		else{var elegido = voz + borraLink;}
		document.getElementById('elegido').innerHTML = elegido;
		ti=ti+1;
	}else{
		alert("Solo Pueden Seleccionarse Hasta Tres Voces.\n");
	}	
	
}

function borraTesauro(n){
	nodoElegido=document.getElementById('elegido');
	contenidoElegido = document.getElementById('elegido').innerHTML;
	var long = nodoElegido.childNodes.length;
	// Obtenemos el elemento
	var eliminar1 = "voz_"+n; //elemento a eliminar;	
	var eliminar2 = "borra_"+n;	
	var el = document.getElementById(eliminar1);
	var ele = document.getElementById(eliminar2);
	nodoElegido.removeChild(el);
	nodoElegido.removeChild(ele);		
}

function verTesauro(){	
	document.getElementById('thesauro').style.visibility='visible';
	document.getElementById('datos').style.visibility='hidden';
	document.getElementById('sFecha').style.visibility='hidden';
}

function cancelarThesauro(){
	document.getElementById('thesauro').style.visibility='hidden';
	document.getElementById('datos').style.visibility='visible';
	document.getElementById('sFecha').style.visibility='visible';
}

function aceptaThesauro(){
	var thesauro = document.getElementById('elegido').innerHTML;
	//alert(thesauro);
	if(thesauro!=""){
		//var other=document.getElementById('nav').firstChild;
		//if(other.nodeType==3)
		var nodo = document.getElementById('elegido');
		var long = nodo.childNodes.length;
		var valor = "";
		//alert("long: "+long);
		for(i=0; i<long; i++){
			var tipo = nodo.childNodes[i].nodeName;
			if(tipo=="INPUT"){
				if(valor==""){valor=nodo.childNodes.item(i).value;}
				else{valor = valor +"-"+nodo.childNodes.item(i).value;}
			}			
		}
		document.getElementById('txtVoces').value= valor;
		document.getElementById('esDatos').style.visibility = 'visible';
		document.getElementById('sFecha').style.visibility='visible';
		document.getElementById('esTesauro').style.visibility='hidden';
		
	}else{alert("No Ha Seleccionado Ninguna Voz.\n");}
}
*/