// JavaScript Document
var SonDatos=new Array("dsFec","dFec","dTri","dNum","dAct","dDem","dObj","dMag","dTip","dLib","dFoj","dBDatos"); 

var Inicial = new Array("dsFec","dTri","dNum","dTip","dBDatos");

function inicio(){
	limpiaSonDatos();		
	visible(SonDatos,'0');
	$('esFallo').innerHTML = '';
	$('esFallo').style.display = 'none';
	$('sonDatos').style.display = "none";
	$('expediente').disabled = false;
	$('sonDatosS').style.display = "none";
	$('botoneraS').innerHTML = "";
	$('botoneraS').style.display = "none";
	$('esFallo').innerHTML = '';
	$('esFallo').style.display = "none";
	$('botoneraS').innerHTML = '';
	$('botoneraS').style.display = "none";
	$('sonSumarios').innerHTML = '';	
	//limpiaSonDatosN();
	$('sonDatosN').style.display = "none";
}

function limpiaSonDatosN(){
	$('sNorma').value = "0";
	$('numero').value = "";
	$('articulo').value = "";
	return;
}



function limpiaSonDatos(){	
	$('esFallo').style.display = "none";
	$('botoneraS').style.display = "none";
	$('sonDatosS').style.display = "none";
	$('sonSumarios').style.display = "none";	
	$('sonSumarios').innerHTML = '';
	
	var sonDatos = $('sonDatos');
	var inputs = sonDatos.getElementsByTagName('input');
	var long = inputs.length;
	for(i=0;i<long;i++){
		var b = inputs[i].name;		
		if(b!="boton"){inputs[i].value = ""; }
	} 
	var selects = sonDatos.getElementsByTagName('select')
	var long = selects.length;
	for(i=0;i<long;i++){selects[i].value = "0";	selects[i].disabled = false;}	
	return;
}

function sonDatosBotones(accion,inst){	
	var nodo = $('dBDatos');	
	borraHijosRecursiva(nodo);
	
	var b = document.createElement('input');
	b.type = "button";
	b.className = "boton";
	b.name = "boton";
	b.id = "b";
	
	var l = document.createElement('input');
	l.type = "button";
	l.className = "boton";
	l.name = "boton";
	l.value = "Limpiar";
	l.onclick=limpiaSonDatos;    
	
	var s = document.createElement('input');
	s.type = "button";
	s.className = "boton";
	s.name = "boton";
	s.value = "Cancelar";
	s.onclick=inicio;    
	
	switch(accion){
		case "aceptar":
		 	b.value = "Aceptar";
			eval('b.onclick= function(){valida(accion)}');
			$('dBDatos').appendChild(b);
			$('dBDatos').appendChild(l);
			$('dBDatos').appendChild(s);
		break;
		case "grabar":
			b.value = "Grabar";
			eval('b.onclick= function(){actualizaF(accion)}');
			//b.onclick = actualizaF;
			$('dBDatos').appendChild(b);
			//$('dBDatos').appendChild(l);
			$('dBDatos').appendChild(s);
		break;
	}
	return;
}

function actualizaF(accion){//alert(accion);return;
	var parametros = "funcion=actualizaF"; 
	parametros+= "&accion=" + encodeURIComponent(accion);
	var fecha = $('fecha').value;
	parametros+= "&fecha=" + encodeURIComponent(fecha);
	var expediente = $('expediente').value;
	parametros+= "&expediente=" + encodeURIComponent(expediente);
	var tribunal = $('sTribunal').value;
	var t = tribunal.split("@@");
	var instancia = t[0];
	parametros+= "&instancia=" + encodeURIComponent(instancia);
	var circunscripcion = t[1];
	parametros+= "&circunscripcion=" + encodeURIComponent(circunscripcion);
	var bd = t[2];
	parametros+= "&bd=" + encodeURIComponent(bd);
	var actor = $('actor').value; 
	actor = actor.trim(); 
	if(actor==""){
		alert("\nERROR: Ingresar Autor.\n");
		$('actor').focus();
		return;
	}else{
		$('actor').value = actor;
		parametros+= "&actor=" + encodeURIComponent(actor);
	}
	
	var demandado = $('demandado').value; demandado = demandado.trim();
	if(demandado!=""){$('demandado').value = demandado; }
	parametros+= "&demandado=" + encodeURIComponent(demandado);
	
	var objeto = $('objeto').value; objeto = objeto.trim();
	if(objeto!=""){$('objeto').value = objeto; }
	parametros+= "&objeto=" + encodeURIComponent(objeto);
	
	var magistrados = $('magistrados').value; magistrados = magistrados.trim();
	if(magistrados==""){
		alert("\nERROR: Ingresar Magistrados.\n");
		$('magistrados').focus();
		return;
	}else{
		$('magistrados').value = magistrados;
		parametros+= "&magistrados=" + encodeURIComponent(magistrados); 
	}
	var tipo = $('sTipo').value;
	parametros+= "&tipo=" + encodeURIComponent(tipo);
	var libro = $('libro').value;
	parametros+= "&libro=" + encodeURIComponent(libro);
	var fojas = $('fojas').value;
	parametros+= "&fojas=" + encodeURIComponent(fojas);
	//alert(parametros); return;
	$('sonDatos').style.display = "none";			
	ajax = crearInstancia();   
    if(ajax){
    	ajax.abort();
        var url = "funciones/fallos.php";
        ajax.open("POST",url,true); 
        ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; alert(resp);			
				var re = resp.replace(/\r/g, "");
				var r = re.split("@@");
				var afectados = r[0];
				var fallo = r[1];
			
				if(afectados==1){
					limpiaSonDatos();
					$('esFallo').style.display = "block";
					$('esFallo').innerHTML = "";
					$('esFallo').innerHTML = fallo;					
				}//(afectados==1)
				
				if(afectados==0){					
					$('sonDatos').style.display = "block";	
					switch(accion){
						case "grabar": alert("\nERROR AL GRABAR.\n"); break;
						case "modificar": alert("\nERROR AL MODIFICAR.\n"); break;
						case "eliminar": alert("\nERROR AL ELIMINAR.\n"); break;
					}
				}//(afectados==1)				
			}//(ajax.readyState==4 && ajax.status==200)
        }//function()
        ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
        ajax.send(parametros);   
      	return;
	}else{alert("No se pudo crear la instancia");}  	
}

function valida(accion){ //alert(accion); return;
	var sFecha = $('sFecha').value;
	if(sFecha==""){
		alert("\nERROR: Ingresar Fecha.\n");
		$('lanzador').focus();
		return;
	}else{
		var expediente = $('expediente').value;
		if(expediente==""){
			alert("\nERROR: Ingresar Expediente.\n");
			$('expediente').focus();
			return;
		}else{
			var tribunal = $('sTribunal'); 
			var tri = tribunal.value; 
			if(tri=="0"){
				alert("\nERROR: Seleccionar Tribunal.\n");
				$('sTribunal').focus();
				return;
			}else{
				var tipo = $('sTipo').value;
				if(tipo=="0"){
					alert("\nERROR: Seleccionar Tipo.\n");
					$('sTipo').focus();
				}else{buscaF(accion); }				
			}
		}
	}
}

function buscaF(accion){//alert(accion); //return; 	
	$('sonSumarios').innerHTML = '';
	
	var parametros = "funcion=buscaF";
	if($('expediente')){
		var expediente = $('expediente').value;
		parametros+= "&expediente=" + encodeURIComponent(expediente);
	}	
	if($('sFecha')){
		var fecha = $('sFecha').value; 
		parametros+= "&fecha=" + encodeURIComponent(fecha);
	}
	if($('sTipo')){
		var tipo = $('sTipo').value;
		parametros+= "&tipo=" + encodeURIComponent(tipo);
	}
	
	if($('sTribunal')){
		var tribunal = $('sTribunal').value; //alert(tribunal); return;
		if(tribunal!=""){
			var t = tribunal.split("@@");
			var instancia = t[0];
			parametros+= "&instancia=" + encodeURIComponent(instancia);
			var circunscripcion = t[1];
			parametros+= "&circunscripcion=" + encodeURIComponent(circunscripcion);
			var bd = t[2];
			parametros+= "&bd=" + encodeURIComponent(bd);
		}
	}		
	ajax = crearInstancia();   
    if(ajax){
    	ajax.abort();
        var url = "funciones/buscar.php";
        ajax.open("POST",url,true); 
        ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; //alert(resp);			
				var re = resp.replace(/\r/g, "");
				var r = re.split("@@");
				var cant = r[0]; 
				var f = r[1];
				var error = r[2];
				
				if(cant==1){
					$('esFallo').style.display = 'block';
					//$('botoneraS').style.display = 'block';
					//var variables = listado.split("##");
					$('esFallo').innerHTML = f; 			
				}
				
				if(cant>1){
					$('esFallo').style.display = 'block';
					//$('botoneraS').style.display = 'block';
					//var variables = listado.split("##");
					$('esFallo').innerHTML = f;			
					//$('botoneraS').innerHTML = variables[1];
				}
				
				if(cant==0){			
					$('esFallo').innerHTML = '';
					$('esFallo').style.display = 'none';
					$('botoneraS').innerHTML = '';
					$('botoneraS').style.display = 'none';					
					llenarFallo();
					if($('actor')){$('actor').focus();}					
				}				
			}//(ajax.readyState==4 && ajax.status==200)
        }//function()
        ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
        ajax.send(parametros);   
      	return;
	}else{alert("No se pudo crear la instancia");}  	
}

function expteAnterior(a,d,o){
	llenarFallo();
	$('esFallo').innerHTML = "";
	$('esFallo').style.display = "none";
	$('actor').value = a;
	$('demandado').value = d;
	$('objeto').value = o;
	$('magistrados').focus();
}

function llenarFallo(){	
	$('sonSumarios').innerHTML = '';	
	visible(SonDatos,'1');
	var nodo = $('dBDatos');
	borraHijosRecursiva(nodo);
	$('fecha').disabled = "true";
	$('fecha').value = $('sFecha').value;
	//$('sFecha').value = "";
	$('dsFec').style.display = "none";
	$('expediente').disabled = true;
	$('sTribunal').disabled = true;
	$('sTipo').disabled = true;
	$('fojas').value = "000";
	sonDatosBotones('grabar','');
	normalizaLibro();
}

function normalizaLibro(){
	var tipo = $('sTipo').value;
	if(tipo=="A"){$('libro').value = "A000"; }
	else{$('libro').value = "S000"; }
}



function visible(vect,v){//vect=vector; v=0:invisibles; v=1:visibles
	var long = vect.length;
	for(i=0;i<long; i++){
		var n = vect[i]; //if(n!=""){alert(i+ " - " +n )}
		if(v==0){$(n).style.display = "none";}
		if(v==1){$(n).style.display = "block";}
	}
	return;	
	
}

// --- REFERENCIAS NORMATIVAS
function bCerrarNeoN(){
	$('sNorma').value = "0";
	$('numero').value = "";
	$('articulo').value = "";
	$('sumN').value = "";
	$('sonDatosN').style.display = "none";	
}


function grabaN(){
	var parametros = "funcion=grabaN";
	var norma = $('sNorma').value;
	var bd = $('tabla').innerHTML;
	var sumario = $('sumN').value;
	if(sumario==""){
		alert("\nERROR GRAVE VARIABLE SUMARIO NO DEFINIDA.\n");
		return;
	}else{
		parametros+= "&sumario=" + encodeURIComponent(sumario);
	}
	
	parametros+= "&bd=" + encodeURIComponent(bd);
	if(norma=="0"){
		alert("\nERROR: Seleccionar Norma.\n");
		$('sNorma').focus();
		return;
	}else{		
		var n = norma.split("@@");
		var nor = n[0];
		var des = n[1];
		var num = n[2];	
		var articulo = $('articulo').value;
		if(articulo==""){
			alert("\nERROR: Ingresar artículo.\n");
			$('articulo').focus();
			return;
		}else{		
			var numero = $('numero').value;
			var estado = $('numero').disabled; //alert(estado); return;
			if(estado==false){ 
				if(numero==""){
					alert("\nERROR: Ingresar Número.\n");
					$('numero').focus();
				 	return;
				}
			}else{numero = num; }			
			parametros+= "&norma=" + encodeURIComponent(nor);
			parametros+= "&descripcion=" + encodeURIComponent(des);
			parametros+= "&numero=" + encodeURIComponent(numero);
			parametros+= "&articulo=" + encodeURIComponent(articulo);
			//alert(parametros); //return;			
			ajax = crearInstancia();   
			if(ajax){
				ajax.abort();
				var url = "funciones/referencias.php";
				ajax.open("POST",url,true); 
				ajax.onreadystatechange=function(){
					if(ajax.readyState==4 && ajax.status==200){
						var resp = ajax.responseText; //alert(resp);			
						var re = resp.replace(/\r/g, "");
						if(re=="1"){
							var fallo = $('numFallo').innerHTML;
							bCerrarNeoN();
							buscaFS(fallo,bd);
						}else{
						}						
						
					}//(ajax.readyState==4 && ajax.status==200)
				}//function()
				ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
				ajax.send(parametros);   
				return;
			}else{alert("No se pudo crear la instancia");}	
		}		
	}
}

function agregarN(sum,bd){
	var nodo = $('sonSumarios');
	var divs = nodo.getElementsByTagName('div');
	var long = divs.length;
	for(i=0;i<long;i++){
		divs[i].style.display = "none";
	}
	$(sum).style.display = "block";
	$('sonDatosN').style.display = "block";
	$('numero').value = "";
	$('sumN').value = "";
	$('sumN').value = sum
	return;
}

function eliminaR(bd,id){
	var r = confirm("Borrar Referencia Normativa?");
	if(r==true){//alert("borrar");
		var parametros = "funcion=borraR";
		parametros+= "&bd=" + encodeURIComponent(bd);
		parametros+= "&id=" + encodeURIComponent(id);
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/referencias.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
				if(ajax.readyState==4 && ajax.status==200){
					var resp = ajax.responseText; //alert(resp);			
					var re = resp.replace(/\r/g, "");
					//var r = re.split("@@");
					if(re==0){						
						alert("NO SE PRODUJERON CAMBIOS"); }
					if(re==1){		
						var n = "r" + id;
						var nodo = $(n);
						borraHijosRecursiva(nodo);
													
						var nodo = $(id);
						borraHijosRecursiva(nodo);	
						var padre = nodo.parentNode;						
						padre.removeChild(nodo);		
						
						//ver si quedan otras referencias normativas
						var nodo = $('eliminaRef');						
						var divs = nodo.getElementsByTagName('div');
						var long = divs.length;
						//alert(long);
						if(long==0){nodo.style.display = "none";}
					}					
				}//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
			return;
		}else{alert("No se pudo crear la instancia");}							
	}else{alert("NOOOOOOO!"); }
}

// --- SUMARIOS
function eliminarS(sum,bd){
	var r = confirm("Borrar el Sumario?");
	if(r==true){//alert("borrar");
		var fallo = $('numFallo').innerHTML;
		var parametros = "funcion=eliminaS";
		parametros+= "&fallo=" + encodeURIComponent(fallo);
		parametros+= "&sumario=" + encodeURIComponent(sum);
		parametros+= "&bd=" + encodeURIComponent(bd);
		//alert(parametros); return;
		ajax = crearInstancia();
		if(ajax){
    		ajax.abort();
        	var url = "funciones/sumarios.php";
        	ajax.open("POST",url,true); 
        	ajax.onreadystatechange=function(){
				if(ajax.readyState==4 && ajax.status==200){
					var resp = ajax.responseText; //alert(resp);				
					//if(resp==1){
						buscaFS(fallo,bd);
					//}
				}//(ajax.readyState==4 && ajax.status==200)
        	  }//function()
        	ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
        	ajax.send(parametros);   
      		return;
		}else{alert("No se pudo crear la instancia");}  
	
	
	}else{alert("NOOOOOOO!"); }
}

function agregaS(fallo){
	$('sonSumarios').style.display = "none";
	//limpiaSonDatos();		
	//visible(SonDatos,'0');
	//$('sonDatos').style.display = "none";
	$('esFallo').style.display = "block";
	$('botoneraS').style.display = "block";
	if($('falloexistente')){
		var nodo = $('falloexistente');
		borraHijosRecursiva(nodo);
	}
	$('sonDatosS').style.display = "block";
	limpiaSonDatosS();
	$('tes').focus();
}

function limpiaSonDatosS(){
	$('materia').value = "0";
	$('tes').value = "";
	var nodo = $('elTe');
	borraHijosRecursiva(nodo);
	$('voces').value = "";
	$('texto').value = "";
	$('sumario').value = "";
	var nodo = $('lasNormas');
	borraHijosRecursiva(nodo);
	return;
}

function editarS(sum,bd,cantR){	
	$('sonDatosS').style.display = "block";
	$('sumario').value = sum;
	var tex = "tex" + sum;	
	$('texto').value = $(tex).innerHTML; 
	var mat = "mat" + sum; 	
	$('materia').value = $(mat).innerHTML;
	var tes = "tes" + sum;
	var t = $(tes).innerHTML;
	var voces = separarTes(t); //tesauro.js
	$('elTe').innerHTML = voces;
	$('sonSumarios').style.display = 'none';
	if(cantR>0){
		var parametros = "funcion=buscaR";
		parametros+= "&sum=" + encodeURIComponent(sum);
		parametros+= "&bd=" + encodeURIComponent(bd);
//		alert(parametros);
		ajax = crearInstancia();
		if(ajax){
    		ajax.abort();
        	var url = "funciones/referencias.php";
        	ajax.open("POST",url,true); 
        	ajax.onreadystatechange=function(){
				if(ajax.readyState==4 && ajax.status==200){
					var resp = ajax.responseText; //alert(resp);							
					$('lasNormas').innerHTML = resp;
					//var re = resp.replace(/\r/g, "");
					//var r = re.split("@@");
				}//(ajax.readyState==4 && ajax.status==200)
        	  }//function()
        	ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
        	ajax.send(parametros);   
      		return;
		}else{alert("No se pudo crear la instancia");}  	
	}
}

function cancelaGrabS(){
	$('materia').value = "0";
	$('tes').value = "";
	$('elTe').innerHTML = "";
	$('voces').value = "";
	$('texto').value = "";
	$('sumario').value = "";
	if($('eliminaRef')){$('eliminaRef').innerHTML = ""; }
	$('sonDatosS').style.display = "none";
	$('sonSumarios').style.display = "block";
	return;	
}

function actualizaS(){
	var bd = $('tabla').innerHTML;
	if(bd==""){return; }
	var parametros = "funcion=actualizaS";	
	parametros+= "&bd=" + encodeURIComponent(bd);
	var fallo = $('numFallo').innerHTML;
	parametros+= "&fallo=" + encodeURIComponent(fallo);
	var sumario = $('sumario').value;
	parametros+= "&sumario=" + encodeURIComponent(sumario);
	var materia = $('materia').value;
	if(materia=="0"){
		alert("\nERROR: Seleccionar Materia.\n");
		$('materia').focus();
		return;
	}else{parametros+= "&materia=" + encodeURIComponent(materia); }
	
	var tesauro = elegidosT();
	var vo = "";
	
	if(tesauro==""){
		alert("\nERROR: Agregar Tesauro.\n");
		$('tes').focus();
		return;
	}else{
		var t = tesauro.split("-");
		tesauro = t[0]; tesauro = tesauro.trim();		
		parametros+= "&tesauro=" + encodeURIComponent(tesauro); 
		long = t.length;
		if(long>1){
			var v = "";		
			for(i=1;i<long;i++){
				v = t[i];
				v = v.trim();
				if(v!=""){
					if(vo==""){vo=v;}
					else{vo+= "-" + v;}
				}
			}
		}else{
			alert("\nERROR: AGREGAR TESAURO Y/O VOCES.\n");
			return;
		}
	}
	
	
	var voces = $('voces').value; voces = voces.trim();
	if(voces!=""){parametros+= "&voces=" + encodeURIComponent(vo) + "-" + encodeURIComponent(voces);}
	else{parametros+= "&voces=" + encodeURIComponent(vo); }
	
	var texto = $('texto').value;
	texto = texto.trim();
	if(texto==""){
		alert("\ERROR: Ingresar Texto.\n");
		$('texto').focus();
		return;
	}else{
		$('texto').value = texto;
		parametros+="&texto=" + encodeURIComponent(texto); 
	}
	
	$('sonDatosS').style.display = "none";
	//alert(parametros); return;
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/sumarios.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; //alert(resp);			
				var re = resp.replace(/\r/g, "");
				//var r = re.split("@@");
				if(re=="1" || re=="0"){
					cancelaGrabS();
					buscaFS(fallo,bd);
				}else{alert(re); }			
			}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}		
}


// --- FALLO Y SUMARIOS
function buscaFS(fallo,bd){
	$('sonSumarios').innerHTML = '';
	var esFallo = $('esFallo');
	var divs = esFallo.getElementsByTagName('div');
	var long = divs.length;
	for(i=0;i<long;i++){
		divs[i].style.display = "none";
	}
	$(fallo).style.display = "block"; 
	var parametros = "funcion=buscaS";
	parametros+= "&fallo=" + encodeURIComponent(fallo);
	parametros+= "&bd=" + encodeURIComponent(bd);
		
	ajax = crearInstancia();   
    if(ajax){
    	ajax.abort();
        var url = "funciones/sumarios.php";
        ajax.open("POST",url,true); 
        ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; //alert(resp);							
				//var re = resp.replace(/\r/g, "");
				//var r = re.split("@@");
				$('sonSumarios').style.display = "block";
				$('sonSumarios').innerHTML = resp;
				
	    	}//(ajax.readyState==4 && ajax.status==200)
        }//function()
        ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
        ajax.send(parametros);   
      	return;
	}else{alert("No se pudo crear la instancia");}  	
}




// --- EVENTOS
function soloNumeros(elEvento){
	var evento = window.event || elEvento;
	var key = evento.charCode || evento.keyCode; //alert("la tecla pulsada es: " + key);	
	var origen = (typeof evento.target !== "undefined")? evento.target : evento.srcElement; 	
	//alert(origen.id);
	//var tipo = origen.nodeType; alert("Tipo: " + tipo);
	//var valor = origen.nodeValue; alert("Valor: " + valor); return;
	//var nombre = origen.nodeName; alert("Nombre: " + nombre);
	var ide = origen.id; //alert("Id: " +ide);
	var dato = origen.value; //alert("dato: " + dato);	return;	
	var long = dato.length; // alert(long);
	if(long==0){dato = "000"; }
	if(long==1){dato = "00" + dato; }
	if(long==2){dato = "0" + dato; }

	if(key <13 || (key >= 48 && key <= 57) || (key >= 96 && key <= 105)){
		if(ide=="li"){
			var li = $('sTipo').value;			
			if(li=="A"){var libro = "A"  }
			else{var libro = "S"}			
			$('libro').value = libro + dato; ;			
		}
		if(ide=="fo"){$('fojas').value = dato; }
		return (key <= 13 || (key >= 48 && key <= 57) || (key >= 96 && key <= 105) );
	}else{
		if(key==13){saltar(ide);}
		else{return (key <= 13 || (key >= 48 && key <= 57) || (key >= 96 && key <= 105) ); }
	}
}

function saltar(ide){
	switch(ide){
		case "expediente": $('sTribunal').focus(); break;
		case "li": $('fo').focus(); break
		case "fo": $('b').focus(); break
	}
	return;
}



function saltaExpediente(elEvento){
	$('expediente').focus();
}

/*function saltaTribunal(elEvento){	
	var evento = window.event || elEvento;
	var key = evento.charCode || evento.keyCode; //alert("la tecla pulsada es: " + key);	
	if(key==13){$('sTribunal').focus();}
}*/

function saltaDemandado(elEvento){
	var evento = window.event || elEvento;
	var tecla = evento.charCode || evento.keyCode; //alert("la tecla pulsada es: " + key);	
	if(tecla==13){$('demandado').focus();}
}

function saltaObjeto(elEvento){
	var evento = window.event || elEvento;
	var tecla = evento.charCode || evento.keyCode; //alert("la tecla pulsada es: " + key);	
	if(tecla==13){$('objeto').focus();}
}

function saltaMagistrados(elEvento){
	var evento = window.event || elEvento;
	var tecla = evento.charCode || evento.keyCode; //alert("la tecla pulsada es: " + key);	
	if(tecla==13){$('magistrados').focus();}
}

function saltaLi(elEvento){
	var evento = window.event || elEvento;
	var tecla = evento.charCode || evento.keyCode; //alert("la tecla pulsada es: " + key);	
	if(tecla==13){$('li').focus();}
}

function saltaAceptar(){$('b').focus(); }

function maxCaracteres(elEvento){
	var evento = window.event || elEvento;
	//var tecla = evento.charCode || evento.keyCode; //alert("la tecla pulsada es: " + key);	
	//if(tecla==13){$('li').focus();}
	var texto = $('texto').value;
	var lo = texto.length;
	if(lo > 253){return false; }
}

